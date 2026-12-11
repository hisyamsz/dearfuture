<?php

namespace App\Http\Requests;

use App\Enums\LetterMood;
use App\Enums\PaperTheme;
use App\Enums\RecipientMode;
use App\Services\AbuseGuardService;
use App\Services\HtmlSanitizerService;
use App\Services\LetterEncryptionService;
use App\Services\LetterSchedulingService;
use App\Services\SystemSettingsService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use InvalidArgumentException;

class StoreLetterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(LetterSchedulingService $scheduling): array
    {
        $isSomeoneElse = $this->input('recipient_mode') === RecipientMode::SomeoneElse->value;
        $isExactDate = $this->input('schedule_mode') === 'exact';
        $usesSecretPhrase = $this->boolean('use_secret_phrase');

        return [
            'sender_email' => ['required', 'email:rfc'],
            'recipient_mode' => ['required', Rule::enum(RecipientMode::class)],
            'sender_name' => [$isSomeoneElse ? 'required' : 'nullable', 'string', 'max:120'],
            'recipient_email' => [$isSomeoneElse ? 'required' : 'nullable', 'email:rfc'],
            'recipient_name' => ['nullable', 'string', 'max:120'],
            'letter_title' => ['nullable', 'string', 'max:160'],
            'letter_body' => [$usesSecretPhrase ? 'nullable' : 'required', 'string', 'max:20000'],
            'locked_body' => [$usesSecretPhrase ? 'required' : 'nullable', 'string', 'max:60000'],
            'locked_salt' => [$usesSecretPhrase ? 'required' : 'nullable', 'string', 'max:64'],
            'locked_iv' => [$usesSecretPhrase ? 'required' : 'nullable', 'string', 'max:64'],
            'paper_theme' => ['required', Rule::enum(PaperTheme::class)],
            'schedule_mode' => ['required', 'in:exact,surprise'],
            'deliver_date' => [$isExactDate ? 'required' : 'nullable', 'date_format:Y-m-d'],
            'surprise_window' => [$isExactDate ? 'nullable' : 'required', Rule::in($scheduling->surpriseWindowOptions())],
            'delivery_hour' => ['required', 'regex:/^([01]\d|2[0-3]):00$/'],
            'timezone' => ['required', 'string', 'timezone:all'],
            'mood' => ['nullable', Rule::enum(LetterMood::class)],
            'reflection_prompt' => ['nullable', 'string', 'max:240'],
            'reflection_answer' => ['nullable', 'string', 'max:1000'],
            'use_secret_phrase' => ['nullable', 'boolean'],
            'secret_phrase_hint' => ['nullable', 'string', 'max:160'],
        ];
    }

    /**
     * Plain everyday English validation messages free of technical jargon.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'sender_email.required' => 'Please enter your email address so we can send your confirmation link.',
            'sender_email.email' => 'That does not look like a valid email address.',
            'sender_name.required' => 'Please include your name when writing to someone else.',
            'recipient_email.required' => 'Please enter the recipient email address.',
            'recipient_email.email' => 'Please enter a valid recipient email address.',
            'letter_body.required' => 'Write a few words before sealing your letter.',
            'locked_body.required' => 'Please lock your letter with your secret phrase before sending.',
            'deliver_date.required' => 'Choose a delivery date starting tomorrow or later.',
            'deliver_date.date_format' => 'Choose a valid delivery date.',
            'surprise_window.required' => 'Please choose a surprise delivery window.',
            'surprise_window.in' => 'Please choose a valid surprise delivery window.',
            'delivery_hour.regex' => 'Please pick a valid arrival hour.',
            'timezone.timezone' => 'Please choose a valid timezone.',
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(
        SystemSettingsService $settings,
        AbuseGuardService $abuseGuard,
        LetterEncryptionService $encryption,
        LetterSchedulingService $scheduling,
        HtmlSanitizerService $sanitizer,
    ): array {
        return [
            function (Validator $validator) use ($settings, $abuseGuard, $encryption, $scheduling, $sanitizer): void {
                if ($settings->isMaintenanceMode()) {
                    $validator->errors()->add(
                        'letter_body',
                        'DearFuture is taking a short pause for upkeep. Please try again soon.'
                    );

                    return;
                }

                $challengeError = $abuseGuard->verifySubmissionChallenge($this);
                if ($challengeError !== null) {
                    $validator->errors()->add('letter_body', $challengeError);

                    return;
                }

                $this->validateZeroKnowledgeOrPlainBody($validator, $encryption, $sanitizer);
                $this->validateEmailEligibility($validator, $abuseGuard);
                $this->validateScheduleBounds($validator, $scheduling);
            },
        ];
    }

    private function validateZeroKnowledgeOrPlainBody(
        Validator $validator,
        LetterEncryptionService $encryption,
        HtmlSanitizerService $sanitizer,
    ): void {
        if ($this->boolean('use_secret_phrase')) {
            $this->validateLockedClientBundle($validator, $encryption);

            return;
        }

        $this->validatePlainLetterBody($validator, $sanitizer);
    }

    private function validateLockedClientBundle(
        Validator $validator,
        LetterEncryptionService $encryption,
    ): void {
        $plaintextFields = ['letter_title', 'letter_body', 'mood', 'reflection_prompt', 'reflection_answer'];

        foreach ($plaintextFields as $field) {
            if (trim((string) $this->input($field, '')) !== '') {
                $validator->errors()->add(
                    'locked_body',
                    'When a secret phrase is enabled, your letter must be locked in your browser before sending.'
                );

                return;
            }
        }

        if (
            ! $encryption->isValidBase64NonEmpty((string) $this->input('locked_body', ''))
            || ! $encryption->isValidBase64Bytes((string) $this->input('locked_salt', ''), 16)
            || ! $encryption->isValidBase64Bytes((string) $this->input('locked_iv', ''), 12)
        ) {
            $validator->errors()->add(
                'locked_body',
                'Please lock your letter with your secret phrase again before sending.'
            );
        }
    }

    private function validatePlainLetterBody(
        Validator $validator,
        HtmlSanitizerService $sanitizer,
    ): void {
        $sanitized = $sanitizer->sanitizeLetterHtml((string) $this->input('letter_body', ''));

        if (trim(strip_tags($sanitized)) === '') {
            $validator->errors()->add('letter_body', 'Write a few words before sealing your letter.');
        }
    }

    private function validateEmailEligibility(Validator $validator, AbuseGuardService $abuseGuard): void
    {
        $senderEmail = trim((string) $this->input('sender_email', ''));
        if ($senderEmail === '' || $validator->errors()->has('sender_email')) {
            return;
        }

        if ($abuseGuard->isEmailBlocked($senderEmail)) {
            $validator->errors()->add('sender_email', 'We cannot send letters from that email address right now.');

            return;
        }

        if ($abuseGuard->hasExceededDailyQuota($senderEmail)) {
            $validator->errors()->add(
                'sender_email',
                'You have reached the daily limit for letters from this email address. Please try again tomorrow.'
            );

            return;
        }

        $isSomeoneElse = $this->input('recipient_mode') === RecipientMode::SomeoneElse->value;
        $targetEmail = $isSomeoneElse
            ? trim((string) $this->input('recipient_email', ''))
            : $senderEmail;

        if ($targetEmail !== '' && ($abuseGuard->isEmailOptedOut($targetEmail) || $abuseGuard->isEmailBlocked($targetEmail))) {
            $field = $isSomeoneElse ? 'recipient_email' : 'sender_email';
            $validator->errors()->add($field, 'We cannot send letters to that email address.');
        }
    }

    private function validateScheduleBounds(Validator $validator, LetterSchedulingService $scheduling): void
    {
        if ($this->input('schedule_mode') !== 'exact') {
            return;
        }

        $deliverDate = (string) $this->input('deliver_date', '');
        $deliveryHour = (string) $this->input('delivery_hour', '');
        $timezone = (string) $this->input('timezone', '');

        if (
            $deliverDate === ''
            || $deliveryHour === ''
            || $timezone === ''
            || $validator->errors()->has('deliver_date')
            || $validator->errors()->has('delivery_hour')
            || $validator->errors()->has('timezone')
        ) {
            return;
        }

        try {
            $scheduling->calculateDeliverAtUtc($deliverDate, $deliveryHour, $timezone);
        } catch (InvalidArgumentException $exception) {
            $validator->errors()->add('deliver_date', $exception->getMessage());
        }
    }
}
