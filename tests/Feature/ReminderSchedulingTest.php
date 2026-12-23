<?php

namespace Tests\Feature;

use App\Mail\CommitmentReminderMail;
use App\Models\Commitment;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ReminderSchedulingTest extends TestCase
{
    public function test_due_reminders_are_sent_once(): void
    {
        Mail::fake();
        $this->freezeTime();

        $commitment = Commitment::factory()->dueForReminder()->create();

        $this->artisan('reminders:send')->assertSuccessful();
        $this->artisan('reminders:send')->assertSuccessful();

        Mail::assertSent(CommitmentReminderMail::class, 1);
        $this->assertDatabaseCount('reminder_dispatches', 1);
        $this->assertNotNull($commitment->fresh()->last_reminder_sent_at);
    }
}
