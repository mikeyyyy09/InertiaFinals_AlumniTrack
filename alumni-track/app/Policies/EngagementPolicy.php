<?php

namespace App\Policies;

use App\Models\Engagement;
use App\Models\User;

class EngagementPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_admin;
    }

    public function view(User $user, Engagement $engagement): bool
    {
        return $user->is_admin || $user->id === $engagement->alumnus->user_id;
    }

    public function create(User $user): bool
    {
        return $user->is_admin;
    }

    public function update(User $user, Engagement $engagement): bool
    {
        return $user->is_admin;
    }

    public function delete(User $user, Engagement $engagement): bool
    {
        return $user->is_admin;
    }
}
