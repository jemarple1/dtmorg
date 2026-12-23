<?php

namespace App\Services;

use App\Models\SocialPost;
use App\Models\SocialPostPublication;
use App\SocialPostStatus;
use Illuminate\Support\Facades\DB;

class SocialPublisher
{
    /**
     * Publish a post to the website and record external platform attempts.
     * External platforms are only marked published when an integration confirms success.
     */
    public function publish(SocialPost $post): SocialPost
    {
        return DB::transaction(function () use ($post): SocialPost {
            $post->update([
                'status' => SocialPostStatus::Published,
                'published_at' => $post->published_at ?? now(),
                'queue_position' => null,
            ]);

            SocialPostPublication::query()->updateOrCreate(
                [
                    'social_post_id' => $post->id,
                    'platform' => 'website',
                ],
                [
                    'status' => 'published',
                    'published_at' => now(),
                    'error' => null,
                ],
            );

            foreach (['facebook', 'instagram', 'x', 'threads'] as $platform) {
                SocialPostPublication::query()->firstOrCreate(
                    [
                        'social_post_id' => $post->id,
                        'platform' => $platform,
                    ],
                    [
                        'status' => 'not_configured',
                        'error' => 'External publishing is not configured for this platform.',
                    ],
                );
            }

            return $post->refresh();
        });
    }
}
