<?php

namespace Database\Factories;

use App\Models\SocialPost;
use App\SocialPostStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<SocialPost>
 */
class SocialPostFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(5);

        return [
            'uuid' => (string) Str::uuid(),
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('###'),
            'title' => rtrim($title, '.'),
            'content' => fake()->paragraphs(2, true),
            'status' => SocialPostStatus::Draft,
            'is_featured' => false,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SocialPostStatus::Published,
            'published_at' => now()->subHour(),
        ]);
    }

    public function scheduled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SocialPostStatus::Scheduled,
            'scheduled_for' => now()->subMinute(),
        ]);
    }
}
