<?php

namespace App\Services;

use App\Enums\PaperTheme;

class PreviewLetterStore
{
    public static function isSampleSlug(string $code): bool
    {
        return in_array($code, [
            'sample-30th-birthday',
            'sample-secret-phrase',
            'sample-countdown',
            'sample-surprise',
        ], true);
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
        $sampleLetter = $isEligibleForUnlock ? $this->sampleOpenedLetter() : null;

        return [
            'isSample' => true,
            'code' => $code,
            'state' => $state,
            'theme' => $theme,
            'role' => $roleQuery,
            'greeting' => $greeting,
            'deliverAtIso' => $state === 'countdown'
                ? now()->addYears(2)->addMonths(4)->addDays(11)->toIso8601String()
                : null,
            'isEligibleForUnlock' => $isEligibleForUnlock,
            'sampleLetter' => $sampleLetter,
            'exportSource' => $sampleLetter !== null ? $this->buildSampleExportSource($sampleLetter) : null,
            'phraseHint' => $state === 'secret_phrase'
                ? 'What the balcony smelled like right before dusk'
                : null,
        ];
    }

    /**
     * @param  array<string, mixed>  $sampleLetter
     * @return array<string, string>
     */
    private function buildSampleExportSource(array $sampleLetter): array
    {
        $bodyHtml = collect($sampleLetter['paragraphs'])
            ->map(static fn (string $paragraph): string => '<p>'.e($paragraph).'</p>')
            ->implode('')
            .'<blockquote>"'.e($sampleLetter['quote']).'"</blockquote>'
            .'<p>'.e($sampleLetter['afterQuote']).'</p>'
            .'<p>'.e($sampleLetter['closing']).'<br>'.e($sampleLetter['signoff']).'</p>';

        return [
            'title' => $sampleLetter['title'],
            'meta' => $sampleLetter['meta'],
            'bodyHtml' => $bodyHtml,
            'mood' => $sampleLetter['mood'],
            'prompt' => $sampleLetter['prompt'],
            'answer' => $sampleLetter['answer'],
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
}
