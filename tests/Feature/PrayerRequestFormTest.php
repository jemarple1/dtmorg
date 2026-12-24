<?php

namespace Tests\Feature;

use App\Models\PrayerRequest;
use Tests\TestCase;

class PrayerRequestFormTest extends TestCase
{
    public function test_place_request_stores_the_place_name_as_the_title(): void
    {
        $this->post(route('prayer-requests.store'), [
            'subject_type' => 'place',
            'subject_name' => 'Ukraine',
            'need' => 'War',
            'intention_phrase' => 'Peace',
            'consent_to_publish' => '1',
        ])->assertRedirect(route('prayer-requests.received'));

        $prayerRequest = PrayerRequest::query()->where('title', 'Ukraine')->first();

        $this->assertNotNull($prayerRequest);
        $this->assertSame('place', $prayerRequest->subject_type?->value);
        $this->assertNull($prayerRequest->person_name);
        $this->assertSame('War', $prayerRequest->need);
        $this->assertSame('Peace', $prayerRequest->intention_phrase);
        $this->assertSame('', $prayerRequest->description);
        $this->assertNull($prayerRequest->mantra_id);
    }

    public function test_anonymous_request_clears_the_requester_name_and_email(): void
    {
        $this->post(route('prayer-requests.store'), [
            'subject_type' => 'person',
            'subject_name' => 'A friend',
            'need' => 'job loss',
            'intention_phrase' => 'Stability',
            'anonymous' => '1',
            'name' => 'Jordan Hale',
            'email' => 'jordan@example.com',
            'consent_to_publish' => '1',
        ])->assertRedirect(route('prayer-requests.received'));

        $prayerRequest = PrayerRequest::query()->where('title', 'A friend')->first();

        $this->assertNotNull($prayerRequest);
        $this->assertNull($prayerRequest->name);
        $this->assertNull($prayerRequest->email);
        $this->assertSame('anonymous', $prayerRequest->display_preference);
    }

    public function test_death_date_is_required_when_the_person_has_died(): void
    {
        $this->from(route('prayer-requests.create'))
            ->post(route('prayer-requests.store'), [
                'subject_type' => 'person',
                'subject_name' => 'Devin P Donovan',
                'need' => 'overdosed',
                'intention_phrase' => 'Rebirth in Sukhavati',
                'has_died' => '1',
                'consent_to_publish' => '1',
            ])
            ->assertRedirect(route('prayer-requests.create'))
            ->assertSessionHasErrors([
                'passed_on' => 'Please enter the date they passed away.',
            ]);
    }

    public function test_need_must_stay_short(): void
    {
        $this->from(route('prayer-requests.create'))
            ->post(route('prayer-requests.store'), [
                'subject_type' => 'person',
                'subject_name' => 'A friend',
                'need' => 'This reason is much longer than forty characters.',
                'intention_phrase' => 'Healing',
                'consent_to_publish' => '1',
            ])
            ->assertRedirect(route('prayer-requests.create'))
            ->assertSessionHasErrors([
                'need' => 'Please keep the reason to 40 characters or fewer.',
            ]);
    }

    public function test_group_request_can_include_a_location(): void
    {
        $this->post(route('prayer-requests.store'), [
            'subject_type' => 'group',
            'subject_name' => 'A hospital staff',
            'need' => 'exhaustion',
            'intention_phrase' => 'Rest',
            'location' => 'Santa Fe',
            'consent_to_publish' => '1',
        ])->assertRedirect(route('prayer-requests.received'));

        $this->assertDatabaseHas('prayer_requests', [
            'title' => 'A hospital staff',
            'location' => 'Santa Fe',
        ]);
    }

    public function test_place_request_does_not_keep_a_location(): void
    {
        $this->post(route('prayer-requests.store'), [
            'subject_type' => 'place',
            'subject_name' => 'Ukraine',
            'need' => 'War',
            'intention_phrase' => 'Peace',
            'location' => 'Eastern Europe',
            'consent_to_publish' => '1',
        ])->assertRedirect(route('prayer-requests.received'));

        $prayerRequest = PrayerRequest::query()->where('title', 'Ukraine')->first();

        $this->assertNotNull($prayerRequest);
        $this->assertNull($prayerRequest->location);
    }
}
