<?php

namespace Database\Factories;

use App\Models\Commitment;
use App\Models\CommitmentAdjustment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CommitmentAdjustment>
 */
class CommitmentAdjustmentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'commitment_id' => Commitment::factory(),
            'previous_total' => 100,
            'new_total' => 80,
            'reason' => 'Correction after a counting error.',
        ];
    }
}
