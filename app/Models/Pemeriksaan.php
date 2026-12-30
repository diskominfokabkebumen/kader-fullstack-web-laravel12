<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pemeriksaan extends Model
{
    protected $table = 'pemeriksaans';

    protected $guarded = [];

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function penyakits(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(MasterPenyakit::class, 'pemeriksaan_penyakit', 'pemeriksaan_id', 'penyakit_id');
    }

    public function imunisasis(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(MasterImunisasi::class, 'pemeriksaan_imunisasi', 'pemeriksaan_id', 'imunisasi_id')->withPivot('keterangan');
    }

    public function vitamin()
    {
        return $this->belongsToMany(MasterVitamin::class, 'pemeriksaan_vitamin', 'pemeriksaan_id', 'vitamin_id');
    }

    public function obats(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(MasterObat::class, 'pemeriksaan_obat', 'pemeriksaan_id', 'obat_id')->withPivot('jumlah', 'aturan_pakai');
    }



    public function getTingkatRisikoAttribute(): string
    {
        $kategori = $this->pasien->kategori_otomatis ?? 'Balita';

        if ($kategori === 'Balita') {
            if ($this->indikasi_stunting === 'Ya' || $this->status_gizi === 'Gizi Buruk') {
                return 'Bahaya'; // Merah
            }
            
            // Cek apakah BB tidak naik (Waspada)
            // Membandingkan dengan pemeriksaan sebelumnya (jika ada)
            $pemeriksaanSebelumnya = Pemeriksaan::where('pasien_id', $this->pasien_id)
                ->where('tanggal_pemeriksaan', '<', $this->tanggal_pemeriksaan)
                ->orderBy('tanggal_pemeriksaan', 'desc')
                ->first();
                
            if ($this->status_gizi === 'Gizi Kurang' || ($pemeriksaanSebelumnya && $this->berat_badan <= $pemeriksaanSebelumnya->berat_badan)) {
                return 'Waspada'; // Kuning
            }
            
            return 'Aman'; // Hijau
        }

        if ($this->sedang_hamil === 'Ya') {
            if ($this->risiko_kehamilan === 'Risiko Tinggi' || $this->risiko_kehamilan === 'Sangat Tinggi') {
                return 'Bahaya';
            }
            if ($this->lingkar_lengan < 23.5 && $this->lingkar_lengan > 0) {
                return 'Waspada';
            }
            return 'Aman';
        }

        if ($kategori === 'Lansia') {
            if ($this->status_ptm_lansia === 'Komplikasi' || $this->kemandirian_lansia === 'Bergantung') {
                return 'Bahaya';
            }
            if ($this->status_ptm_lansia === 'Tidak Stabil') {
                return 'Waspada';
            }
            return 'Aman';
        }

        return 'Aman';
    }
}