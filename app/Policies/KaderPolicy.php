<?php

namespace App\Policies;

use App\Models\Kader;
use App\Models\User;

class KaderPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Kader $kader): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin_puskesmas']);
    }

    public function update(User $user, Kader $kader): bool
    {
        return in_array($user->role, ['admin_puskesmas']);
    }

    public function delete(User $user, Kader $kader): bool
    {
        return in_array($user->role, ['admin_puskesmas']);
    }
}
