<?php

namespace App\Models;

use App\MantraSection;
use App\PracticeCategory;
use Database\Factories\MantraFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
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
    'category',
    'image_path',
    'is_custom_option',
    'is_website_supplied',
    'custom_practice_id',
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
            'is_website_supplied' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'section' => MantraSection::class,
            'category' => PracticeCategory::class,
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return BelongsTo<CustomPractice, $this>
     */
    public function customPractice(): BelongsTo
    {
        return $this->belongsTo(CustomPractice::class);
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

    #[Scope]
    protected function websiteSupplied(Builder $query): Builder
    {
        return $query->where('is_website_supplied', true);
    }

    #[Scope]
    protected function userGenerated(Builder $query): Builder
    {
        return $query->where('is_website_supplied', false)->whereNotNull('custom_practice_id');
    }

    public function requiresTransmissionNote(): bool
    {
        return $this->section === MantraSection::Transmission;
    }

    public function isDailyPractice(): bool
    {
        return $this->category === PracticeCategory::Daily;
    }

    public function usesRecitationCount(): bool
    {
        return $this->category?->usesRecitationCount() ?? true;
    }

    /**
     * Website practices first, then user-generated practices ordered by likes.
     *
     * @return Collection<int, Mantra>
     */
    public static function commitmentOptions(): Collection
    {
        $websiteMantras = static::query()
            ->active()
            ->websiteSupplied()
            ->where('category', '!=', PracticeCategory::Daily)
            ->ordered()
            ->get()
            ->sortBy(fn (Mantra $mantra): string => sprintf(
                '%d-%05d-%s',
                match ($mantra->category) {
                    PracticeCategory::Foundational => 0,
                    PracticeCategory::Offering => 1,
                    default => 2,
                },
                $mantra->sort_order,
                $mantra->name,
            ))
            ->values();

        $userMantras = CustomPractice::query()
            ->active()
            ->with('mantra')
            ->orderedByLikes()
            ->get()
            ->pluck('mantra')
            ->filter()
            ->values();

        return $websiteMantras->concat($userMantras);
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
