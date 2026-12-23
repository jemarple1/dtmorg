<?php

namespace Database\Seeders;

use App\Models\Mantra;
use App\Models\PrayerRequest;
use App\Models\SocialPost;
use App\PrayerIntention;
use App\PrayerRequestStatus;
use App\SocialPostStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $medicine = Mantra::query()->where('slug', 'medicine-buddha-mantra')->first();
        $heart = Mantra::query()->where('slug', 'heart-sutra-mantra')->first();

        if ($medicine) {
            PrayerRequest::query()->updateOrCreate(
                ['slug' => 'healing-and-wellbeing'],
                [
                    'uuid' => (string) Str::uuid(),
                    'title' => 'Healing and wellbeing',
                    'description' => 'A request for prayers and mantra practice for someone recovering from illness, and for all who care for them.',
                    'intention' => PrayerIntention::LovedOneSickOrDying,
                    'mantra_id' => $medicine->id,
                    'display_preference' => 'anonymous',
                    'consent_to_publish' => true,
                    'status' => PrayerRequestStatus::Approved,
                    'approved_at' => now()->subDay(),
                    'is_featured' => true,
                ],
            );
        }

        if ($heart && ! $medicine) {
            PrayerRequest::query()->updateOrCreate(
                ['slug' => 'healing-and-wellbeing'],
                [
                    'uuid' => (string) Str::uuid(),
                    'title' => 'Healing and wellbeing',
                    'description' => 'A request for prayers and mantra practice for someone recovering from illness, and for all who care for them.',
                    'intention' => PrayerIntention::Healing,
                    'mantra_id' => $heart->id,
                    'display_preference' => 'anonymous',
                    'consent_to_publish' => true,
                    'status' => PrayerRequestStatus::Approved,
                    'approved_at' => now()->subDay(),
                    'is_featured' => true,
                ],
            );
        }

        SocialPost::query()->updateOrCreate(
            ['slug' => 'welcome-to-the-practice-field'],
            [
                'uuid' => (string) Str::uuid(),
                'title' => 'Welcome to the practice field',
                'content' => "This community is non-sectarian and open to all within the Vajrayana tradition.\n\nMantra practices here are taken from the sutras primarily, but one can use whatever text one practices regularly.\n\nAccumulate virtue, dedicate the merit, and benefit all beings. You may make a personal commitment, request prayers, or dedicate practice already underway.",
                'status' => SocialPostStatus::Published,
                'is_featured' => true,
                'published_at' => now()->subHours(3),
            ],
        );
    }
}
