<?php

namespace App\Actions;

use App\Models\Commitment;
use App\Models\PrayerRequest;
use App\Models\User;
use App\Services\CommitmentTokenService;

class LinkMemberRecordsAction
{
    public function handle(User $user): void
    {
        $emailHash = CommitmentTokenService::hashEmail($user->email);

        Commitment::query()
            ->where('email_hash', $emailHash)
            ->whereNull('user_id')
            ->update(['user_id' => $user->id]);

        PrayerRequest::query()
            ->where('email_hash', $emailHash)
            ->whereNull('user_id')
            ->update(['user_id' => $user->id]);
    }
}
