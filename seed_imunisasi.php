<?php
use App\Models\MasterImunisasi;
use Illuminate\Support\Facades\DB;

$data = [
    ['nama' => 'Hepatitis B (HB-0)', 'kategori' => 'Dasar', 'usia_min' => 0, 'usia_max' => 1],
    ['nama' => 'BCG', 'kategori' => 'Dasar', 'usia_min' => 0, 'usia_max' => 1],
    ['nama' => 'Polio Tetes (OPV)', 'kategori' => 'Dasar', 'usia_min' => 0, 'usia_max' => 60],
    ['nama' => 'Polio Suntik (IPV)', 'kategori' => 'Dasar', 'usia_min' => 4, 'usia_max' => 60],
    ['nama' => 'DPT-HB-Hib', 'kategori' => 'Dasar', 'usia_min' => 1, 'usia_max' => 84],
    ['nama' => 'PCV', 'kategori' => 'Dasar', 'usia_min' => 2, 'usia_max' => 60],
    ['nama' => 'Rotavirus (Monovalen)', 'kategori' => 'Dasar', 'usia_min' => 1, 'usia_max' => 6],
    ['nama' => 'Rotavirus (Pentavalen)', 'kategori' => 'Dasar', 'usia_min' => 1, 'usia_max' => 8],
    ['nama' => 'Campak-Rubella (MR)', 'kategori' => 'Dasar', 'usia_min' => 9, 'usia_max' => 12],
    
    ['nama' => 'PCV Booster', 'kategori' => 'Lanjutan', 'usia_min' => 12, 'usia_max' => 60],
    ['nama' => 'DPT-HB-Hib Booster', 'kategori' => 'Lanjutan', 'usia_min' => 18, 'usia_max' => 84],
    ['nama' => 'Campak-Rubella (MR) Booster', 'kategori' => 'Lanjutan', 'usia_min' => 18, 'usia_max' => 84],
    
    ['nama' => 'Influenza', 'kategori' => 'Tambahan', 'usia_min' => 6, 'usia_max' => null],
    ['nama' => 'Japanese Encephalitis (JE)', 'kategori' => 'Tambahan', 'usia_min' => 9, 'usia_max' => 180],
    ['nama' => 'Varisela (Cacar Air)', 'kategori' => 'Tambahan', 'usia_min' => 12, 'usia_max' => null],
    ['nama' => 'Hepatitis A', 'kategori' => 'Tambahan', 'usia_min' => 12, 'usia_max' => null],
    ['nama' => 'Tifoid', 'kategori' => 'Tambahan', 'usia_min' => 24, 'usia_max' => null],
    ['nama' => 'Dengue (DBD)', 'kategori' => 'Tambahan', 'usia_min' => 72, 'usia_max' => 192],
    ['nama' => 'HPV', 'kategori' => 'Tambahan', 'usia_min' => 108, 'usia_max' => null],
];

DB::table('master_imunisasi')->truncate();

foreach ($data as $item) {
    MasterImunisasi::create([
        'nama' => $item['nama'],
        'kategori' => $item['kategori'],
        'usia_min' => $item['usia_min'],
        'usia_max' => $item['usia_max'],
    ]);
}
echo "Seeded ".count($data)." immunizations successfully!\n";
