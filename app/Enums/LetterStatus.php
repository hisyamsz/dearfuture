<?php

namespace App\Enums;

enum LetterStatus: string
{
    case PendingVerification = 'pending_verification';
    case Scheduled = 'scheduled';
    case Delivered = 'delivered';
    case Failed = 'failed';
    case SuppressedOptOut = 'suppressed_opt_out';
    case Canceled = 'canceled';
    case Expired = 'expired';

    public function adminLabel(): string
    {
        return str_replace('_', ' ', $this->value);
    }

    public function adminBadgeClasses(): string
    {
        return match ($this) {
            self::Failed => 'bg-[#FDF0F0] text-[#8B292B]',
            self::Delivered => 'bg-[#EDF5EE] text-[#264D2C]',
            self::SuppressedOptOut => 'bg-[#F5F1E6] text-[#6E5625]',
            default => 'bg-[#EEF1F5] text-[#283B54]',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function adminFilterLabels(): array
    {
        return [
            'all' => 'All',
            self::Scheduled->value => 'Scheduled',
            self::Failed->value => 'Failed',
            self::Delivered->value => 'Delivered',
            self::SuppressedOptOut->value => 'Suppressed',
            self::PendingVerification->value => 'Pending',
        ];
    }
}
