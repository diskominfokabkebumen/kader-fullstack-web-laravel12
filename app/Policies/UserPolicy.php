<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Siapa yang boleh melihat daftar user?
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['super_admin', 'admin_puskesmas']);
    }

    public function view(User $user, User $model): bool
    {
        if ($user->role === 'super_admin') {
            // Super Admin can see admin_puskesmas
            return in_array($model->role, ['admin_puskesmas', 'super_admin']);
        }

        if ($user->role === 'admin_puskesmas') {
            // Admin Puskesmas can see kaders in their puskesmas
            return $model->role === 'kader' && $model->puskesmas_id === $user->puskesmas_id;
        }

        return false;
    }

    /**
     * Siapa yang boleh membuat user baru?
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['super_admin', 'admin_puskesmas']);
    }

    /**
     * Siapa yang boleh mengedit user?
     */
    public function update(User $user, User $model): bool
    {
        if ($user->role === 'super_admin') {
            return true; // Super admin bisa edit semua
        }

        // Admin Puskesmas cuma boleh edit Kader di puskesmas yang sama
        if ($user->role === 'admin_puskesmas') {
            return $model->role === 'kader' && $model->puskesmas_id === $user->puskesmas_id;
        }

        return false;
    }

    /**
     * Siapa yang boleh menghapus user?
     */
    public function delete(User $user, User $model): bool
    {
        if ($user->role === 'super_admin') {
            return true; // Super admin bisa hapus semua
        }

        if ($user->role === 'admin_puskesmas') {
            return $model->role === 'kader' && $model->puskesmas_id === $user->puskesmas_id;
        }

        return false;
    }
}