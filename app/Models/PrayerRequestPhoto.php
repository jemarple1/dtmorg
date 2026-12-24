<?php

namespace App\Models;

use Database\Factories\PrayerRequestPhotoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'prayer_request_id',
    'mime',
    'data',
])]
#[Hidden(['data'])]
class PrayerRequestPhoto extends Model
{
    /** @use HasFactory<PrayerRequestPhotoFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<PrayerRequest, $this>
     */
    public function prayerRequest(): BelongsTo
    {
        return $this->belongsTo(PrayerRequest::class);
    }

    public function binary(): string
    {
        return (string) base64_decode($this->data, true);
    }
}
