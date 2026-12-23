<?php

namespace App\Console\Commands;

use App\Jobs\PublishSocialPostJob;
use App\Models\SocialPost;
use App\SocialPostStatus;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('posts:publish-scheduled')]
#[Description('Publish scheduled and queued community updates')]
class PublishScheduledPostsCommand extends Command
{
    public function handle(): int
    {
        $scheduled = SocialPost::query()
            ->where('status', SocialPostStatus::Scheduled)
            ->whereNotNull('scheduled_for')
            ->where('scheduled_for', '<=', now())
            ->orderBy('scheduled_for')
            ->get();

        foreach ($scheduled as $post) {
            PublishSocialPostJob::dispatch($post->id);
        }

        $queued = SocialPost::query()
            ->where('status', SocialPostStatus::Queued)
            ->orderBy('queue_position')
            ->orderBy('id')
            ->first();

        if ($queued) {
            PublishSocialPostJob::dispatch($queued->id);
        }

        $this->info('Scheduled publishing complete.');

        return self::SUCCESS;
    }
}
