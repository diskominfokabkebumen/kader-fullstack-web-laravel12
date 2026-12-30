<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('pemeriksaan_lab', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemeriksaan_id')->constrained('pemeriksaans')->cascadeOnDelete();
            $table->integer('gula_darah')->nullable();
            $table->integer('kolesterol')->nullable();
            $table->float('asam_urat')->nullable();
            $table->float('hb')->nullable();
            $table->timestamps();
        });
    
    }

    public function down(): void
    {
        //
    }
};
