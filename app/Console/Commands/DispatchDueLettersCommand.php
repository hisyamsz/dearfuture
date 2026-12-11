<?php

namespace App\Console\Commands;

use App\Enums\LetterStatus;
use App\Enums\RecipientMode;
use App\Jobs\DeliverRecipientLetterJob;
use App\Jobs\DeliverSenderLetterJob;
use App\Models\Letter;
use Illuminate\Console\Command;

class DispatchDueLettersCommand extends Command
{
    protected $signature = 'dearfuture:dispatch-due-letters';

    protected $description = 'Atomically claim and dispatch scheduled letters whose delivery time has arrived';

    public function handle(): int
    {
        $now = now('UTC');
        $dispatchedCount = 0;

        $dueLetters = Letter::query()
            ->select(['id', 'recipient_mode'])
            ->where('status', LetterStatus::Scheduled->value)
            ->whereNull('dispatched_at')
            ->whereNotNull('deliver_at_utc')
            ->where('deliver_at_utc', '<=', $now)
            ->orderBy('deliver_at_utc')
            ->get();

        foreach ($dueLetters as $letter) {
            $claimed = Letter::query()
                ->where('id', $letter->id)
                ->where('status', LetterStatus::Scheduled->value)
                ->whereNull('dispatched_at')
                ->update(['dispatched_at' => $now]);

            if ($claimed !== 1) {
                continue;
            }

            DeliverSenderLetterJob::dispatch($letter->id);

            if ($letter->recipient_mode === RecipientMode::SomeoneElse) {
                DeliverRecipientLetterJob::dispatch($letter->id);
            }

            $dispatchedCount++;
        }

        $this->info("Dispatched {$dispatchedCount} due letter(s).");

        return self::SUCCESS;
    }
}
