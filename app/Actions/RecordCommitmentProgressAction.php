<?php

namespace App\Actions;

use App\CommitmentStatus;
use App\Models\Commitment;
use App\Models\CommitmentProgress;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class RecordCommitmentProgressAction
{
    public function handle(Commitment $commitment, int $amount, ?string $note = null): CommitmentProgress
    {
        if ($amount < 1) {
            throw new InvalidArgumentException('Progress amount must be at least 1.');
        }

        if (in_array($commitment->status, [CommitmentStatus::Cancelled, CommitmentStatus::Completed], true)) {
            throw new InvalidArgumentException('This commitment can no longer receive progress.');
        }

        return DB::transaction(function () use ($commitment, $amount, $note): CommitmentProgress {
            $locked = Commitment::query()->whereKey($commitment->id)->lockForUpdate()->firstOrFail();

            $entry = $locked->progressEntries()->create([
                'amount' => $amount,
                'note' => $note,
                'recorded_at' => now(),
            ]);

            $locked->accumulated_count += $amount;

            if ($locked->tracksRecitations() && $locked->accumulated_count >= $locked->target_count) {
                $locked->status = CommitmentStatus::Completed;
                $locked->completed_at = now();
                $locked->next_reminder_at = null;
            }

            $locked->save();

            return $entry;
        });
    }
}
