<?php

namespace App\Console\Commands;

use App\Enums\LetterStatus;
use App\Jobs\DeleteLetterPhotosJob;
use App\Models\Letter;
use App\Models\LetterPhoto;
use Illuminate\Console\Command;

class CleanupUnverifiedLettersCommand extends Command
{
    protected $signature = 'dearfuture:cleanup-unverified-letters';

    protected $description = 'Delete unverified letters older than 24 hours';

    public function handle(): int
    {
        $cutoff = now('UTC')->subHours(24);

        $expiredLetters = Letter::query()
            ->select(['id'])
            ->with('photos')
            ->where('status', LetterStatus::PendingVerification->value)
            ->where('created_at', '<=', $cutoff)
            ->get();

        if ($expiredLetters->isEmpty()) {
            $this->info('Deleted 0 expired unverified letter(s).');

            return self::SUCCESS;
        }

        $photoAssets = $expiredLetters
            ->flatMap(static fn (Letter $letter) => $letter->photos)
            ->map(static fn (LetterPhoto $photo): array => $photo->toStorageDescriptor())
            ->values()
            ->all();

        $deletedCount = Letter::query()
            ->whereIn('id', $expiredLetters->pluck('id'))
            ->delete();

        if ($photoAssets !== []) {
            DeleteLetterPhotosJob::dispatch($photoAssets);
        }

        $this->info("Deleted {$deletedCount} expired unverified letter(s).");

        return self::SUCCESS;
    }
}
