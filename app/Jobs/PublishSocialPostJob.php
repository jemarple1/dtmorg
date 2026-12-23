<?php

namespace App\Jobs;

use App\Models\SocialPost;
use App\Services\SocialPublisher;
use App\SocialPostStatus;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class PublishSocialPostJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $socialPostId) {}

    public function handle(SocialPublisher $publisher): void
    {
        $post = SocialPost::query()->find($this->socialPostId);

        if (! $post) {
            return;
        }

        if ($post->status === SocialPostStatus::Published) {
            return;
        }

        if ($post->status === SocialPostStatus::Scheduled && $post->scheduled_for?->isFuture()) {
            return;
        }

        $publisher->publish($post);
    }
}
