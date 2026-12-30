<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pasiens', function (Blueprint $table) {
            $table->decimal('bb_lahir', 5, 2)->nullable()->after('tanggal_lahir');
            $table->decimal('tb_lahir', 5, 2)->nullable()->after('bb_lahir');
            $table->string('nama_ayah')->nullable()->after('tb_lahir');
            $table->string('nama_ibu')->nullable()->after('nama_ayah');
            $table->string('no_telp')->nullable()->after('nama_ibu');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pasiens', function (Blueprint $table) {
            $table->dropColumn(['bb_lahir', 'tb_lahir', 'nama_ayah', 'nama_ibu', 'no_telp']);
        });
    }
};
