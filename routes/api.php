<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PasienController;
use App\Http\Controllers\Api\PemeriksaanController;
use App\Http\Controllers\Api\JadwalController;
use App\Http\Controllers\Api\PasienApiController;

Route::post('/login', [AuthController::class, 'login']);

// Rute untuk download file (public / butuh penyesuaian auth jika via header)
Route::get('/laporan/download/{filename}', [\App\Http\Controllers\Api\LaporanController::class, 'downloadLaporan']);

// --- JALUR SINKRONISASI FLUTTER (Dikeluarkan dari satpam login untuk sementara) ---
Route::get('/pasien', [PasienController::class, 'index']); // Pencarian Pasien Offline
Route::post('/pasien', [PasienController::class, 'store']); // Tambah Pasien Baru
Route::post('/pemeriksaan', [PemeriksaanController::class, 'store']); // Tambah Data Pemeriksaan
Route::get('/pasien/scan/{identifier}', [PasienController::class, 'getByScan']); // Ambil data pasien via Scan QR UUID/NIK

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profil', [AuthController::class, 'getProfile']);
    Route::put('/ubah_password', [AuthController::class, 'updatePassword']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/laporan/harian', [\App\Http\Controllers\Api\LaporanController::class, 'laporanHarian']); // Generate Laporan Harian
    Route::get('/laporan/mingguan', [\App\Http\Controllers\Api\LaporanController::class, 'laporanMingguan']); // Generate Laporan Mingguan
    Route::get('/laporan/bulanan', [\App\Http\Controllers\Api\LaporanController::class, 'laporanBulanan']); // Generate Laporan Bulanan
    
    // Master Data
    Route::get('/master-data/imunisasi', [\App\Http\Controllers\Api\MasterDataController::class, 'jenisImunisasi']);
    Route::get('/master-data/vitamin', [\App\Http\Controllers\Api\MasterDataController::class, 'jenisVitamin']);
    Route::get('/master-data/keluhan', [\App\Http\Controllers\Api\MasterDataController::class, 'keluhan']);
    Route::get('/master-data/penyakit', [\App\Http\Controllers\Api\MasterDataController::class, 'penyakit']);
    Route::get('/master-data/puskesmas', [\App\Http\Controllers\Api\MasterDataController::class, 'puskesmas']);
    
    // Rute Pasien & Pemeriksaan lainnya (tetap butuh login)
    Route::get('/pasien/{nik}', [PasienController::class, 'getByNik']);
    Route::put('/pasien/{nik}', [PasienController::class, 'update']); // Koreksi Data Pasien
    Route::get('/pasien/{nik}/qr', [PasienController::class, 'qrCode']); // Dapatkan Gambar QR Code
    Route::get('/pasien/{id}/koordinat', [PasienController::class, 'updateKoordinat']); // Update Koordinat Pasien
    Route::get('/pasien/{nik}/riwayat', [PasienController::class, 'riwayat']); // Riwayat Pemeriksaan KMS
    Route::get('/pasien/{nik}/grafik', [PasienController::class, 'grafik']);
    
    // Koreksi
    Route::put('/koreksi', [PasienController::class, 'ajukanKoreksi']); // Ajukan Koreksi Data Pemeriksaan
    Route::put('/koreksi/imunisasi', [PasienController::class, 'koreksiImunisasi']); // Koreksi Tindakan Imunisasi
    
    Route::get('/jadwal', [JadwalController::class, 'index']);
    Route::post('/sync', [\App\Http\Controllers\Api\SyncController::class, 'sync']);
    
    // Dashboard
    Route::get('/dashboard/summary', [\App\Http\Controllers\Api\DashboardController::class, 'getDashboardSummary']); // Summary Dashboard Kader
    Route::get('/dashboard/qr-massal', [\App\Http\Controllers\Api\DashboardController::class, 'getQrMassal']);
    Route::get('/dashboard/peringatan-dini', [\App\Http\Controllers\Api\DashboardController::class, 'getPeringatanDini']);
});
Route::post('/sync-pasien', [\App\Http\Controllers\Api\SyncController::class, 'syncPasien']);
Route::post('/pasien', [PasienApiController::class, 'store']);