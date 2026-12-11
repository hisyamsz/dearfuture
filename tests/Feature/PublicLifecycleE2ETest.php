<?php

namespace Tests\Feature;

use App\Enums\AccessLinkRole;
use App\Enums\DeliveryPartyStatus;
use App\Enums\EncryptionMode;
use App\Enums\LetterStatus;
use App\Enums\PaperTheme;
use App\Enums\RecipientMode;
use App\Jobs\DeliverRecipientLetterJob;
use App\Jobs\DeliverSenderLetterJob;
use App\Mail\ConfirmSenderEmailMail;
use App\Mail\DeliveryFailedNoticeMail;
use App\Mail\LetterDeliveredRecipientMail;
use App\Mail\LetterDeliveredSenderMail;
use App\Mail\ManageLinkMail;
use App\Mail\RecipientOptedOutNoticeMail;
use App\Mail\VerifyLetterMail;
use App\Models\Letter;
use App\Models\SystemSetting;
use App\Services\AccessLinkService;
use App\Services\EmailPrivacyService;
use App\Services\LetterEncryptionService;
use App\Services\SystemSettingsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

class PublicLifecycleE2ETest extends TestCase
{
    use RefreshDatabase;

    public function test_self_letter_full_lifecycle_from_write_to_open_and_delete(): void
    {
        Mail::fake();

        $deliverDate = now('UTC')->addDays(10)->format('Y-m-d');

        $response = $this->post('/write', [
            'sender_email' => 'alex@example.com',
            'recipient_mode' => 'myself',
            'letter_title' => 'Birthday Note',
            'letter_body' => '<p>Hello future me</p><script>evil()</script>',
            'paper_theme' => 'botanical-sage',
            'schedule_mode' => 'exact',
            'deliver_date' => $deliverDate,
            'delivery_hour' => '09:00',
            'timezone' => 'UTC',
            'mood' => 'Hopeful',
            'reflection_prompt' => 'What matters most today?',
            'reflection_answer' => 'Morning tea on the porch.',
        ]);

        $response->assertRedirect(route('write.sent'));

        $verifyUrl = null;
        Mail::assertSent(VerifyLetterMail::class, function (VerifyLetterMail $mail) use (&$verifyUrl): bool {
            $verifyUrl = $mail->verifyUrl;

            return $mail->hasTo('alex@example.com');
        });
        $this->assertNotNull($verifyUrl);

        // GET verify must NOT auto-seal
        $this->get($verifyUrl)->assertStatus(200)->assertSee('Confirm and seal my letter');
        $letter = Letter::query()->firstOrFail();
        $this->assertSame(LetterStatus::PendingVerification, $letter->status);

        // Pre-delivery /open returns 404 for unissued open links, and even if issued returns zero content
        $preOpenCode = app(AccessLinkService::class)->issueLink($letter, AccessLinkRole::SenderOpen);
        $this->get("/open/{$preOpenCode}")
            ->assertStatus(200)
            ->assertDontSee('Hello future me')
            ->assertDontSee('Birthday Note')
            ->assertDontSee('Morning tea on the porch');

        // POST verify confirms and sends ManageLinkMail
        $this->post($verifyUrl.'/confirm')->assertRedirect($verifyUrl);
        $letter->refresh();
        $this->assertSame(LetterStatus::Scheduled, $letter->status);

        Mail::assertSent(ManageLinkMail::class, 1);

        // Travel to arrival day and run dispatcher
        $this->travelTo($letter->deliver_at_utc->addMinute());
        $this->artisan('dearfuture:dispatch-due-letters')->assertSuccessful();

        $openUrl = null;
        Mail::assertSent(LetterDeliveredSenderMail::class, function (LetterDeliveredSenderMail $mail) use (&$openUrl): bool {
            $openUrl = $mail->openUrl;

            return $mail->hasTo('alex@example.com') && ! $mail->isForSomeoneElse;
        });
        Mail::assertNotSent(LetterDeliveredRecipientMail::class);

        $this->get($openUrl)
            ->assertStatus(200)
            ->assertSee('A letter from your past self')
            ->assertSee('Birthday Note')
            ->assertSee('Hello future me')
            ->assertSee('Hopeful')
            ->assertSee('Morning tea on the porch.')
            ->assertDontSee('evil()')
            ->assertDontSee('Preview letter states:');

        // Sender deletes letter forever
        $openCode = basename((string) parse_url((string) $openUrl, PHP_URL_PATH));
        $this->post("/open/{$openCode}/delete")->assertRedirect(route('open.deleted'));
        $this->assertDatabaseCount('letters', 0);
        $this->get($openUrl)->assertStatus(404);
    }

    public function test_someone_else_letter_sends_zero_pre_delivery_recipient_emails_and_isolates_delete(): void
    {
        Mail::fake();

        $deliverDate = now('UTC')->addDays(14)->format('Y-m-d');

        $this->post('/write', [
            'sender_email' => 'alex@example.com',
            'sender_name' => 'Alex Rivera',
            'recipient_mode' => 'someone_else',
            'recipient_email' => 'maya@example.com',
            'recipient_name' => 'Maya',
            'letter_title' => 'For Maya',
            'letter_body' => '<p>Keep going, friend.</p>',
            'paper_theme' => 'classic-ivory',
            'schedule_mode' => 'exact',
            'deliver_date' => $deliverDate,
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
        ])->assertRedirect(route('write.sent'));

        Mail::assertNotSent(LetterDeliveredRecipientMail::class);

        $letter = Letter::query()->firstOrFail();
        $verifyCode = app(AccessLinkService::class)->issueLink($letter, AccessLinkRole::Verify, now('UTC')->addHours(24));
        $this->post("/verify/{$verifyCode}/confirm");

        Mail::assertNotSent(LetterDeliveredRecipientMail::class);

        $letter->refresh();
        $this->travelTo($letter->deliver_at_utc->addMinute());
        $this->artisan('dearfuture:dispatch-due-letters')->assertSuccessful();

        $recipientOpenUrl = null;
        $senderOpenUrl = null;

        Mail::assertSent(LetterDeliveredRecipientMail::class, function (LetterDeliveredRecipientMail $mail) use (&$recipientOpenUrl): bool {
            $recipientOpenUrl = $mail->openUrl;

            return $mail->hasTo('maya@example.com') && $mail->senderName === 'Alex Rivera';
        });

        Mail::assertSent(LetterDeliveredSenderMail::class, function (LetterDeliveredSenderMail $mail) use (&$senderOpenUrl): bool {
            $senderOpenUrl = $mail->openUrl;

            return $mail->hasTo('alex@example.com') && $mail->isForSomeoneElse;
        });

        $this->assertNotSame($recipientOpenUrl, $senderOpenUrl);

        $this->get($recipientOpenUrl)
            ->assertStatus(200)
            ->assertSee('A letter for you from Alex Rivera')
            ->assertSee('alex@example.com')
            ->assertSee('Do not send me letters from DearFuture')
            ->assertSee('Report a concern')
            ->assertDontSee('Delete this letter forever');

        $recipientCode = basename((string) parse_url((string) $recipientOpenUrl, PHP_URL_PATH));
        $this->post("/open/{$recipientCode}/delete")->assertStatus(403);
    }

    public function test_secret_phrase_rejects_plaintext_and_preserves_zero_knowledge(): void
    {
        $deliverDate = now('UTC')->addDays(15)->format('Y-m-d');
        $salt = base64_encode(random_bytes(16));
        $iv = base64_encode(random_bytes(12));
        $ciphertext = base64_encode('encrypted-json-bundle');

        // Rejects non-empty plaintext fields when secret phrase is enabled
        $this->post('/write', [
            'sender_email' => 'alex@example.com',
            'recipient_mode' => 'myself',
            'use_secret_phrase' => '1',
            'letter_title' => 'Leaked title',
            'locked_body' => $ciphertext,
            'locked_salt' => $salt,
            'locked_iv' => $iv,
            'paper_theme' => 'midnight-ink',
            'schedule_mode' => 'exact',
            'deliver_date' => $deliverDate,
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
        ])->assertSessionHasErrors('locked_body');

        // Valid zero-knowledge submission
        $this->post('/write', [
            'sender_email' => 'alex@example.com',
            'recipient_mode' => 'myself',
            'use_secret_phrase' => '1',
            'locked_body' => $ciphertext,
            'locked_salt' => $salt,
            'locked_iv' => $iv,
            'secret_phrase_hint' => 'Cedar balcony',
            'paper_theme' => 'midnight-ink',
            'schedule_mode' => 'exact',
            'deliver_date' => $deliverDate,
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
        ])->assertRedirect(route('write.sent'));

        $letter = Letter::query()->firstOrFail();
        $this->assertSame(EncryptionMode::SecretPhrase, $letter->encryption_mode);
        $this->assertSame($ciphertext, $letter->encrypted_payload);
        $this->assertSame('Cedar balcony', $letter->secret_phrase_hint);

        $openCode = app(AccessLinkService::class)->issueLink($letter, AccessLinkRole::SenderOpen);

        // Pre-delivery /open returns zero ciphertext and zero hint
        $this->get("/open/{$openCode}")
            ->assertStatus(200)
            ->assertDontSee($ciphertext)
            ->assertDontSee($salt)
            ->assertDontSee('Cedar balcony');

        // On arrival day, ciphertext + hint are passed for browser unlock
        $this->travelTo($letter->deliver_at_utc->addMinute());
        $this->get("/open/{$openCode}")
            ->assertStatus(200)
            ->assertSee($ciphertext)
            ->assertSee('Cedar balcony');
    }

    public function test_manage_controls_protect_myself_letters_and_require_sender_confirmation(): void
    {
        Mail::fake();

        $encryption = app(LetterEncryptionService::class);
        $privacy = app(EmailPrivacyService::class);
        $accessLinks = app(AccessLinkService::class);

        $letter = Letter::query()->create([
            'reference_code' => $encryption->generateReferenceCode(),
            'recipient_mode' => RecipientMode::Myself,
            'encryption_mode' => EncryptionMode::Standard,
            'encrypted_payload' => $encryption->encryptStandardBundle(['body' => '<p>Private prose</p>']),
            'paper_theme' => PaperTheme::ClassicIvory,
            'is_surprise_date' => true,
            'surprise_range_label' => 'Between 6 and 12 months from today',
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
            'deliver_at_utc' => now('UTC')->addMonths(8),
            'sender_email_encrypted' => $encryption->encryptEmail('old@example.com'),
            'sender_email_hash' => $privacy->hashEmailWithPepper('old@example.com'),
            'recipient_email_encrypted' => $encryption->encryptEmail('old@example.com'),
            'recipient_email_hash' => $privacy->hashEmailWithPepper('old@example.com'),
            'status' => LetterStatus::Scheduled,
            'sender_delivery_status' => DeliveryPartyStatus::Pending,
            'recipient_delivery_status' => DeliveryPartyStatus::NotApplicable,
            'verified_at' => now('UTC'),
        ]);

        $manageCode = $accessLinks->issueLink($letter, AccessLinkRole::Manage);

        $this->get("/manage/{$manageCode}")
            ->assertStatus(200)
            ->assertSee('Between 6 and 12 months from today')
            ->assertDontSee($letter->deliver_at_utc->format('Y-m-d'))
            ->assertDontSee('Private prose')
            ->assertDontSee('Update recipient email');

        // Myself letters block unverified recipient email edits
        $this->post("/manage/{$manageCode}/recipient", [
            'recipient_email' => 'victim@example.com',
        ])->assertStatus(403);

        // Sender email change requires confirmation
        $this->post("/manage/{$manageCode}/sender", [
            'new_sender_email' => 'new@example.com',
        ])->assertRedirect();

        $confirmUrl = null;
        Mail::assertSent(ConfirmSenderEmailMail::class, function (ConfirmSenderEmailMail $mail) use (&$confirmUrl): bool {
            $confirmUrl = $mail->confirmUrl;

            return $mail->hasTo('new@example.com') && $mail->alsoUpdatesRecipient;
        });

        // GET does not confirm yet
        $this->get($confirmUrl)->assertStatus(200)->assertSee('Confirm new email address');
        $this->assertSame('old@example.com', $encryption->decryptEmail($letter->fresh()->sender_email_encrypted));

        // POST confirms and updates both sender & recipient on Myself letter
        $this->post($confirmUrl.'/confirm')->assertRedirect($confirmUrl);
        $letter->refresh();
        $this->assertSame('new@example.com', $encryption->decryptEmail($letter->sender_email_encrypted));
        $this->assertSame('new@example.com', $encryption->decryptEmail($letter->recipient_email_encrypted));

        // Cancel hard-deletes letter and cascades access links
        $this->post("/manage/{$manageCode}/cancel")->assertRedirect(route('manage.canceled'));
        $this->assertDatabaseCount('letters', 0);
        $this->assertDatabaseCount('letter_access_links', 0);
    }

    public function test_hourly_cleanup_removes_only_expired_pending_letters(): void
    {
        $encryption = app(LetterEncryptionService::class);
        $privacy = app(EmailPrivacyService::class);

        $expiredPending = Letter::query()->create([
            'reference_code' => $encryption->generateReferenceCode(),
            'recipient_mode' => RecipientMode::Myself,
            'encryption_mode' => EncryptionMode::Standard,
            'encrypted_payload' => $encryption->encryptStandardBundle(['body' => '<p>Old pending</p>']),
            'paper_theme' => PaperTheme::ClassicIvory,
            'is_surprise_date' => false,
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
            'deliver_at_utc' => now('UTC')->addDays(10),
            'sender_email_encrypted' => $encryption->encryptEmail('a@example.com'),
            'sender_email_hash' => $privacy->hashEmailWithPepper('a@example.com'),
            'recipient_email_encrypted' => $encryption->encryptEmail('a@example.com'),
            'recipient_email_hash' => $privacy->hashEmailWithPepper('a@example.com'),
            'status' => LetterStatus::PendingVerification,
            'sender_delivery_status' => DeliveryPartyStatus::Pending,
            'recipient_delivery_status' => DeliveryPartyStatus::NotApplicable,
        ]);
        Letter::query()->where('id', $expiredPending->id)->update(['created_at' => now('UTC')->subHours(25)]);

        $freshPending = Letter::query()->create([
            'reference_code' => $encryption->generateReferenceCode(),
            'recipient_mode' => RecipientMode::Myself,
            'encryption_mode' => EncryptionMode::Standard,
            'encrypted_payload' => $encryption->encryptStandardBundle(['body' => '<p>Fresh pending</p>']),
            'paper_theme' => PaperTheme::ClassicIvory,
            'is_surprise_date' => false,
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
            'deliver_at_utc' => now('UTC')->addDays(10),
            'sender_email_encrypted' => $encryption->encryptEmail('b@example.com'),
            'sender_email_hash' => $privacy->hashEmailWithPepper('b@example.com'),
            'recipient_email_encrypted' => $encryption->encryptEmail('b@example.com'),
            'recipient_email_hash' => $privacy->hashEmailWithPepper('b@example.com'),
            'status' => LetterStatus::PendingVerification,
            'sender_delivery_status' => DeliveryPartyStatus::Pending,
            'recipient_delivery_status' => DeliveryPartyStatus::NotApplicable,
        ]);

        $this->artisan('dearfuture:cleanup-unverified-letters')->assertSuccessful();

        $this->assertDatabaseMissing('letters', ['id' => $expiredPending->id]);
        $this->assertDatabaseHas('letters', ['id' => $freshPending->id]);
    }

    public function test_opt_out_suppresses_scheduled_delivery_and_notifies_sender(): void
    {
        Mail::fake();

        $encryption = app(LetterEncryptionService::class);
        $privacy = app(EmailPrivacyService::class);
        $accessLinks = app(AccessLinkService::class);

        $letter = Letter::query()->create([
            'reference_code' => $encryption->generateReferenceCode(),
            'recipient_mode' => RecipientMode::SomeoneElse,
            'encryption_mode' => EncryptionMode::Standard,
            'encrypted_payload' => $encryption->encryptStandardBundle(['body' => '<p>Hi Maya</p>']),
            'paper_theme' => PaperTheme::ClassicIvory,
            'is_surprise_date' => false,
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
            'deliver_at_utc' => now('UTC')->subMinute(),
            'sender_name' => 'Alex',
            'sender_email_encrypted' => $encryption->encryptEmail('alex@example.com'),
            'sender_email_hash' => $privacy->hashEmailWithPepper('alex@example.com'),
            'recipient_email_encrypted' => $encryption->encryptEmail('maya@example.com'),
            'recipient_email_hash' => $privacy->hashEmailWithPepper('maya@example.com'),
            'status' => LetterStatus::Scheduled,
            'sender_delivery_status' => DeliveryPartyStatus::Pending,
            'recipient_delivery_status' => DeliveryPartyStatus::Pending,
            'verified_at' => now('UTC')->subDays(2),
        ]);

        $optOutCode = $accessLinks->issueLink($letter, AccessLinkRole::OptOut);
        $this->post("/preferences/{$optOutCode}")->assertRedirect("/preferences/{$optOutCode}");

        // Future /write to opted-out recipient is blocked immediately
        $this->post('/write', [
            'sender_email' => 'other@example.com',
            'sender_name' => 'Sam',
            'recipient_mode' => 'someone_else',
            'recipient_email' => 'maya@example.com',
            'letter_body' => '<p>Another letter</p>',
            'paper_theme' => 'classic-ivory',
            'schedule_mode' => 'exact',
            'deliver_date' => now('UTC')->addDays(5)->format('Y-m-d'),
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
        ])->assertSessionHasErrors('recipient_email');

        // Dispatching existing scheduled letter suppresses recipient and still sends sender copy
        $this->artisan('dearfuture:dispatch-due-letters')->assertSuccessful();

        Mail::assertNotSent(LetterDeliveredRecipientMail::class);
        Mail::assertQueued(RecipientOptedOutNoticeMail::class, fn (RecipientOptedOutNoticeMail $m): bool => $m->hasTo('alex@example.com'));
        Mail::assertSent(LetterDeliveredSenderMail::class, fn (LetterDeliveredSenderMail $m): bool => $m->hasTo('alex@example.com'));

        $letter->refresh();
        $this->assertSame(LetterStatus::SuppressedOptOut, $letter->status);
    }

    public function test_delivery_failure_marks_failed_and_notifies_sender(): void
    {
        Mail::fake();

        $encryption = app(LetterEncryptionService::class);
        $privacy = app(EmailPrivacyService::class);

        $letter = Letter::query()->create([
            'reference_code' => $encryption->generateReferenceCode(),
            'recipient_mode' => RecipientMode::SomeoneElse,
            'encryption_mode' => EncryptionMode::Standard,
            'encrypted_payload' => $encryption->encryptStandardBundle(['body' => '<p>Hi</p>']),
            'paper_theme' => PaperTheme::ClassicIvory,
            'is_surprise_date' => false,
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
            'deliver_at_utc' => now('UTC')->subMinute(),
            'sender_name' => 'Alex',
            'sender_email_encrypted' => $encryption->encryptEmail('alex@example.com'),
            'sender_email_hash' => $privacy->hashEmailWithPepper('alex@example.com'),
            'recipient_email_encrypted' => $encryption->encryptEmail('bounce@example.com'),
            'recipient_email_hash' => $privacy->hashEmailWithPepper('bounce@example.com'),
            'status' => LetterStatus::Scheduled,
            'sender_delivery_status' => DeliveryPartyStatus::Delivered,
            'recipient_delivery_status' => DeliveryPartyStatus::Pending,
        ]);

        $job = new DeliverRecipientLetterJob($letter->id);
        $job->failed(new RuntimeException('Permanent mailbox bounce'));

        $letter->refresh();
        $this->assertSame(DeliveryPartyStatus::Failed, $letter->recipient_delivery_status);
        $this->assertSame(LetterStatus::Failed, $letter->status);

        Mail::assertQueued(DeliveryFailedNoticeMail::class, fn (DeliveryFailedNoticeMail $m): bool => $m->hasTo('alex@example.com'));
        Mail::assertNotSent(LetterDeliveredSenderMail::class);
    }

    public function test_maintenance_mode_blocks_write_while_keeping_open_accessible(): void
    {
        SystemSetting::query()->updateOrCreate(['key' => 'maintenance_mode'], ['value' => '1']);
        app(SystemSettingsService::class)->clearCache();

        $this->get('/write')
            ->assertStatus(200)
            ->assertSee('Writing is paused for a short moment');

        $this->post('/write', [
            'sender_email' => 'alex@example.com',
            'recipient_mode' => 'myself',
            'letter_body' => '<p>Hello</p>',
            'paper_theme' => 'classic-ivory',
            'schedule_mode' => 'exact',
            'deliver_date' => now('UTC')->addDays(5)->format('Y-m-d'),
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
        ])->assertSessionHasErrors('letter_body');

        $this->get('/open/sample-30th-birthday')->assertStatus(200);
    }

    public function test_write_route_throttles_after_ten_submissions_per_hour(): void
    {
        Mail::fake();
        $deliverDate = now('UTC')->addDays(5)->format('Y-m-d');

        for ($i = 0; $i < 10; $i++) {
            $this->post('/write', [
                'sender_email' => "sender{$i}@example.com",
                'recipient_mode' => 'myself',
                'letter_body' => '<p>Hello</p>',
                'paper_theme' => 'classic-ivory',
                'schedule_mode' => 'exact',
                'deliver_date' => $deliverDate,
                'delivery_hour' => '08:00',
                'timezone' => 'UTC',
            ])->assertRedirect(route('write.sent'));
        }

        $this->post('/write', [
            'sender_email' => 'sender11@example.com',
            'recipient_mode' => 'myself',
            'letter_body' => '<p>Hello</p>',
            'paper_theme' => 'classic-ivory',
            'schedule_mode' => 'exact',
            'deliver_date' => $deliverDate,
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
        ])->assertStatus(429)
            ->assertSee('You have sent several letters in a short time.');
    }

    public function test_independent_party_delivery_continues_when_other_party_fails_and_queues_notices(): void
    {
        Mail::fake();
        $encryption = app(LetterEncryptionService::class);
        $privacy = app(EmailPrivacyService::class);

        $letter = Letter::query()->create([
            'reference_code' => $encryption->generateReferenceCode(),
            'recipient_mode' => RecipientMode::SomeoneElse,
            'encryption_mode' => EncryptionMode::Standard,
            'encrypted_payload' => $encryption->encryptStandardBundle(['body' => '<p>Both parties</p>']),
            'paper_theme' => PaperTheme::ClassicIvory,
            'is_surprise_date' => false,
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
            'deliver_at_utc' => now('UTC')->subMinute(),
            'sender_name' => 'Alex',
            'recipient_name' => 'Maya',
            'sender_email_encrypted' => $encryption->encryptEmail('alex@example.com'),
            'sender_email_hash' => $privacy->hashEmailWithPepper('alex@example.com'),
            'recipient_email_encrypted' => $encryption->encryptEmail('maya@example.com'),
            'recipient_email_hash' => $privacy->hashEmailWithPepper('maya@example.com'),
            'status' => LetterStatus::Scheduled,
            'sender_delivery_status' => DeliveryPartyStatus::Pending,
            'recipient_delivery_status' => DeliveryPartyStatus::Pending,
        ]);

        // Sender fails first, setting overall status to Failed
        app()->call([new DeliverSenderLetterJob($letter->id), 'failed'], [
            'exception' => new RuntimeException('Simulated sender bounce'),
        ]);
        $this->assertSame(LetterStatus::Failed, $letter->fresh()->status);

        // Recipient job must still deliver independently
        app()->call([new DeliverRecipientLetterJob($letter->id), 'handle']);
        $letter->refresh();

        $this->assertSame(DeliveryPartyStatus::Failed, $letter->sender_delivery_status);
        $this->assertSame(DeliveryPartyStatus::Delivered, $letter->recipient_delivery_status);
        $this->assertSame(LetterStatus::Failed, $letter->status);

        Mail::assertSent(LetterDeliveredRecipientMail::class, fn (LetterDeliveredRecipientMail $mail): bool => $mail->hasTo('maya@example.com'));

        // Recipient failure queues DeliveryFailedNoticeMail
        $letter->update(['recipient_delivery_status' => DeliveryPartyStatus::Pending]);
        app()->call([new DeliverRecipientLetterJob($letter->id), 'failed'], [
            'exception' => new RuntimeException('Simulated recipient bounce'),
        ]);

        Mail::assertQueued(DeliveryFailedNoticeMail::class);
    }

    public function test_post_delivery_manage_page_renders_status_and_excludes_secret_content_columns(): void
    {
        $encryption = app(LetterEncryptionService::class);
        $privacy = app(EmailPrivacyService::class);
        $accessLinks = app(AccessLinkService::class);

        $letter = Letter::query()->create([
            'reference_code' => $encryption->generateReferenceCode(),
            'recipient_mode' => RecipientMode::Myself,
            'encryption_mode' => EncryptionMode::SecretPhrase,
            'encrypted_payload' => base64_encode('secret-ciphertext'),
            'crypto_salt' => base64_encode(random_bytes(16)),
            'crypto_iv' => base64_encode(random_bytes(12)),
            'secret_phrase_hint' => 'Do not query me on manage',
            'paper_theme' => PaperTheme::ClassicIvory,
            'is_surprise_date' => false,
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
            'deliver_at_utc' => now('UTC')->subDay(),
            'sender_email_encrypted' => $encryption->encryptEmail('alex@example.com'),
            'sender_email_hash' => $privacy->hashEmailWithPepper('alex@example.com'),
            'recipient_email_encrypted' => $encryption->encryptEmail('alex@example.com'),
            'recipient_email_hash' => $privacy->hashEmailWithPepper('alex@example.com'),
            'status' => LetterStatus::Delivered,
            'sender_delivery_status' => DeliveryPartyStatus::Delivered,
            'recipient_delivery_status' => DeliveryPartyStatus::NotApplicable,
        ]);

        $manageCode = $accessLinks->issueLink($letter, AccessLinkRole::Manage);

        DB::enableQueryLog();
        DB::flushQueryLog();

        $response = $this->get("/manage/{$manageCode}");
        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $response->assertStatus(200)
            ->assertSee('Delivered')
            ->assertDontSee('Scheduled delivery')
            ->assertDontSee('Save sender email')
            ->assertDontSee('Cancel this letter');

        $joinedSql = implode(' ', array_column($queries, 'query'));
        $this->assertStringNotContainsString('encrypted_payload', $joinedSql);
        $this->assertStringNotContainsString('secret_phrase_hint', $joinedSql);
    }

    public function test_optional_sender_name_is_saved_for_myself_letters(): void
    {
        Mail::fake();
        $deliverDate = now('UTC')->addDays(5)->format('Y-m-d');

        $this->post('/write', [
            'sender_email' => 'alex@example.com',
            'sender_name' => 'Alex',
            'recipient_mode' => 'myself',
            'letter_body' => '<p>Hello Alex</p>',
            'paper_theme' => 'classic-ivory',
            'schedule_mode' => 'exact',
            'deliver_date' => $deliverDate,
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
        ])->assertRedirect(route('write.sent'));

        $this->assertSame('Alex', Letter::query()->firstOrFail()->sender_name);
    }

    public function test_turnstile_verification_is_checked_when_configured(): void
    {
        Mail::fake();
        config()->set('dearfuture.turnstile.site_key', 'test-site-key');
        config()->set('dearfuture.turnstile.secret_key', 'test-secret-key');

        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::sequence()
                ->push(['success' => false], 200)
                ->push(['success' => true], 200),
        ]);

        $payload = [
            'sender_email' => 'alex@example.com',
            'recipient_mode' => 'myself',
            'letter_body' => '<p>Turnstile check</p>',
            'paper_theme' => 'classic-ivory',
            'schedule_mode' => 'exact',
            'deliver_date' => now('UTC')->addDays(5)->format('Y-m-d'),
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
            'cf-turnstile-response' => 'fake-turnstile-response',
        ];

        $this->post('/write', $payload)->assertSessionHasErrors('letter_body');
        $this->post('/write', $payload)->assertRedirect(route('write.sent'));
    }
}
