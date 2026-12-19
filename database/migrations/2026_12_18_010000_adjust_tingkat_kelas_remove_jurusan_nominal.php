<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tingkat_kelas')) {
            return;
        }

        Schema::table('tingkat_kelas', function (Blueprint $table) {
            if (Schema::hasColumn('tingkat_kelas', 'jurusan')) {
                $table->dropColumn('jurusan');
            }
        });

        Schema::table('tingkat_kelas', function (Blueprint $table) {
            if (Schema::hasColumn('tingkat_kelas', 'nominal_spp')) {
                $table->dropColumn('nominal_spp');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('tingkat_kelas')) {
            return;
        }

        Schema::table('tingkat_kelas', function (Blueprint $table) {
            if (!Schema::hasColumn('tingkat_kelas', 'jurusan')) {
                $table->string('jurusan')->nullable()->after('nama_tingkat');
            }
            if (!Schema::hasColumn('tingkat_kelas', 'nominal_spp')) {
                $table->decimal('nominal_spp', 12, 2)->default(0)->after('jurusan');
            }
        });
    }
};
