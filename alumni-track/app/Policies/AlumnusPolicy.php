<?php

namespace App\Policies;

use App\Models\Alumnus;
use App\Models\User;

class AlumnusPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Alumnus $alumnus): bool
    {
        return $alumnus->is_public || $user?->id === $alumnus->user_id || $user?->is_admin;
    }

    public function create(User $user): bool
    {
        return $user->is_admin;
    }

    public function update(User $user, Alumnus $alumnus): bool
    {
        return $user->id === $alumnus->user_id || $user->is_admin;
    }

    public function delete(User $user, Alumnus $alumnus): bool
    {
        return $user->is_admin;
    }
}
