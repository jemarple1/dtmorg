<?php

namespace App\Jobs;

use App\EmailLogStatus;
use App\Mail\CommitmentReminderMail;
use App\Models\Commitment;
use App\Models\EmailLog;
use App\Models\PrayerRequest;
use App\Models\ReminderDispatch;
use App\Services\ReminderScheduler;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendCommitmentReminderJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public int $commitmentId) {}

    public function handle(ReminderScheduler $scheduler): void
    {
        $commitment = Commitment::query()->with('mantra')->find($this->commitmentId);

        if (! $commitment || ! $commitment->canReceiveReminders() || ! $commitment->next_reminder_at) {
            return;
        }

        $scheduledFor = $commitment->next_reminder_at->copy()->startOfMinute();

        $created = false;

        DB::transaction(function () use ($commitment, $scheduledFor, &$created): void {
            $dispatch = ReminderDispatch::query()->firstOrCreate(
                [
                    'commitment_id' => $commitment->id,
                    'scheduled_for' => $scheduledFor,
                ],
            );

            $created = $dispatch->wasRecentlyCreated;
        });

        if (! $created) {
            return;
        }

        $periodStart = $commitment->starts_on->copy()->startOfDay();
        $periodEnd = $commitment->ends_on->copy()->endOfDay();

        if ($periodEnd->greaterThan(now())) {
            $periodEnd = now();
        }

        $mantraPeriodPrayerRequests = PrayerRequest::query()
            ->with('mantra')
            ->publiclyVisible()
            ->where('mantra_id', $commitment->mantra_id)
            ->whereBetween('approved_at', [$periodStart, $periodEnd])
            ->latest('approved_at')
            ->orderByDesc('id')
            ->get();

        $todaysPrayerRequests = PrayerRequest::query()
            ->with('mantra')
            ->publiclyVisible()
            ->whereDate('approved_at', now()->toDateString())
            ->whereNotIn('id', $mantraPeriodPrayerRequests->pluck('id'))
            ->orderedForChosenMantra($commitment->mantra_id)
            ->get();

        $log = EmailLog::query()->create([
            'type' => 'reminder',
            'recipient_hash' => $commitment->email_hash,
            'subject' => 'Your daily mantra practice',
            'status' => EmailLogStatus::Queued,
            'related_type' => $commitment->getMorphClass(),
            'related_id' => $commitment->id,
        ]);

        try {
            Mail::to($commitment->email)->send(new CommitmentReminderMail($commitment, $mantraPeriodPrayerRequests, $todaysPrayerRequests));

            $log->update([
                'status' => EmailLogStatus::Sent,
                'sent_at' => now(),
            ]);

            ReminderDispatch::query()
                ->where('commitment_id', $commitment->id)
                ->where('scheduled_for', $scheduledFor)
                ->update(['sent_at' => now()]);

            $commitment->last_reminder_sent_at = now();
            $commitment->next_reminder_at = $scheduler->nextReminderAt($commitment);
            $commitment->save();
        } catch (Throwable $exception) {
            $log->update([
                'status' => EmailLogStatus::Failed,
                'error' => $exception->getMessage(),
            ]);

            ReminderDispatch::query()
                ->where('commitment_id', $commitment->id)
                ->where('scheduled_for', $scheduledFor)
                ->delete();

            throw $exception;
        }
    }
}
