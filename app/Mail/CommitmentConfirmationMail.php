<?php

namespace App\Mail;

use App\Models\Commitment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CommitmentConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Commitment $commitment,
        public string $token,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your mantra commitment has been received',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.commitment-confirmation',
            with: [
                'manageUrl' => route('commitments.manage', $this->token),
            ],
        );
    }
}
