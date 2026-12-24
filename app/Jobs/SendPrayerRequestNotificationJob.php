<?php

namespace App\Jobs;

use App\EmailLogStatus;
use App\Mail\PrayerRequestMail;
use App\Models\Commitment;
use App\Models\EmailLog;
use App\Models\EmailPreference;
use App\Models\PrayerRequest;
use App\Services\CommitmentTokenService;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendPrayerRequestNotificationJob
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public int $prayerRequestId) {}

    public function handle(CommitmentTokenService $tokens): void
    {
        $prayerRequest = PrayerRequest::query()->with('mantra')->find($this->prayerRequestId);

        if (! $prayerRequest || ! $prayerRequest->isPubliclyVisible() || $prayerRequest->distributed_at) {
            return;
        }

        $commitments = Commitment::query()
            ->active()
            ->where('receive_prayer_requests', true)
            ->whereNotNull('email_confirmed_at')
            ->whereNull('reminders_unsubscribed_at')
            ->get()
            ->unique('email_hash');

        foreach ($commitments as $commitment) {
            $preference = EmailPreference::query()->where('email_hash', $commitment->email_hash)->first();

            if (! $preference || ! $preference->wantsPrayerRequests()) {
                continue;
            }

            $plainToken = $tokens->generate();
            $preference->update([
                'unsubscribe_token_hash' => $tokens->hash($plainToken),
            ]);

            $log = EmailLog::query()->create([
                'type' => 'prayer_request',
                'recipient_hash' => $commitment->email_hash,
                'subject' => 'A prayer request for your practice',
                'status' => EmailLogStatus::Queued,
                'related_type' => $prayerRequest->getMorphClass(),
                'related_id' => $prayerRequest->id,
            ]);

            try {
                Mail::to($commitment->email)->send(new PrayerRequestMail($prayerRequest, $plainToken));

                $log->update([
                    'status' => EmailLogStatus::Sent,
                    'sent_at' => now(),
                ]);

                $preference->update(['last_prayer_email_at' => now()]);
            } catch (Throwable $exception) {
                $log->update([
                    'status' => EmailLogStatus::Failed,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        $prayerRequest->update(['distributed_at' => now()]);
    }
}
