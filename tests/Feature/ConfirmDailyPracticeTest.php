<?php

namespace Tests\Feature;

use App\Models\Commitment;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ConfirmDailyPracticeTest extends TestCase
{
    public function test_dedicate_link_confirms_todays_suggested_mantras(): void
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
            ->assertSee('Today’s mantras are confirmed.')
            ->assertSee('100 recitations have been recorded for today');

        $this->assertSame(100, $commitment->fresh()->accumulated_count);
        $this->assertDatabaseHas('commitment_progress', [
            'commitment_id' => $commitment->id,
            'amount' => 100,
        ]);
    }

    public function test_dedicate_link_does_not_record_the_same_day_twice(): void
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

        $this->get($url)->assertOk();
        $this->get($url)->assertOk();

        $this->assertSame(100, $commitment->fresh()->accumulated_count);
        $this->assertSame(1, $commitment->progressEntries()->count());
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

        $this->post($url, [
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

        $this->from(route('home'))->post($url, [])
            ->assertRedirect()
            ->assertSessionHasErrors(['amount' => 'Please confirm how many mantras you recited.']);

        $this->assertSame(0, $commitment->fresh()->accumulated_count);
    }
}
