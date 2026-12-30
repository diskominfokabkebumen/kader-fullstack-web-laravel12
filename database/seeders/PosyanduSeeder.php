<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Posyandu;
use App\Models\Pasien;
use App\Models\Pemeriksaan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PosyanduSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Bidan & Kader
        User::updateOrCreate(
            ['email' => 'bidan@posyandu.com'],
            ['name' => 'Bidan Siti', 'password' => Hash::make('password')]
        );

        // 2. Data Posyandu
        $p1 = Posyandu::create(['nama_posyandu' => 'Posyandu Mawar 01', 'alamat' => 'Desa Sukamaju RW 01']);
        $p2 = Posyandu::create(['nama_posyandu' => 'Posyandu Melati 02', 'alamat' => 'Desa Sukamaju RW 02']);

        // 3. Data Pasien
        $pasien1 = Pasien::create([
            'posyandu_id' => $p1->id,
            'nama' => 'Anindya Putri',
            'nik' => '3301015501230001',
            'tanggal_lahir' => '2023-05-10',
            'nama_ortu' => 'Budi Santoso',
        ]);

        $pasien2 = Pasien::create([
            'posyandu_id' => $p2->id, // Pasien dari Posyandu luar/sebelah
            'nama' => 'Rizky Pratama',
            'nik' => '3301011208220002',
            'tanggal_lahir' => '2022-08-12',
            'nama_ortu' => 'Ahmad Fauzi',
        ]);

        // 4. Data Pemeriksaan (Otomatis hitung status gizi di model)
        Pemeriksaan::create([
            'pasien_id' => $pasien1->id,
            'tanggal_pemeriksaan' => now()->subDays(5),
            'berat_badan' => 11.5,
            'tinggi_badan' => 85.0,
            'lingkar_kepala' => 46.0,
        ]);

        Pemeriksaan::create([
            'pasien_id' => $pasien2->id,
            'tanggal_pemeriksaan' => now()->subDays(2),
            'berat_badan' => 8.0,
            'tinggi_badan' => 68.0, // Indikasi stunting
            'lingkar_kepala' => 42.0,
        ]);
    }
}