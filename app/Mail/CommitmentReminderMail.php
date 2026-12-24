<?php

namespace App\Mail;

use App\Models\Commitment;
use App\Models\PrayerRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class CommitmentReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  Collection<int, PrayerRequest>  $mantraPeriodPrayerRequests
     * @param  Collection<int, PrayerRequest>  $todaysPrayerRequests
     */
    public function __construct(
        public Commitment $commitment,
        public Collection $mantraPeriodPrayerRequests,
        public Collection $todaysPrayerRequests,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your daily mantra practice',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.commitment-reminder',
            with: [
                'manageUrl' => URL::temporarySignedRoute(
                    'commitments.manage.signed',
                    now()->addDays(14),
                    ['commitment' => $this->commitment->uuid],
                ),
                'confirmUrl' => URL::temporarySignedRoute(
                    'commitments.confirm.signed',
                    now()->addDays(2),
                    ['commitment' => $this->commitment->uuid],
                ),
                'suggestedAmount' => $this->commitment->suggestedDailyAmount(),
                'tracksRecitations' => $this->commitment->tracksRecitations(),
                'unsubscribeUrl' => URL::temporarySignedRoute(
                    'commitments.unsubscribe.signed',
                    now()->addDays(30),
                    ['commitment' => $this->commitment->uuid],
                ),
            ],
        );
    }
}
