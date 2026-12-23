<?php

namespace Tests\Feature;

use App\Models\SocialPost;
use App\SocialPostStatus;
use Tests\TestCase;

class SocialPostSchedulingTest extends TestCase
{
    public function test_due_scheduled_posts_are_published_to_the_website(): void
    {
        $this->freezeTime();
        $post = SocialPost::factory()->scheduled()->create([
            'title' => 'A note from the community',
        ]);

        $this->artisan('posts:publish-scheduled')->assertSuccessful();

        $post->refresh();
        $this->assertSame(SocialPostStatus::Published, $post->status);
        $this->get(route('community-updates.show', $post))->assertOk()->assertSee('A note from the community');
        $this->assertDatabaseHas('social_post_publications', [
            'social_post_id' => $post->id,
            'platform' => 'website',
            'status' => 'published',
        ]);
        $this->assertDatabaseHas('social_post_publications', [
            'social_post_id' => $post->id,
            'platform' => 'facebook',
            'status' => 'not_configured',
        ]);
    }
}
