<?php

namespace Database\Factories;

use App\Models\Mantra;
use App\Models\PrayerRequest;
use App\PrayerIntention;
use App\PrayerRequestStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PrayerRequest>
 */
class PrayerRequestFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'uuid' => (string) Str::uuid(),
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('###'),
            'title' => rtrim($title, '.'),
            'need' => null,
            'description' => fake()->paragraph(),
            'intention' => PrayerIntention::Healing,
            'intention_phrase' => null,
            'mantra_id' => Mantra::factory(),
            'display_preference' => 'anonymous',
            'consent_to_publish' => true,
            'status' => PrayerRequestStatus::Pending,
            'is_featured' => false,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PrayerRequestStatus::Approved,
            'approved_at' => now(),
            'consent_to_publish' => true,
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PrayerRequestStatus::Pending,
            'approved_at' => null,
        ]);
    }
}
