<?php

namespace App\Services;

use Illuminate\Support\Facades\Crypt;
use JsonException;

class LetterEncryptionService
{
    public function __construct(
        private readonly HtmlSanitizerService $sanitizer,
    ) {}

    /**
     * @param  array{title?: string|null, body?: string|null, mood?: string|null, reflectionPrompt?: string|null, reflectionAnswer?: string|null}  $bundle
     */
    public function encryptStandardBundle(array $bundle): string
    {
        $normalized = [
            'title' => trim((string) ($bundle['title'] ?? '')),
            'body' => $this->sanitizer->sanitizeLetterHtml((string) ($bundle['body'] ?? '')),
            'mood' => trim((string) ($bundle['mood'] ?? '')),
            'reflectionPrompt' => trim((string) ($bundle['reflectionPrompt'] ?? '')),
            'reflectionAnswer' => trim((string) ($bundle['reflectionAnswer'] ?? '')),
        ];

        $json = json_encode($normalized, JSON_THROW_ON_ERROR);

        return Crypt::encryptString($json);
    }

    /**
     * @return array{title: string, body: string, mood: string, reflectionPrompt: string, reflectionAnswer: string}
     */
    public function decryptStandardBundle(string $encryptedPayload): array
    {
        $json = Crypt::decryptString($encryptedPayload);

        try {
            /** @var mixed $decoded */
            $decoded = json_decode($json, true, 16, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            $decoded = [];
        }

        if (! is_array($decoded)) {
            $decoded = [];
        }

        return [
            'title' => (string) ($decoded['title'] ?? ''),
            'body' => $this->sanitizer->sanitizeLetterHtml((string) ($decoded['body'] ?? '')),
            'mood' => (string) ($decoded['mood'] ?? ''),
            'reflectionPrompt' => (string) ($decoded['reflectionPrompt'] ?? ''),
            'reflectionAnswer' => (string) ($decoded['reflectionAnswer'] ?? ''),
        ];
    }

    public function encryptEmail(string $email): string
    {
        return Crypt::encryptString(strtolower(trim($email)));
    }

    public function decryptEmail(string $encryptedEmail): string
    {
        return Crypt::decryptString($encryptedEmail);
    }

    public function encryptPhotoCaption(?string $caption): ?string
    {
        $trimmed = trim((string) $caption);
        if ($trimmed === '') {
            return null;
        }

        return Crypt::encryptString($trimmed);
    }

    public function decryptPhotoCaption(?string $encryptedCaption): string
    {
        if ($encryptedCaption === null || $encryptedCaption === '') {
            return '';
        }

        return Crypt::decryptString($encryptedCaption);
    }

    public function isValidBase64Bytes(string $encoded, int $expectedBytes): bool
    {
        $decoded = base64_decode($encoded, true);

        return is_string($decoded) && strlen($decoded) === $expectedBytes;
    }

    public function isValidBase64NonEmpty(string $encoded): bool
    {
        $decoded = base64_decode($encoded, true);

        return is_string($decoded) && $decoded !== '';
    }

    public function generateReferenceCode(): string
    {
        return 'DF-'.strtoupper(bin2hex(random_bytes(5)));
    }
}
