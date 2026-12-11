<?php

namespace App\Enums;

enum BlocklistType: string
{
    case Domain = 'domain';
    case EmailHash = 'email_hash';

    public function label(): string
    {
        return match ($this) {
            self::Domain => 'Domain',
            self::EmailHash => 'Hashed email',
        };
    }
}
