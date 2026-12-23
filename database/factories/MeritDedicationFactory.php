<?php

namespace Database\Factories;

use App\DedicationVisibility;
use App\Models\Mantra;
use App\Models\MeritDedication;
use App\Models\PrayerRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MeritDedication>
 */
class MeritDedicationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'prayer_request_id' => PrayerRequest::factory()->approved(),
            'mantra_id' => Mantra::factory(),
            'recitation_count' => fake()->numberBetween(7, 108),
            'message' => fake()->optional()->sentence(),
            'visibility' => DedicationVisibility::Anonymous,
        ];
    }
}
