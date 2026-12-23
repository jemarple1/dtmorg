<?php

namespace Database\Factories;

use App\Models\Commitment;
use App\Models\CommitmentProgress;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CommitmentProgress>
 */
class CommitmentProgressFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'commitment_id' => Commitment::factory(),
            'amount' => fake()->numberBetween(10, 500),
            'note' => null,
            'recorded_at' => now(),
        ];
    }
}
