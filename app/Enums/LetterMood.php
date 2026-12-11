<?php

namespace App\Enums;

enum LetterMood: string
{
    case Hopeful = 'Hopeful';
    case Grateful = 'Grateful';
    case Restless = 'Restless';
    case Reflective = 'Reflective';
    case Joyful = 'Joyful';
    case Determined = 'Determined';

    /**
     * @return list<string>
     */
    public static function labels(): array
    {
        return array_map(
            static fn (self $mood): string => $mood->value,
            self::cases()
        );
    }
}
