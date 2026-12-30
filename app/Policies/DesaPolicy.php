<?php

namespace App\Policies;

use App\Models\Desa;
use App\Models\User;

class DesaPolicy
{
    // Dinas & Puskesmas bisa lihat daftar kecamatan/desa
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['super_admin', 'admin_puskesmas', 'admin', 'kader']);
    }

    public function view(User $user, Desa $desa): bool
    {
        return in_array($user->role, ['super_admin', 'admin_puskesmas', 'admin', 'kader']);
    }

    // Hanya Dinas yang bisa Tambah
    public function create(User $user): bool
    {
        return $user->role === 'super_admin';
    }

    // Hanya Dinas yang bisa Edit
    public function update(User $user, Desa $desa): bool
    {
        return $user->role === 'super_admin';
    }

    // Hanya Dinas yang bisa Hapus
    public function delete(User $user, Desa $desa): bool
    {
        return $user->role === 'super_admin';
    }
}