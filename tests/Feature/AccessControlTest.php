<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    public function test_guests_are_redirected_from_the_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_members_cannot_open_the_admin_dashboard(): void
    {
        $member = User::factory()->create();

        $this->actingAs($member)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admins_can_open_the_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk();
    }
}
