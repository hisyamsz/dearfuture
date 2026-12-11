<?php

namespace App\Enums;

enum RecipientMode: string
{
    case Myself = 'myself';
    case SomeoneElse = 'someone_else';

    public function label(): string
    {
        return match ($this) {
            self::Myself => 'Myself',
            self::SomeoneElse => 'Someone else',
        };
    }
}
