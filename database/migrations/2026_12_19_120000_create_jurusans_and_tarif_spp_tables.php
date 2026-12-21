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
    }

    public function down(): void
    {
        if (Schema::hasTable('kelas') && Schema::hasColumn('kelas', 'jurusan_id')) {
            Schema::table('kelas', function (Blueprint $table) {
                $table->dropConstrainedForeignId('jurusan_id');
            });
        }
        Schema::dropIfExists('jurusans');
    }
};