<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalPosyandu extends Model
{
    use HasFactory;

    protected $table = 'jadwal_posyandus';

    protected $guarded = [];

    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class);
    }
}