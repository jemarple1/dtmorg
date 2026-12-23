<?php

namespace App\Actions;

use App\Mail\CommitmentConfirmationMail;
use App\Models\Commitment;
use App\Models\EmailPreference;
use App\Models\Mantra;
use App\ReminderFrequency;
use App\Services\CommitmentTokenService;
use App\Services\ReminderScheduler;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class CreateCommitmentAction
{
    public function __construct(
        private CommitmentTokenService $tokens,
        private ReminderScheduler $reminders,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     * @return array{commitment: Commitment, token: string}
     */
    public function handle(array $data): array
    {
        $token = $this->tokens->generate();
        $unsubscribeToken = $this->tokens->generate();
        $email = strtolower(trim($data['email']));
        $emailHash = CommitmentTokenService::hashEmail($email);
        $mantra = Mantra::query()->findOrFail($data['mantra_id']);

        $commitment = DB::transaction(function () use ($data, $token, $unsubscribeToken, $email, $emailHash, $mantra): Commitment {
            $commitment = Commitment::query()->create([
                'user_id' => $data['user_id'] ?? null,
                'management_token_hash' => $this->tokens->hash($token),
                'email' => $email,
                'email_hash' => $emailHash,
                'name' => $data['name'] ?? null,
                'mantra_id' => $mantra->id,
                'custom_mantra_name' => $mantra->is_custom_option ? ($data['custom_mantra_name'] ?? null) : null,
                'target_count' => $data['target_count'],
                'starts_on' => $data['starts_on'],
                'ends_on' => $data['ends_on'],
                'timezone' => $data['timezone'] ?? 'UTC',
                'reminder_frequency' => ReminderFrequency::Daily,
                'reminder_interval_days' => null,
                'reminder_time' => $data['reminder_time'] ?? '08:00',
                'dedication_intention' => $data['dedication_intention'] ?? null,
                'prayer_request_id' => $data['prayer_request_id'] ?? null,
                'receive_prayer_requests' => (bool) ($data['receive_prayer_requests'] ?? true),
            ]);

            EmailPreference::query()->firstOrCreate(
                ['email_hash' => $emailHash],
                [
                    'email' => $email,
                    'receive_prayer_requests' => (bool) ($data['receive_prayer_requests'] ?? true),
                    'mantra_ids' => [$mantra->id],
                    'unsubscribe_token_hash' => $this->tokens->hash($unsubscribeToken),
                ],
            );

            return $commitment;
        });

        $commitment->load('mantra');

        Mail::to($email)->queue((new CommitmentConfirmationMail($commitment, $token))->afterCommit());

        return [
            'commitment' => $commitment,
            'token' => $token,
        ];
    }
}
