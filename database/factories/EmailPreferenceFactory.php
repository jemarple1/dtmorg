<?php

namespace Database\Factories;

use App\Models\EmailPreference;
use App\Services\CommitmentTokenService;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<EmailPreference>
 */
class EmailPreferenceFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $email = fake()->unique()->safeEmail();

        return [
            'email' => $email,
            'email_hash' => CommitmentTokenService::hashEmail($email),
            'receive_prayer_requests' => true,
            'mantra_ids' => null,
            'unsubscribed_all' => false,
            'unsubscribe_token_hash' => hash('sha256', Str::random(64)),
        ];
    }
}
