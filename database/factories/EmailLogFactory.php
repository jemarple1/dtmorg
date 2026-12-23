<?php

namespace Database\Factories;

use App\EmailLogStatus;
use App\Models\EmailLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EmailLog>
 */
class EmailLogFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => 'reminder',
            'recipient_hash' => hash('sha256', fake()->safeEmail()),
            'subject' => 'A reminder of your mantra commitment',
            'status' => EmailLogStatus::Queued,
        ];
    }
}
