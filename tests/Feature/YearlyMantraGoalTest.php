<?php

namespace Tests\Feature;

use App\Models\Commitment;
use App\Models\CommitmentProgress;
use App\Models\Mantra;
use App\Models\User;
use Tests\TestCase;

class YearlyMantraGoalTest extends TestCase
{
    public function test_mantra_page_shows_the_default_yearly_goal_and_this_years_progress(): void
    {
        $this->freezeTime();

        $mantra = Mantra::factory()->create(['name' => 'Avalokiteshvara mantra']);
        $commitment = Commitment::factory()->create([
            'mantra_id' => $mantra->id,
            'accumulated_count' => 2500,
        ]);
        CommitmentProgress::factory()->create([
            'commitment_id' => $commitment->id,
            'amount' => 2500,
            'recorded_at' => now(),
        ]);
        CommitmentProgress::factory()->create([
            'commitment_id' => $commitment->id,
            'amount' => 9000,
            'recorded_at' => now()->subYear(),
        ]);

        $this->get(route('mantras.show', $mantra))
            ->assertOk()
            ->assertSee('Avalokiteshvara mantra')
            ->assertSee('1,080,000')
            ->assertSee('2,500')
            ->assertDontSee('9,000')
            ->assertSee('Make a commitment')
            ->assertSee('Dedicate the merit & read the prayer request list')
            ->assertSee('Confirm you did so');
    }

    public function test_homepage_lists_each_mantra_yearly_goal(): void
    {
        Mantra::factory()->create(['name' => 'Green Tara mantra']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('This year’s mantra goals')
            ->assertSee('Green Tara mantra')
            ->assertSee('1,080,000');
    }

    public function test_admin_updated_yearly_goal_appears_on_the_mantra_page(): void
    {
        $admin = User::factory()->admin()->create();
        $mantra = Mantra::factory()->create(['name' => 'Medicine Buddha dharani']);

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'site_name' => 'Dedicate the Merit',
                'contact_email' => 'hello@dedicatethemerit.org',
                'yearly_mantra_goal' => 2000000,
                'prayer_email_interval_hours' => 48,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('settings', [
            'key' => 'yearly_mantra_goal',
            'value' => '2000000',
        ]);

        $this->get(route('mantras.show', $mantra))
            ->assertOk()
            ->assertSee('2,000,000')
            ->assertDontSee('1,080,000');
    }

    public function test_untracked_commitment_totals_from_this_year_count_toward_the_goal(): void
    {
        $this->freezeTime();

        $mantra = Mantra::factory()->create(['name' => 'Guru Rinpoche mantra']);
        Commitment::factory()->create([
            'mantra_id' => $mantra->id,
            'accumulated_count' => 108,
            'starts_on' => now()->toDateString(),
        ]);

        $this->get(route('mantras.show', $mantra))
            ->assertOk()
            ->assertSee('108')
            ->assertSee('1,080,000');
    }
}
