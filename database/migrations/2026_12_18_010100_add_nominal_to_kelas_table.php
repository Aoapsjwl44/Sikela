<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('kelas') || Schema::hasColumn('kelas', 'nominal')) {
            return;
        }

        Schema::table('kelas', function (Blueprint $table) {
            $table->decimal('nominal', 12, 2)->default(0)->after('tahun_ajaran');
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('kelas') && Schema::hasColumn('kelas', 'nominal')) {
            Schema::table('kelas', function (Blueprint $table) {
                $table->dropColumn('nominal');
            });
        }
    }
};
