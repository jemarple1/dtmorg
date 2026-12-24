<?php

namespace App\Actions;

use App\Models\Commitment;
use App\Models\Mantra;
use App\PracticeCategory;

class CreateDailyPracticeSignupAction
{
    public function __construct(private CreateCommitmentAction $commitments) {}

    /**
     * @param  array<string, mixed>  $data
     * @return array{commitment: Commitment, token: string}
     */
    public function handle(array $data): array
    {
        $practice = Mantra::query()
            ->active()
            ->where('category', PracticeCategory::Daily)
            ->where('slug', 'dedicate-daily-practice')
            ->firstOrFail();

        return $this->commitments->handle([
            'user_id' => $data['user_id'] ?? null,
            'name' => $data['name'],
            'email' => $data['email'],
            'mantra_id' => $practice->id,
            'target_count' => 1080,
            'starts_on' => now()->toDateString(),
            'ends_on' => now()->addYear()->subDay()->toDateString(),
            'timezone' => $data['timezone'] ?? 'UTC',
            'reminder_time' => '08:00',
            'dedication_intention' => 'Dedicate my daily practice for the benefit of all beings.',
            'receive_prayer_requests' => true,
        ]);
    }
}
