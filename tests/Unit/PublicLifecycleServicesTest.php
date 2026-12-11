<?php

namespace Tests\Unit;

use App\Enums\AccessLinkRole;
use App\Enums\BlocklistType;
use App\Enums\DeliveryPartyStatus;
use App\Enums\EncryptionMode;
use App\Enums\LetterStatus;
use App\Enums\PaperTheme;
use App\Enums\RecipientMode;
use App\Models\BlockedEmail;
use App\Models\Letter;
use App\Models\OptOutEmail;
use App\Models\SystemSetting;
use App\Services\AbuseGuardService;
use App\Services\AccessLinkService;
use App\Services\EmailPrivacyService;
use App\Services\LetterEncryptionService;
use App\Services\LetterSchedulingService;
use App\Services\SystemSettingsService;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Tests\TestCase;

class PublicLifecycleServicesTest extends TestCase
{
    use RefreshDatabase;

    public function test_letter_encryption_service_round_trip_and_base64_validation(): void
    {
        $service = app(LetterEncryptionService::class);

        $encrypted = $service->encryptStandardBundle([
            'title' => 'My 30th',
            'body' => '<p>Hello</p><script>alert(1)</script>',
            'mood' => 'Hopeful',
            'reflectionPrompt' => 'Prompt?',
            'reflectionAnswer' => 'Answer.',
        ]);

        $decrypted = $service->decryptStandardBundle($encrypted);

        $this->assertSame('My 30th', $decrypted['title']);
        $this->assertSame('<p>Hello</p>', $decrypted['body']);
        $this->assertSame('Hopeful', $decrypted['mood']);
        $this->assertSame('Prompt?', $decrypted['reflectionPrompt']);
        $this->assertSame('Answer.', $decrypted['reflectionAnswer']);

        $this->assertTrue($service->isValidBase64Bytes(base64_encode(random_bytes(16)), 16));
        $this->assertFalse($service->isValidBase64Bytes(base64_encode(random_bytes(15)), 16));
        $this->assertTrue($service->isValidBase64Bytes(base64_encode(random_bytes(12)), 12));
        $this->assertFalse($service->isValidBase64NonEmpty('not-valid-base64!!!'));

        $this->expectException(DecryptException::class);
        $service->decryptStandardBundle($encrypted.'tampered');
    }

    public function test_letter_scheduling_service_enforces_bounds_and_samples_surprise_dates(): void
    {
        $scheduling = app(LetterSchedulingService::class);

        $tomorrow = CarbonImmutable::now('America/New_York')->addDay()->format('Y-m-d');
        $utc = $scheduling->calculateDeliverAtUtc($tomorrow, '12:00', 'America/New_York');
        $this->assertSame('UTC', $utc->timezoneName);

        $surprise = $scheduling->sampleSurpriseDeliverAtUtc(
            'Between 3 and 6 months from today',
            '08:00',
            'UTC'
        );
        $this->assertTrue($surprise->greaterThanOrEqualTo(CarbonImmutable::now('UTC')->addHour()));

        $today = CarbonImmutable::now('UTC')->format('Y-m-d');
        $this->expectException(InvalidArgumentException::class);
        $scheduling->calculateDeliverAtUtc($today, '23:00', 'UTC');
    }

    public function test_access_link_service_hashes_codes_and_enforces_expiry_and_roles(): void
    {
        $encryption = app(LetterEncryptionService::class);
        $privacy = app(EmailPrivacyService::class);
        $accessLinks = app(AccessLinkService::class);

        $letter = Letter::query()->create([
            'reference_code' => $encryption->generateReferenceCode(),
            'recipient_mode' => RecipientMode::Myself,
            'encryption_mode' => EncryptionMode::Standard,
            'encrypted_payload' => $encryption->encryptStandardBundle(['body' => '<p>Hi</p>']),
            'paper_theme' => PaperTheme::ClassicIvory,
            'is_surprise_date' => false,
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
            'deliver_at_utc' => now('UTC')->addDays(5),
            'sender_email_encrypted' => $encryption->encryptEmail('alex@example.com'),
            'sender_email_hash' => $privacy->hashEmailWithPepper('alex@example.com'),
            'recipient_email_encrypted' => $encryption->encryptEmail('alex@example.com'),
            'recipient_email_hash' => $privacy->hashEmailWithPepper('alex@example.com'),
            'status' => LetterStatus::PendingVerification,
            'sender_delivery_status' => DeliveryPartyStatus::Pending,
            'recipient_delivery_status' => DeliveryPartyStatus::NotApplicable,
        ]);

        $plainCode = $accessLinks->issueLink($letter, AccessLinkRole::Verify, now('UTC')->addHours(24));
        $this->assertSame(64, strlen($plainCode));

        $this->assertDatabaseMissing('letter_access_links', ['code_hash' => $plainCode]);
        $this->assertNotNull($accessLinks->resolveValidLink($plainCode, [AccessLinkRole::Verify]));
        $this->assertNull($accessLinks->resolveValidLink($plainCode, [AccessLinkRole::Manage]));

        $link = $accessLinks->resolveValidLink($plainCode, [AccessLinkRole::Verify]);
        $accessLinks->markUsedAndRevoked($link);
        $this->assertNull($accessLinks->resolveValidLink($plainCode, [AccessLinkRole::Verify]));
    }

    public function test_abuse_guard_service_checks_blocklist_opt_out_timing_and_quota(): void
    {
        $abuseGuard = app(AbuseGuardService::class);
        $privacy = app(EmailPrivacyService::class);
        $encryption = app(LetterEncryptionService::class);

        BlockedEmail::query()->create([
            'type' => BlocklistType::Domain,
            'value' => 'blocked.example',
            'masked_label' => 'blocked.example',
        ]);

        OptOutEmail::query()->create([
            'email_hash' => $privacy->hashEmailWithPepper('optedout@example.com'),
            'masked_email' => 'o***@example.com',
            'opted_out_at' => now('UTC'),
        ]);

        $this->assertTrue($abuseGuard->isEmailBlocked('user@blocked.example'));
        $this->assertFalse($abuseGuard->isEmailBlocked('user@safe.example'));
        $this->assertTrue($abuseGuard->isEmailOptedOut('optedout@example.com'));

        config()->set('dearfuture.min_form_fill_seconds', 3);
        $freshToken = $abuseGuard->createFormStartedToken();
        $fastRequest = Request::create('/write', 'POST', ['form_started_at' => $freshToken]);
        $this->assertNotNull($abuseGuard->verifySubmissionChallenge($fastRequest));

        SystemSetting::query()->updateOrCreate(['key' => 'daily_letter_quota'], ['value' => '1']);
        app(SystemSettingsService::class)->clearCache();

        Letter::query()->create([
            'reference_code' => $encryption->generateReferenceCode(),
            'recipient_mode' => RecipientMode::Myself,
            'encryption_mode' => EncryptionMode::Standard,
            'encrypted_payload' => $encryption->encryptStandardBundle(['body' => '<p>One</p>']),
            'paper_theme' => PaperTheme::ClassicIvory,
            'is_surprise_date' => false,
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
            'deliver_at_utc' => now('UTC')->addDays(5),
            'sender_email_encrypted' => $encryption->encryptEmail('quota@example.com'),
            'sender_email_hash' => $privacy->hashEmailWithPepper('quota@example.com'),
            'recipient_email_encrypted' => $encryption->encryptEmail('quota@example.com'),
            'recipient_email_hash' => $privacy->hashEmailWithPepper('quota@example.com'),
            'status' => LetterStatus::Scheduled,
            'sender_delivery_status' => DeliveryPartyStatus::Pending,
            'recipient_delivery_status' => DeliveryPartyStatus::NotApplicable,
        ]);

        $this->assertTrue($abuseGuard->hasExceededDailyQuota('quota@example.com'));
    }

    public function test_letter_admin_metadata_scope_excludes_content_and_hint(): void
    {
        $encryption = app(LetterEncryptionService::class);
        $privacy = app(EmailPrivacyService::class);

        Letter::query()->create([
            'reference_code' => $encryption->generateReferenceCode(),
            'recipient_mode' => RecipientMode::Myself,
            'encryption_mode' => EncryptionMode::SecretPhrase,
            'encrypted_payload' => 'ciphertext',
            'crypto_salt' => base64_encode(random_bytes(16)),
            'crypto_iv' => base64_encode(random_bytes(12)),
            'secret_phrase_hint' => 'balcony',
            'paper_theme' => PaperTheme::ClassicIvory,
            'is_surprise_date' => false,
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
            'deliver_at_utc' => now('UTC')->addDays(5),
            'sender_email_encrypted' => $encryption->encryptEmail('alex@example.com'),
            'sender_email_hash' => $privacy->hashEmailWithPepper('alex@example.com'),
            'recipient_email_encrypted' => $encryption->encryptEmail('alex@example.com'),
            'recipient_email_hash' => $privacy->hashEmailWithPepper('alex@example.com'),
            'status' => LetterStatus::Scheduled,
            'sender_delivery_status' => DeliveryPartyStatus::Pending,
            'recipient_delivery_status' => DeliveryPartyStatus::NotApplicable,
        ]);

        $metadata = Letter::query()->adminMetadata()->firstOrFail()->getAttributes();

        $this->assertArrayNotHasKey('encrypted_payload', $metadata);
        $this->assertArrayNotHasKey('crypto_salt', $metadata);
        $this->assertArrayNotHasKey('crypto_iv', $metadata);
        $this->assertArrayNotHasKey('secret_phrase_hint', $metadata);
        $this->assertArrayHasKey('reference_code', $metadata);
    }
}
