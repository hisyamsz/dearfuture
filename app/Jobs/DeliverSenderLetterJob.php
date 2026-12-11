<?php

namespace App\Jobs;

use App\Enums\AccessLinkRole;
use App\Enums\DeliveryPartyStatus;
use App\Enums\RecipientMode;
use App\Mail\LetterDeliveredSenderMail;
use App\Models\Letter;
use App\Services\AbuseGuardService;
use App\Services\AccessLinkService;
use App\Services\LetterEncryptionService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Throwable;

class DeliverSenderLetterJob implements ShouldQueue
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
        AbuseGuardService $abuseGuard,
    ): void {
        $letter = Letter::query()->find($this->letterId);

        if (
            $letter === null
            || ! $letter->isDeliverable()
            || $letter->sender_delivery_status !== DeliveryPartyStatus::Pending
        ) {
            return;
        }

        $senderEmail = $encryption->decryptEmail($letter->sender_email_encrypted);

        if ($abuseGuard->isEmailBlocked($senderEmail)) {
            Letter::settlePartyDelivery($this->letterId, 'sender_delivery_status', DeliveryPartyStatus::Failed);

            return;
        }

        $openCode = $accessLinks->issueLink($letter, AccessLinkRole::SenderOpen);
        $recipientLabel = $letter->recipient_name
            ?: $encryption->decryptEmail($letter->recipient_email_encrypted);

        Mail::to($senderEmail)->send(new LetterDeliveredSenderMail(
            openUrl: route('open', ['code' => $openCode]),
            isForSomeoneElse: $letter->recipient_mode === RecipientMode::SomeoneElse,
            recipientLabel: $recipientLabel,
        ));

        Letter::settlePartyDelivery($this->letterId, 'sender_delivery_status', DeliveryPartyStatus::Delivered);
    }

    public function failed(Throwable $exception): void
    {
        Letter::settlePartyDelivery(
            $this->letterId,
            'sender_delivery_status',
            DeliveryPartyStatus::Failed,
        );
    }
}
