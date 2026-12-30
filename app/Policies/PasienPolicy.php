<?php

namespace App\Policies;

use App\Models\Pasien;
use App\Models\User;

class PasienPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Pasien $pasien): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin_puskesmas', 'kader']);
    }

    public function update(User $user, Pasien $pasien): bool
    {
        return in_array($user->role, ['admin_puskesmas', 'kader']);
    }

    public function delete(User $user, Pasien $pasien): bool
    {
        return in_array($user->role, ['admin_puskesmas']); // Hanya admin puskesmas yang bisa hapus
    }
}
