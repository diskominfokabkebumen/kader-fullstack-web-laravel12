<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kecamatan;
use App\Models\Desa;
use App\Models\Puskesmas;
use App\Models\Posyandu;
use App\Models\Pasien;
use Illuminate\Support\Facades\DB;

class PrembunPosyanduSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Pecarikan' => ['SIDODADI 1', 'SIDODADI 2', 'SIDOMAJU 1', 'SIDOMAJU 2'],
            'Sembirkadipaten' => ['MAKMUR', 'PRIHATIN', 'SUBUR', 'TRI LESTARI', 'TEGUH LESTARI'],
            'Kedungwaru' => ['MARGO SEHAT', 'MUJI RAHAYU', 'SIDO RAHAYU', 'ARUM SARI', 'KARYA BAKTI', 'KRIDA UTAMA', 'RAHAYU'],
            'Pesuningan' => ['BUDI LESTARI', 'SRI LESTARI', 'MAWAR', 'MUJI RAHAYU', 'MULTI RAHAYU', 'MELATI', 'ARI LESTARI'],
            'Bagung' => ['SANTOSO', 'SEHAT', 'LESTARI', 'SUBUR', 'SEGAR 3', 'SEGAR 2', 'SEGAR 1'],
            'Tersobo' => ['MELATI', 'WIJI RAHAYU', 'TERATAI', 'MAWAR'],
            'Sidogede' => ['TERATAI', 'KENANGA', 'MEKARSARI', 'NUSA INDAH', 'ANGGERK', 'MELATI PUTIH', 'MAWAR MERAH'],
            'Mulyosri' => ['SUMBER WARAS', 'MARDI WALUYO', 'SIWI PENI', 'SIDOMUKTI'],
            'Kabuaran' => ['TUSI LESTARI', 'DWI LESTARI', 'MUGI RAHAYU', 'SRI REJEKI', 'RUMI LESTARI', 'JAMIL LESTARI'],
            'Tunggalroso' => ['DWI LESTARI', 'RUSMI LESTARI', 'SRI LESTARI', 'RUKUN IBU', 'RINI ERNIASIH', 'SRI REJEKI'],
            'Kedungbulus' => ['NGUDI LESTARI', 'SALIRO BUDI', 'ASIH SALIRO', 'SARI ASIH', 'LESTARI'],
            'Kabekelan' => ['SEJAHTERA', 'SUKAMAJU', 'BASUKI RAHMAT', 'LESTARI', 'BANJARAN', 'SIDODADI SEHAT', 'SABAR SIDOMAJU'],
            'Prembun' => ['ANGGREK JINGGA', 'DWI LESTARI', 'OMEGA', 'SUGIARTI', 'MAWAR MERAH', 'MELATI PUTIH', 'WURNIASIH', 'TERANG BULAN', 'TRI SAKTI'],
        ];

        $kecamatan = Kecamatan::where('nama', 'Prembun')->first();
        if (!$kecamatan) {
            $this->command->error('Kecamatan Prembun not found!');
            return;
        }

        $puskesmas = Puskesmas::firstOrCreate(
            ['nama_puskesmas' => 'Puskesmas Prembun'],
            ['kecamatan_id' => $kecamatan->id, 'alamat' => 'Prembun']
        );

        $desaCoordinates = [
            'Prembun' => [-7.7153, 109.8009],
            'Kabekelan' => [-7.7150, 109.7890],
            'Pesuningan' => [-7.7200, 109.8050],
            'Pecarikan' => [-7.7300, 109.8150],
            'Sembirkadipaten' => [-7.7250, 109.7900],
            'Kedungwaru' => [-7.7100, 109.8200],
            'Bagung' => [-7.7050, 109.7950],
            'Tersobo' => [-7.6950, 109.8050],
            'Sidogede' => [-7.6900, 109.8150],
            'Mulyosri' => [-7.7000, 109.7850],
            'Kabuaran' => [-7.6850, 109.7950],
            'Tunggalroso' => [-7.6800, 109.8050],
            'Kedungbulus' => [-7.6750, 109.7900],
        ];

        foreach ($data as $desaName => $posyandus) {
            $desa = Desa::where('nama', $desaName)->where('kecamatan_id', $kecamatan->id)->first();
            if (!$desa) {
                $this->command->warn("Desa $desaName not found!");
                continue;
            }

            $baseLat = $desaCoordinates[$desaName][0] ?? -7.7135;
            $baseLng = $desaCoordinates[$desaName][1] ?? 109.8000;

            // Dapatkan posyandu dummy yang sudah ada di desa ini
            $existingPosyandus = Posyandu::where('desa_id', $desa->id)->get();
            $existingCount = $existingPosyandus->count();

            $firstRealId = null;

            foreach ($posyandus as $index => $posyanduName) {
                $posyanduName = ucwords(strtolower($posyanduName));
                
                // Offset koordinat secara random sekitar 100-300 meter agar tidak bertumpuk
                $lat = $baseLat + (rand(-30, 30) / 10000);
                $lng = $baseLng + (rand(-30, 30) / 10000);
                
                if ($index < $existingCount) {
                    // Rename existing dummy posyandu to real name and update coordinates
                    $posyandu = $existingPosyandus[$index];
                    $posyandu->update([
                        'nama' => $posyanduName,
                        'puskesmas_id' => $puskesmas->id,
                        'latitude' => $lat,
                        'longitude' => $lng
                    ]);
                } else {
                    // Create new posyandu
                    $posyandu = Posyandu::create([
                        'nama' => $posyanduName,
                        'desa_id' => $desa->id,
                        'puskesmas_id' => $puskesmas->id,
                        'latitude' => $lat,
                        'longitude' => $lng
                    ]);
                }

                if ($index === 0) {
                    $firstRealId = $posyandu->id;
                }
            }

            // Jika ada sisa posyandu dummy, pindahkan pasiennya dan hapus
            if ($existingCount > count($posyandus)) {
                for ($i = count($posyandus); $i < $existingCount; $i++) {
                    $excessPosyandu = $existingPosyandus[$i];
                    Pasien::where('posyandu_id', $excessPosyandu->id)->update(['posyandu_id' => $firstRealId]);
                    $excessPosyandu->delete();
                }
            }
        }
        
        $this->command->info('Prembun Posyandus updated successfully!');
    }
}
