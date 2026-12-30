<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kecamatan;
use App\Models\Desa;
use App\Models\Puskesmas;
use App\Models\Posyandu;
use App\Models\Pasien;
use App\Models\Pemeriksaan;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Support\Carbon;

class KebumenPopulationSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // Hapus data Pasien dan Pemeriksaan yang lama agar tidak tumpang tindih
        \DB::statement('TRUNCATE TABLE pemeriksaans CASCADE');
        \DB::statement('TRUNCATE TABLE pasiens CASCADE');

        // Data 1% Populasi BPS 2024
        $populationData = [
            'Ayah' => ['balita' => 42, 'bumil' => 6, 'lansia' => 10],
            'Buayan' => ['balita' => 41, 'bumil' => 7, 'lansia' => 11],
            'Puring' => ['balita' => 35, 'bumil' => 6, 'lansia' => 9],
            'Petanahan' => ['balita' => 37, 'bumil' => 5, 'lansia' => 8],
            'Klirong' => ['balita' => 36, 'bumil' => 6, 'lansia' => 9],
            'Buluspesantren' => ['balita' => 36, 'bumil' => 6, 'lansia' => 9],
            'Ambal' => ['balita' => 39, 'bumil' => 5, 'lansia' => 8],
            'Mirit' => ['balita' => 24, 'bumil' => 5, 'lansia' => 7],
            'Bonorowo' => ['balita' => 13, 'bumil' => 2, 'lansia' => 3],
            'Prembun' => ['balita' => 15, 'bumil' => 2, 'lansia' => 4],
            'Padureso' => ['balita' => 11, 'bumil' => 1, 'lansia' => 2],
            'Kutowinangun' => ['balita' => 28, 'bumil' => 5, 'lansia' => 7],
            'Alian' => ['balita' => 41, 'bumil' => 7, 'lansia' => 11],
            'Poncowarno' => ['balita' => 32, 'bumil' => 2, 'lansia' => 4],
            'Kebumen' => ['balita' => 68, 'bumil' => 12, 'lansia' => 18],
            'Pejagoan' => ['balita' => 22, 'bumil' => 6, 'lansia' => 9],
            'Sruweng' => ['balita' => 31, 'bumil' => 5, 'lansia' => 8],
            'Adimulyo' => ['balita' => 19, 'bumil' => 3, 'lansia' => 5],
            'Kuwarasan' => ['balita' => 30, 'bumil' => 4, 'lansia' => 6],
            'Rowokele' => ['balita' => 29, 'bumil' => 4, 'lansia' => 6],
            'Sempor' => ['balita' => 35, 'bumil' => 7, 'lansia' => 10],
            'Gombong' => ['balita' => 24, 'bumil' => 4, 'lansia' => 6],
            'Karanganyar' => ['balita' => 18, 'bumil' => 2, 'lansia' => 4],
            'Karanggayam' => ['balita' => 39, 'bumil' => 6, 'lansia' => 9],
            'Sadang' => ['balita' => 14, 'bumil' => 2, 'lansia' => 3],
            'Karangsambung' => ['balita' => 29, 'bumil' => 4, 'lansia' => 6],
        ];

        // Dapatkan satu admin super atau kader untuk fallback
        $fallbackUserId = User::first()->id;

        foreach ($populationData as $kecamatanName => $data) {
            // Cari kecamatan di DB
            $kecamatan = Kecamatan::where('nama', 'like', "%$kecamatanName%")->first();
            if (!$kecamatan) continue;

            // Cari semua posyandu di kecamatan ini (via puskesmas/desa)
            $posyandus = Posyandu::whereHas('puskesmas', function($q) use ($kecamatan) {
                $q->where('kecamatan_id', $kecamatan->id);
            })->get();

            if ($posyandus->isEmpty()) continue;

            $this->seedPatients($posyandus, $data['balita'], 'Balita', $faker, $fallbackUserId);
            $this->seedPatients($posyandus, $data['bumil'], 'Ibu Hamil', $faker, $fallbackUserId);
            $this->seedPatients($posyandus, $data['lansia'], 'Lansia', $faker, $fallbackUserId);
        }

        // Panggil seeder penyakit untuk menetapkan penyakit ke populasi baru
        $this->call(KebumenPenyakitSeeder::class);
    }

    private function seedPatients($posyandus, $count, $kategori, $faker, $fallbackUserId)
    {
        for ($i = 0; $i < $count; $i++) {
            $posyandu = $posyandus->random();
            
            // Random birth date based on category
            if ($kategori === 'Balita') {
                $tanggalLahir = Carbon::now()->subDays(rand(30, 1800)); // 1-59 months
                $jk = $faker->randomElement(['L', 'P']);
            } elseif ($kategori === 'Ibu Hamil') {
                $tanggalLahir = Carbon::now()->subYears(rand(20, 40));
                $jk = 'P';
            } else { // Lansia
                $tanggalLahir = Carbon::now()->subYears(rand(60, 90));
                $jk = $faker->randomElement(['L', 'P']);
            }

            $pasien = Pasien::create([
                'posyandu_id' => $posyandu->id,
                'nik' => $faker->numerify('3305##########'),
                'nama' => $faker->name($jk === 'L' ? 'male' : 'female'),
                'tanggal_lahir' => $tanggalLahir,
                'jeniskelamin' => $jk,
                'nama_ibu' => $faker->name('female'),
                'nama_ayah' => $faker->name('male'),
                'rt' => str_pad(rand(1, 10), 2, '0', STR_PAD_LEFT),
                'rw' => str_pad(rand(1, 10), 2, '0', STR_PAD_LEFT),
                'alamat' => $faker->address,
            ]);

            // Dapatkan user (Kader) dari puskesmas ini jika ada
            $kader = User::where('puskesmas_id', $posyandu->puskesmas_id)->where('role', 'kader')->first();
            $userId = $kader ? $kader->id : $fallbackUserId;

            // Buat pemeriksaan untuk pasien ini (agar muncul di peta)
            $pemeriksaan = new Pemeriksaan([
                'pasien_id' => $pasien->id,
                'posyandu_id' => $posyandu->id,
                'user_id' => $userId,
                'tanggal_pemeriksaan' => Carbon::now()->subDays(rand(1, 30)),
                'berat_badan' => $kategori === 'Balita' ? rand(5, 20) : rand(45, 80),
                'tinggi_badan' => $kategori === 'Balita' ? rand(60, 110) : rand(145, 175),
                'catatan_kader' => 'Data tersinkronisasi dari BPS.',
            ]);

            if ($kategori === 'Balita') {
                $pemeriksaan->lingkar_kepala = rand(30, 50);
                $pemeriksaan->status_gizi = $faker->randomElement(['Normal', 'Normal', 'Normal', 'Gizi Kurang', 'Gizi Buruk']);
                $pemeriksaan->indikasi_stunting = $faker->randomElement(['Tidak', 'Tidak', 'Tidak', 'Tidak', 'Tidak', 'Ya']);
                $pemeriksaan->sedang_hamil = 'Tidak';
            } elseif ($kategori === 'Ibu Hamil') {
                $pemeriksaan->sedang_hamil = 'Ya';
                $pemeriksaan->tensi_darah = '120/80';
                $pemeriksaan->lingkar_lengan = rand(210, 250) / 10; // 21.0 to 25.0 cm
                $pemeriksaan->risiko_kehamilan = $faker->randomElement(['Normal', 'Normal', 'Risiko Tinggi']);
                $pemeriksaan->tablet_tambah_darah = rand(10, 30);
            } else { // Lansia
                $pemeriksaan->sedang_hamil = 'Tidak';
            }

            $pemeriksaan->save();
        }
    }
}
