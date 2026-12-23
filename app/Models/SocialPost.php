<?php

namespace App\Models;

use App\SocialPostStatus;
use Database\Factories\SocialPostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable([
    'uuid',
    'slug',
    'title',
    'content',
    'image_path',
    'external_url',
    'status',
    'is_featured',
    'queue_position',
    'scheduled_for',
    'published_at',
])]
class SocialPost extends Model
{
    /** @use HasFactory<SocialPostFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::creating(function (SocialPost $post): void {
            $post->uuid ??= (string) Str::uuid();
            $post->slug ??= Str::slug($post->title).'-'.Str::lower(Str::random(6));
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => SocialPostStatus::class,
            'is_featured' => 'boolean',
            'queue_position' => 'integer',
            'scheduled_for' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return HasMany<SocialPostPublication, $this>
     */
    public function publications(): HasMany
    {
        return $this->hasMany(SocialPostPublication::class);
    }

    public function isPublished(): bool
    {
        return $this->status === SocialPostStatus::Published && $this->published_at !== null;
    }

    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query
            ->where('status', SocialPostStatus::Published)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
}
