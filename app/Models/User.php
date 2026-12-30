<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable, \Spatie\Permission\Traits\HasRoles, \Laravel\Sanctum\HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'password',
        'nik',
        'role',
        'puskesmas_id',
        'posyandu_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi: User (Admin) terikat ke 1 Puskesmas
     */
    public function puskesmas(): BelongsTo
    {
        return $this->belongsTo(Puskesmas::class, 'puskesmas_id');
    }

    /**
     * Relasi: Kader terikat ke 1 Posyandu
     */
    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class, 'posyandu_id');
    }

    /**
     * Tentukan siapa saja yang boleh mengakses Filament Web Panel.
     * Kader tidak diperbolehkan masuk ke Web.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role !== 'kader';
    }
}