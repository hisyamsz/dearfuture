<?php

namespace App\Jobs;

use App\Enums\AccessLinkRole;
use App\Enums\LetterStatus;
use App\Mail\VerifyLetterMail;
use App\Models\Letter;
use App\Services\AccessLinkService;
use App\Services\LetterEncryptionService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendVerificationEmailJob implements ShouldQueue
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

        if ($letter === null || $letter->status !== LetterStatus::PendingVerification) {
            return;
        }

        $plainCode = $accessLinks->issueLink(
            $letter,
            AccessLinkRole::Verify,
            now('UTC')->addHours(24),
        );

        $deliverySummary = $letter->is_surprise_date
            ? ($letter->surprise_range_label ?? 'Surprise window')
            : ($letter->deliver_at_utc?->copy()->setTimezone($letter->timezone)->format('F j, Y \a\t H:i T') ?? 'Scheduled date');

        $senderEmail = $encryption->decryptEmail($letter->sender_email_encrypted);

        Mail::to($senderEmail)->send(new VerifyLetterMail(
            verifyUrl: route('verify', ['code' => $plainCode]),
            deliverySummary: $deliverySummary,
        ));
    }
}
