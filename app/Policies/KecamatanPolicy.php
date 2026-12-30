<?php

namespace App\Policies;

use App\Models\Kecamatan;
use App\Models\User;

class KecamatanPolicy
{
    // Dinas & Puskesmas bisa lihat daftar kecamatan
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['super_admin', 'admin_puskesmas', 'admin', 'kader']);
    }

    public function view(User $user, Kecamatan $kecamatan): bool
    {
        return in_array($user->role, ['super_admin', 'admin_puskesmas', 'admin', 'kader']);
    }

    // Hanya Dinas yang bisa Tambah
    public function create(User $user): bool
    {
        return $user->role === 'super_admin';
    }

    // Hanya Dinas yang bisa Edit
    public function update(User $user, Kecamatan $kecamatan): bool
    {
        return $user->role === 'super_admin';
    }

    // Hanya Dinas yang bisa Hapus
    public function delete(User $user, Kecamatan $kecamatan): bool
    {
        return $user->role === 'super_admin';
    }
}