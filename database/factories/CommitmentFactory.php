<?php

namespace Database\Factories;

use App\CommitmentStatus;
use App\Models\Commitment;
use App\Models\Mantra;
use App\ReminderFrequency;
use App\Services\CommitmentTokenService;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Commitment>
 */
class CommitmentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $email = fake()->unique()->safeEmail();
        $starts = now()->toDateString();

        return [
            'uuid' => (string) Str::uuid(),
            'management_token_hash' => hash('sha256', Str::random(64)),
            'email' => $email,
            'email_hash' => CommitmentTokenService::hashEmail($email),
            'name' => fake()->firstName(),
            'mantra_id' => Mantra::factory(),
            'target_count' => 10000,
            'accumulated_count' => 0,
            'starts_on' => $starts,
            'ends_on' => now()->addDays(29)->toDateString(),
            'timezone' => 'UTC',
            'reminder_frequency' => ReminderFrequency::Daily,
            'reminder_time' => '08:00:00',
            'reminders_paused' => false,
            'email_confirmed_at' => now(),
            'receive_prayer_requests' => true,
            'status' => CommitmentStatus::Active,
            'next_reminder_at' => now()->addDay(),
        ];
    }

    public function unconfirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_confirmed_at' => null,
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => CommitmentStatus::Completed,
            'accumulated_count' => $attributes['target_count'] ?? 10000,
            'completed_at' => now(),
            'next_reminder_at' => null,
        ]);
    }

    public function dueForReminder(): static
    {
        return $this->state(fn (array $attributes) => [
            'next_reminder_at' => now()->subMinute(),
            'email_confirmed_at' => now()->subDay(),
        ]);
    }
}
