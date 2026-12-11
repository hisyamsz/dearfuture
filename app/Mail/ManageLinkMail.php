<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ManageLinkMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $manageUrl,
        public readonly string $deliverySummary,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your letter is sealed and on its way',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.manage-link',
        );
    }
}
