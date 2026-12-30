<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pasien extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->qr_uuid)) {
                $model->qr_uuid = \Illuminate\Support\Str::uuid()->toString();
            }
        });
    }

    public function desa(): BelongsTo
    {
        return $this->belongsTo(Desa::class);
    }

    // 🌸 Relasi ke Posyandu
    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class);
    }

    public function pemeriksaans(): HasMany
    {
        return $this->hasMany(Pemeriksaan::class);
    }

    public function getKategoriOtomatisAttribute(): string
    {
        if (!$this->tanggal_lahir) {
            return 'Dewasa';
        }

        $age = \Carbon\Carbon::parse($this->tanggal_lahir)->age;

        if ($age < 5) {
            return 'Balita';
        } elseif ($age >= 60) {
            return 'Lansia';
        }

        // Cek pemeriksaan terakhir, apakah sedang hamil?
        $latestPemeriksaan = $this->pemeriksaans()->orderBy('tanggal_pemeriksaan', 'desc')->first();
        if ($latestPemeriksaan && $latestPemeriksaan->sedang_hamil === 'Ya') {
            return 'Ibu Hamil';
        }

        return 'Dewasa';
    }
}