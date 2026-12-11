<?php

namespace App\Services;

class EmailPrivacyService
{
    public function maskEmailForAdmin(string $email): string
    {
        $normalized = strtolower(trim($email));
        $parts = explode('@', $normalized, 2);

        if (count($parts) !== 2 || $parts[0] === '' || $parts[1] === '') {
            return '***';
        }

        [$localPart, $domain] = $parts;

        return mb_substr($localPart, 0, 1).'***@'.$domain;
    }

    /**
     * Uses an application-keyed HMAC-SHA256 hash so admins can perform exact-email
     * moderation and opt-out lookups without storing searchable plaintext emails.
     */
    public function hashEmailWithPepper(string $email): string
    {
        $normalized = strtolower(trim($email));
        $pepper = (string) config('app.key');

        return hash_hmac('sha256', $normalized, $pepper);
    }

    public function extractDomain(string $email): ?string
    {
        $normalized = strtolower(trim($email));
        $parts = explode('@', $normalized, 2);

        if (count($parts) !== 2 || $parts[1] === '') {
            return null;
        }

        return $parts[1];
    }
}
