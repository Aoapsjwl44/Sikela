<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tahun_ajaran')) {
            Schema::table('tahun_ajaran', function (Blueprint $table) {
                if (! Schema::hasColumn('tahun_ajaran', 'tanggal_mulai')) {
                    $table->date('tanggal_mulai')->nullable()->after('tahun');
                }
                if (! Schema::hasColumn('tahun_ajaran', 'tanggal_selesai')) {
                    $table->date('tanggal_selesai')->nullable()->after('tanggal_mulai');
                }
            });
        }

        if (Schema::hasTable('riwayat_kelas')) {
            Schema::table('riwayat_kelas', function (Blueprint $table) {
                if (! Schema::hasColumn('riwayat_kelas', 'tingkat_id')) {
                    $table->foreignId('tingkat_id')->nullable()->after('kelas_tujuan_id')->constrained('tingkat_kelas')->nullOnDelete();
                }
            });

            // Unique per siswa per tahun ajaran untuk idempotensi promosi.
            // Gunakan try/catch agar aman jika index sudah ada pada DB yang sudah terlanjur.
            try {
                Schema::table('riwayat_kelas', function (Blueprint $table) {
                    $table->unique(['siswa_id', 'tahun_ajaran_id'], 'riwayat_kelas_siswa_tahun_unique');
                });
            } catch (\Throwable $e) {
                // index kemungkinan sudah ada
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('riwayat_kelas')) {
            try {
                Schema::table('riwayat_kelas', function (Blueprint $table) {
                    $table->dropUnique('riwayat_kelas_siswa_tahun_unique');
                });
            } catch (\Throwable $e) {
                // ignore
            }

            Schema::table('riwayat_kelas', function (Blueprint $table) {
                if (Schema::hasColumn('riwayat_kelas', 'tingkat_id')) {
                    $table->dropConstrainedForeignId('tingkat_id');
                }
            });
        }

        if (Schema::hasTable('tahun_ajaran')) {
            Schema::table('tahun_ajaran', function (Blueprint $table) {
                if (Schema::hasColumn('tahun_ajaran', 'tanggal_selesai')) {
                    $table->dropColumn('tanggal_selesai');
                }
                if (Schema::hasColumn('tahun_ajaran', 'tanggal_mulai')) {
                    $table->dropColumn('tanggal_mulai');
                }
            });
        }
    }
};
