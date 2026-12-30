<?php

namespace Database\Seeders;

use App\Models\Desa;
use App\Models\Puskesmas;
use App\Models\Posyandu;
use App\Models\Pasien;
use App\Models\Pemeriksaan;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MoreDummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // Loop all puskesmas to give them some data
        $puskesmasList = Puskesmas::all();

        // Beberapa koordinat base di Kebumen
        $baseLat = -7.66;
        $baseLng = 109.65;

        foreach ($puskesmasList as $pkm) {
            // Cek apakah puskesmas ini sudah punya desa
            $desa = Desa::where('kecamatan_id', $pkm->kecamatan_id)->first();
            if (!$desa) {
                $desa = Desa::create([
                    'kecamatan_id' => $pkm->kecamatan_id,
                    'nama' => 'Desa Dummy ' . $faker->city,
                ]);
            }

            // Bikin 2 Posyandu untuk tiap Puskesmas
            for ($i = 1; $i <= 2; $i++) {
                // Generate random coordinate near Kebumen
                $lat = $baseLat + ($faker->randomFloat(4, -0.1, 0.1));
                $lng = $baseLng + ($faker->randomFloat(4, -0.1, 0.1));

                $posyandu = Posyandu::create([
                    'puskesmas_id' => $pkm->id,
                    'desa_id' => $desa->id,
                    'nama' => 'Posyandu ' . $faker->colorName . ' ' . $i,
                    'alamat' => $faker->address,
                    'kategori' => 'Balita',
                    'status' => 'Aktif',
                    'latitude' => $lat,
                    'longitude' => $lng,
                ]);

                // Bikin 5 Pasien Balita di Posyandu ini
                for ($j = 0; $j < 5; $j++) {
                    $umurBulan = rand(1, 48); // umur 1 s.d 48 bulan
                    $tanggalLahir = Carbon::now()->subMonths($umurBulan);
                    $jeniskelamin = rand(0, 1) ? 'L' : 'P';
                    
                    $pasien = Pasien::create([
                        'posyandu_id' => $posyandu->id,
                        'nik' => $faker->numerify('3305############'),
                        'nama' => $faker->name($jeniskelamin == 'L' ? 'male' : 'female'),
                        'jeniskelamin' => $jeniskelamin,
                        'tanggal_lahir' => $tanggalLahir->format('Y-m-d'),
                        'tempat_lahir' => 'Kebumen',
                        'alamat' => $faker->address,
                        'nama_ayah' => $faker->name('male'),
                        'nama_ibu' => $faker->name('female'),
                        'bb_lahir' => rand(25, 40) / 10,
                        'tb_lahir' => rand(45, 55),
                        'status' => 'Aktif',
                    ]);

                    // Bikin pemeriksaan bulan ini untuk pasien
                    $isStunting = rand(1, 10) > 8 ? 'Ya' : 'Tidak'; // 20% chance stunting
                    
                    Pemeriksaan::create([
                        'pasien_id' => $pasien->id,
                        'tanggal_pemeriksaan' => Carbon::now()->format('Y-m-d'),
                        'berat_badan' => rand(5, 15),
                        'tinggi_badan' => rand(60, 100),
                        'lingkar_kepala' => rand(30, 45),
                        'lingkar_lengan' => rand(10, 15),
                        'status_gizi' => $isStunting === 'Ya' ? 'Buruk' : 'Baik',
                        'indikasi_stunting' => $isStunting,
                        'catatan_kader' => 'Pemeriksaan rutin bulan ini.',
                    ]);
                }

                // Bikin 2 Ibu Hamil di Posyandu ini
                for ($k = 0; $k < 2; $k++) {
                    $umurTahun = rand(20, 35);
                    $tanggalLahir = Carbon::now()->subYears($umurTahun);
                    
                    $bumil = Pasien::create([
                        'posyandu_id' => $posyandu->id,
                        'nik' => $faker->numerify('3305############'),
                        'nama' => $faker->name('female'),
                        'jeniskelamin' => 'P',
                        'tanggal_lahir' => $tanggalLahir->format('Y-m-d'),
                        'tempat_lahir' => 'Kebumen',
                        'alamat' => $faker->address,
                        'status' => 'Aktif',
                    ]);

                    $isRisiko = rand(1, 10) > 7 ? 'Risiko Tinggi' : 'Normal';

                    Pemeriksaan::create([
                        'pasien_id' => $bumil->id,
                        'tanggal_pemeriksaan' => Carbon::now()->format('Y-m-d'),
                        'berat_badan' => rand(50, 75),
                        'tinggi_badan' => rand(150, 165),
                        'tensi_darah' => '120/80',
                        'sedang_hamil' => 'Ya',
                        'risiko_kehamilan' => $isRisiko,
                        'catatan_kader' => 'Pemeriksaan kehamilan rutin.',
                    ]);
                }
            }
        }
    }
}
