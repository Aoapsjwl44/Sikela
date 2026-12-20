<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('jurusans')) {
            Schema::create('jurusans', function (Blueprint $table) {
                $table->id();
                $table->string('kode_jurusan', 20)->unique();
                $table->string('nama_jurusan', 100);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('kelas') && !Schema::hasColumn('kelas', 'jurusan_id')) {
            Schema::table('kelas', function (Blueprint $table) {
                $table->foreignId('jurusan_id')->nullable()->after('tingkat_kelas')->constrained('jurusans')->nullOnDelete();
            });
        }

        if (!Schema::hasTable('tarif_spp')) {
            Schema::create('tarif_spp', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tahun_ajaran_id')->nullable()->constrained('tahun_ajaran')->nullOnDelete();
                $table->string('tingkat_kelas', 10);
                $table->foreignId('jurusan_id')->nullable()->constrained('jurusans')->nullOnDelete();
                $table->decimal('nominal', 12, 2)->default(0);
                $table->timestamps();
                $table->unique(['tahun_ajaran_id', 'tingkat_kelas', 'jurusan_id'], 'tarif_spp_unique_tingkat_jurusan_ta');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tarif_spp')) {
            Schema::dropIfExists('tarif_spp');
        }
        if (Schema::hasTable('kelas') && Schema::hasColumn('kelas', 'jurusan_id')) {
            Schema::table('kelas', function (Blueprint $table) {
                $table->dropConstrainedForeignId('jurusan_id');
            });
        }
        Schema::dropIfExists('jurusans');
    }
};
