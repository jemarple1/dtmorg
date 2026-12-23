<?php

namespace App\Console\Commands;

use App\Jobs\SendCommitmentReminderJob;
use App\Models\Commitment;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('reminders:send')]
#[Description('Queue due mantra commitment reminders')]
class SendDueRemindersCommand extends Command
{
    public function handle(): int
    {
        $count = 0;

        Commitment::query()
            ->dueForReminder()
            ->orderBy('id')
            ->chunkById(100, function ($commitments) use (&$count): void {
                foreach ($commitments as $commitment) {
                    SendCommitmentReminderJob::dispatch($commitment->id);
                    $count++;
                }
            });

        $this->info("Queued {$count} reminder(s).");

        return self::SUCCESS;
    }
}
