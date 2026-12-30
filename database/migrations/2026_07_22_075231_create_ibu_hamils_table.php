<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('ibu_hamils', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained('pasiens')->cascadeOnDelete();
            $table->string('nama_suami')->nullable();
            $table->string('nik_suami', 16)->nullable();
            $table->string('golongan_darah', 3)->nullable();
            $table->date('hpht')->nullable();
            $table->date('hpl')->nullable();
            $table->integer('kehamilan_ke')->default(1);
            $table->string('status_kehamilan')->nullable();
            $table->string('risiko')->nullable();
            $table->timestamps();
        });
    
    }

    public function down(): void
    {
        //
    }
};
