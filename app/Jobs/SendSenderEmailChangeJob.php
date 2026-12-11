<?php

namespace App\Jobs;

use App\Enums\AccessLinkRole;
use App\Enums\LetterStatus;
use App\Enums\RecipientMode;
use App\Mail\ConfirmSenderEmailMail;
use App\Models\Letter;
use App\Services\AccessLinkService;
use App\Services\LetterEncryptionService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendSenderEmailChangeJob implements ShouldQueue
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

        if (
            $letter === null
            || $letter->status !== LetterStatus::Scheduled
            || $letter->pending_sender_email_encrypted === null
        ) {
            return;
        }

        $plainCode = $accessLinks->issueLink(
            $letter,
            AccessLinkRole::ConfirmSenderEmail,
            now('UTC')->addHours(24),
        );

        $pendingEmail = $encryption->decryptEmail($letter->pending_sender_email_encrypted);

        Mail::to($pendingEmail)->send(new ConfirmSenderEmailMail(
            confirmUrl: route('verify-email', ['code' => $plainCode]),
            alsoUpdatesRecipient: $letter->recipient_mode === RecipientMode::Myself,
        ));
    }
}
