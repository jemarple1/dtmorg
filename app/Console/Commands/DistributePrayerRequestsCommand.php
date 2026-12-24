<?php

namespace App\Console\Commands;

use App\Jobs\SendPrayerRequestNotificationJob;
use App\Models\PrayerRequest;
use App\PrayerRequestStatus;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('prayer-requests:distribute')]
#[Description('Send approved prayer requests to opted-in practitioners')]
class DistributePrayerRequestsCommand extends Command
{
    public function handle(): int
    {
        $requests = PrayerRequest::query()
            ->where('status', PrayerRequestStatus::Approved)
            ->where('consent_to_publish', true)
            ->whereNull('distributed_at')
            ->orderBy('approved_at')
            ->limit(5)
            ->get();

        foreach ($requests as $request) {
            SendPrayerRequestNotificationJob::dispatchSync($request->id);
        }

        $this->info('Sent '.$requests->count().' prayer request distribution(s).');

        return self::SUCCESS;
    }
}
