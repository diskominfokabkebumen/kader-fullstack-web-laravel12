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
        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->string('tablet_tambah_darah')->nullable()->after('tensi_darah');
            $table->string('imunisasi_tetanus')->nullable()->after('tablet_tambah_darah');
            $table->string('hasil_lab')->nullable()->after('imunisasi_tetanus');
            $table->string('hasil_usg')->nullable()->after('hasil_lab');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->dropColumn(['tablet_tambah_darah', 'imunisasi_tetanus', 'hasil_lab', 'hasil_usg']);
        });
    }
};
