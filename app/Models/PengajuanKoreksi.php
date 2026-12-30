<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanKoreksi extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_koreksi';
    protected $guarded = [];

    public function pemeriksaan()
    {
        return $this->belongsTo(Pemeriksaan::class);
    }
}
