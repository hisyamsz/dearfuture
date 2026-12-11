<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RecipientOptedOutNoticeMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $referenceCode,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your letter could not be delivered to the recipient',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.recipient-opted-out-notice',
        );
    }
}
