<?php

namespace Tests\Feature;

use App\Models\Commitment;
use App\Services\CommitmentTokenService;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ReminderOptOutTest extends TestCase
{
    public function test_unsubscribed_commitments_do_not_receive_reminders(): void
    {
        Mail::fake();
        $token = 'unsubscribe-token-value-abcdefghijklmnopqrstuvwxyz';
        Commitment::factory()->dueForReminder()->create([
            'management_token_hash' => app(CommitmentTokenService::class)->hash($token),
        ]);

        $this->get(route('commitments.unsubscribe', $token))->assertOk();

        $this->artisan('reminders:send')->assertSuccessful();

        Mail::assertNothingSent();
    }
}
