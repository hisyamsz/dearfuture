<?php

namespace App\Jobs;

use App\Enums\AccessLinkRole;
use App\Enums\LetterStatus;
use App\Mail\ManageLinkMail;
use App\Models\Letter;
use App\Services\AccessLinkService;
use App\Services\LetterEncryptionService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendManageLinkEmailJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public readonly int $letterId,
    ) {}

    /**
     * @return list<int>
     */
    public function backoff(): array
    {
        return [60, 300, 900];
    }

    public function handle(
        AccessLinkService $accessLinks,
        LetterEncryptionService $encryption,
    ): void {
        $letter = Letter::query()->find($this->letterId);

        if ($letter === null || $letter->status !== LetterStatus::Scheduled) {
            return;
        }

        $plainCode = $accessLinks->issueLink(
            $letter,
            AccessLinkRole::Manage,
        );

        $deliverySummary = $letter->is_surprise_date
            ? ($letter->surprise_range_label ?? 'a surprise date')
            : ($letter->deliver_at_utc?->copy()->setTimezone($letter->timezone)->format('F j, Y \a\t H:i T') ?? 'your scheduled date');

        $senderEmail = $encryption->decryptEmail($letter->sender_email_encrypted);

        Mail::to($senderEmail)->send(new ManageLinkMail(
            manageUrl: route('manage', ['code' => $plainCode]),
            deliverySummary: $deliverySummary,
        ));
    }
}
