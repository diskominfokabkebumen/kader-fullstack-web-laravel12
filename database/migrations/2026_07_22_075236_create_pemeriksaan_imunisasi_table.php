<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('pemeriksaan_imunisasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemeriksaan_id')->constrained('pemeriksaans')->cascadeOnDelete();
            $table->foreignId('imunisasi_id')->constrained('master_imunisasi')->cascadeOnDelete();
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    
    }

    public function down(): void
    {
        //
    }
};
