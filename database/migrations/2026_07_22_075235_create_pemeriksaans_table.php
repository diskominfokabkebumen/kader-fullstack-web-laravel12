<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemeriksaans', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke Pasien & Posyandu
            $table->foreignId('pasien_id')->constrained('pasiens')->cascadeOnDelete();
            $table->foreignId('posyandu_id')->nullable()->constrained('posyandus')->nullOnDelete();
            
            // Relasi ke Jadwal Posyandu (Opsional / Boleh Kosong)
            // Catatan: Jika tabel jadwal kamu bernama 'jadwal_posyandus', gunakan constrained('jadwal_posyandus')
            $table->foreignId('jadwal_id')->nullable()->constrained('jadwal_posyandus')->nullOnDelete();
            
            $table->date('tanggal_pemeriksaan');
            
            // Angka Fisik (Pengukuran)
            $table->decimal('berat_badan', 5, 2)->nullable();
            $table->decimal('tinggi_badan', 5, 2)->nullable();
            $table->decimal('lingkar_kepala', 5, 2)->nullable();
            $table->decimal('lingkar_lengan', 5, 2)->nullable();
            $table->string('tensi_darah')->nullable();
            
            $table->text('keluhan')->nullable();
            $table->text('catatan_kader')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemeriksaans');
    }
};