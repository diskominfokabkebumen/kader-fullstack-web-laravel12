<?php

namespace App\Policies;

use App\Models\Puskesmas;
use App\Models\User;

class PuskesmasPolicy
{
    /**
     * Siapa yang boleh melihat daftar Puskesmas?
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['super_admin', 'admin_puskesmas']);
    }

    /**
     * Siapa yang boleh melihat detail Puskesmas tertentu?
     */
    public function view(User $user, Puskesmas $puskesmas): bool
    {
        if ($user->role === 'super_admin') {
            return true;
        }

        return in_array($user->role, ['admin_puskesmas', 'admin']) && $user->puskesmas_id === $puskesmas->id;
    }

    /**
     * Siapa yang boleh membuat Puskesmas baru?
     */
    public function create(User $user): bool
    {
        return $user->role === 'super_admin';
    }

    /**
     * Siapa yang boleh mengubah data Puskesmas?
     */
    public function update(User $user, Puskesmas $puskesmas): bool
    {
        if ($user->role === 'super_admin') {
            return true;
        }

        return false; // Admin puskesmas tidak bisa edit puskesmas
    }

    /**
     * Siapa yang boleh menghapus Puskesmas?
     */
    public function delete(User $user, Puskesmas $puskesmas): bool
    {
        return $user->role === 'super_admin';
    }
}