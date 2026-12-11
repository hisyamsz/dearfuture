<?php

namespace App\Services;

use App\Enums\AccessLinkRole;
use App\Enums\DeliveryPartyStatus;
use App\Enums\EncryptionMode;
use App\Enums\LetterStatus;
use App\Enums\PaperTheme;
use App\Enums\PhotoResourceType;
use App\Enums\PhotoStorageDriver;
use App\Enums\RecipientMode;
use App\Jobs\DeleteLetterPhotosJob;
use App\Jobs\SendManageLinkEmailJob;
use App\Jobs\SendSenderEmailChangeJob;
use App\Jobs\SendVerificationEmailJob;
use App\Models\Letter;
use App\Models\LetterAccessLink;
use App\Models\LetterPhoto;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Throwable;

class LetterLifecycleService
{
    public function __construct(
        private readonly AccessLinkService $accessLinks,
        private readonly LetterEncryptionService $encryption,
        private readonly EmailPrivacyService $emailPrivacy,
        private readonly LetterSchedulingService $scheduling,
        private readonly AbuseGuardService $abuseGuard,
        private readonly CloudinaryPhotoStorageService $photoStorage,
    ) {}

    /**
     * @param  array<string, mixed>  $validated
     * @param  list<UploadedFile>  $standardPhotos
     * @param  list<UploadedFile>  $lockedPhotos
     */
    public function createPendingLetter(
        array $validated,
        array $standardPhotos = [],
        array $lockedPhotos = [],
    ): Letter {
        $isSomeoneElse = $validated['recipient_mode'] === RecipientMode::SomeoneElse->value;
        $usesSecretPhrase = (bool) ($validated['use_secret_phrase'] ?? false);
        $senderEmail = strtolower(trim((string) $validated['sender_email']));
        $recipientEmail = $isSomeoneElse
            ? strtolower(trim((string) $validated['recipient_email']))
            : $senderEmail;

        $attributes = $this->buildLetterAttributes($validated, $senderEmail, $recipientEmail, $isSomeoneElse);
        $uploadedPhotos = $this->uploadPhotosForSubmission($validated, $usesSecretPhrase, $standardPhotos, $lockedPhotos);

        try {
            $letter = DB::transaction(static function () use ($attributes, $uploadedPhotos): Letter {
                $letter = Letter::query()->create($attributes);

                foreach ($uploadedPhotos as $photoRecord) {
                    $letter->photos()->create($photoRecord);
                }

                return $letter;
            });
        } catch (Throwable $exception) {
            $this->rollbackUploadedPhotos($uploadedPhotos);
            throw $exception;
        }

        SendVerificationEmailJob::dispatch($letter->id);

        return $letter;
    }

    public function deleteLetterWithPhotos(Letter $letter): void
    {
        $assets = $letter->photos()
            ->get()
            ->map(static fn (LetterPhoto $photo): array => $photo->toStorageDescriptor())
            ->all();

        DB::transaction(static function () use ($letter): void {
            $letter->delete();
        });

        if ($assets !== []) {
            DeleteLetterPhotosJob::dispatch($assets);
        }
    }

    /**
     * Serve raw bytes for a single letter photo only after the letter's arrival timestamp.
     *
     * @return array{bytes: string, mime_type: string}
     */
    public function downloadUnlockedPhoto(LetterAccessLink $link, string $photoToken): array
    {
        $letter = $link->letter;
        abort_if($letter === null, 404);
        abort_unless($letter->isReadyToOpen(), 403);

        $photo = LetterPhoto::query()
            ->where('letter_id', $letter->id)
            ->where('public_token', $photoToken)
            ->first();

        abort_if($photo === null, 404);

        try {
            return $this->photoStorage->downloadPhotoBytes($photo);
        } catch (Throwable) {
            abort(404);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function buildVerifyViewData(string $code): array
    {
        $link = $this->accessLinks->resolveAnyLink($code, [AccessLinkRole::Verify], excludeSecretContent: true);
        abort_if($link === null || $link->letter === null, 404);

        $letter = $link->letter;

        return [
            'code' => $code,
            'state' => $this->resolveVerifyState($link, $letter),
            'status' => $letter->status->value,
            'sender_email' => $this->encryption->decryptEmail($letter->sender_email_encrypted),
            'recipient_mode' => $letter->recipient_mode->value,
            'paper_theme' => $letter->paper_theme->value,
            'schedule_mode' => $letter->is_surprise_date ? 'surprise' : 'exact',
            'deliver_date' => $this->formatExactDeliveryDate($letter),
            'surprise_window' => $letter->surprise_range_label,
            'delivery_hour' => $letter->delivery_hour,
            'timezone' => $letter->timezone,
            'has_secret_phrase' => $letter->encryption_mode === EncryptionMode::SecretPhrase,
            'created_at' => $letter->created_at->format('M j, Y'),
        ];
    }

    public function confirmVerification(string $code): void
    {
        $confirmedLetterId = DB::transaction(function () use ($code): ?int {
            $link = $this->accessLinks->resolveAnyLink($code, [AccessLinkRole::Verify], excludeSecretContent: true);
            abort_if($link === null || $link->letter === null, 404);

            $letter = Letter::query()->withoutSecretContent()->lockForUpdate()->find($link->letter_id);
            abort_if($letter === null, 404);

            if ($this->resolveVerifyState($link, $letter) !== 'pending') {
                return null;
            }

            if ($letter->is_surprise_date) {
                $letter->deliver_at_utc = $this->scheduling->sampleSurpriseDeliverAtUtc(
                    (string) $letter->surprise_range_label,
                    $letter->delivery_hour,
                    $letter->timezone,
                );
            }

            $letter->status = LetterStatus::Scheduled;
            $letter->verified_at = now('UTC');
            $letter->save();

            $this->accessLinks->markUsedAndRevoked($link);

            return $letter->id;
        });

        if ($confirmedLetterId !== null) {
            SendManageLinkEmailJob::dispatch($confirmedLetterId);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function buildVerifyEmailViewData(string $code): array
    {
        $link = $this->accessLinks->resolveAnyLink($code, [AccessLinkRole::ConfirmSenderEmail], excludeSecretContent: true);
        abort_if($link === null || $link->letter === null, 404);

        $letter = $link->letter;

        if ($link->used_at !== null) {
            $state = 'confirmed';
        } elseif (! $link->isActive() || $letter->pending_sender_email_encrypted === null || $letter->status !== LetterStatus::Scheduled) {
            $state = 'expired';
        } else {
            $state = 'pending';
        }

        return [
            'code' => $code,
            'state' => $state,
            'alsoUpdatesRecipient' => $letter->recipient_mode === RecipientMode::Myself,
        ];
    }

    public function confirmSenderEmailChange(string $code): void
    {
        DB::transaction(function () use ($code): void {
            $link = $this->accessLinks->resolveAnyLink($code, [AccessLinkRole::ConfirmSenderEmail], excludeSecretContent: true);
            abort_if($link === null || $link->letter === null, 404);

            $letter = Letter::query()->withoutSecretContent()->lockForUpdate()->find($link->letter_id);
            abort_if($letter === null, 404);

            if (
                ! $link->isActive()
                || $letter->status !== LetterStatus::Scheduled
                || $letter->pending_sender_email_encrypted === null
                || $letter->pending_sender_email_hash === null
            ) {
                return;
            }

            $this->applyPendingSenderEmail($letter, $link);
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function buildManageViewData(Letter $letter, string $code): array
    {
        return [
            'code' => $code,
            'status' => $letter->status->value,
            'sender_email' => $this->encryption->decryptEmail($letter->sender_email_encrypted),
            'recipient_email' => $this->encryption->decryptEmail($letter->recipient_email_encrypted),
            'recipient_mode' => $letter->recipient_mode->value,
            'paper_theme' => $letter->paper_theme->value,
            'schedule_mode' => $letter->is_surprise_date ? 'surprise' : 'exact',
            'deliver_date' => $this->formatExactDeliveryDate($letter),
            'surprise_window' => $letter->surprise_range_label,
            'delivery_hour' => $letter->delivery_hour,
            'timezone' => $letter->timezone,
            'has_secret_phrase' => $letter->encryption_mode === EncryptionMode::SecretPhrase,
            'created_at' => $letter->created_at->format('M j, Y'),
        ];
    }

    public function updateRecipientEmail(Letter $letter, string $rawEmail): ?string
    {
        $recipientEmail = strtolower(trim($rawEmail));

        if ($this->abuseGuard->isEmailOptedOut($recipientEmail) || $this->abuseGuard->isEmailBlocked($recipientEmail)) {
            return 'We cannot send letters to that email address.';
        }

        $letter->recipient_email_encrypted = $this->encryption->encryptEmail($recipientEmail);
        $letter->recipient_email_hash = $this->emailPrivacy->hashEmailWithPepper($recipientEmail);
        $letter->save();

        return null;
    }

    public function requestSenderEmailChange(Letter $letter, string $rawEmail): ?string
    {
        $newSenderEmail = strtolower(trim($rawEmail));

        if ($this->abuseGuard->isEmailBlocked($newSenderEmail)) {
            return 'We cannot send letters from that email address right now.';
        }

        if ($letter->recipient_mode === RecipientMode::Myself && $this->abuseGuard->isEmailOptedOut($newSenderEmail)) {
            return 'We cannot send letters to that email address.';
        }

        $letter->pending_sender_email_encrypted = $this->encryption->encryptEmail($newSenderEmail);
        $letter->pending_sender_email_hash = $this->emailPrivacy->hashEmailWithPepper($newSenderEmail);
        $letter->save();

        SendSenderEmailChangeJob::dispatch($letter->id);

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    public function buildOpenViewData(LetterAccessLink $link, string $code): array
    {
        $letter = $link->letter;
        $isSenderOpen = $link->role === AccessLinkRole::SenderOpen;
        $isRecipientOpen = $link->role === AccessLinkRole::RecipientOpen;
        $isSomeoneElse = $letter->recipient_mode === RecipientMode::SomeoneElse;

        $base = [
            'isSample' => false,
            'code' => $code,
            'theme' => $letter->paper_theme,
            'role' => $isRecipientOpen ? 'recipient' : ($isSomeoneElse ? 'sender' : 'self'),
            'greeting' => $this->resolveGreeting($isRecipientOpen, $isSomeoneElse, $letter->sender_name, $letter->recipient_name),
            'themes' => PaperTheme::options(),
        ];

        if (! $letter->isReadyToOpen()) {
            return $this->buildPreDeliveryOpenData($base, $letter);
        }

        return $this->buildUnlockedOpenData($base, $letter, $code, $isSenderOpen, $isRecipientOpen, $isSomeoneElse);
    }

    /**
     * Pre-delivery countdown view data for the sender's /manage/{code}/countdown route.
     *
     * @return array<string, mixed>
     */
    public function buildCountdownViewData(Letter $letter): array
    {
        $isSomeoneElse = $letter->recipient_mode === RecipientMode::SomeoneElse;

        return $this->buildPreDeliveryOpenData([
            'isSample' => false,
            'code' => '',
            'theme' => $letter->paper_theme,
            'role' => $isSomeoneElse ? 'sender' : 'self',
            'greeting' => $this->resolveGreeting(false, $isSomeoneElse, $letter->sender_name, $letter->recipient_name),
            'themes' => PaperTheme::options(),
        ], $letter);
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function buildLetterAttributes(
        array $validated,
        string $senderEmail,
        string $recipientEmail,
        bool $isSomeoneElse,
    ): array {
        $usesSecretPhrase = (bool) ($validated['use_secret_phrase'] ?? false);
        $isSurpriseDate = $validated['schedule_mode'] === 'surprise';
        $payload = $this->prepareEncryptedPayload($validated, $usesSecretPhrase);

        return [
            'reference_code' => $this->encryption->generateReferenceCode(),
            'recipient_mode' => $validated['recipient_mode'],
            'encryption_mode' => $usesSecretPhrase ? EncryptionMode::SecretPhrase : EncryptionMode::Standard,
            'encrypted_payload' => $payload['encrypted_payload'],
            'crypto_salt' => $payload['crypto_salt'],
            'crypto_iv' => $payload['crypto_iv'],
            'secret_phrase_hint' => $payload['secret_phrase_hint'],
            'paper_theme' => $validated['paper_theme'],
            'is_surprise_date' => $isSurpriseDate,
            'surprise_range_label' => $isSurpriseDate ? (string) $validated['surprise_window'] : null,
            'delivery_hour' => (string) $validated['delivery_hour'],
            'timezone' => (string) $validated['timezone'],
            'deliver_at_utc' => $isSurpriseDate ? null : $this->scheduling->calculateDeliverAtUtc(
                (string) $validated['deliver_date'],
                (string) $validated['delivery_hour'],
                (string) $validated['timezone'],
            ),
            'sender_name' => filled($validated['sender_name'] ?? null) ? trim((string) $validated['sender_name']) : null,
            'recipient_name' => filled($validated['recipient_name'] ?? null) ? trim((string) $validated['recipient_name']) : null,
            'sender_email_encrypted' => $this->encryption->encryptEmail($senderEmail),
            'sender_email_hash' => $this->emailPrivacy->hashEmailWithPepper($senderEmail),
            'recipient_email_encrypted' => $this->encryption->encryptEmail($recipientEmail),
            'recipient_email_hash' => $this->emailPrivacy->hashEmailWithPepper($recipientEmail),
            'status' => LetterStatus::PendingVerification,
            'sender_delivery_status' => DeliveryPartyStatus::Pending,
            'recipient_delivery_status' => $isSomeoneElse ? DeliveryPartyStatus::Pending : DeliveryPartyStatus::NotApplicable,
        ];
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array{encrypted_payload: string, crypto_salt: ?string, crypto_iv: ?string, secret_phrase_hint: ?string}
     */
    private function prepareEncryptedPayload(array $validated, bool $usesSecretPhrase): array
    {
        if ($usesSecretPhrase) {
            return [
                'encrypted_payload' => (string) $validated['locked_body'],
                'crypto_salt' => (string) $validated['locked_salt'],
                'crypto_iv' => (string) $validated['locked_iv'],
                'secret_phrase_hint' => filled($validated['secret_phrase_hint'] ?? null)
                    ? trim((string) $validated['secret_phrase_hint'])
                    : null,
            ];
        }

        return [
            'encrypted_payload' => $this->encryption->encryptStandardBundle([
                'title' => $validated['letter_title'] ?? '',
                'body' => $validated['letter_body'] ?? '',
                'mood' => $validated['mood'] ?? '',
                'reflectionPrompt' => $validated['reflection_prompt'] ?? '',
                'reflectionAnswer' => $validated['reflection_answer'] ?? '',
            ]),
            'crypto_salt' => null,
            'crypto_iv' => null,
            'secret_phrase_hint' => null,
        ];
    }

    private function resolveVerifyState(LetterAccessLink $link, Letter $letter): string
    {
        if ($letter->status !== LetterStatus::PendingVerification) {
            return 'sealed';
        }

        if (
            $link->isExpired()
            || $link->revoked_at !== null
            || $letter->created_at->lessThanOrEqualTo(now('UTC')->subHours(24))
        ) {
            return 'expired';
        }

        return 'pending';
    }

    private function formatExactDeliveryDate(Letter $letter): ?string
    {
        if ($letter->is_surprise_date || $letter->deliver_at_utc === null) {
            return null;
        }

        return $letter->deliver_at_utc->copy()->setTimezone($letter->timezone)->format('Y-m-d');
    }

    private function applyPendingSenderEmail(Letter $letter, LetterAccessLink $link): void
    {
        $letter->sender_email_encrypted = $letter->pending_sender_email_encrypted;
        $letter->sender_email_hash = $letter->pending_sender_email_hash;

        if ($letter->recipient_mode === RecipientMode::Myself) {
            $letter->recipient_email_encrypted = $letter->pending_sender_email_encrypted;
            $letter->recipient_email_hash = $letter->pending_sender_email_hash;
        }

        $letter->pending_sender_email_encrypted = null;
        $letter->pending_sender_email_hash = null;
        $letter->save();

        $this->accessLinks->markUsedAndRevoked($link);
    }

    /**
     * @param  array<string, mixed>  $base
     * @return array<string, mixed>
     */
    private function buildPreDeliveryOpenData(array $base, Letter $letter): array
    {
        return [
            ...$base,
            'state' => $letter->is_surprise_date ? 'surprise' : 'countdown',
            'deliverAtIso' => $letter->is_surprise_date ? null : $letter->deliver_at_utc?->toIso8601String(),
            'isEligibleForUnlock' => false,
            'openedLetter' => null,
            'sealedBundle' => null,
            'exportSource' => null,
            'letterPhotos' => [],
            'lockedPhotos' => [],
            'phraseHint' => null,
            'senderIdentity' => null,
            'canDelete' => false,
            'deleteUrl' => null,
            'preferencesUrl' => null,
            'reportUrl' => null,
        ];
    }

    /**
     * @param  array<string, mixed>  $base
     * @return array<string, mixed>
     */
    private function buildUnlockedOpenData(
        array $base,
        Letter $letter,
        string $code,
        bool $isSenderOpen,
        bool $isRecipientOpen,
        bool $isSomeoneElse,
    ): array {
        $senderEmail = $this->encryption->decryptEmail($letter->sender_email_encrypted);
        $isSecretPhrase = $letter->encryption_mode === EncryptionMode::SecretPhrase;
        $content = $this->resolveUnlockedContent($letter, $isSecretPhrase);
        $photoData = $this->resolveUnlockedPhotos($letter, $code, $isSecretPhrase);

        $openedLetter = $content['openedLetter'];

        return [
            ...$base,
            'state' => $isSecretPhrase ? 'secret_phrase' : 'ready',
            'deliverAtIso' => null,
            'isEligibleForUnlock' => true,
            'openedLetter' => $openedLetter,
            'sealedBundle' => $content['sealedBundle'],
            'exportSource' => $openedLetter !== null ? [
                'title' => $openedLetter['title'] ?: 'A letter from the past',
                'meta' => 'Written '.$openedLetter['writtenDate'].' · Arrived '.$openedLetter['arrivedDate'],
                'bodyHtml' => $openedLetter['bodyHtml'],
                'mood' => $openedLetter['mood'],
                'prompt' => $openedLetter['prompt'],
                'answer' => $openedLetter['answer'],
            ] : null,
            'letterPhotos' => $photoData['letterPhotos'],
            'lockedPhotos' => $photoData['lockedPhotos'],
            'phraseHint' => $isSecretPhrase ? $letter->secret_phrase_hint : null,
            'senderIdentity' => $isSomeoneElse ? [
                'name' => $letter->sender_name ?: $senderEmail,
                'email' => $senderEmail,
            ] : null,
            'canDelete' => $isSenderOpen,
            'deleteUrl' => $isSenderOpen ? route('open.delete', ['code' => $code]) : null,
            'preferencesUrl' => $isRecipientOpen ? route('preferences', ['code' => $code]) : null,
            'reportUrl' => $isRecipientOpen ? route('report', ['code' => $code]) : null,
        ];
    }

    /**
     * @return array{openedLetter: ?array<string, mixed>, sealedBundle: ?array<string, string>}
     */
    private function resolveUnlockedContent(Letter $letter, bool $isSecretPhrase): array
    {
        if ($isSecretPhrase) {
            return [
                'openedLetter' => null,
                'sealedBundle' => [
                    'sealedBody' => $letter->encrypted_payload,
                    'salt' => (string) $letter->crypto_salt,
                    'iv' => (string) $letter->crypto_iv,
                ],
            ];
        }

        $bundle = $this->encryption->decryptStandardBundle($letter->encrypted_payload);

        return [
            'sealedBundle' => null,
            'openedLetter' => [
                'title' => $bundle['title'],
                'bodyHtml' => $bundle['body'],
                'mood' => $bundle['mood'],
                'prompt' => $bundle['reflectionPrompt'],
                'answer' => $bundle['reflectionAnswer'],
                'writtenDate' => $letter->created_at->copy()->setTimezone($letter->timezone)->format('M j, Y'),
                'arrivedDate' => $letter->deliver_at_utc?->copy()->setTimezone($letter->timezone)->format('M j, Y')
                    ?? now($letter->timezone)->format('M j, Y'),
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $validated
     * @param  list<UploadedFile>  $standardPhotos
     * @param  list<UploadedFile>  $lockedPhotos
     * @return list<array<string, mixed>>
     */
    private function uploadPhotosForSubmission(
        array $validated,
        bool $usesSecretPhrase,
        array $standardPhotos,
        array $lockedPhotos,
    ): array {
        $files = $usesSecretPhrase ? $lockedPhotos : $standardPhotos;
        if ($files === []) {
            return [];
        }

        $captions = array_values((array) ($validated['photo_captions'] ?? []));
        $lockedIvs = array_values((array) ($validated['locked_photo_ivs'] ?? []));
        $uploaded = [];

        try {
            foreach ($files as $index => $file) {
                $stored = $usesSecretPhrase
                    ? $this->photoStorage->uploadEncryptedBlob($file)
                    : $this->photoStorage->uploadStandardPhoto($file);

                $uploaded[] = [
                    ...$stored,
                    'public_token' => bin2hex(random_bytes(16)),
                    'sort_order' => $index,
                    'is_client_encrypted' => $usesSecretPhrase,
                    'crypto_iv' => $usesSecretPhrase ? (string) ($lockedIvs[$index] ?? '') : null,
                    'caption_encrypted' => $usesSecretPhrase
                        ? null
                        : $this->encryption->encryptPhotoCaption((string) ($captions[$index] ?? '')),
                ];
            }
        } catch (Throwable $exception) {
            $this->rollbackUploadedPhotos($uploaded);
            throw $exception;
        }

        return $uploaded;
    }

    /**
     * @param  list<array<string, mixed>>  $uploadedPhotos
     */
    private function rollbackUploadedPhotos(array $uploadedPhotos): void
    {
        foreach ($uploadedPhotos as $photo) {
            try {
                $driver = $photo['storage_driver'] instanceof PhotoStorageDriver
                    ? $photo['storage_driver']->value
                    : (string) $photo['storage_driver'];
                $resourceType = $photo['storage_resource_type'] instanceof PhotoResourceType
                    ? $photo['storage_resource_type']->value
                    : (string) $photo['storage_resource_type'];

                $this->photoStorage->deleteAsset(
                    driver: $driver,
                    publicId: (string) $photo['storage_public_id'],
                    resourceType: $resourceType,
                );
            } catch (Throwable) {
                // Best-effort rollback so original failure bubbles cleanly to caller.
            }
        }
    }

    /**
     * @return array{
     *     letterPhotos: list<array{url: string, caption: string}>,
     *     lockedPhotos: list<array{url: string, iv: string}>
     * }
     */
    private function resolveUnlockedPhotos(Letter $letter, string $code, bool $isSecretPhrase): array
    {
        $photos = $letter->photos()->get();
        if ($photos->isEmpty()) {
            return [
                'letterPhotos' => [],
                'lockedPhotos' => [],
            ];
        }

        if ($isSecretPhrase) {
            return [
                'letterPhotos' => [],
                'lockedPhotos' => $photos->map(static fn (LetterPhoto $photo): array => [
                    'url' => route('open.photo', ['code' => $code, 'photo' => $photo->public_token]),
                    'iv' => (string) $photo->crypto_iv,
                ])->values()->all(),
            ];
        }

        return [
            'lockedPhotos' => [],
            'letterPhotos' => $photos->map(fn (LetterPhoto $photo): array => [
                'url' => route('open.photo', ['code' => $code, 'photo' => $photo->public_token]),
                'caption' => $this->encryption->decryptPhotoCaption($photo->caption_encrypted),
            ])->values()->all(),
        ];
    }

    private function resolveGreeting(
        bool $isRecipientOpen,
        bool $isSomeoneElse,
        ?string $senderName,
        ?string $recipientName,
    ): string {
        if ($isRecipientOpen) {
            return filled($senderName)
                ? 'A letter for you from '.$senderName
                : 'A letter for you';
        }

        if ($isSomeoneElse) {
            return filled($recipientName)
                ? 'A letter for '.$recipientName
                : 'Your letter to someone else';
        }

        return 'A letter from your past self';
    }
}
