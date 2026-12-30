<?php

namespace App\Policies;

use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PosyanduPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['super_admin', 'admin_puskesmas', 'admin', 'kader']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Posyandu $posyandu): bool
    {
        return in_array($user->role, ['super_admin', 'admin_puskesmas', 'admin', 'kader']);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['admin_puskesmas', 'admin']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Posyandu $posyandu): bool
    {
        if (in_array($user->role, ['admin_puskesmas', 'admin'])) {
            return $user->puskesmas_id === $posyandu->puskesmas_id;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Posyandu $posyandu): bool
    {
        if (in_array($user->role, ['admin_puskesmas', 'admin'])) {
            return $user->puskesmas_id === $posyandu->puskesmas_id;
        }

        return false;
    }
}
