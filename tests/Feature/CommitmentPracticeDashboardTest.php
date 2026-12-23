<?php

namespace Tests\Feature;

use App\Models\Commitment;
use App\Models\Mantra;
use App\Models\PrayerRequest;
use App\Services\CommitmentTokenService;
use Tests\TestCase;

class CommitmentPracticeDashboardTest extends TestCase
{
    public function test_practice_page_lists_prayer_requests_for_every_mantra_with_the_chosen_mantra_first(): void
    {
        $this->freezeTime();

        $token = 'practice-dashboard-token-value-1234567890abcd';
        $chosenMantra = Mantra::factory()->create(['name' => 'Chenrezig mantra']);
        $otherMantra = Mantra::factory()->create(['name' => 'Medicine Buddha mantra']);
        Commitment::factory()->create([
            'management_token_hash' => app(CommitmentTokenService::class)->hash($token),
            'mantra_id' => $chosenMantra->id,
        ]);

        PrayerRequest::factory()->approved()->create([
            'title' => 'A newer request for another mantra',
            'approved_at' => now()->subMinutes(5),
            'mantra_id' => $otherMantra->id,
        ]);
        PrayerRequest::factory()->approved()->create([
            'title' => 'A request for the chosen mantra',
            'approved_at' => now()->subHour(),
            'mantra_id' => $chosenMantra->id,
        ]);

        $this->get(route('commitments.manage', $token))
            ->assertOk()
            ->assertSee('This commitment is offered toward all prayer requests.')
            ->assertSeeInOrder([
                'A request for the chosen mantra',
                'A newer request for another mantra',
            ]);
    }

    public function test_practice_page_keeps_the_chosen_mantra_request_when_newer_requests_fill_the_list(): void
    {
        $this->freezeTime();

        $token = 'practice-dashboard-token-value-0987654321wxyz';
        $chosenMantra = Mantra::factory()->create(['name' => 'Green Tara mantra']);
        $otherMantra = Mantra::factory()->create(['name' => 'Padmasambhava mantra']);
        Commitment::factory()->create([
            'management_token_hash' => app(CommitmentTokenService::class)->hash($token),
            'mantra_id' => $chosenMantra->id,
        ]);

        PrayerRequest::factory()->approved()->count(8)->create([
            'approved_at' => now()->subMinutes(5),
            'mantra_id' => $otherMantra->id,
        ]);
        PrayerRequest::factory()->approved()->create([
            'title' => 'The older chosen mantra request',
            'approved_at' => now()->subDays(2),
            'mantra_id' => $chosenMantra->id,
        ]);

        $this->get(route('commitments.manage', $token))
            ->assertOk()
            ->assertSee('The older chosen mantra request');
    }
}
