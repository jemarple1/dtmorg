<?php

namespace Tests\Feature;

use App\Models\Commitment;
use App\Models\Mantra;
use App\Models\PrayerRequest;
use App\Models\User;
use App\PrayerRequestStatus;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MemberAccountTest extends TestCase
{
    public function test_guest_is_redirected_from_the_account_page(): void
    {
        $this->get(route('account'))->assertRedirect(route('login'));
    }

    public function test_signed_in_member_sees_their_commitments_and_prayer_requests(): void
    {
        $member = User::factory()->create();
        $mantra = Mantra::factory()->create(['name' => 'Heart Sutra Mantra']);
        Commitment::factory()->create([
            'user_id' => $member->id,
            'mantra_id' => $mantra->id,
        ]);
        PrayerRequest::factory()->create([
            'user_id' => $member->id,
            'mantra_id' => $mantra->id,
            'title' => 'Prayers for a project',
        ]);

        $this->actingAs($member)
            ->get(route('account'))
            ->assertOk()
            ->assertSee('Heart Sutra Mantra')
            ->assertSee('Prayers for a project');
    }

    public function test_member_cannot_open_another_members_commitment(): void
    {
        $member = User::factory()->create();
        $other = User::factory()->create();
        $commitment = Commitment::factory()->create(['user_id' => $other->id]);

        $this->actingAs($member)
            ->get(route('account.commitments.show', $commitment))
            ->assertNotFound();
    }

    public function test_member_can_record_progress_on_their_commitment(): void
    {
        $member = User::factory()->create();
        $commitment = Commitment::factory()->create([
            'user_id' => $member->id,
            'accumulated_count' => 10,
            'target_count' => 100,
        ]);

        $this->actingAs($member)
            ->post(route('account.commitments.progress', $commitment), [
                'amount' => 7,
            ])
            ->assertRedirect();

        $this->assertSame(17, $commitment->fresh()->accumulated_count);
    }

    public function test_member_can_update_a_pending_prayer_request(): void
    {
        $member = User::factory()->create();
        $prayerRequest = PrayerRequest::factory()->pending()->create([
            'user_id' => $member->id,
            'title' => 'Original title',
        ]);

        $this->actingAs($member)
            ->put(route('account.prayer-requests.update', $prayerRequest), [
                'title' => 'Updated title',
                'description' => 'Please pray for this undertaking.',
                'intention' => 'projects',
            ])
            ->assertRedirect(route('account'));

        $this->assertSame('Updated title', $prayerRequest->fresh()->title);
        $this->assertSame('projects', $prayerRequest->fresh()->intention->value);
    }

    public function test_signed_in_commitment_is_attached_to_the_account(): void
    {
        Mail::fake();
        $member = User::factory()->create();
        $mantra = Mantra::factory()->create();

        $this->actingAs($member)
            ->post(route('commitments.store'), [
                'email' => $member->email,
                'mantra_id' => $mantra->id,
                'amount_preset' => '10000',
                'starts_on' => now()->toDateString(),
                'timeframe' => '30',
                'timezone' => 'UTC',
            ])
            ->assertRedirect(route('commitments.confirmation'));

        $this->assertSame($member->id, Commitment::query()->first()->user_id);
    }

    public function test_member_cannot_update_an_approved_prayer_request(): void
    {
        $member = User::factory()->create();
        $prayerRequest = PrayerRequest::factory()->approved()->create([
            'user_id' => $member->id,
            'title' => 'Approved request',
        ]);

        $this->actingAs($member)
            ->put(route('account.prayer-requests.update', $prayerRequest), [
                'title' => 'Changed after approval',
                'description' => 'Should not save.',
                'intention' => 'healing',
            ])
            ->assertForbidden();

        $this->assertSame('Approved request', $prayerRequest->fresh()->title);
        $this->assertSame(PrayerRequestStatus::Approved, $prayerRequest->fresh()->status);
    }
}
