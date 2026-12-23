<?php

namespace App\Models;

use Database\Factories\CommitmentAdjustmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['commitment_id', 'previous_total', 'new_total', 'reason'])]
class CommitmentAdjustment extends Model
{
    /** @use HasFactory<CommitmentAdjustmentFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'previous_total' => 'integer',
            'new_total' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Commitment, $this>
     */
    public function commitment(): BelongsTo
    {
        return $this->belongsTo(Commitment::class);
    }
}
