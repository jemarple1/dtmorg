<?php

namespace App\Policies;

use App\Models\PrayerRequest;
use App\Models\User;

class PrayerRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, PrayerRequest $prayerRequest): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, PrayerRequest $prayerRequest): bool
    {
        return $user->isAdmin() || $user->id === $prayerRequest->user_id;
    }
}
