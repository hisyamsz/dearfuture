<?php

namespace App\Services;

use App\Enums\LetterStatus;
use App\Enums\PaperTheme;
use App\Enums\RecipientMode;
use Illuminate\Support\Str;

class PreviewLetterStore
{
    public function __construct(
        private readonly HtmlSanitizerService $htmlSanitizer,
    ) {}

    /**
     * Stores non-content delivery metadata in session for the pre-database UI flow.
     * Letter contents are never returned on /manage or pre-delivery /open pages.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    public function createFromSubmission(array $validated): array
    {
        $code = 'letter-'.Str::lower(Str::random(10));
        $recipientMode = (string) $validated['recipient_mode'];
        $useSecretPhrase = (bool) ($validated['use_secret_phrase'] ?? false);

        if (! $useSecretPhrase && isset($validated['letter_body'])) {
            $this->htmlSanitizer->sanitizeLetterHtml((string) $validated['letter_body']);
        }

        $letter = [
            'code' => $code,
            'status' => LetterStatus::PendingVerification->value,
            'sender_email' => (string) $validated['sender_email'],
            'recipient_mode' => $recipientMode,
            'sender_name' => $validated['sender_name'] ?? null,
            'recipient_email' => $recipientMode === RecipientMode::SomeoneElse->value
                ? (string) $validated['recipient_email']
                : (string) $validated['sender_email'],
            'recipient_name' => $validated['recipient_name'] ?? null,
            'paper_theme' => (string) $validated['paper_theme'],
            'schedule_mode' => (string) $validated['schedule_mode'],
            'deliver_date' => $validated['deliver_date'] ?? null,
            'surprise_window' => (string) ($validated['surprise_window'] ?? 'Between 6 and 12 months from today'),
            'delivery_hour' => (string) $validated['delivery_hour'],
            'timezone' => (string) $validated['timezone'],
            'has_secret_phrase' => $useSecretPhrase,
            'created_at' => now()->format('M j, Y'),
        ];

        session()->put($this->sessionKey($code), $letter);

        return $letter;
    }

    /**
     * @return array<string, mixed>
     */
    public function findForVerify(string $code, ?string $stateOverride = null): array
    {
        $letter = session()->get($this->sessionKey($code), $this->defaultVerifyLetter($code, $stateOverride));

        if ($stateOverride === LetterStatus::Expired->value) {
            $letter['status'] = LetterStatus::Expired->value;
        }

        return $letter;
    }

    public function markAsScheduled(string $code): void
    {
        $letter = session()->get($this->sessionKey($code));

        if (! is_array($letter)) {
            return;
        }

        $letter['status'] = LetterStatus::Scheduled->value;
        session()->put($this->sessionKey($code), $letter);
    }

    /**
     * Returns strictly status and delivery metadata for /manage/{code} — never
     * letter title, body, mood, or reflection answer.
     *
     * @return array<string, mixed>
     */
    public function findForManage(string $code, ?string $modeOverride = null, bool $surpriseOverride = false): array
    {
        $isSomeoneElse = $modeOverride === RecipientMode::SomeoneElse->value;

        return session()->get($this->sessionKey($code), [
            'code' => $code,
            'status' => LetterStatus::Scheduled->value,
            'sender_email' => 'alex@example.com',
            'recipient_mode' => $isSomeoneElse ? RecipientMode::SomeoneElse->value : RecipientMode::Myself->value,
            'recipient_email' => $isSomeoneElse ? 'maya@example.com' : 'alex@example.com',
            'recipient_name' => $isSomeoneElse ? 'Maya' : null,
            'paper_theme' => PaperTheme::ClassicIvory->value,
            'schedule_mode' => $surpriseOverride ? 'surprise' : 'exact',
            'deliver_date' => '2029-10-14',
            'surprise_window' => 'Between 6 and 12 months from today',
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
            'has_secret_phrase' => false,
        ]);
    }

    public function updateRecipientEmail(string $code, string $recipientEmail): void
    {
        $letter = session()->get($this->sessionKey($code));

        if (! is_array($letter)) {
            return;
        }

        $letter['recipient_email'] = $recipientEmail;
        session()->put($this->sessionKey($code), $letter);
    }

    public function delete(string $code): void
    {
        session()->forget($this->sessionKey($code));
    }

    /**
     * Resolves opening page view state. Pre-delivery states ('countdown', 'surprise')
     * return null for letter content so zero letter prose or ciphertext reaches the browser.
     *
     * @return array<string, mixed>
     */
    public function resolveOpenViewData(string $code, ?string $themeQuery, string $roleQuery): array
    {
        $theme = PaperTheme::fromQuery($themeQuery);
        $state = match ($code) {
            'sample-countdown' => 'countdown',
            'sample-surprise' => 'surprise',
            'sample-secret-phrase' => 'secret_phrase',
            default => 'ready',
        };

        $greeting = match ($roleQuery) {
            'recipient' => 'A letter for you from Alex',
            'sender' => 'Your letter to Maya has arrived',
            default => 'A letter from your past self',
        };

        $isEligibleForUnlock = in_array($state, ['ready', 'secret_phrase'], true);

        return [
            'code' => $code,
            'state' => $state,
            'theme' => $theme,
            'role' => $roleQuery,
            'greeting' => $greeting,
            'deliverAtIso' => $state === 'countdown'
                ? now()->addYears(2)->addMonths(4)->addDays(11)->toIso8601String()
                : null,
            'isEligibleForUnlock' => $isEligibleForUnlock,
            'sampleLetter' => $isEligibleForUnlock ? $this->sampleOpenedLetter() : null,
            'phraseHint' => $state === 'secret_phrase'
                ? 'What the balcony smelled like right before dusk'
                : null,
        ];
    }

    /**
     * Clearly labeled synthetic sample letter matching the Home showcase.
     *
     * @return array{title: string, meta: string, arrivedMeta: string, paragraphs: list<string>, quote: string, closing: string, signoff: string, mood: string, prompt: string, answer: string}
     */
    public function sampleOpenedLetter(): array
    {
        return [
            'title' => 'To me on my 30th birthday',
            'meta' => 'Sample letter · Written Oct 14, 2026 · Opened Oct 14, 2029',
            'arrivedMeta' => 'Sample letter · Arrived Oct 14, 2029',
            'paragraphs' => [
                'Dear future me,',
                'I am writing this on a rainy Sunday evening and wondering which rooms feel like home to you now. Half my bookshelves are still unpacked in this new city, and a few big decisions still wait for an answer.',
            ],
            'quote' => 'Remember how small the worries from three years ago look today. Be just as gentle with yourself tonight.',
            'afterQuote' => 'I hope you kept the Sunday walks by the water and still call the people who matter without waiting for a holiday. Whatever happened between then and now, you did the best you could with what you knew.',
            'closing' => 'With warmth,',
            'signoff' => 'Your younger self',
            'mood' => 'Reflective',
            'prompt' => 'What is one thing you hope you never forget about today?',
            'answer' => 'The smell of cedar and rain on the balcony right before dusk.',
        ];
    }

    private function sessionKey(string $code): string
    {
        return "dearfuture.preview.{$code}";
    }

    /**
     * @return array<string, mixed>
     */
    private function defaultVerifyLetter(string $code, ?string $stateOverride): array
    {
        return [
            'code' => $code,
            'status' => $stateOverride === 'sealed'
                ? LetterStatus::Scheduled->value
                : LetterStatus::PendingVerification->value,
            'sender_email' => 'alex@example.com',
            'recipient_mode' => RecipientMode::Myself->value,
            'paper_theme' => PaperTheme::ClassicIvory->value,
            'schedule_mode' => 'exact',
            'deliver_date' => now()->addYears(3)->format('Y-m-d'),
            'surprise_window' => 'Between 6 and 12 months from today',
            'delivery_hour' => '08:00',
            'timezone' => 'America/New_York',
            'has_secret_phrase' => false,
            'created_at' => now()->format('M j, Y'),
        ];
    }
}
