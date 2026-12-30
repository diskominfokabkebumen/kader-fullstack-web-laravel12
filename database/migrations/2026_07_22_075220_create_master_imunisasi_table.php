<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('master_imunisasi', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->integer('usia_min')->nullable();
            $table->integer('usia_max')->nullable();
            $table->string('kategori')->nullable();
            $table->timestamps();
        });
    
    }

    public function down(): void
    {
        //
    }
};
