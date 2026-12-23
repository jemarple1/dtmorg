<?php

namespace App\Mail;

use App\Models\PrayerRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;

class PrayerRequestDailyReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public PrayerRequest $prayerRequest,
        public Carbon $reportDate,
        public int $dailyCount,
        public int $totalCount,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Mantras dedicated toward your prayer request',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.prayer-request-daily-report',
            with: [
                'unsubscribeUrl' => URL::temporarySignedRoute(
                    'prayer-requests.dedication-reports.unsubscribe',
                    now()->addDays(30),
                    ['prayerRequest' => $this->prayerRequest->uuid],
                ),
            ],
        );
    }
}
