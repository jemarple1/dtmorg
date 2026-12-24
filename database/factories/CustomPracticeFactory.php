<?php

namespace Database\Factories;

use App\Models\CustomPractice;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CustomPractice>
 */
class CustomPracticeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'uuid' => (string) Str::uuid(),
            'user_id' => User::factory(),
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('###'),
            'description' => fake()->paragraph(),
            'practice_text' => fake()->sentence(),
            'requires_transmission' => false,
            'is_active' => true,
        ];
    }

    public function requiresTransmission(): static
    {
        return $this->state(fn (array $attributes) => [
            'requires_transmission' => true,
        ]);
    }
}
