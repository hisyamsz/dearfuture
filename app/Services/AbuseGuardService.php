<?php

namespace App\Services;

use App\Enums\BlocklistType;
use App\Models\BlockedEmail;
use App\Models\Letter;
use App\Models\OptOutEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Throwable;

class AbuseGuardService
{
    public function __construct(
        private readonly EmailPrivacyService $emailPrivacy,
        private readonly SystemSettingsService $settings,
    ) {}

    public function isTurnstileConfigured(): bool
    {
        $siteKey = (string) config('dearfuture.turnstile.site_key', '');
        $secretKey = (string) config('dearfuture.turnstile.secret_key', '');

        return $siteKey !== '' && $secretKey !== '';
    }

    public function createFormStartedToken(): string
    {
        return Crypt::encryptString((string) now('UTC')->getTimestamp());
    }

    /**
     * Returns null when the submission passes anti-bot checks, or a plain-English error message.
     */
    public function verifySubmissionChallenge(Request $request): ?string
    {
        if ($this->isTurnstileConfigured()) {
            return $this->verifyTurnstile($request);
        }

        if ($request->filled('website_url')) {
            return 'We could not accept this submission. Please try again.';
        }

        $minSeconds = max(0, (int) config('dearfuture.min_form_fill_seconds', 3));

        if ($minSeconds === 0) {
            return null;
        }

        $rawStarted = (string) $request->input('form_started_at', '');

        if ($rawStarted === '') {
            return 'Please take a moment to review your letter and try sending again.';
        }

        try {
            $startedAt = (int) Crypt::decryptString($rawStarted);
        } catch (Throwable) {
            return 'Please refresh the page and try sending your letter again.';
        }

        $elapsed = now('UTC')->getTimestamp() - $startedAt;

        if ($elapsed < $minSeconds) {
            return 'Please take a moment before sending your letter.';
        }

        return null;
    }

    public function isEmailBlocked(string $email): bool
    {
        $emailHash = $this->emailPrivacy->hashEmailWithPepper($email);
        $domain = $this->emailPrivacy->extractDomain($email);

        return BlockedEmail::query()
            ->where(function (Builder $query) use ($emailHash, $domain): void {
                $query->where(function (Builder $subQuery) use ($emailHash): void {
                    $subQuery->where('type', BlocklistType::EmailHash->value)
                        ->where('value', $emailHash);
                });

                if ($domain !== null) {
                    $query->orWhere(function (Builder $subQuery) use ($domain): void {
                        $subQuery->where('type', BlocklistType::Domain->value)
                            ->where('value', $domain);
                    });
                }
            })
            ->exists();
    }

    public function isEmailOptedOut(string $email): bool
    {
        $emailHash = $this->emailPrivacy->hashEmailWithPepper($email);

        return OptOutEmail::query()
            ->where('email_hash', $emailHash)
            ->exists();
    }

    public function hasExceededDailyQuota(string $senderEmail): bool
    {
        $senderHash = $this->emailPrivacy->hashEmailWithPepper($senderEmail);
        $recentCount = Letter::query()
            ->where('sender_email_hash', $senderHash)
            ->where('created_at', '>=', now('UTC')->subHours(24))
            ->count();

        return $recentCount >= $this->settings->dailyLetterQuota();
    }

    private function verifyTurnstile(Request $request): ?string
    {
        $responseToken = (string) $request->input('cf-turnstile-response', '');

        if ($responseToken === '') {
            return 'Please complete the quick check below before sending your letter.';
        }

        try {
            $response = Http::asForm()
                ->timeout(5)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => (string) config('dearfuture.turnstile.secret_key'),
                    'response' => $responseToken,
                    'remoteip' => (string) $request->ip(),
                ]);

            if ($response->successful() && $response->json('success') === true) {
                return null;
            }
        } catch (Throwable) {
            return 'We could not complete the quick check right now. Please try again.';
        }

        return 'We could not verify the quick check. Please try again.';
    }
}
