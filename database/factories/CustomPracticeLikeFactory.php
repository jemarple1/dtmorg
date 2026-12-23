<?php

namespace Database\Factories;

use App\Models\CustomPractice;
use App\Models\CustomPracticeLike;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CustomPracticeLike>
 */
class CustomPracticeLikeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'custom_practice_id' => CustomPractice::factory(),
            'liker_key' => 'guest:'.Str::uuid(),
        ];
    }
}
