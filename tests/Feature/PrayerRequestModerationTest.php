<?php

namespace Tests\Feature;

use App\Models\PrayerRequest;
use App\Models\User;
use App\PrayerRequestStatus;
use Tests\TestCase;

class PrayerRequestModerationTest extends TestCase
{
    public function test_admin_can_approve_a_prayer_request(): void
    {
        $admin = User::factory()->admin()->create();
        $prayerRequest = PrayerRequest::factory()->pending()->create();

        $this->actingAs($admin)
            ->post(route('admin.prayer-requests.approve', $prayerRequest))
            ->assertRedirect();

        $this->assertSame(PrayerRequestStatus::Approved, $prayerRequest->fresh()->status);
        $this->get(route('prayer-requests.show', $prayerRequest->fresh()))->assertOk();
    }

    public function test_guest_cannot_moderate_prayer_requests(): void
    {
        $prayerRequest = PrayerRequest::factory()->pending()->create();

        $this->post(route('admin.prayer-requests.approve', $prayerRequest))
            ->assertRedirect(route('login'));
    }
}
