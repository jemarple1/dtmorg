<?php

namespace Tests\Feature;

use App\Models\Commitment;
use App\Models\User;
use App\Services\CommitmentTokenService;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    public function test_visitor_can_create_an_account_and_reach_the_account_page(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Pema',
            'email' => 'pema@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('account'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'pema@example.com',
            'name' => 'Pema',
        ]);
    }

    public function test_registration_links_existing_commitments_with_the_same_email(): void
    {
        $commitment = Commitment::factory()->create([
            'email' => 'pema@example.com',
            'email_hash' => CommitmentTokenService::hashEmail('pema@example.com'),
        ]);

        $this->post(route('register.store'), [
            'name' => 'Pema',
            'email' => 'pema@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('account'));

        $this->assertSame(User::query()->where('email', 'pema@example.com')->value('id'), $commitment->fresh()->user_id);
    }

    public function test_member_can_sign_in_and_is_sent_to_the_account_page(): void
    {
        $member = User::factory()->create([
            'email' => 'member@example.com',
        ]);

        $this->post(route('login.store'), [
            'email' => 'member@example.com',
            'password' => 'password',
        ])->assertRedirect(route('account'));

        $this->assertAuthenticatedAs($member);
    }

    public function test_admin_sign_in_still_opens_the_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.com',
        ]);

        $this->post(route('login.store'), [
            'email' => 'admin@example.com',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }
}
