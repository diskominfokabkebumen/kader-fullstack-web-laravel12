<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kecamatan;
use App\Models\Desa;
use App\Models\Posyandu;
use App\Models\Kader;
use App\Models\JadwalPosyandu;
use App\Models\Pasien;
use App\Models\Pemeriksaan;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Panggil DummyDataSeeder yang sudah lengkap
        $this->call([
            DummyDataSeeder::class,
        ]);
    }
}