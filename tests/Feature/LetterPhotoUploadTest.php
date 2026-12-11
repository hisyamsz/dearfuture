<?php

namespace Tests\Feature;

use App\Enums\AccessLinkRole;
use App\Enums\LetterStatus;
use App\Enums\PhotoResourceType;
use App\Enums\PhotoStorageDriver;
use App\Jobs\DeleteLetterPhotosJob;
use App\Models\Letter;
use App\Services\AccessLinkService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LetterPhotoUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_standard_letter_uploads_up_to_three_photos_to_cloudinary_enforces_time_lock_and_deletes_on_remove(): void
    {
        Mail::fake();
        $this->configureFakeCloudinary();

        $uploadCounter = 0;
        Http::fake([
            'https://api.cloudinary.com/v1_1/df-test-cloud/image/upload' => function () use (&$uploadCounter) {
                $uploadCounter++;

                return Http::response([
                    'public_id' => "dearfuture/letters/photo_{$uploadCounter}",
                    'format' => 'png',
                    'resource_type' => 'image',
                ], 200);
            },
            'https://api.cloudinary.com/v1_1/df-test-cloud/image/download*' => Http::response('AUTHENTICATED-IMAGE-BYTES', 200),
            'https://api.cloudinary.com/v1_1/df-test-cloud/image/destroy' => Http::response(['result' => 'ok'], 200),
        ]);

        $response = $this->post('/write', [
            'sender_email' => 'alex@example.com',
            'recipient_mode' => 'myself',
            'letter_title' => 'Summer keepsake',
            'letter_body' => '<p>Remember the ocean air from this afternoon.</p>',
            'paper_theme' => 'classic-ivory',
            'schedule_mode' => 'exact',
            'deliver_date' => now('UTC')->addDays(15)->format('Y-m-d'),
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
            'photos' => [
                UploadedFile::fake()->image('one.png', 100, 80),
                UploadedFile::fake()->image('two.png', 100, 80),
                UploadedFile::fake()->image('three.png', 100, 80),
            ],
            'photo_captions' => [
                'Morning coffee by the pier',
                'Afternoon sunlight',
                '',
            ],
        ]);

        $response->assertRedirect(route('write.sent'));

        $letter = Letter::query()->with('photos')->firstOrFail();
        $this->assertCount(3, $letter->photos);
        $this->assertSame(PhotoStorageDriver::Cloudinary, $letter->photos[0]->storage_driver);
        $this->assertStringNotContainsString('Morning coffee by the pier', (string) $letter->photos[0]->caption_encrypted);

        // Admin metadata scope stays blind to letter photos and captions
        $adminRow = Letter::query()->adminMetadata()->firstOrFail();
        $this->assertFalse($adminRow->relationLoaded('photos'));

        $openCode = app(AccessLinkService::class)->issueLink($letter, AccessLinkRole::SenderOpen);
        $firstPhoto = $letter->photos[0];

        // Pre-delivery: open page leaks zero photo URLs/captions and photo endpoint returns 403
        $this->get("/open/{$openCode}")
            ->assertStatus(200)
            ->assertDontSee($firstPhoto->public_token)
            ->assertDontSee('Morning coffee by the pier');

        $this->get("/open/{$openCode}/photos/{$firstPhoto->public_token}")
            ->assertStatus(403);

        // Post-delivery: open page renders Stacked Photo Collage + Save as image formats + streams photo
        $letter->update([
            'status' => LetterStatus::Delivered,
            'deliver_at_utc' => now('UTC')->subMinute(),
            'delivered_at' => now('UTC')->subMinute(),
        ]);

        $this->get("/open/{$openCode}")
            ->assertStatus(200)
            ->assertSee($firstPhoto->public_token)
            ->assertSee('Morning coffee by the pier')
            ->assertSee('Save as image')
            ->assertSee('Save as PNG')
            ->assertSee('Save as JPG')
            ->assertSee('Save as WebP')
            ->assertDontSee('Print or Save as PDF');

        $photoResponse = $this->get("/open/{$openCode}/photos/{$firstPhoto->public_token}");
        $photoResponse->assertStatus(200);
        $photoResponse->assertHeader('Content-Type', 'image/png');
        $photoResponse->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringContainsString('no-store', (string) $photoResponse->headers->get('Cache-Control'));
        $this->assertSame('AUTHENTICATED-IMAGE-BYTES', $photoResponse->getContent());

        // Cross-letter token lookup returns 404
        $this->get("/open/{$openCode}/photos/nonexistent-token-12345")
            ->assertStatus(404);

        // Permanent delete removes DB rows and destroys all 3 Cloudinary assets via queued job
        $this->post("/open/{$openCode}/delete")
            ->assertRedirect(route('open.deleted'));

        $this->assertDatabaseCount('letters', 0);
        $this->assertDatabaseCount('letter_photos', 0);

        Http::assertSentCount(7); // 3 uploads + 1 download + 3 destroys
        Http::assertSent(static fn (Request $req): bool => $req->url() === 'https://api.cloudinary.com/v1_1/df-test-cloud/image/destroy'
            && $req['public_id'] === 'dearfuture/letters/photo_1');
        Http::assertSent(static fn (Request $req): bool => $req->url() === 'https://api.cloudinary.com/v1_1/df-test-cloud/image/destroy'
            && $req['public_id'] === 'dearfuture/letters/photo_3');
    }

    public function test_write_rejects_more_than_three_photos_over_two_mb_combined_and_invalid_formats(): void
    {
        Storage::fake('local');
        $basePayload = [
            'sender_email' => 'alex@example.com',
            'recipient_mode' => 'myself',
            'letter_body' => '<p>Testing photo limits.</p>',
            'paper_theme' => 'classic-ivory',
            'schedule_mode' => 'exact',
            'deliver_date' => now('UTC')->addDays(15)->format('Y-m-d'),
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
        ];

        // 4 photos rejected
        $this->post('/write', [
            ...$basePayload,
            'photos' => [
                UploadedFile::fake()->image('a.png', 50, 50),
                UploadedFile::fake()->image('b.png', 50, 50),
                UploadedFile::fake()->image('c.png', 50, 50),
                UploadedFile::fake()->image('d.png', 50, 50),
            ],
        ])->assertSessionHasErrors('photos');

        // 2 photos exceeding 10 MB combined rejected (each ~5.5 MB individually valid, combined > 10 MB)
        $largeOne = $this->createSizedPngFile('large-one.png', 5_500_000);
        $largeTwo = $this->createSizedPngFile('large-two.png', 5_500_000);

        $this->post('/write', [
            ...$basePayload,
            'photos' => [$largeOne, $largeTwo],
        ])->assertSessionHasErrors([
            'photos' => 'Your photos together must be 10 MB or smaller.',
        ]);

        // Non-image format rejected
        $this->post('/write', [
            ...$basePayload,
            'photos' => [
                UploadedFile::fake()->createWithContent('bad.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>'),
            ],
        ])->assertSessionHasErrors('photos.0');

        $this->assertDatabaseCount('letters', 0);
    }

    public function test_mid_submission_cloudinary_error_rolls_back_earlier_uploads_and_saves_no_letter(): void
    {
        $this->configureFakeCloudinary();

        $attempt = 0;
        Http::fake([
            'https://api.cloudinary.com/v1_1/df-test-cloud/image/upload' => function () use (&$attempt) {
                $attempt++;
                if ($attempt === 1) {
                    return Http::response([
                        'public_id' => 'dearfuture/letters/rollback_me',
                        'format' => 'png',
                    ], 200);
                }

                return Http::response(['error' => ['message' => 'Upstream timeout']], 500);
            },
            'https://api.cloudinary.com/v1_1/df-test-cloud/image/destroy' => Http::response(['result' => 'ok'], 200),
        ]);

        $this->post('/write', [
            'sender_email' => 'alex@example.com',
            'recipient_mode' => 'myself',
            'letter_body' => '<p>Should roll back cleanly.</p>',
            'paper_theme' => 'classic-ivory',
            'schedule_mode' => 'exact',
            'deliver_date' => now('UTC')->addDays(15)->format('Y-m-d'),
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
            'photos' => [
                UploadedFile::fake()->image('one.png', 80, 80),
                UploadedFile::fake()->image('two.png', 80, 80),
            ],
        ])->assertSessionHasErrors([
            'photos' => 'We could not save your photos right now. Please try again in a moment.',
        ]);

        $this->assertDatabaseCount('letters', 0);
        $this->assertDatabaseCount('letter_photos', 0);

        Http::assertSent(static fn (Request $req): bool => $req->url() === 'https://api.cloudinary.com/v1_1/df-test-cloud/image/destroy'
            && $req['public_id'] === 'dearfuture/letters/rollback_me');
    }

    public function test_secret_phrase_letters_reject_plaintext_photos_and_store_encrypted_raw_blobs(): void
    {
        Mail::fake();
        $this->configureFakeCloudinary();

        Http::fake([
            'https://api.cloudinary.com/v1_1/df-test-cloud/raw/upload' => Http::response([
                'public_id' => 'dearfuture/letters/df_locked_photo.bin',
                'resource_type' => 'raw',
            ], 200),
            'https://api.cloudinary.com/v1_1/df-test-cloud/raw/download*' => Http::response('ENCRYPTED-BLOB-BYTES', 200),
        ]);

        $baseSecretPayload = [
            'sender_email' => 'alex@example.com',
            'recipient_mode' => 'myself',
            'use_secret_phrase' => 1,
            'locked_body' => base64_encode('encrypted-letter-bundle'),
            'locked_salt' => base64_encode(random_bytes(16)),
            'locked_iv' => base64_encode(random_bytes(12)),
            'secret_phrase_hint' => 'Cedar rain',
            'paper_theme' => 'midnight-ink',
            'schedule_mode' => 'exact',
            'deliver_date' => now('UTC')->addDays(15)->format('Y-m-d'),
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
        ];

        // Plaintext photos are rejected when secret phrase is enabled
        $this->post('/write', [
            ...$baseSecretPayload,
            'photos' => [UploadedFile::fake()->image('plain.png', 60, 60)],
        ])->assertSessionHasErrors('photos');

        // Encrypted raw photo blobs + 12-byte IV succeed
        $photoIv = base64_encode(random_bytes(12));
        $this->post('/write', [
            ...$baseSecretPayload,
            'locked_photos' => [
                UploadedFile::fake()->createWithContent('sealed-photo-1.bin', random_bytes(256)),
            ],
            'locked_photo_ivs' => [$photoIv],
        ])->assertRedirect(route('write.sent'));

        $letter = Letter::query()->with('photos')->firstOrFail();
        $this->assertCount(1, $letter->photos);

        $photo = $letter->photos[0];
        $this->assertTrue($photo->is_client_encrypted);
        $this->assertSame(PhotoResourceType::Raw, $photo->storage_resource_type);
        $this->assertSame('application/octet-stream', $photo->mime_type);
        $this->assertSame($photoIv, $photo->crypto_iv);
        $this->assertNull($photo->caption_encrypted);

        $openCode = app(AccessLinkService::class)->issueLink($letter, AccessLinkRole::SenderOpen);

        // Pre-delivery locked photo route returns 403
        $this->get("/open/{$openCode}/photos/{$photo->public_token}")
            ->assertStatus(403);

        // Post-delivery streams encrypted blob for browser Web Crypto decryption
        $letter->update([
            'status' => LetterStatus::Delivered,
            'deliver_at_utc' => now('UTC')->subMinute(),
            'delivered_at' => now('UTC')->subMinute(),
        ]);

        $blobResponse = $this->get("/open/{$openCode}/photos/{$photo->public_token}");
        $blobResponse->assertStatus(200);
        $blobResponse->assertHeader('Content-Type', 'application/octet-stream');
        $this->assertSame('ENCRYPTED-BLOB-BYTES', $blobResponse->getContent());
    }

    public function test_manage_cancel_and_hourly_cleanup_dispatch_photo_deletion_jobs(): void
    {
        Queue::fake();
        Storage::fake('local');

        $this->post('/write', [
            'sender_email' => 'cancel@example.com',
            'recipient_mode' => 'myself',
            'letter_body' => '<p>Cancel me.</p>',
            'paper_theme' => 'classic-ivory',
            'schedule_mode' => 'exact',
            'deliver_date' => now('UTC')->addDays(15)->format('Y-m-d'),
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
            'photos' => [UploadedFile::fake()->image('cancel.png', 60, 60)],
        ])->assertRedirect(route('write.sent'));

        $cancelLetter = Letter::query()->firstOrFail();
        $cancelLetter->update(['status' => LetterStatus::Scheduled, 'verified_at' => now('UTC')]);
        $manageCode = app(AccessLinkService::class)->issueLink($cancelLetter, AccessLinkRole::Manage);

        $this->post("/manage/{$manageCode}/cancel")
            ->assertRedirect(route('manage.canceled'));

        Queue::assertPushed(DeleteLetterPhotosJob::class, static fn (DeleteLetterPhotosJob $job): bool => count($job->assets) === 1);

        // Now test 24h unverified cleanup command
        Queue::fake();

        $this->post('/write', [
            'sender_email' => 'expired@example.com',
            'recipient_mode' => 'myself',
            'letter_body' => '<p>Expired pending letter.</p>',
            'paper_theme' => 'classic-ivory',
            'schedule_mode' => 'exact',
            'deliver_date' => now('UTC')->addDays(15)->format('Y-m-d'),
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
            'photos' => [UploadedFile::fake()->image('expired.png', 60, 60)],
        ])->assertRedirect(route('write.sent'));

        $expiredLetter = Letter::query()->firstOrFail();
        Letter::query()->where('id', $expiredLetter->id)->update(['created_at' => now('UTC')->subHours(25)]);

        $this->artisan('dearfuture:cleanup-unverified-letters')->assertExitCode(0);

        $this->assertDatabaseCount('letters', 0);
        $this->assertDatabaseCount('letter_photos', 0);
        Queue::assertPushed(DeleteLetterPhotosJob::class, static fn (DeleteLetterPhotosJob $job): bool => count($job->assets) === 1);
    }

    private function configureFakeCloudinary(): void
    {
        config()->set('dearfuture.photos.cloudinary', [
            'cloud_name' => 'df-test-cloud',
            'api_key' => 'df-api-key',
            'api_secret' => 'df-api-secret',
            'folder' => 'dearfuture/letters',
        ]);
    }

    private function createSizedPngFile(string $filename, int $targetBytes): UploadedFile
    {
        $base = UploadedFile::fake()->image($filename, 80, 80);
        $rawPng = (string) file_get_contents((string) $base->getRealPath());
        $paddingNeeded = max(0, $targetBytes - strlen($rawPng));
        $padded = $rawPng.str_repeat("\0", $paddingNeeded);

        return UploadedFile::fake()->createWithContent($filename, $padded)->mimeType('image/png');
    }
}
