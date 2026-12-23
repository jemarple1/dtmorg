<?php

namespace Tests\Feature;

use App\Mail\CommitmentConfirmationMail;
use App\Models\Commitment;
use App\Models\Mantra;
use App\ReminderFrequency;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CommitmentCreationTest extends TestCase
{
    public function test_visitor_can_create_a_commitment_without_an_account(): void
    {
        Mail::fake();
        $mantra = Mantra::factory()->create();

        $response = $this->post(route('commitments.store'), [
            'email' => 'practitioner@example.com',
            'mantra_id' => $mantra->id,
            'amount_preset' => '10000',
            'starts_on' => now()->toDateString(),
            'timeframe' => '30',
            'timezone' => 'UTC',
            'dedication_intention' => 'For the benefit of all beings',
            'receive_prayer_requests' => '1',
        ]);

        $response->assertRedirect(route('commitments.confirmation'));
        $this->assertDatabaseCount('commitments', 1);
        $commitment = Commitment::query()->first();
        $this->assertSame(10000, $commitment->target_count);
        $this->assertSame(ReminderFrequency::Daily, $commitment->reminder_frequency);
        $this->assertTrue($commitment->receive_prayer_requests);
        Mail::assertQueued(CommitmentConfirmationMail::class);
    }

    public function test_commitment_requires_an_email_address(): void
    {
        $mantra = Mantra::factory()->create();

        $this->from(route('mantras.show', $mantra))
            ->post(route('commitments.store'), [
                'mantra_id' => $mantra->id,
                'amount_preset' => '100',
                'starts_on' => now()->toDateString(),
                'timeframe' => '7',
                'timezone' => 'UTC',
            ])
            ->assertRedirect(route('mantras.show', $mantra))
            ->assertSessionHasErrors('email');
    }

    public function test_mantra_page_contains_the_commitment_form_for_that_mantra(): void
    {
        $mantra = Mantra::factory()->create(['name' => 'Avalokiteshvara mantra']);

        $this->get(route('mantras.show', $mantra))
            ->assertOk()
            ->assertSee('Avalokiteshvara mantra')
            ->assertSee('Make this commitment')
            ->assertSee('Dedicate the merit & read the prayer request list')
            ->assertSee('Confirm you did so')
            ->assertSee('Prayer requests for Avalokiteshvara mantra during this commitment')
            ->assertSee('Every prayer request submitted that day')
            ->assertSee('amount_slider', false)
            ->assertDontSee('Reminder emails')
            ->assertDontSee('Choose a mantra');
    }

    public function test_commitment_start_page_sends_visitors_to_the_mantra_library(): void
    {
        $this->get(route('commitments.create'))
            ->assertRedirect(route('mantras.index'));
    }
}
