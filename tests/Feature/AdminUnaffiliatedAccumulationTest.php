<?php

namespace Tests\Feature;

use App\Models\Commitment;
use App\Models\Mantra;
use App\Models\MeritDedication;
use App\Models\PrayerRequest;
use App\Models\User;
use Tests\TestCase;

class AdminUnaffiliatedAccumulationTest extends TestCase
{
    public function test_admin_can_view_unaffiliated_accumulations(): void
    {
        $admin = User::factory()->admin()->create();
        $mantra = Mantra::factory()->create(['name' => 'Green Tara mantra']);
        MeritDedication::factory()->create([
            'prayer_request_id' => null,
            'mantra_id' => $mantra->id,
            'recitation_count' => 108,
            'message' => 'For all who are ill.',
        ]);
        Commitment::factory()->create([
            'mantra_id' => $mantra->id,
            'accumulated_count' => 500,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.accumulations.index'))
            ->assertOk()
            ->assertSee('Unaffiliated mantra accumulations')
            ->assertSee('Green Tara mantra')
            ->assertSee('108')
            ->assertSee('500');
    }

    public function test_admin_can_link_an_unaffiliated_dedication_to_a_prayer_request(): void
    {
        $admin = User::factory()->admin()->create();
        $prayerRequest = PrayerRequest::factory()->approved()->create([
            'title' => 'Healing for a neighbor',
        ]);
        $dedication = MeritDedication::factory()->create([
            'prayer_request_id' => null,
            'mantra_id' => $prayerRequest->mantra_id,
            'recitation_count' => 108,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.accumulations.dedications.link', $dedication), [
                'prayer_request_id' => $prayerRequest->id,
            ])
            ->assertRedirect();

        $this->assertSame($prayerRequest->id, $dedication->fresh()->prayer_request_id);
        $this->assertSame(108, $prayerRequest->fresh()->dedicatedRecitations());
    }

    public function test_admin_can_link_unaffiliated_commitment_accumulations_to_a_prayer_request(): void
    {
        $admin = User::factory()->admin()->create();
        $prayerRequest = PrayerRequest::factory()->approved()->create();
        $commitment = Commitment::factory()->create([
            'mantra_id' => $prayerRequest->mantra_id,
            'accumulated_count' => 300,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.accumulations.commitments.link', $commitment), [
                'prayer_request_id' => $prayerRequest->id,
                'recitation_count' => 200,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('merit_dedications', [
            'commitment_id' => $commitment->id,
            'prayer_request_id' => $prayerRequest->id,
            'recitation_count' => 200,
        ]);
        $this->assertSame(200, $prayerRequest->fresh()->dedicatedRecitations());
        $this->assertSame(100, $commitment->fresh()->unaffiliatedAccumulations());
    }

    public function test_guest_is_redirected_from_unaffiliated_accumulations(): void
    {
        $this->get(route('admin.accumulations.index'))
            ->assertRedirect(route('login'));
    }

    public function test_member_cannot_link_unaffiliated_accumulations(): void
    {
        $member = User::factory()->create();
        $dedication = MeritDedication::factory()->create([
            'prayer_request_id' => null,
        ]);
        $prayerRequest = PrayerRequest::factory()->approved()->create();

        $this->actingAs($member)
            ->post(route('admin.accumulations.dedications.link', $dedication), [
                'prayer_request_id' => $prayerRequest->id,
            ])
            ->assertForbidden();

        $this->assertNull($dedication->fresh()->prayer_request_id);
    }

    public function test_already_linked_dedication_cannot_be_linked_again(): void
    {
        $admin = User::factory()->admin()->create();
        $originalRequest = PrayerRequest::factory()->approved()->create();
        $otherRequest = PrayerRequest::factory()->approved()->create();
        $dedication = MeritDedication::factory()->create([
            'prayer_request_id' => $originalRequest->id,
            'mantra_id' => $originalRequest->mantra_id,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.accumulations.dedications.link', $dedication), [
                'prayer_request_id' => $otherRequest->id,
            ])
            ->assertNotFound();

        $this->assertSame($originalRequest->id, $dedication->fresh()->prayer_request_id);
    }

    public function test_commitment_link_rejects_an_amount_above_the_remaining_unaffiliated_count(): void
    {
        $admin = User::factory()->admin()->create();
        $prayerRequest = PrayerRequest::factory()->approved()->create();
        $commitment = Commitment::factory()->create([
            'mantra_id' => $prayerRequest->mantra_id,
            'accumulated_count' => 50,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.accumulations.index'))
            ->post(route('admin.accumulations.commitments.link', $commitment), [
                'prayer_request_id' => $prayerRequest->id,
                'recitation_count' => 51,
            ])
            ->assertRedirect(route('admin.accumulations.index'))
            ->assertSessionHasErrors([
                'recitation_count' => 'That amount is more than the unaffiliated recitations remaining on this commitment.',
            ]);

        $this->assertDatabaseMissing('merit_dedications', [
            'commitment_id' => $commitment->id,
        ]);
    }

    public function test_link_requires_a_prayer_request(): void
    {
        $admin = User::factory()->admin()->create();
        $dedication = MeritDedication::factory()->create([
            'prayer_request_id' => null,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.accumulations.index'))
            ->post(route('admin.accumulations.dedications.link', $dedication), [])
            ->assertRedirect(route('admin.accumulations.index'))
            ->assertSessionHasErrors([
                'prayer_request_id' => 'Please choose a prayer request to link this dedication to.',
            ]);
    }

    public function test_unaffiliated_dedication_message_is_escaped(): void
    {
        $admin = User::factory()->admin()->create();
        MeritDedication::factory()->create([
            'prayer_request_id' => null,
            'message' => "<script>alert('xss')</script>",
        ]);

        $this->actingAs($admin)
            ->get(route('admin.accumulations.index'))
            ->assertOk()
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee("<script>alert('xss')</script>", false);
    }
}
