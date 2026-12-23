<?php

namespace App\Mail;

use App\Models\PrayerRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PrayerRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public PrayerRequest $prayerRequest,
        public string $unsubscribeToken,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'A prayer request for your practice',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.prayer-request',
            with: [
                'prayerUrl' => route('prayer-requests.show', $this->prayerRequest),
                'unsubscribeUrl' => route('email.unsubscribe', $this->unsubscribeToken),
            ],
        );
    }
}
