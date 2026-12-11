<?php

namespace App\Http\Requests;

use App\Enums\LetterMood;
use App\Enums\PaperTheme;
use App\Enums\RecipientMode;
use App\Services\AbuseGuardService;
use App\Services\CloudinaryPhotoStorageService;
use App\Services\HtmlSanitizerService;
use App\Services\LetterEncryptionService;
use App\Services\LetterSchedulingService;
use App\Services\SystemSettingsService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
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
        $maxPhotos = (int) config('dearfuture.photos.max_count', 3);
        $maxTotalKb = (int) ceil(((int) config('dearfuture.photos.max_total_bytes', 10 * 1024 * 1024)) / 1024);
        $maxCaption = (int) config('dearfuture.photos.max_caption_length', 160);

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
            'photos' => ['nullable', 'array', "max:{$maxPhotos}"],
            'photos.*' => ['file', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', "max:{$maxTotalKb}"],
            'photo_captions' => ['nullable', 'array', "max:{$maxPhotos}"],
            'photo_captions.*' => ['nullable', 'string', "max:{$maxCaption}"],
            'locked_photos' => ['nullable', 'array', "max:{$maxPhotos}"],
            'locked_photos.*' => ['file', 'max:'.($maxTotalKb + 16)],
            'locked_photo_ivs' => ['nullable', 'array', "max:{$maxPhotos}"],
            'locked_photo_ivs.*' => ['nullable', 'string', 'max:64'],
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
        $maxCount = (int) config('dearfuture.photos.max_count', 3);
        $maxMb = rtrim(rtrim(number_format(((int) config('dearfuture.photos.max_total_bytes', 10 * 1024 * 1024)) / (1024 * 1024), 2), '0'), '.');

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
            'photos.max' => "You can add up to {$maxCount} photos per letter.",
            'photos.*.file' => 'Please choose valid photo files to add to your letter.',
            'photos.*.mimes' => 'Please choose JPG, PNG, or WebP photos only.',
            'photos.*.mimetypes' => 'Please choose JPG, PNG, or WebP photos only.',
            'photos.*.max' => "Your photos together must be {$maxMb} MB or smaller.",
            'photo_captions.max' => "You can add up to {$maxCount} photo captions per letter.",
            'photo_captions.*.max' => 'Each photo caption must be 160 characters or fewer.',
            'locked_photos.max' => "You can add up to {$maxCount} photos per letter.",
            'locked_photos.*.file' => 'Please lock your photos again before sending.',
            'locked_photos.*.max' => "Your photos together must be {$maxMb} MB or smaller.",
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
                $this->validateLetterPhotos($validator, $encryption);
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

    private function validateLetterPhotos(
        Validator $validator,
        LetterEncryptionService $encryption,
    ): void {
        if ($this->boolean('use_secret_phrase')) {
            $this->validateLockedLetterPhotos($validator, $encryption);

            return;
        }

        $this->validateStandardLetterPhotos($validator);
    }

    private function validateStandardLetterPhotos(Validator $validator): void
    {
        $photos = CloudinaryPhotoStorageService::normalizeUploadedFiles($this->file('photos'));
        if ($photos === []) {
            return;
        }

        $maxTotalBytes = (int) config('dearfuture.photos.max_total_bytes', 10 * 1024 * 1024);
        $totalBytes = 0;

        foreach ($photos as $photo) {
            if (! $photo->isValid()) {
                $validator->errors()->add('photos', 'One of your photos could not be uploaded. Please choose it again.');

                return;
            }

            if (@getimagesize((string) $photo->getRealPath()) === false) {
                $validator->errors()->add('photos', 'Please choose valid JPG, PNG, or WebP photos only.');

                return;
            }

            $totalBytes += (int) $photo->getSize();
        }

        if ($totalBytes > $maxTotalBytes) {
            $validator->errors()->add('photos', $this->photoTotalLimitMessage());
        }
    }

    private function validateLockedLetterPhotos(
        Validator $validator,
        LetterEncryptionService $encryption,
    ): void {
        if ($this->hasPlaintextPhotosOrCaptions()) {
            $validator->errors()->add(
                'photos',
                'When a secret phrase is enabled, your photos must be locked in your browser before sending.'
            );

            return;
        }

        $lockedPhotos = CloudinaryPhotoStorageService::normalizeUploadedFiles($this->file('locked_photos'));
        $ivs = array_values((array) $this->input('locked_photo_ivs', []));
        if ($lockedPhotos === [] && $ivs === []) {
            return;
        }

        if (count($lockedPhotos) !== count($ivs)) {
            $validator->errors()->add('photos', 'Please lock your photos with your secret phrase again before sending.');

            return;
        }

        $this->validateLockedPhotoBlobs($validator, $encryption, $lockedPhotos, $ivs);
    }

    private function hasPlaintextPhotosOrCaptions(): bool
    {
        if (CloudinaryPhotoStorageService::normalizeUploadedFiles($this->file('photos')) !== []) {
            return true;
        }

        return array_filter(
            (array) $this->input('photo_captions', []),
            static fn (mixed $value): bool => trim((string) $value) !== ''
        ) !== [];
    }

    /**
     * @param  list<UploadedFile>  $lockedPhotos
     * @param  list<mixed>  $ivs
     */
    private function validateLockedPhotoBlobs(
        Validator $validator,
        LetterEncryptionService $encryption,
        array $lockedPhotos,
        array $ivs,
    ): void {
        // Allow small AES-GCM auth tag headroom per photo while capping plaintext photos at the configured limit.
        $maxEncryptedTotal = (int) config('dearfuture.photos.max_total_bytes', 10 * 1024 * 1024) + (count($lockedPhotos) * 512);
        $totalBytes = 0;

        foreach ($lockedPhotos as $index => $blob) {
            if (! $blob->isValid() || (int) $blob->getSize() <= 16 || ! $encryption->isValidBase64Bytes((string) ($ivs[$index] ?? ''), 12)) {
                $validator->errors()->add('photos', 'Please lock your photos with your secret phrase again before sending.');

                return;
            }

            $totalBytes += (int) $blob->getSize();
        }

        if ($totalBytes > $maxEncryptedTotal) {
            $validator->errors()->add('photos', $this->photoTotalLimitMessage());
        }
    }

    private function photoTotalLimitMessage(): string
    {
        $maxMb = rtrim(rtrim(number_format(((int) config('dearfuture.photos.max_total_bytes', 10 * 1024 * 1024)) / (1024 * 1024), 2), '0'), '.');

        return "Your photos together must be {$maxMb} MB or smaller.";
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
