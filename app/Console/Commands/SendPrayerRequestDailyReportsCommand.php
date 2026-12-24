<?php

namespace App\Console\Commands;

use App\Jobs\SendPrayerRequestDailyReportJob;
use App\Models\PrayerRequest;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('prayer-requests:send-daily-reports')]
#[Description('Email prayer-request submitters the previous day\'s dedicated recitation counts')]
class SendPrayerRequestDailyReportsCommand extends Command
{
    public function handle(): int
    {
        $reportDate = now()->subDay()->toDateString();
        $count = 0;

        PrayerRequest::query()
            ->dueForDedicationReport($reportDate)
            ->orderBy('id')
            ->chunkById(100, function ($prayerRequests) use ($reportDate, &$count): void {
                foreach ($prayerRequests as $prayerRequest) {
                    SendPrayerRequestDailyReportJob::dispatchSync($prayerRequest->id, $reportDate);
                    $count++;
                }
            });

        $this->info("Sent {$count} prayer request dedication report(s).");

        return self::SUCCESS;
    }
}
