<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Puskesmas;
use App\Models\Kecamatan;
use App\Models\Desa;
use App\Models\Posyandu;
use App\Models\Kader;
use App\Models\Pasien;
use App\Models\Pemeriksaan;
use Carbon\Carbon;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1 & 2. Create Kecamatan & Puskesmas based on real data
        $kebumenData = [
            'Adimulyo' => [['nama' => 'Puskesmas Adimulyo', 'alamat' => 'Desa Kemujan']],
            'Alian' => [['nama' => 'Puskesmas Alian', 'alamat' => 'Desa Krakal']],
            'Ambal' => [['nama' => 'Puskesmas Ambal I', 'alamat' => 'Desa Ambalresmi'], ['nama' => 'Puskesmas Ambal II', 'alamat' => 'Desa Surobayan']],
            'Ayah' => [['nama' => 'Puskesmas Ayah I', 'alamat' => 'Desa Demangsari'], ['nama' => 'Puskesmas Ayah II', 'alamat' => 'Desa Jintung']],
            'Bonorowo' => [['nama' => 'Puskesmas Bonorowo', 'alamat' => 'Desa Bonorowo']],
            'Buayan' => [['nama' => 'Puskesmas Buayan', 'alamat' => 'Desa Buayan']],
            'Buluspesantren' => [['nama' => 'Puskesmas Buluspesantren I', 'alamat' => 'Desa Rantewringin'], ['nama' => 'Puskesmas Buluspesantren II', 'alamat' => 'Desa Setrojenar']],
            'Gombong' => [['nama' => 'Puskesmas Gombong I', 'alamat' => 'Kelurahan Wero'], ['nama' => 'Puskesmas Gombong II', 'alamat' => 'Kelurahan Gombong']],
            'Karanganyar' => [['nama' => 'Puskesmas Karanganyar', 'alamat' => 'Kelurahan Karanganyar']],
            'Karanggayam' => [['nama' => 'Puskesmas Karanggayam I', 'alamat' => 'Desa Karanggayam'], ['nama' => 'Puskesmas Karanggayam II', 'alamat' => 'Desa Kajoran']],
            'Karangsambung' => [['nama' => 'Puskesmas Karangsambung', 'alamat' => 'Desa Karangsambung']],
            'Kebumen' => [['nama' => 'Puskesmas Kebumen I', 'alamat' => 'Kelurahan Panjer'], ['nama' => 'Puskesmas Kebumen II', 'alamat' => 'Desa Jatisari'], ['nama' => 'Puskesmas Kebumen III', 'alamat' => 'Kelurahan Kutosari']],
            'Klirong' => [['nama' => 'Puskesmas Klirong I', 'alamat' => 'Desa Klegenwonosari'], ['nama' => 'Puskesmas Klirong II', 'alamat' => 'Desa Pandanlor']],
            'Kutowinangun' => [['nama' => 'Puskesmas Kutowinangun', 'alamat' => 'Desa Kutowinangun']],
            'Kuwarasan' => [['nama' => 'Puskesmas Kuwarasan', 'alamat' => 'Desa Kuwarasan']],
            'Mirit' => [['nama' => 'Puskesmas Mirit', 'alamat' => 'Desa Tlogoprayoto']],
            'Padureso' => [['nama' => 'Puskesmas Padureso', 'alamat' => 'Desa Padureso']],
            'Pejagoan' => [['nama' => 'Puskesmas Pejagoan', 'alamat' => 'Desa Pejagoan']],
            'Petanahan' => [['nama' => 'Puskesmas Petanahan', 'alamat' => 'Desa Petanahan']],
            'Poncowarno' => [['nama' => 'Puskesmas Poncowarno', 'alamat' => 'Desa Poncowarno']],
            'Prembun' => [['nama' => 'Puskesmas Prembun', 'alamat' => 'Desa Prembun']],
            'Puring' => [['nama' => 'Puskesmas Puring', 'alamat' => 'Desa Puring']],
            'Rowokele' => [['nama' => 'Puskesmas Rowokele', 'alamat' => 'Desa Rowokele']],
            'Sadang' => [['nama' => 'Puskesmas Sadang', 'alamat' => 'Desa Sadangkulon']],
            'Sempor' => [['nama' => 'Puskesmas Sempor I', 'alamat' => 'Desa Jatinegoro'], ['nama' => 'Puskesmas Sempor II', 'alamat' => 'Desa Bejiruyung']],
            'Sruweng' => [['nama' => 'Puskesmas Sruweng', 'alamat' => 'Desa Sruweng']],
        ];

        $kecamatanCounter = 1;
        $puskesmasCounter = 1;
        $firstPuskesmas = null;
        $secondPuskesmas = null;

        foreach ($kebumenData as $kecNama => $puskesmasList) {
            $kec = Kecamatan::updateOrCreate(
                ['nama' => 'Kecamatan ' . $kecNama],
                ['kode' => 'KEC' . str_pad($kecamatanCounter++, 3, '0', STR_PAD_LEFT)]
            );

            foreach ($puskesmasList as $p) {
                $pusk = Puskesmas::updateOrCreate(
                    ['nama_puskesmas' => $p['nama']],
                    [
                        'kode_puskesmas' => 'PKM' . str_pad($puskesmasCounter++, 3, '0', STR_PAD_LEFT),
                        'kecamatan_id' => $kec->id,
                        'alamat' => $p['alamat'],
                    ]
                );

                if (!$firstPuskesmas) {
                    $firstPuskesmas = $pusk;
                } elseif (!$secondPuskesmas) {
                    $secondPuskesmas = $pusk;
                }
            }
        }

        // Just to satisfy foreign keys for dummy Posyandu below
        $desa = Desa::firstOrCreate(['nama' => 'Desa Kemujan', 'kecamatan_id' => $firstPuskesmas->kecamatan_id]);

        $puskesmas1 = $firstPuskesmas;
        $puskesmas2 = $secondPuskesmas ?? $firstPuskesmas;

        // 3. Create Posyandu
        $posyandu1 = Posyandu::updateOrCreate(
            ['nama' => 'Posyandu Mars', 'puskesmas_id' => $puskesmas1->id],
            [
                'desa_id' => $desa->id,
                'alamat' => 'Jl. Galaksi No 1',
                'kategori' => 'Balita',
            ]
        );

        $posyandu2 = Posyandu::updateOrCreate(
            ['nama' => 'Posyandu Anggrek', 'puskesmas_id' => $puskesmas1->id],
            [
                'desa_id' => $desa->id,
                'alamat' => 'Jl. Taman No 5',
                'kategori' => 'Ibu Hamil',
            ]
        );

        $posyandu3 = Posyandu::updateOrCreate(
            ['nama' => 'Posyandu Beringin', 'puskesmas_id' => $puskesmas2->id],
            [
                'desa_id' => $desa->id,
                'alamat' => 'Jl. Hutan No 10',
                'kategori' => 'Lansia',
            ]
        );

        // 4. Create Users
        User::updateOrCreate(
            ['email' => 'dinas@example.com'],
            [
                'name' => 'Admin Dinas',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'puskesmas@example.com'],
            [
                'name' => 'Admin Puskesmas Sejahtera',
                'password' => Hash::make('password'),
                'role' => 'admin_puskesmas',
                'puskesmas_id' => $puskesmas1->id,
            ]
        );

        $userKader = User::updateOrCreate(
            ['email' => 'siti@example.com'],
            [
                'name' => 'Kader Siti',
                'password' => Hash::make('password'),
                'role' => 'kader',
                'puskesmas_id' => $puskesmas1->id,
            ]
        );

        Kader::updateOrCreate(
            ['posyandu_id' => $posyandu1->id, 'nama' => 'Kader Siti'],
            []
        );

        // 5. Create Multiple Pasien using loop for Balita, Ibu Hamil, Lansia
        $balitaPasiens = [];
        for ($i = 1; $i <= 15; $i++) {
            $balitaPasiens[] = Pasien::updateOrCreate(
                ['nik' => '32010101010100' . str_pad($i, 2, '0', STR_PAD_LEFT)],
                [
                    'nama' => 'Balita Dummy ' . $i,
                    'posyandu_id' => $posyandu1->id,
                    'tanggal_lahir' => Carbon::now()->subMonths(rand(1, 50)),
                    'alamat' => 'Jl. Bunga No ' . $i,
                    'kategori' => 'Balita',
                    'bb_lahir' => rand(25, 40) / 10,
                    'tb_lahir' => rand(45, 55),
                    'nama_ayah' => 'Ayah ' . $i,
                    'nama_ibu' => 'Ibu ' . $i,
                    'no_telp' => '0812' . rand(10000000, 99999999),
                ]
            );
        }

        $ibuHamilPasiens = [];
        for ($i = 16; $i <= 25; $i++) {
            $ibuHamilPasiens[] = Pasien::updateOrCreate(
                ['nik' => '32010101010100' . $i],
                [
                    'nama' => 'Ibu Hamil Dummy ' . $i,
                    'posyandu_id' => $posyandu2->id,
                    'tanggal_lahir' => Carbon::now()->subYears(rand(20, 35)),
                    'alamat' => 'Jl. Taman No ' . $i,
                    'kategori' => 'Ibu Hamil',
                    'jeniskelamin' => 'P',
                ]
            );
        }
        
        $lansiaPasiens = [];
        for ($i = 26; $i <= 35; $i++) {
            $lansiaPasiens[] = Pasien::updateOrCreate(
                ['nik' => '32010101010100' . $i],
                [
                    'nama' => 'Lansia Dummy ' . $i,
                    'posyandu_id' => $posyandu3->id,
                    'tanggal_lahir' => Carbon::now()->subYears(rand(60, 80)),
                    'alamat' => 'Jl. Hutan No ' . $i,
                    'kategori' => 'Lansia',
                ]
            );
        }

        // 6. Create Pemeriksaan (3 per pasien balita)
        foreach ($balitaPasiens as $pasien) {
            for ($j = 1; $j <= 3; $j++) {
                Pemeriksaan::updateOrCreate(
                    [
                        'pasien_id' => $pasien->id, 
                        'user_id' => $userKader->id, 
                        'tanggal_pemeriksaan' => Carbon::now()->subMonths(3 - $j)
                    ],
                    [
                        'berat_badan' => 8 + ($j * 0.5),
                        'tinggi_badan' => 70 + ($j * 1.5),
                        'lingkar_kepala' => 40 + ($j * 0.2),
                        'status_gizi' => (rand(1, 10) > 8) ? 'Stunting' : 'Normal',
                        'indikasi_stunting' => (rand(1, 10) > 8) ? 'Ya' : 'Tidak',
                    ]
                );
            }
        }
        
        // Pemeriksaan Ibu Hamil
        foreach ($ibuHamilPasiens as $pasien) {
            for ($j = 1; $j <= 2; $j++) {
                Pemeriksaan::updateOrCreate(
                    [
                        'pasien_id' => $pasien->id, 
                        'user_id' => $userKader->id, 
                        'tanggal_pemeriksaan' => Carbon::now()->subMonths(2 - $j)
                    ],
                    [
                        'berat_badan' => 60 + ($j * 2),
                        'tinggi_badan' => 160,
                        'tensi_darah' => '120/80',
                        'lingkar_lengan' => 24 + $j,
                        'tablet_tambah_darah' => 30,
                        'imunisasi_tetanus' => 'TT' . $j,
                        'risiko_kehamilan' => (rand(1, 10) > 8) ? 'Risiko Tinggi' : 'Normal',
                    ]
                );
            }
        }

        // Pemeriksaan Lansia
        foreach ($lansiaPasiens as $pasien) {
            for ($j = 1; $j <= 2; $j++) {
                Pemeriksaan::updateOrCreate(
                    [
                        'pasien_id' => $pasien->id, 
                        'user_id' => $userKader->id, 
                        'tanggal_pemeriksaan' => Carbon::now()->subMonths(2 - $j)
                    ],
                    [
                        'berat_badan' => 50 + ($j * 1),
                        'tinggi_badan' => 155,
                        'tensi_darah' => '130/90',
                        'catatan_kader' => 'Keluhan linu-linu',
                    ]
                );
            }
        }

        // 7. Create Master Penyakit & Pemeriksaan Penyakit
        $penyakits = [
            \App\Models\MasterPenyakit::updateOrCreate(['kode_icd10' => 'A09'], ['nama' => 'Diare']),
            \App\Models\MasterPenyakit::updateOrCreate(['kode_icd10' => 'J00'], ['nama' => 'Salesma (Pilek)']),
            \App\Models\MasterPenyakit::updateOrCreate(['kode_icd10' => 'B05'], ['nama' => 'Campak']),
            \App\Models\MasterPenyakit::updateOrCreate(['kode_icd10' => 'R50.9'], ['nama' => 'Demam']),
            \App\Models\MasterPenyakit::updateOrCreate(['kode_icd10' => 'A01.0'], ['nama' => 'Tifus']),
            \App\Models\MasterPenyakit::updateOrCreate(['kode_icd10' => 'L01'], ['nama' => 'Impetigo (Infeksi Kulit)']),
        ];

        // Attach penyakit secara acak ke sebagian pemeriksaan (simulasi variasi grafik)
        $pemeriksaans = Pemeriksaan::inRandomOrder()->take(20)->get();
        foreach ($pemeriksaans as $pem) {
            \Illuminate\Support\Facades\DB::table('pemeriksaan_penyakit')->insertOrIgnore([
                'pemeriksaan_id' => $pem->id,
                'penyakit_id' => $penyakits[array_rand($penyakits)]->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        // 8. Jadwal Posyandu
        \App\Models\JadwalPosyandu::updateOrCreate(
            ['posyandu_id' => $posyandu1->id, 'minggu_ke' => 1, 'hari' => 'Selasa'],
            ['waktu_mulai' => '08:00', 'waktu_selesai' => '12:00', 'status' => 'Aktif', 'kegiatan' => 'Penimbangan Balita']
        );
    }
}
