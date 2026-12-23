<?php

namespace Database\Factories;

use App\Models\SocialPost;
use App\Models\SocialPostPublication;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SocialPostPublication>
 */
class SocialPostPublicationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'social_post_id' => SocialPost::factory(),
            'platform' => 'website',
            'status' => 'published',
            'published_at' => now(),
        ];
    }
}
