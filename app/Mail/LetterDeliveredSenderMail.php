<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LetterDeliveredSenderMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $openUrl,
        public readonly bool $isForSomeoneElse,
        public readonly ?string $recipientLabel = null,
    ) {}

    public function envelope(): Envelope
    {
        $subject = $this->isForSomeoneElse
            ? 'Your future letter has arrived'
            : 'A letter from your past self has arrived';

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.letter-delivered-sender',
        );
    }
}
