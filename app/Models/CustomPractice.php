<?php

namespace App\Models;

use Database\Factories\CustomPracticeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

#[Fillable([
    'uuid',
    'user_id',
    'title',
    'slug',
    'description',
    'practice_text',
    'requires_transmission',
    'is_active',
])]
class CustomPractice extends Model
{
    /** @use HasFactory<CustomPracticeFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::creating(function (CustomPractice $practice): void {
            $practice->uuid ??= (string) Str::uuid();
            $practice->slug ??= Str::slug($practice->title);
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'requires_transmission' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<CustomPracticeLike, $this>
     */
    public function likes(): HasMany
    {
        return $this->hasMany(CustomPracticeLike::class);
    }

    /**
     * @return HasOne<Mantra, $this>
     */
    public function mantra(): HasOne
    {
        return $this->hasOne(Mantra::class);
    }

    #[Scope]
    protected function orderedByLikes(Builder $query): Builder
    {
        return $query->withCount('likes')->orderByDesc('likes_count')->orderBy('title');
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function likedBy(?string $likerKey): bool
    {
        if ($likerKey === null) {
            return false;
        }

        if (array_key_exists('liked_by_visitor', $this->attributes)) {
            return (bool) $this->attributes['liked_by_visitor'];
        }

        return $this->likes()->where('liker_key', $likerKey)->exists();
    }
}
