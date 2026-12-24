<?php

namespace App\Models;

use App\DedicationVisibility;
use Database\Factories\MeritDedicationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'prayer_request_id',
    'commitment_id',
    'mantra_id',
    'custom_mantra_name',
    'recitation_count',
    'message',
    'name',
    'visibility',
])]
class MeritDedication extends Model
{
    /** @use HasFactory<MeritDedicationFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'recitation_count' => 'integer',
            'visibility' => DedicationVisibility::class,
        ];
    }

    /**
     * @return BelongsTo<PrayerRequest, $this>
     */
    public function prayerRequest(): BelongsTo
    {
        return $this->belongsTo(PrayerRequest::class);
    }

    /**
     * @return BelongsTo<Commitment, $this>
     */
    public function commitment(): BelongsTo
    {
        return $this->belongsTo(Commitment::class);
    }

    /**
     * @return BelongsTo<Mantra, $this>
     */
    public function mantra(): BelongsTo
    {
        return $this->belongsTo(Mantra::class);
    }

    public function attribution(): string
    {
        if ($this->visibility === DedicationVisibility::Named && filled($this->name)) {
            return $this->name;
        }

        return 'Anonymous';
    }

    public function practiceName(): string
    {
        if ($this->mantra?->is_custom_option && filled($this->custom_mantra_name)) {
            return $this->custom_mantra_name;
        }

        return $this->mantra?->name ?? 'Practice';
    }

    public function offeringSummary(): string
    {
        $practice = $this->practiceName();
        $category = $this->mantra?->category;

        if ($category?->usesRecitationCount() && $this->recitation_count > 1) {
            return number_format($this->recitation_count).' recitations of '.$practice;
        }

        if ($category?->usesRecitationCount()) {
            return number_format($this->recitation_count).' recitation of '.$practice;
        }

        if ($this->recitation_count > 1) {
            return 'Offered '.$practice.' '.$this->recitation_count.' times';
        }

        return 'Offered '.$practice;
    }

    #[Scope]
    protected function unaffiliated(Builder $query): Builder
    {
        return $query->whereNull('prayer_request_id');
    }
}
