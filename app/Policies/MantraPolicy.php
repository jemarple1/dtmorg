<?php

namespace App\Policies;

use App\Models\Mantra;
use App\Models\User;

class MantraPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Mantra $mantra): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Mantra $mantra): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Mantra $mantra): bool
    {
        return $user->isAdmin();
    }
}
