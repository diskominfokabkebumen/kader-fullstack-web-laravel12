<?php

$migrationsPath = __DIR__ . '/database/migrations/';
$files = scandir($migrationsPath);

$schemas = [
    'create_kecamatans_table' => "
        Schema::create('kecamatans', function (Blueprint \$table) {
            \$table->id();
            \$table->string('kode')->nullable();
            \$table->string('nama');
            \$table->timestamps();
        });
    ",
    'create_desas_table' => "
        Schema::create('desas', function (Blueprint \$table) {
            \$table->id();
            \$table->foreignId('kecamatan_id')->constrained('kecamatans')->cascadeOnDelete();
            \$table->string('kode')->nullable();
            \$table->string('nama');
            \$table->timestamps();
        });
    ",
    'create_master_imunisasi_table' => "
        Schema::create('master_imunisasi', function (Blueprint \$table) {
            \$table->id();
            \$table->string('nama');
            \$table->integer('usia_min')->nullable();
            \$table->integer('usia_max')->nullable();
            \$table->string('kategori')->nullable();
            \$table->timestamps();
        });
    ",
    'create_master_vitamin_table' => "
        Schema::create('master_vitamin', function (Blueprint \$table) {
            \$table->id();
            \$table->string('nama');
            \$table->text('keterangan')->nullable();
            \$table->timestamps();
        });
    ",
    'create_master_penyakit_table' => "
        Schema::create('master_penyakit', function (Blueprint \$table) {
            \$table->id();
            \$table->string('kode_icd10')->nullable();
            \$table->string('nama');
            \$table->timestamps();
        });
    ",
    'create_master_obat_table' => "
        Schema::create('master_obat', function (Blueprint \$table) {
            \$table->id();
            \$table->string('nama');
            \$table->string('satuan')->nullable();
            \$table->timestamps();
        });
    ",
    'create_master_resiko_kehamilan_table' => "
        Schema::create('master_resiko_kehamilan', function (Blueprint \$table) {
            \$table->id();
            \$table->string('nama');
            \$table->integer('skor')->default(0);
            \$table->timestamps();
        });
    ",
    'create_master_status_gizi_table' => "
        Schema::create('master_status_gizi', function (Blueprint \$table) {
            \$table->id();
            \$table->string('nama');
            \$table->string('kategori')->nullable();
            \$table->timestamps();
        });
    ",
    'create_posyandus_table' => "
        Schema::create('posyandus', function (Blueprint \$table) {
            \$table->id();
            \$table->foreignId('desa_id')->nullable()->constrained('desas')->nullOnDelete();
            \$table->string('kode')->nullable();
            \$table->string('nama');
            \$table->text('alamat')->nullable();
            \$table->decimal('latitude', 10, 8)->nullable();
            \$table->decimal('longitude', 11, 8)->nullable();
            \$table->string('status')->default('aktif');
            \$table->timestamps();
        });
    ",
    'create_kaders_table' => "
        Schema::create('kaders', function (Blueprint \$table) {
            \$table->id();
            \$table->string('nik', 16)->unique();
            \$table->string('nama');
            \$table->string('jenis_kelamin')->nullable();
            \$table->date('tanggal_lahir')->nullable();
            \$table->text('alamat')->nullable();
            \$table->string('rt')->nullable();
            \$table->string('rw')->nullable();
            \$table->foreignId('desa_id')->nullable()->constrained('desas')->nullOnDelete();
            \$table->string('no_hp')->nullable();
            \$table->string('status')->default('aktif');
            \$table->timestamps();
        });
    ",
    'create_kader_posyandu_table' => "
        Schema::create('kader_posyandu', function (Blueprint \$table) {
            \$table->id();
            \$table->foreignId('kader_id')->constrained('kaders')->cascadeOnDelete();
            \$table->foreignId('posyandu_id')->constrained('posyandus')->cascadeOnDelete();
            \$table->date('tanggal_mulai')->nullable();
            \$table->date('tanggal_selesai')->nullable();
            \$table->string('status')->nullable();
            \$table->timestamps();
        });
    ",
    'create_pasiens_table' => "
        Schema::create('pasiens', function (Blueprint \$table) {
            \$table->id();
            \$table->string('nik', 16)->nullable();
            \$table->string('nama');
            \$table->string('jenis_kelamin')->nullable();
            \$table->date('tanggal_lahir')->nullable();
            \$table->text('alamat')->nullable();
            \$table->string('rt')->nullable();
            \$table->string('rw')->nullable();
            \$table->foreignId('desa_id')->nullable()->constrained('desas')->nullOnDelete();
            \$table->string('no_hp')->nullable();
            \$table->decimal('latitude', 10, 8)->nullable();
            \$table->decimal('longitude', 11, 8)->nullable();
            \$table->string('status')->default('aktif');
            \$table->timestamps();
        });
    ",
    'create_balitas_table' => "
        Schema::create('balitas', function (Blueprint \$table) {
            \$table->id();
            \$table->foreignId('pasien_id')->constrained('pasiens')->cascadeOnDelete();
            \$table->string('nama_ayah')->nullable();
            \$table->string('nama_ibu')->nullable();
            \$table->string('nik_ibu', 16)->nullable();
            \$table->float('berat_lahir')->nullable();
            \$table->float('panjang_lahir')->nullable();
            \$table->date('tanggal_lahir')->nullable();
            \$table->timestamps();
        });
    ",
    'create_ibu_hamils_table' => "
        Schema::create('ibu_hamils', function (Blueprint \$table) {
            \$table->id();
            \$table->foreignId('pasien_id')->constrained('pasiens')->cascadeOnDelete();
            \$table->string('nama_suami')->nullable();
            \$table->string('nik_suami', 16)->nullable();
            \$table->string('golongan_darah', 3)->nullable();
            \$table->date('hpht')->nullable();
            \$table->date('hpl')->nullable();
            \$table->integer('kehamilan_ke')->default(1);
            \$table->string('status_kehamilan')->nullable();
            \$table->string('risiko')->nullable();
            \$table->timestamps();
        });
    ",
    'create_ibu_hamil_resiko_table' => "
        Schema::create('ibu_hamil_resiko', function (Blueprint \$table) {
            \$table->id();
            \$table->foreignId('ibu_hamil_id')->constrained('ibu_hamils')->cascadeOnDelete();
            \$table->foreignId('resiko_id')->constrained('master_resiko_kehamilan')->cascadeOnDelete();
            \$table->timestamps();
        });
    ",
    'create_lansias_table' => "
        Schema::create('lansias', function (Blueprint \$table) {
            \$table->id();
            \$table->foreignId('pasien_id')->constrained('pasiens')->cascadeOnDelete();
            \$table->string('nama_penanggung_jawab')->nullable();
            \$table->string('no_hp_penanggung_jawab')->nullable();
            \$table->text('riwayat_penyakit_keluarga')->nullable();
            \$table->timestamps();
        });
    ",
    'create_jadwal_posyandu_table' => "
        Schema::create('jadwal_posyandu', function (Blueprint \$table) {
            \$table->id();
            \$table->foreignId('posyandu_id')->constrained('posyandus')->cascadeOnDelete();
            \$table->string('nama_kegiatan');
            \$table->dateTime('mulai');
            \$table->dateTime('selesai')->nullable();
            \$table->text('keterangan')->nullable();
            \$table->string('status')->default('terjadwal');
            \$table->timestamps();
        });
    ",
    'create_pemeriksaans_table' => "
        Schema::create('pemeriksaans', function (Blueprint \$table) {
            \$table->id();
            \$table->foreignId('jadwal_id')->nullable()->constrained('jadwal_posyandu')->nullOnDelete();
            \$table->foreignId('pasien_id')->constrained('pasiens')->cascadeOnDelete();
            \$table->foreignId('kader_id')->nullable()->constrained('kaders')->nullOnDelete();
            \$table->date('tanggal');
            \$table->integer('umur_bulan')->nullable();
            \$table->float('berat_badan')->nullable();
            \$table->float('tinggi_badan')->nullable();
            \$table->float('lingkar_kepala')->nullable();
            \$table->float('lingkar_lengan')->nullable();
            \$table->float('lingkar_perut')->nullable();
            \$table->string('tekana_darah')->nullable();
            \$table->integer('denyut_nadi')->nullable();
            \$table->float('suhu')->nullable();
            \$table->text('keluhan')->nullable();
            \$table->text('diagnosa')->nullable();
            \$table->text('catatan')->nullable();
            \$table->timestamps();
        });
    ",
    'create_pemeriksaan_imunisasi_table' => "
        Schema::create('pemeriksaan_imunisasi', function (Blueprint \$table) {
            \$table->id();
            \$table->foreignId('pemeriksaan_id')->constrained('pemeriksaans')->cascadeOnDelete();
            \$table->foreignId('imunisasi_id')->constrained('master_imunisasi')->cascadeOnDelete();
            \$table->string('keterangan')->nullable();
            \$table->timestamps();
        });
    ",
    'create_pemeriksaan_vitamin_table' => "
        Schema::create('pemeriksaan_vitamin', function (Blueprint \$table) {
            \$table->id();
            \$table->foreignId('pemeriksaan_id')->constrained('pemeriksaans')->cascadeOnDelete();
            \$table->foreignId('vitamin_id')->constrained('master_vitamin')->cascadeOnDelete();
            \$table->timestamps();
        });
    ",
    'create_pemeriksaan_penyakit_table' => "
        Schema::create('pemeriksaan_penyakit', function (Blueprint \$table) {
            \$table->id();
            \$table->foreignId('pemeriksaan_id')->constrained('pemeriksaans')->cascadeOnDelete();
            \$table->foreignId('penyakit_id')->constrained('master_penyakit')->cascadeOnDelete();
            \$table->timestamps();
        });
    ",
    'create_pemeriksaan_obat_table' => "
        Schema::create('pemeriksaan_obat', function (Blueprint \$table) {
            \$table->id();
            \$table->foreignId('pemeriksaan_id')->constrained('pemeriksaans')->cascadeOnDelete();
            \$table->foreignId('obat_id')->constrained('master_obat')->cascadeOnDelete();
            \$table->integer('jumlah')->default(1);
            \$table->string('aturan_pakai')->nullable();
            \$table->timestamps();
        });
    ",
    'create_pemeriksaan_lab_table' => "
        Schema::create('pemeriksaan_lab', function (Blueprint \$table) {
            \$table->id();
            \$table->foreignId('pemeriksaan_id')->constrained('pemeriksaans')->cascadeOnDelete();
            \$table->integer('gula_darah')->nullable();
            \$table->integer('kolesterol')->nullable();
            \$table->float('asam_urat')->nullable();
            \$table->float('hb')->nullable();
            \$table->timestamps();
        });
    "
];

foreach ($files as $file) {
    foreach ($schemas as $key => $schema) {
        if (str_contains($file, $key)) {
            $filePath = $migrationsPath . $file;
            $content = "<?php\n\nuse Illuminate\\Database\\Migrations\\Migration;\nuse Illuminate\\Database\\Schema\\Blueprint;\nuse Illuminate\\Support\\Facades\\Schema;\n\nreturn new class extends Migration\n{\n    public function up(): void\n    {\n" . $schema . "\n    }\n\n    public function down(): void\n    {\n        //\n    }\n};\n";
            file_put_contents($filePath, $content);
            echo "Updated: $file\n";
        }
    }
}
