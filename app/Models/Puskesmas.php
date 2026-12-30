<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Puskesmas extends Model
{
    use HasFactory;

    protected $table = 'puskesmas';

    protected $fillable = [
        'nama_puskesmas',
        'kode_puskesmas',
        'alamat',
        'kecamatan_id',
        'latitude',
        'longitude',
    ];

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class, 'kecamatan_id');
    }

    /**
     * Relasi: 1 Puskesmas memiliki banyak User (Admin)
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'puskesmas_id');
    }
    public function posyandus(): HasMany
    {
        return $this->hasMany(Posyandu::class, 'puskesmas_id');
    }
}