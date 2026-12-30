<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->string('status_gizi')->nullable()->after('tinggi_badan');
            $table->string('indikasi_stunting')->nullable()->after('status_gizi');
        });
    }

    public function down(): void
    {
        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->dropColumn(['status_gizi', 'indikasi_stunting']);
        });
    }
};