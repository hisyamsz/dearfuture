<?php

namespace Tests\Feature;

use App\Enums\AccessLinkRole;
use App\Enums\DeliveryPartyStatus;
use App\Enums\EncryptionMode;
use App\Enums\LetterStatus;
use App\Enums\PaperTheme;
use App\Enums\RecipientMode;
use App\Http\Requests\StoreLetterRequest;
use App\Mail\ConfirmSenderEmailMail;
use App\Mail\DeliveryFailedNoticeMail;
use App\Mail\LetterDeliveredRecipientMail;
use App\Mail\LetterDeliveredSenderMail;
use App\Mail\ManageLinkMail;
use App\Mail\RecipientOptedOutNoticeMail;
use App\Mail\VerifyLetterMail;
use App\Models\Letter;
use App\Services\AccessLinkService;
use App\Services\EmailPrivacyService;
use App\Services\LetterEncryptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicRoutesAndUiConsistencyTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_get_routes_render_successfully(): void
    {
        $links = $this->seedSampleDatabaseLinks();

        $routes = [
            '/',
            '/write',
            '/write?theme=midnight-ink',
            '/write/sent',
            "/verify/{$links['verify']}",
            "/manage/{$links['manage']}",
            '/open/sample-30th-birthday',
            '/open/sample-secret-phrase?theme=botanical-sage',
            '/open/sample-countdown',
            '/open/sample-surprise',
            "/preferences/{$links['opt_out']}",
            "/report/{$links['report']}",
            '/how-it-works',
            '/privacy',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200, "Failed asserting 200 OK for {$uri}");
            $response->assertSee('df-app-shell');
            $response->assertSee('df-archival-rail');
            $response->assertSee('DearFuture &middot; Private letters across time', false);
            $response->assertDontSee('df-home-desktop-shell');
            $response->assertDontSee('fonts.googleapis.com');
            $response->assertDontSee('fonts.gstatic.com');
        }
    }

    public function test_pre_delivery_open_pages_return_zero_letter_prose_in_html(): void
    {
        foreach (['/open/sample-countdown', '/open/sample-surprise'] as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertDontSee('Dear future me');
            $response->assertDontSee('To me on my 30th birthday');
            $response->assertDontSee('cedar and rain');
        }
    }

    public function test_public_pages_contain_zero_banned_technical_jargon_in_visible_copy(): void
    {
        $links = $this->seedSampleDatabaseLinks();

        $publicRoutes = [
            '/',
            '/write',
            '/write/sent',
            "/verify/{$links['verify']}",
            "/verify-email/{$links['confirm_email']}",
            "/manage/{$links['manage']}",
            '/manage/canceled',
            '/open/sample-30th-birthday',
            '/open/sample-secret-phrase',
            '/open/sample-countdown',
            '/open/sample-surprise',
            '/open/deleted',
            "/preferences/{$links['opt_out']}",
            "/report/{$links['report']}",
            '/how-it-works',
            '/privacy',
        ];

        $renderedHtmlSamples = [];

        foreach ($publicRoutes as $uri) {
            $renderedHtmlSamples[$uri] = $this->get($uri)->assertStatus(200)->getContent();
        }

        $renderedHtmlSamples['404'] = $this->get('/verify/nonexistent-code')->assertStatus(404)->getContent();

        $mailables = [
            VerifyLetterMail::class => new VerifyLetterMail('https://dearfuture.test/verify/abc', '2028-01-01 at 08:00 (UTC)'),
            ManageLinkMail::class => new ManageLinkMail('https://dearfuture.test/manage/abc', 'https://dearfuture.test/open/abc', '2028-01-01', '08:00', 'UTC', false, null),
            ConfirmSenderEmailMail::class => new ConfirmSenderEmailMail('https://dearfuture.test/verify-email/abc', true),
            LetterDeliveredSenderMail::class => new LetterDeliveredSenderMail('https://dearfuture.test/open/abc', false, 'alex@example.com'),
            LetterDeliveredRecipientMail::class => new LetterDeliveredRecipientMail('https://dearfuture.test/open/abc', 'https://dearfuture.test/preferences/abc', 'https://dearfuture.test/report/abc', 'Alex', 'alex@example.com', 'Maya'),
            RecipientOptedOutNoticeMail::class => new RecipientOptedOutNoticeMail('DF-TEST-0001'),
            DeliveryFailedNoticeMail::class => new DeliveryFailedNoticeMail('DF-TEST-0001'),
        ];

        foreach ($mailables as $label => $mailable) {
            $renderedHtmlSamples[$label] = $mailable->render();
        }

        $bannedPatterns = [
            '/\bencryption\b/i',
            '/\be2ee\b/i',
            '/\baes-gcm\b/i',
            '/\bciphertext\b/i',
            '/\btoken\b/i',
            '/\bhash\b/i',
            '/\buuid\b/i',
            '/\bpayload\b/i',
            '/\bqueue\b/i',
            '/\bcron\b/i',
            '/\bscheduler\b/i',
            '/\bworker\b/i',
            '/\bjob\b/i',
            '/\bdatabase\b/i',
            '/\brecord(?:ed|s)?\b/i',
            '/\bserver\b/i',
            '/\bapi\b/i',
            '/decryption failed/i',
            '/rate limit exceeded/i',
        ];

        foreach ($renderedHtmlSamples as $source => $html) {
            // Strip script/style blocks and HTML tags to inspect visible reader copy only
            $withoutScripts = (string) preg_replace('#<(script|style)\b[^>]*>.*?</\1>#is', ' ', $html);
            $visibleText = html_entity_decode(strip_tags($withoutScripts), ENT_QUOTES | ENT_HTML5, 'UTF-8');

            foreach ($bannedPatterns as $pattern) {
                $this->assertDoesNotMatchRegularExpression(
                    $pattern,
                    $visibleText,
                    "Banned technical term matched {$pattern} on {$source}"
                );
            }

            $this->assertDoesNotMatchRegularExpression(
                '/[—–“”‘’]/u',
                $visibleText,
                "Found em dash or curly quote in visible copy on {$source}"
            );
        }

        $validationMessages = (new StoreLetterRequest)->messages();
        foreach ($validationMessages as $key => $message) {
            foreach ($bannedPatterns as $pattern) {
                $this->assertDoesNotMatchRegularExpression(
                    $pattern,
                    $message,
                    "Banned technical term matched {$pattern} in validation message {$key}"
                );
            }
        }
    }

    public function test_write_verify_and_manage_flow(): void
    {
        Mail::fake();
        $deliverDate = now('UTC')->addMonths(6)->format('Y-m-d');

        $storeResponse = $this->post('/write', [
            'sender_email' => 'alex@example.com',
            'recipient_mode' => 'someone_else',
            'sender_name' => 'Alex',
            'recipient_email' => 'maya@example.com',
            'letter_body' => '<p>Hello future Maya</p>',
            'paper_theme' => 'midnight-ink',
            'schedule_mode' => 'exact',
            'deliver_date' => $deliverDate,
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
        ]);

        $storeResponse->assertRedirect(route('write.sent'));

        $letter = Letter::query()->firstOrFail();
        $verifyCode = app(AccessLinkService::class)->issueLink($letter, AccessLinkRole::Verify, now('UTC')->addHours(24));

        $this->get("/verify/{$verifyCode}")
            ->assertStatus(200)
            ->assertSee('Confirm and seal your letter');

        $this->post("/verify/{$verifyCode}/confirm")
            ->assertRedirect("/verify/{$verifyCode}");

        $this->get("/verify/{$verifyCode}")
            ->assertStatus(200)
            ->assertSee('Your letter is sealed and on its way.')
            ->assertSee('Midnight Ink');

        $manageCode = app(AccessLinkService::class)->issueLink($letter->fresh(), AccessLinkRole::Manage);

        $this->post("/manage/{$manageCode}/recipient", [
            'recipient_email' => 'updated@example.com',
        ])->assertRedirect();

        $this->get("/manage/{$manageCode}")
            ->assertStatus(200)
            ->assertSee('updated@example.com')
            ->assertSee('View sealed countdown')
            ->assertDontSee('Hello future Maya');

        $this->get("/manage/{$manageCode}/countdown")
            ->assertStatus(200)
            ->assertSee('This letter is still sealed')
            ->assertDontSee('Hello future Maya');

        $this->post("/manage/{$manageCode}/sender", [
            'new_sender_email' => 'new-alex@example.com',
        ])->assertRedirect();

        $this->post("/manage/{$manageCode}/cancel")
            ->assertRedirect(route('manage.canceled'));
    }

    public function test_write_rejects_anonymous_letter_to_someone_else_and_honeypot(): void
    {
        $this->post('/write', [
            'sender_email' => 'alex@example.com',
            'recipient_mode' => 'someone_else',
            'recipient_email' => 'maya@example.com',
            'letter_body' => 'Hello Maya',
            'paper_theme' => 'classic-ivory',
            'schedule_mode' => 'exact',
            'deliver_date' => now('UTC')->addDays(10)->format('Y-m-d'),
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
        ])->assertSessionHasErrors('sender_name');

        $this->post('/write', [
            'website_url' => 'https://spam.example',
            'sender_email' => 'alex@example.com',
            'recipient_mode' => 'myself',
            'letter_body' => 'Hello',
            'paper_theme' => 'classic-ivory',
            'schedule_mode' => 'exact',
            'deliver_date' => now('UTC')->addDays(10)->format('Y-m-d'),
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
        ])->assertSessionHasErrors('letter_body');
    }

    public function test_recipient_preferences_and_report_submissions(): void
    {
        $links = $this->seedSampleDatabaseLinks();

        $this->post("/preferences/{$links['opt_out']}")
            ->assertRedirect("/preferences/{$links['opt_out']}")
            ->assertSessionHas('opted_out', true);

        $this->post("/report/{$links['report']}", ['reason' => ''])
            ->assertSessionHasErrors('reason');

        $this->post("/report/{$links['report']}", [
            'reason' => 'unwanted_contact',
            'note' => 'Please block future emails.',
        ])
            ->assertRedirect("/report/{$links['report']}")
            ->assertSessionHas('reported', true);
    }

    /**
     * @return array{verify: string, manage: string, opt_out: string, report: string}
     */
    private function seedSampleDatabaseLinks(): array
    {
        $encryption = app(LetterEncryptionService::class);
        $privacy = app(EmailPrivacyService::class);
        $accessLinks = app(AccessLinkService::class);

        $pendingLetter = Letter::query()->create([
            'reference_code' => $encryption->generateReferenceCode(),
            'recipient_mode' => RecipientMode::Myself,
            'encryption_mode' => EncryptionMode::Standard,
            'encrypted_payload' => $encryption->encryptStandardBundle(['body' => '<p>Pending</p>']),
            'paper_theme' => PaperTheme::ClassicIvory,
            'is_surprise_date' => false,
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
            'deliver_at_utc' => now('UTC')->addDays(30),
            'sender_email_encrypted' => $encryption->encryptEmail('pending@example.com'),
            'sender_email_hash' => $privacy->hashEmailWithPepper('pending@example.com'),
            'recipient_email_encrypted' => $encryption->encryptEmail('pending@example.com'),
            'recipient_email_hash' => $privacy->hashEmailWithPepper('pending@example.com'),
            'status' => LetterStatus::PendingVerification,
            'sender_delivery_status' => DeliveryPartyStatus::Pending,
            'recipient_delivery_status' => DeliveryPartyStatus::NotApplicable,
        ]);

        $scheduledLetter = Letter::query()->create([
            'reference_code' => $encryption->generateReferenceCode(),
            'recipient_mode' => RecipientMode::SomeoneElse,
            'encryption_mode' => EncryptionMode::Standard,
            'encrypted_payload' => $encryption->encryptStandardBundle(['body' => '<p>Scheduled</p>']),
            'paper_theme' => PaperTheme::MidnightInk,
            'is_surprise_date' => false,
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
            'deliver_at_utc' => now('UTC')->addDays(30),
            'sender_name' => 'Alex',
            'sender_email_encrypted' => $encryption->encryptEmail('alex@example.com'),
            'sender_email_hash' => $privacy->hashEmailWithPepper('alex@example.com'),
            'recipient_email_encrypted' => $encryption->encryptEmail('maya@example.com'),
            'recipient_email_hash' => $privacy->hashEmailWithPepper('maya@example.com'),
            'status' => LetterStatus::Scheduled,
            'sender_delivery_status' => DeliveryPartyStatus::Pending,
            'recipient_delivery_status' => DeliveryPartyStatus::Pending,
            'verified_at' => now('UTC'),
        ]);

        return [
            'verify' => $accessLinks->issueLink($pendingLetter, AccessLinkRole::Verify, now('UTC')->addHours(24)),
            'manage' => $accessLinks->issueLink($scheduledLetter, AccessLinkRole::Manage),
            'opt_out' => $accessLinks->issueLink($scheduledLetter, AccessLinkRole::OptOut),
            'report' => $accessLinks->issueLink($scheduledLetter, AccessLinkRole::Report),
            'confirm_email' => $accessLinks->issueLink($scheduledLetter, AccessLinkRole::ConfirmSenderEmail),
        ];
    }
}
