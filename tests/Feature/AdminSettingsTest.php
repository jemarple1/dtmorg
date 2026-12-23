<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AdminSettingsTest extends TestCase
{
    public function test_guests_are_redirected_from_settings(): void
    {
        $this->get(route('admin.settings.edit'))->assertRedirect(route('login'));
    }

    public function test_members_cannot_open_settings(): void
    {
        $member = User::factory()->create();

        $this->actingAs($member)
            ->get(route('admin.settings.edit'))
            ->assertForbidden();
    }

    public function test_admins_can_view_the_yearly_mantra_goal_setting(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('Yearly goal for each mantra')
            ->assertSee('1080000');
    }

    public function test_admins_can_update_the_yearly_mantra_goal(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'site_name' => 'Dedicate the Merit',
                'contact_email' => 'hello@dedicatethemerit.org',
                'yearly_mantra_goal' => 1500000,
                'prayer_email_interval_hours' => 48,
            ])
            ->assertRedirect()
            ->assertSessionHas('status', 'Settings saved.');

        $this->assertDatabaseHas('settings', [
            'key' => 'yearly_mantra_goal',
            'value' => '1500000',
        ]);
    }

    public function test_yearly_mantra_goal_must_be_at_least_one(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.settings.edit'))
            ->put(route('admin.settings.update'), [
                'site_name' => 'Dedicate the Merit',
                'contact_email' => 'hello@dedicatethemerit.org',
                'yearly_mantra_goal' => 0,
                'prayer_email_interval_hours' => 48,
            ])
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHasErrors('yearly_mantra_goal');

        $this->assertDatabaseMissing('settings', [
            'key' => 'yearly_mantra_goal',
            'value' => '0',
        ]);
    }
}
