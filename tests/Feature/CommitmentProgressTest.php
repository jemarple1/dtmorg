<?php

namespace Tests\Feature;

use App\Models\Commitment;
use App\Services\CommitmentTokenService;
use Tests\TestCase;

class CommitmentProgressTest extends TestCase
{
    public function test_practitioner_can_record_progress_with_a_private_token(): void
    {
        $token = 'a-secure-commitment-token-value-1234567890';
        $commitment = Commitment::factory()->create([
            'management_token_hash' => app(CommitmentTokenService::class)->hash($token),
            'accumulated_count' => 0,
            'target_count' => 1000,
        ]);

        $this->post(route('commitments.progress.store', $token), [
            'amount' => 108,
        ])->assertRedirect();

        $this->assertSame(108, $commitment->fresh()->accumulated_count);
        $this->assertDatabaseHas('commitment_progress', [
            'commitment_id' => $commitment->id,
            'amount' => 108,
        ]);
    }

    public function test_unknown_token_cannot_open_a_practice_page(): void
    {
        $this->get(route('commitments.manage', 'not-a-real-token-value-at-all-000'))
            ->assertNotFound();
    }
}
