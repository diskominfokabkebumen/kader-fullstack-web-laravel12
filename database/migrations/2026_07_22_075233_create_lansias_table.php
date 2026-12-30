<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('lansias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained('pasiens')->cascadeOnDelete();
            $table->string('nama_penanggung_jawab')->nullable();
            $table->string('no_hp_penanggung_jawab')->nullable();
            $table->text('riwayat_penyakit_keluarga')->nullable();
            $table->timestamps();
        });
    
    }

    public function down(): void
    {
        //
    }
};
