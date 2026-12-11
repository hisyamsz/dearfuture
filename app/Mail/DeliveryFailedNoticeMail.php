<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DeliveryFailedNoticeMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $referenceCode,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'We could not deliver your letter',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.delivery-failed-notice',
        );
    }
}
