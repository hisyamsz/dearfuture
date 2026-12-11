<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LetterDeliveredRecipientMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $openUrl,
        public readonly string $optOutUrl,
        public readonly string $reportUrl,
        public readonly string $senderName,
        public readonly string $senderEmail,
        public readonly ?string $recipientName = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "A letter for you from {$this->senderName}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.letter-delivered-recipient',
        );
    }
}
