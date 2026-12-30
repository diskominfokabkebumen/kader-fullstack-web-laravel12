<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('kaders', function (Blueprint $table) {
            $table->unique('nik'); // Tambahkan index unique ke kolom NIK yang sudah ada
            $table->enum('role', ['kader_pendaftaran', 'kader_penimbangan', 'bidan'])->nullable()->after('nik');
        });
    }

    public function down()
    {
        Schema::table('kaders', function (Blueprint $table) {
            $table->dropUnique(['nik']); // Hapus index unique
            $table->dropColumn(['role']);
        });
    }
};
