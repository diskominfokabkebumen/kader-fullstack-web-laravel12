<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kecamatan extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function desas(): HasMany
    {
        return $this->hasMany(Desa::class);
    }

    public function puskesmas(): HasMany
    {
        return $this->hasMany(Puskesmas::class);
    }
}