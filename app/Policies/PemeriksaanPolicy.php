<?php

namespace App\Policies;

use App\Models\Pemeriksaan;
use App\Models\User;

class PemeriksaanPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // Semua role bisa lihat (sesuai scope wilayahnya)
    }

    public function view(User $user, Pemeriksaan $pemeriksaan): bool
    {
        return true;
    }

    // Kader & Admin Puskesmas bisa input
    public function create(User $user): bool
    {
        return in_array($user->role, ['kader', 'admin_puskesmas', 'admin']);
    }

    // ATURAN 24 JAM UNTUK KADER
    public function update(User $user, Pemeriksaan $pemeriksaan): bool
    {
        // Admin Puskesmas bisa koreksi data
        if (in_array($user->role, ['admin_puskesmas', 'admin'])) {
            return true;
        }

        // Super Admin tidak bisa edit data transaksional
        if ($user->role === 'super_admin') {
            return false;
        }

        // Kader cuma bisa edit jika:
        // 1. Data milik dia sendiri
        // 2. Umur inputan BELUM lewat 24 jam (1 hari)
        if ($user->role === 'kader') {
            $isOwnData = $pemeriksaan->user_id === $user->id;
            $isWithin24Hours = $pemeriksaan->created_at && $pemeriksaan->created_at->diffInHours(now()) < 24;

            return $isOwnData && $isWithin24Hours;
        }

        return false;
    }

    // KADER TIDAK BISA HAPUS (Hanya Admin Puskesmas / Dinas)
    public function delete(User $user, Pemeriksaan $pemeriksaan): bool
    {
        return in_array($user->role, ['admin_puskesmas', 'admin']); // Super Admin tidak bisa delete
    }
}