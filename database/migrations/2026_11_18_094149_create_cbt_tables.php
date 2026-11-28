<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Jadwal & Pengaturan Ujian
        Schema::create('ujians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mapel_id')->constrained('mapels')->cascadeOnDelete();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai');
            $table->unsignedInteger('durasi_menit')->default(60);
            $table->boolean('acak_soal')->default(true);
            $table->boolean('tampilkan_nilai')->default(true);
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        // 2. Tabel Bank Soal Ujian (Mendukung PG & Esai)
        Schema::create('ujian_soals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ujian_id')->constrained('ujians')->cascadeOnDelete();
            $table->enum('tipe_soal', ['pg', 'esai'])->default('pg');
            $table->text('pertanyaan');
            $table->string('gambar')->nullable();
            $table->text('opsi_a')->nullable();
            $table->text('opsi_b')->nullable();
            $table->text('opsi_c')->nullable();
            $table->text('opsi_d')->nullable();
            $table->text('opsi_e')->nullable();
            $table->string('kunci_jawaban', 1)->nullable(); // A, B, C, D, E
            $table->unsignedInteger('bobot')->default(1);
            $table->timestamps();
        });

        // 3. Tabel Sesi Pengerjaan Siswa
        Schema::create('ujian_sesis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ujian_id')->constrained('ujians')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('mulai_pada');
            $table->dateTime('batas_waktu');
            $table->dateTime('selesai_pada')->nullable();
            $table->enum('status', ['mengerjakan', 'selesai'])->default('mengerjakan');
            $table->unsignedInteger('pelanggaran_tab')->default(0);
            $table->decimal('nilai_pg', 5, 2)->nullable();
            $table->decimal('nilai_esai', 5, 2)->nullable();
            $table->decimal('nilai_akhir', 5, 2)->nullable();
            $table->timestamps();

            // Mencegah 1 siswa memiliki sesi ganda pada ujian yang sama
            $table->unique(['ujian_id', 'siswa_id']);
        });

        // 4. Tabel Jawaban Detail per Soal per Siswa
        Schema::create('ujian_jawabans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ujian_sesi_id')->constrained('ujian_sesis')->cascadeOnDelete();
            $table->foreignId('ujian_soal_id')->constrained('ujian_soals')->cascadeOnDelete();
            $table->string('jawaban_pg', 1)->nullable();
            $table->text('jawaban_esai')->nullable();
            $table->boolean('is_benar')->nullable();
            $table->decimal('skor_esai', 5, 2)->nullable();
            $table->timestamps();

            // Mempercepat upsert jawaban siswa saat ujian berlangsung
            $table->unique(['ujian_sesi_id', 'ujian_soal_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ujian_jawabans');
        Schema::dropIfExists('ujian_sesis');
        Schema::dropIfExists('ujian_soals');
        Schema::dropIfExists('ujians');
    }
};