<?php

namespace App\Services;

use App\Models\Commitment;
use App\Models\EmailPreference;
use Illuminate\Support\Str;

class CommitmentTokenService
{
    public function generate(): string
    {
        return Str::random(64);
    }

    public function hash(string $token): string
    {
        return hash('sha256', $token);
    }

    public static function hashEmail(string $email): string
    {
        return hash('sha256', Str::lower(trim($email)));
    }

    public function findCommitment(string $token): ?Commitment
    {
        if (Str::length($token) < 32) {
            return null;
        }

        return Commitment::query()
            ->where('management_token_hash', $this->hash($token))
            ->first();
    }

    public function findPreference(string $token): ?EmailPreference
    {
        if (Str::length($token) < 32) {
            return null;
        }

        return EmailPreference::query()
            ->where('unsubscribe_token_hash', $this->hash($token))
            ->first();
    }
}
