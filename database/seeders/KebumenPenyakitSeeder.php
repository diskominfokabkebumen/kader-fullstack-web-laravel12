<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MasterPenyakit;
use App\Models\Pemeriksaan;
use App\Models\Pasien;

class KebumenPenyakitSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Clear existing diseases
        \DB::table('pemeriksaan_penyakit')->truncate();
        MasterPenyakit::truncate();

        // 2. Data 10 Penyakit Terbanyak Kebumen 2024
        $penyakitData = [
            ['nama' => 'Hipertensi', 'deskripsi' => 'Tekanan Darah Tinggi', 'target' => 'Lansia', 'bobot' => 86],
            ['nama' => 'Influenza Klinis', 'deskripsi' => 'Flu biasa', 'target' => 'Balita', 'bobot' => 33],
            ['nama' => 'Diare', 'deskripsi' => 'Gangguan pencernaan', 'target' => 'Balita', 'bobot' => 18],
            ['nama' => 'Diabetes Melitus', 'deskripsi' => 'Gula darah tinggi', 'target' => 'Lansia', 'bobot' => 13],
            ['nama' => 'Tersangka TBC Paru', 'deskripsi' => 'Gejala TBC', 'target' => 'Lansia', 'bobot' => 5],
            ['nama' => 'Pneumonia', 'deskripsi' => 'Radang paru-paru', 'target' => 'Balita', 'bobot' => 4],
            ['nama' => 'Tifus Perut Klinis', 'deskripsi' => 'Tipes', 'target' => 'Lansia', 'bobot' => 2],
            ['nama' => 'TBC Paru BTA (+)', 'deskripsi' => 'TBC Positif', 'target' => 'Lansia', 'bobot' => 2],
            ['nama' => 'Diare Berdarah', 'deskripsi' => 'Diare parah', 'target' => 'Balita', 'bobot' => 2],
            ['nama' => 'Kusta MB', 'deskripsi' => 'Kusta', 'target' => 'Lansia', 'bobot' => 1],
        ];

        $penyakitModels = [];
        foreach ($penyakitData as $data) {
            $penyakitModels[$data['nama']] = MasterPenyakit::create([
                'nama' => $data['nama'],
            ]);
        }

        // 3. Distribusikan ke Pemeriksaan berdasarkan bobot dan target
        $semuaPemeriksaan = Pemeriksaan::with('pasien')->get();
        
        foreach ($semuaPemeriksaan as $pem) {
            $kategori = $pem->pasien->kategori_otomatis ?? 'Balita';
            
            // Random chance untuk terkena penyakit (misal 30% dari pemeriksaan ada penyakit)
            if (rand(1, 100) <= 30) {
                // Pilih penyakit yang sesuai target
                $possiblePenyakits = array_filter($penyakitData, function($p) use ($kategori) {
                    if ($kategori === 'Lansia') return in_array($p['target'], ['Lansia']);
                    if ($kategori === 'Balita') return in_array($p['target'], ['Balita']);
                    return true;
                });

                if (count($possiblePenyakits) > 0) {
                    // Ambil 1-2 penyakit secara acak dari yang possible
                    $keys = array_rand($possiblePenyakits, rand(1, min(2, count($possiblePenyakits))));
                    $keys = is_array($keys) ? $keys : [$keys];
                    
                    foreach ($keys as $key) {
                        $p = $possiblePenyakits[$key];
                        $pem->penyakits()->attach($penyakitModels[$p['nama']]->id);
                    }
                }
            }
            
            // 4. Update status Lansia agar Peta menjadi Realistis
            if ($kategori === 'Lansia') {
                $hasPenyakit = $pem->penyakits()->count() > 0;
                if ($hasPenyakit) {
                    // Kalau punya Hipertensi/Diabetes, jadikan Tidak Stabil atau Komplikasi
                    $pem->status_ptm_lansia = rand(1, 100) > 70 ? 'Komplikasi' : 'Tidak Stabil';
                    $pem->kemandirian_lansia = rand(1, 100) > 80 ? 'Bergantung' : 'Mandiri';
                } else {
                    $pem->status_ptm_lansia = 'Terkontrol';
                    $pem->kemandirian_lansia = 'Mandiri';
                }
                $pem->save();
            }
        }
    }
}
