<?php

namespace Tests\Feature;

use App\Mail\CommitmentConfirmationMail;
use App\Models\Commitment;
use App\Models\Mantra;
use App\Models\PrayerRequest;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class DedicatePracticeTest extends TestCase
{
    public function test_dedicate_page_lists_daily_foundational_offering_and_mantra_practices_in_order(): void
    {
        $response = $this->get(route('dedicate.index'))->assertOk();

        $response->assertSeeInOrder([
            'Dedicate your daily practice',
            'Foundational practices',
            'Refuge',
            'Bodhicitta',
            'Tonglen',
            'Offering practices',
            'Offering lamps',
            'Prayer flags',
            'Sang and incense',
            'Mantras and community practices',
            'Sūtra of Boundless Life',
        ]);
    }

    public function test_daily_practice_page_asks_for_name_and_email(): void
    {
        $practice = Mantra::query()->where('slug', 'dedicate-daily-practice')->firstOrFail();

        $this->get(route('dedicate.show', $practice))
            ->assertOk()
            ->assertSee('Dedicate your daily practice')
            ->assertSee('Receive the prayer list daily')
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false);
    }

    public function test_daily_practice_signup_requires_name_and_email(): void
    {
        $this->from(route('dedicate.show', 'dedicate-daily-practice'))
            ->post(route('dedicate.daily.store'), [])
            ->assertRedirect(route('dedicate.show', 'dedicate-daily-practice'))
            ->assertSessionHasErrors([
                'name' => 'Please enter your name.',
                'email' => 'Please enter your email so we can send the prayer list each day.',
            ]);
    }

    public function test_daily_practice_signup_creates_a_commitment_and_sends_confirmation(): void
    {
        Mail::fake();

        $this->post(route('dedicate.daily.store'), [
            'name' => 'Jordan Hale',
            'email' => 'jordan@example.com',
            'timezone' => 'America/New_York',
        ])->assertRedirect(route('commitments.confirmation'));

        $this->assertDatabaseCount('commitments', 1);
        $commitment = Commitment::query()->first();
        $this->assertNotNull($commitment);
        $this->assertSame('Jordan Hale', $commitment->name);
        $this->assertSame('jordan@example.com', $commitment->email);
        $this->assertTrue($commitment->receive_prayer_requests);
        $this->assertSame(0, $commitment->target_count);
        $this->assertTrue($commitment->isDailyPractice());
        Mail::assertSent(CommitmentConfirmationMail::class, function (CommitmentConfirmationMail $mail): bool {
            $mail->assertDontSeeInHtml('recitations');
            $mail->assertDontSeeInHtml('Daily target');
            $mail->assertSeeInHtml('entire prayer list');

            return true;
        });

        $this->followingRedirects()
            ->get(route('commitments.confirmation'))
            ->assertOk()
            ->assertSee('Your daily practice list is ready.')
            ->assertDontSee('Daily target')
            ->assertDontSee('recitations');
    }

    public function test_daily_practice_confirm_link_records_the_practice_without_a_recitation_count(): void
    {
        $practice = Mantra::query()->where('slug', 'dedicate-daily-practice')->firstOrFail();
        $commitment = Commitment::factory()->create([
            'mantra_id' => $practice->id,
            'target_count' => 0,
            'accumulated_count' => 0,
            'starts_on' => now()->toDateString(),
            'ends_on' => now()->addYear()->subDay()->toDateString(),
        ]);

        $url = URL::temporarySignedRoute(
            'commitments.confirm.signed',
            now()->addDay(),
            ['commitment' => $commitment->uuid],
        );

        $this->get($url)
            ->assertOk()
            ->assertSee('Today’s practice is confirmed.')
            ->assertSee('Your daily practice has been dedicated toward the prayer requests.')
            ->assertDontSee('recitations');

        $this->assertSame(1, $commitment->fresh()->accumulated_count);
        $this->assertFalse($commitment->fresh()->isComplete());
    }

    public function test_practice_page_shows_todays_prayer_requests_as_dedication_text(): void
    {
        $practice = Mantra::query()->where('slug', 'tonglen')->firstOrFail();
        PrayerRequest::factory()->approved()->create([
            'title' => 'Mira',
            'person_name' => 'Mira',
            'need' => 'illness',
            'intention_phrase' => 'Healing',
            'description' => 'Please include Mira in your practice.',
        ]);
        PrayerRequest::factory()->pending()->create([
            'title' => 'Unpublished request',
        ]);

        $this->get(route('dedicate.show', $practice))
            ->assertOk()
            ->assertSee('Prayer requests for dedication today')
            ->assertSee('By this practice of Tonglen')
            ->assertSee('Mira, illness, Healing')
            ->assertDontSee('Please include Mira in your practice.')
            ->assertDontSee('Requested practice or recitation')
            ->assertDontSee('Unpublished request')
            ->assertSee('Confirm dedication');
    }

    public function test_confirming_a_practice_records_it_under_each_prayer_request(): void
    {
        $practice = Mantra::query()->where('slug', 'tonglen')->firstOrFail();
        $first = PrayerRequest::factory()->approved()->create(['title' => 'Healing for Mira', 'person_name' => null]);
        $second = PrayerRequest::factory()->approved()->create(['title' => 'Safe travel for a friend']);

        $this->post(route('dedicate.store', $practice), [
            'visibility' => 'anonymous',
        ])->assertRedirect(route('dedicate.offered', $practice));

        $this->assertDatabaseHas('merit_dedications', [
            'prayer_request_id' => $first->id,
            'mantra_id' => $practice->id,
            'recitation_count' => 1,
        ]);
        $this->assertDatabaseHas('merit_dedications', [
            'prayer_request_id' => $second->id,
            'mantra_id' => $practice->id,
            'recitation_count' => 1,
        ]);

        $this->get(route('dedicate.offered', $practice))
            ->assertOk()
            ->assertSee('You offered Tonglen')
            ->assertSee('Healing for Mira')
            ->assertSee('Safe travel for a friend')
            ->assertSee('Offered Tonglen');

        $this->get(route('prayer-requests.show', $first))
            ->assertOk()
            ->assertSee('Offered Tonglen');
    }

    public function test_prayer_request_form_can_ask_for_a_certain_recitation(): void
    {
        $this->get(route('prayer-requests.create'))
            ->assertOk()
            ->assertSee('Requested practice or recitation')
            ->assertSee('Requested recitation or offering count')
            ->assertSee('Tonglen')
            ->assertSee('Offering lamps');
    }

    public function test_inactive_practice_dedication_page_returns_not_found(): void
    {
        $practice = Mantra::factory()->inactive()->create();

        $this->get(route('dedicate.show', $practice))->assertNotFound();
    }
}
