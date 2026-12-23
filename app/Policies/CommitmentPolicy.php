<?php

namespace App\Policies;

use App\Models\Commitment;
use App\Models\User;

class CommitmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Commitment $commitment): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Commitment $commitment): bool
    {
        return $user->isAdmin();
    }
}
