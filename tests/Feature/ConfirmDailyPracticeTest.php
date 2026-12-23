<?php

namespace Tests\Feature;

use App\Models\Commitment;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ConfirmDailyPracticeTest extends TestCase
{
    public function test_signed_confirm_page_shows_the_suggested_amount_without_recording_progress(): void
    {
        $commitment = Commitment::factory()->create([
            'target_count' => 3000,
            'accumulated_count' => 0,
            'starts_on' => now()->toDateString(),
            'ends_on' => now()->addDays(29)->toDateString(),
        ]);

        $url = URL::temporarySignedRoute(
            'commitments.confirm.signed',
            now()->addDay(),
            ['commitment' => $commitment->uuid],
        );

        $this->get($url)
            ->assertOk()
            ->assertSee('Confirm today\'s practice')
            ->assertSee('The suggested amount is 100')
            ->assertSee('value="100"', false);

        $this->assertSame(0, $commitment->fresh()->accumulated_count);
    }

    public function test_practitioner_can_confirm_a_different_amount_from_the_daily_email(): void
    {
        $commitment = Commitment::factory()->create([
            'target_count' => 3000,
            'accumulated_count' => 0,
        ]);

        $url = URL::temporarySignedRoute(
            'commitments.confirm.store.signed',
            now()->addDay(),
            ['commitment' => $commitment->uuid],
        );

        $this->from(URL::temporarySignedRoute(
            'commitments.confirm.signed',
            now()->addDay(),
            ['commitment' => $commitment->uuid],
        ))->post($url, [
            'amount' => 250,
        ])->assertRedirect();

        $this->assertSame(250, $commitment->fresh()->accumulated_count);
        $this->assertDatabaseHas('commitment_progress', [
            'commitment_id' => $commitment->id,
            'amount' => 250,
        ]);
    }

    public function test_unsigned_confirm_page_is_forbidden(): void
    {
        $commitment = Commitment::factory()->create();

        $this->get(route('commitments.confirm.signed', $commitment->uuid))
            ->assertForbidden();
    }

    public function test_confirm_amount_is_required(): void
    {
        $commitment = Commitment::factory()->create();

        $url = URL::temporarySignedRoute(
            'commitments.confirm.store.signed',
            now()->addDay(),
            ['commitment' => $commitment->uuid],
        );

        $this->from(URL::temporarySignedRoute(
            'commitments.confirm.signed',
            now()->addDay(),
            ['commitment' => $commitment->uuid],
        ))->post($url, [])
            ->assertRedirect()
            ->assertSessionHasErrors(['amount' => 'Please confirm how many mantras you recited.']);

        $this->assertSame(0, $commitment->fresh()->accumulated_count);
    }
}
