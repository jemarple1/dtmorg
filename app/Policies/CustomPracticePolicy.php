<?php

namespace App\Policies;

use App\Models\CustomPractice;
use App\Models\User;

class CustomPracticePolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, CustomPractice $customPractice): bool
    {
        return $customPractice->is_active || $user?->id === $customPractice->user_id || $user?->isAdmin();
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, CustomPractice $customPractice): bool
    {
        return $user->id === $customPractice->user_id || $user->isAdmin();
    }

    public function delete(User $user, CustomPractice $customPractice): bool
    {
        return $user->id === $customPractice->user_id || $user->isAdmin();
    }
}
