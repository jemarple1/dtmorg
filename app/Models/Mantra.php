<?php

namespace App\Models;

use App\MantraSection;
use Database\Factories\MantraFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable([
    'uuid',
    'name',
    'slug',
    'transliteration',
    'description',
    'tradition_notes',
    'source_sutra',
    'reference_url',
    'youtube_url',
    'section',
    'image_path',
    'is_custom_option',
    'is_active',
    'sort_order',
])]
class Mantra extends Model
{
    /** @use HasFactory<MantraFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::creating(function (Mantra $mantra): void {
            $mantra->uuid ??= (string) Str::uuid();
            $mantra->slug ??= Str::slug($mantra->name);
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_custom_option' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'section' => MantraSection::class,
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return HasMany<Commitment, $this>
     */
    public function commitments(): HasMany
    {
        return $this->hasMany(Commitment::class);
    }

    /**
     * @return HasMany<PrayerRequest, $this>
     */
    public function prayerRequests(): HasMany
    {
        return $this->hasMany(PrayerRequest::class);
    }

    /**
     * @return HasMany<MeritDedication, $this>
     */
    public function dedications(): HasMany
    {
        return $this->hasMany(MeritDedication::class);
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    #[Scope]
    protected function ordered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function requiresTransmissionNote(): bool
    {
        return $this->section === MantraSection::Transmission;
    }

    public function youtubeVideoId(): ?string
    {
        if (! filled($this->youtube_url)) {
            return null;
        }

        if (preg_match('~(?:v=|youtu\.be/|embed/|live/)([A-Za-z0-9_-]{11})~', $this->youtube_url, $matches) !== 1) {
            return null;
        }

        return $matches[1];
    }
}
