<?php

namespace App\Jobs;

use App\EmailLogStatus;
use App\Mail\PrayerRequestDailyReportMail;
use App\Models\EmailLog;
use App\Models\PrayerRequest;
use App\Services\CommitmentTokenService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendPrayerRequestDailyReportJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public int $prayerRequestId,
        public string $reportDate,
    ) {}

    public function handle(): void
    {
        $reportDate = Carbon::parse($this->reportDate)->startOfDay();
        $claimed = false;
        $previousReportOn = null;

        $prayerRequest = DB::transaction(function () use ($reportDate, &$claimed, &$previousReportOn): ?PrayerRequest {
            $prayerRequest = PrayerRequest::query()->whereKey($this->prayerRequestId)->lockForUpdate()->first();

            if (! $prayerRequest || ! $prayerRequest->canReceiveDedicationReports()) {
                return null;
            }

            if ($prayerRequest->last_dedication_report_on?->toDateString() === $reportDate->toDateString()) {
                return null;
            }

            $previousReportOn = $prayerRequest->last_dedication_report_on?->toDateString();
            $prayerRequest->last_dedication_report_on = $reportDate->toDateString();
            $prayerRequest->save();
            $claimed = true;

            return $prayerRequest;
        });

        if (! $claimed || ! $prayerRequest) {
            return;
        }

        $dailyCount = $prayerRequest->dedicatedRecitationsOn($reportDate);
        $totalCount = $prayerRequest->dedicatedRecitations();

        $log = EmailLog::query()->create([
            'type' => 'prayer_dedication_report',
            'recipient_hash' => CommitmentTokenService::hashEmail($prayerRequest->email),
            'subject' => 'Mantras dedicated toward your prayer request',
            'status' => EmailLogStatus::Queued,
            'related_type' => $prayerRequest->getMorphClass(),
            'related_id' => $prayerRequest->id,
        ]);

        try {
            Mail::to($prayerRequest->email)->send(new PrayerRequestDailyReportMail(
                $prayerRequest,
                $reportDate,
                $dailyCount,
                $totalCount,
            ));

            $log->update([
                'status' => EmailLogStatus::Sent,
                'sent_at' => now(),
            ]);
        } catch (Throwable $exception) {
            $log->update([
                'status' => EmailLogStatus::Failed,
                'error' => $exception->getMessage(),
            ]);

            $prayerRequest->update([
                'last_dedication_report_on' => $previousReportOn,
            ]);

            throw $exception;
        }
    }
}
