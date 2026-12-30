<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('master_obat', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('satuan')->nullable();
            $table->timestamps();
        });
    
    }

    public function down(): void
    {
        //
    }
};
