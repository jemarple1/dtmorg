<?php

namespace App\Models;

use Database\Factories\CustomPracticeLikeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'custom_practice_id',
    'liker_key',
])]
class CustomPracticeLike extends Model
{
    /** @use HasFactory<CustomPracticeLikeFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<CustomPractice, $this>
     */
    public function customPractice(): BelongsTo
    {
        return $this->belongsTo(CustomPractice::class);
    }
}
