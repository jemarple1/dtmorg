<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminTestMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $recipient,
        public string $sentAt,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Dedicate the Merit test email',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.admin-test',
        );
    }
}
