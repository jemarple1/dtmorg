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
        $this->post(route('prayer-requests.store'), [
            'subject_type' => 'person',
            'subject_name' => 'A friend',
            'need' => 'illness',
            'intention_phrase' => 'Healing',
            'description' => 'Please include them in your practice.',
            'consent_to_publish' => '1',
            'email' => 'requester@example.com',
        ])->assertRedirect(route('prayer-requests.received'));

        $this->followingRedirects()
            ->get(route('prayer-requests.received'))
            ->assertOk()
            ->assertSee('we will email you how many mantras were dedicated toward it');

        $this->assertDatabaseHas('prayer_requests', [
            'title' => 'A friend',
            'need' => 'illness',
            'intention_phrase' => 'Healing',
            'status' => PrayerRequestStatus::Pending->value,
        ]);
    }

    public function test_recitation_goal_must_be_at_least_one(): void
    {
        $this->from(route('prayer-requests.create'))
            ->post(route('prayer-requests.store'), [
                'subject_type' => 'person',
                'subject_name' => 'A friend',
                'need' => 'illness',
                'intention_phrase' => 'Healing',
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

    public function test_create_form_asks_for_the_subject_before_the_rest(): void
    {
        Mantra::factory()->create(['name' => 'Tonglen']);

        $this->get(route('prayer-requests.create'))
            ->assertOk()
            ->assertSee('Who or what is this for?')
            ->assertSee('A person')
            ->assertSee('A place')
            ->assertSee('A group or organization')
            ->assertSee('Why prayers are needed')
            ->assertSee('What are you praying for?')
            ->assertSee('Submit anonymously')
            ->assertSee('Preview')
            ->assertDontSee('>Title<', false);
    }
}
