<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('pemeriksaan_vitamin', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemeriksaan_id')->constrained('pemeriksaans')->cascadeOnDelete();
            $table->foreignId('vitamin_id')->constrained('master_vitamin')->cascadeOnDelete();
            $table->timestamps();
        });
    
    }

    public function down(): void
    {
        //
    }
};
