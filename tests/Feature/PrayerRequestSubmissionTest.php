<?php

namespace Tests\Feature;

use App\Models\Mantra;
use App\Models\PrayerRequest;
use App\PrayerRequestStatus;
use Tests\TestCase;

class PrayerRequestSubmissionTest extends TestCase
{
    public function test_prayer_request_is_stored_as_pending(): void
    {
        $mantra = Mantra::factory()->create();

        $this->post(route('prayer-requests.store'), [
            'title' => 'Healing for a friend',
            'description' => 'Please include them in your practice.',
            'intention' => 'healing',
            'mantra_id' => $mantra->id,
            'display_preference' => 'anonymous',
            'consent_to_publish' => '1',
            'email' => 'requester@example.com',
        ])->assertRedirect(route('prayer-requests.received'));

        $this->followingRedirects()
            ->get(route('prayer-requests.received'))
            ->assertOk()
            ->assertSee('we will email you how many mantras were dedicated toward it');

        $this->assertDatabaseHas('prayer_requests', [
            'title' => 'Healing for a friend',
            'status' => PrayerRequestStatus::Pending->value,
        ]);
    }

    public function test_recitation_goal_must_be_at_least_one(): void
    {
        $mantra = Mantra::factory()->create();

        $this->from(route('prayer-requests.create'))
            ->post(route('prayer-requests.store'), [
                'title' => 'Healing for a friend',
                'description' => 'Please include them in your practice.',
                'intention' => 'healing',
                'mantra_id' => $mantra->id,
                'display_preference' => 'anonymous',
                'consent_to_publish' => '1',
                'recitation_goal' => 0,
            ])
            ->assertRedirect(route('prayer-requests.create'))
            ->assertSessionHasErrors([
                'recitation_goal' => 'Please enter a recitation goal of at least 1.',
            ]);
    }

    public function test_pending_prayer_requests_are_not_public(): void
    {
        $prayerRequest = PrayerRequest::factory()->pending()->create([
            'slug' => 'private-pending-request',
        ]);

        $this->get(route('prayer-requests.show', $prayerRequest))->assertNotFound();
        $this->get(route('prayer-requests.index'))->assertDontSee($prayerRequest->title);
    }
}
