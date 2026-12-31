```markdown
# KADER+ — Sistem Web Admin & Backend API Posyandu ILP

## Tentang Aplikasi
Aplikasi web dan layanan backend berbasis **Laravel 13** dengan basis data **PostgreSQL** untuk mengelola data posyandu, kader, dan pasien lintas siklus hidup (ILP), sekaligus melayani sinkronisasi data dari aplikasi **KADER+ Mobile**.

## Fitur Utama
- Manajemen data pasien, posyandu, dan akun kader/pengelola sesuai cakupan akses.
- Endpoint API sinkronisasi data pasien (`POST /api/sync-pasien`) untuk perangkat mobile.
- Pemantauan kegiatan layanan luar gedung dan rekapitulasi data.
- Halaman Kebijakan Privasi yang dapat diakses pada aplikasi web.

## Alur Kerja Sistem
1. Admin atau pengelola masuk ke sistem web dan mengelola data posyandu, kader, serta pasien.
2. Aplikasi mobile mengirimkan data hasil pencatatan lapangan ke endpoint API Laravel.
3. Backend memvalidasi dan menyimpan data ke PostgreSQL, lalu mengembalikan status sinkronisasi.

## Teknologi yang Digunakan
- PHP & Laravel 13
- PostgreSQL
- Blade Template & Vite

## Struktur Proyek
- `app/` — model, controller (termasuk API), dan logika aplikasi
- `routes/` — definisi rute web (`routes/web.php`) dan rute API (`routes/api.php`)
- `resources/views/` — tampilan antarmuka web (Blade)
- `database/` — migrasi dan seeder basis data

## Dokumentasi & Cara Menjalankan
1. Pasang dependensi PHP dan frontend:
   ```bash
   composer install
   npm install
