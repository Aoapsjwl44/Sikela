<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kelas') && !Schema::hasColumn('kelas', 'tahun_ajaran_id')) {
            Schema::table('kelas', function (Blueprint $table) {
                $table->foreignId('tahun_ajaran_id')->nullable()->after('tingkat_kelas')->constrained('tahun_ajaran')->nullOnDelete();
            });
        }

        if (Schema::hasTable('siswa') && !Schema::hasColumn('siswa', 'tahun_ajaran_id')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->foreignId('tahun_ajaran_id')->nullable()->after('kelas_id')->constrained('tahun_ajaran')->nullOnDelete();
            });
        }

        if (!Schema::hasTable('riwayat_kelas')) {
            Schema::create('riwayat_kelas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
                $table->foreignId('kelas_asal_id')->nullable()->constrained('kelas')->nullOnDelete();
                $table->foreignId('kelas_tujuan_id')->nullable()->constrained('kelas')->nullOnDelete();
                $table->foreignId('tahun_ajaran_id')->nullable()->constrained('tahun_ajaran')->nullOnDelete();
                $table->enum('jenis', ['kenaikan', 'pindah_kelas', 'mutasi_keluar', 'kelulusan']);
                $table->string('status_akhir', 30)->nullable();
                $table->text('keterangan')->nullable();
                $table->date('tanggal_proses');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('riwayat_kelas')) {
            Schema::dropIfExists('riwayat_kelas');
        }

        if (Schema::hasTable('siswa') && Schema::hasColumn('siswa', 'tahun_ajaran_id')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->dropConstrainedForeignId('tahun_ajaran_id');
            });
        }

        if (Schema::hasTable('kelas') && Schema::hasColumn('kelas', 'tahun_ajaran_id')) {
            Schema::table('kelas', function (Blueprint $table) {
                $table->dropConstrainedForeignId('tahun_ajaran_id');
            });
        }
    }
};