<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pasien;
use App\Models\Posyandu;
use Faker\Factory as Faker;

class PasienSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // Daftar nama perempuan khas Indonesia untuk Ibu Hamil (bebas gelar bapak-bapak)
        $namaIbu = [
            'Siti Aminah', 'Dewi Lestari', 'Fitriani', 'Rina Astuti', 'Sri Wahyuni',
            'Nurfadhilah', 'Eka Rahmawati', 'Anisa Putri', 'Kartika Sari', 'Dian Sastro',
            'Bunga Lestari', 'Indah Permata', 'Lilis Karlina', 'Ratu Felisha', 'Maya Ahmad'
        ];

        $posyanduIds = Posyandu::pluck('id')->toArray();
        $kategoriList = ['balita', 'lansia', 'ibu_hamil'];

        for ($i = 0; $i < 30; $i++) {
            $kategori = $faker->randomElement($kategoriList);

            if ($kategori === 'ibu_hamil') {
                $tanggalLahir = $faker->dateTimeBetween('-38 years', '-20 years')->format('Y-m-d');
                $nama = $faker->randomElement($namaIbu) . ' ' . $faker->lastName();
            } elseif ($kategori === 'balita') {
                $tanggalLahir = $faker->dateTimeBetween('-5 years', 'now')->format('Y-m-d');
                $nama = $faker->firstName() . ' ' . $faker->lastName(); // Nama anak-anak polos tanpa gelar
            } else { // lansia
                $tanggalLahir = $faker->dateTimeBetween('-80 years', '-60 years')->format('Y-m-d');
                $nama = $faker->name();
            }

            Pasien::create([
                'nama' => $nama,
                'nik' => $faker->nik(),
                'kategori' => $kategori,
                'posyandu_id' => !empty($posyanduIds) ? $faker->randomElement($posyanduIds) : null,
                'tanggal_lahir' => $tanggalLahir,
                'alamat' => $faker->address(),
            ]);
        }
    }
}