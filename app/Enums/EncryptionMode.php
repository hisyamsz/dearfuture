<?php

namespace App\Enums;

enum EncryptionMode: string
{
    case Standard = 'standard';
    case SecretPhrase = 'secret_phrase';

    public function adminLabel(): string
    {
        return match ($this) {
            self::Standard => 'Standard',
            self::SecretPhrase => 'Secret phrase',
        };
    }
}
