<?php

namespace Database\Factories;

use App\MantraSection;
use App\Models\Mantra;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Mantra>
 */
class MantraFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'uuid' => (string) Str::uuid(),
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('###'),
            'transliteration' => $name,
            'description' => fake()->sentence(),
            'tradition_notes' => fake()->sentence(),
            'section' => MantraSection::Open,
            'is_custom_option' => false,
            'is_website_supplied' => true,
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 50),
        ];
    }

    public function customOption(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Other / Custom Mantra',
            'slug' => 'other-custom-mantra',
            'is_custom_option' => true,
            'sort_order' => 99,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
