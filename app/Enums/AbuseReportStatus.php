<?php

namespace App\Enums;

enum AbuseReportStatus: string
{
    case Open = 'open';
    case Resolved = 'resolved';

    public function adminBadgeClasses(): string
    {
        return match ($this) {
            self::Open => 'bg-[#FDF0F0] text-[#8B292B]',
            self::Resolved => 'bg-[#EDF5EE] text-[#264D2C]',
        };
    }
}
