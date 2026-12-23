<?php

namespace App\Policies;

use App\Models\SocialPost;
use App\Models\User;

class SocialPostPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, SocialPost $socialPost): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, SocialPost $socialPost): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, SocialPost $socialPost): bool
    {
        return $user->isAdmin();
    }
}
