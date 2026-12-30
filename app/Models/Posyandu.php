<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Posyandu extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function desa(): BelongsTo
    {
        return $this->belongsTo(Desa::class);
    }

    public function kaders(): HasMany
    {
        return $this->hasMany(Kader::class);
    }

    public function pasiens(): HasMany
    {
        return $this->hasMany(Pasien::class);
    }

    public function puskesmas(): BelongsTo
    {
        return $this->belongsTo(Puskesmas::class, 'puskesmas_id');
    }

    public function pemeriksaans()
    {
        return $this->hasManyThrough(Pemeriksaan::class, Pasien::class);
    }
}