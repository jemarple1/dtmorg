<?php

namespace App\Actions;

use App\CommitmentStatus;
use App\Models\Commitment;
use App\Models\CommitmentAdjustment;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class AdjustCommitmentProgressAction
{
    public function handle(Commitment $commitment, int $newTotal, string $reason): CommitmentAdjustment
    {
        if ($newTotal < 0) {
            throw new InvalidArgumentException('The corrected total cannot be negative.');
        }

        if ($commitment->status === CommitmentStatus::Cancelled) {
            throw new InvalidArgumentException('A cancelled commitment cannot be adjusted.');
        }

        return DB::transaction(function () use ($commitment, $newTotal, $reason): CommitmentAdjustment {
            $locked = Commitment::query()->whereKey($commitment->id)->lockForUpdate()->firstOrFail();

            $adjustment = $locked->adjustments()->create([
                'previous_total' => $locked->accumulated_count,
                'new_total' => $newTotal,
                'reason' => $reason,
            ]);

            $locked->accumulated_count = $newTotal;

            if ($newTotal >= $locked->target_count) {
                $locked->status = CommitmentStatus::Completed;
                $locked->completed_at ??= now();
                $locked->next_reminder_at = null;
            } elseif ($locked->status === CommitmentStatus::Completed) {
                $locked->status = CommitmentStatus::Active;
                $locked->completed_at = null;
            }

            $locked->save();

            return $adjustment;
        });
    }
}
