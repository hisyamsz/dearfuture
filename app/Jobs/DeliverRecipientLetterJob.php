<?php

namespace App\Jobs;

use App\Enums\AccessLinkRole;
use App\Enums\DeliveryPartyStatus;
use App\Enums\RecipientMode;
use App\Mail\DeliveryFailedNoticeMail;
use App\Mail\LetterDeliveredRecipientMail;
use App\Mail\RecipientOptedOutNoticeMail;
use App\Models\Letter;
use App\Services\AbuseGuardService;
use App\Services\AccessLinkService;
use App\Services\LetterEncryptionService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Throwable;

class DeliverRecipientLetterJob implements ShouldQueue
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
            || $letter->recipient_mode !== RecipientMode::SomeoneElse
            || $letter->recipient_delivery_status !== DeliveryPartyStatus::Pending
        ) {
            return;
        }

        $recipientEmail = $encryption->decryptEmail($letter->recipient_email_encrypted);
        $senderEmail = $encryption->decryptEmail($letter->sender_email_encrypted);

        if ($abuseGuard->isEmailOptedOut($recipientEmail) || $abuseGuard->isEmailBlocked($recipientEmail)) {
            Letter::settlePartyDelivery($this->letterId, 'recipient_delivery_status', DeliveryPartyStatus::SuppressedOptOut);

            Mail::to($senderEmail)->queue(new RecipientOptedOutNoticeMail(
                referenceCode: $letter->reference_code,
            ));

            return;
        }

        $this->sendRecipientLetter($letter, $accessLinks, $recipientEmail, $senderEmail);

        Letter::settlePartyDelivery($this->letterId, 'recipient_delivery_status', DeliveryPartyStatus::Delivered);
    }

    public function failed(Throwable $exception): void
    {
        $letter = Letter::settlePartyDelivery(
            $this->letterId,
            'recipient_delivery_status',
            DeliveryPartyStatus::Failed,
        );

        if ($letter === null) {
            return;
        }

        $senderEmail = app(LetterEncryptionService::class)->decryptEmail($letter->sender_email_encrypted);

        Mail::to($senderEmail)->queue(new DeliveryFailedNoticeMail(
            referenceCode: $letter->reference_code,
        ));
    }

    private function sendRecipientLetter(
        Letter $letter,
        AccessLinkService $accessLinks,
        string $recipientEmail,
        string $senderEmail,
    ): void {
        $openCode = $accessLinks->issueLink($letter, AccessLinkRole::RecipientOpen);
        $optOutCode = $accessLinks->issueLink($letter, AccessLinkRole::OptOut);
        $reportCode = $accessLinks->issueLink($letter, AccessLinkRole::Report);

        Mail::to($recipientEmail)->send(new LetterDeliveredRecipientMail(
            openUrl: route('open', ['code' => $openCode]),
            optOutUrl: route('preferences', ['code' => $optOutCode]),
            reportUrl: route('report', ['code' => $reportCode]),
            senderName: (string) ($letter->sender_name ?: $senderEmail),
            senderEmail: $senderEmail,
            recipientName: $letter->recipient_name,
        ));
    }
}
