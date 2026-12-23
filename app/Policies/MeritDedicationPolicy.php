<?php

namespace App\Policies;

use App\Models\MeritDedication;
use App\Models\User;

class MeritDedicationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, MeritDedication $meritDedication): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, MeritDedication $meritDedication): bool
    {
        return $user->isAdmin();
    }
}
