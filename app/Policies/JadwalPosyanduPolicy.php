<?php

namespace App\Policies;

use App\Models\JadwalPosyandu;
use App\Models\User;

class JadwalPosyanduPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, JadwalPosyandu $jadwalPosyandu): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin_puskesmas']);
    }

    public function update(User $user, JadwalPosyandu $jadwalPosyandu): bool
    {
        return in_array($user->role, ['admin_puskesmas']);
    }

    public function delete(User $user, JadwalPosyandu $jadwalPosyandu): bool
    {
        return in_array($user->role, ['admin_puskesmas']);
    }
}
