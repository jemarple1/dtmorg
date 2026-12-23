<?php

namespace App\Models;

use Database\Factories\CommitmentProgressFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['commitment_id', 'amount', 'note', 'recorded_at'])]
class CommitmentProgress extends Model
{
    /** @use HasFactory<CommitmentProgressFactory> */
    use HasFactory;

    protected $table = 'commitment_progress';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'recorded_at' => 'datetime',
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
