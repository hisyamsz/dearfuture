<?php

namespace App\Console\Commands;

use App\Enums\LetterStatus;
use App\Models\Letter;
use Illuminate\Console\Command;

class CleanupUnverifiedLettersCommand extends Command
{
    protected $signature = 'dearfuture:cleanup-unverified-letters';

    protected $description = 'Delete unverified letters older than 24 hours';

    public function handle(): int
    {
        $cutoff = now('UTC')->subHours(24);

        $deletedCount = Letter::query()
            ->where('status', LetterStatus::PendingVerification->value)
            ->where('created_at', '<=', $cutoff)
            ->delete();

        $this->info("Deleted {$deletedCount} expired unverified letter(s).");

        return self::SUCCESS;
    }
}
