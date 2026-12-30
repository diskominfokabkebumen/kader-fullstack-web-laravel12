<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('ibu_hamil_resiko', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ibu_hamil_id')->constrained('ibu_hamils')->cascadeOnDelete();
            $table->foreignId('resiko_id')->constrained('master_resiko_kehamilan')->cascadeOnDelete();
            $table->timestamps();
        });
    
    }

    public function down(): void
    {
        //
    }
};
