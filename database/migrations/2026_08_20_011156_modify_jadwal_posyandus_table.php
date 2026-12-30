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
        Schema::table('jadwal_posyandus', function (Blueprint $table) {
            $table->date('tanggal')->nullable()->change();
            $table->integer('minggu_ke')->nullable()->after('posyandu_id');
            $table->string('hari')->nullable()->after('minggu_ke');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jadwal_posyandus', function (Blueprint $table) {
            $table->date('tanggal')->nullable(false)->change();
            $table->dropColumn('minggu_ke');
            $table->dropColumn('hari');
        });
    }
};
