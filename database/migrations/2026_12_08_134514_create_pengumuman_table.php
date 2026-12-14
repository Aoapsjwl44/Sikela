<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumuman', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->nullable()->unique();
            $table->string('ringkasan', 500)->nullable();
            $table->longText('isi');
            $table->string('kategori', 50)->default('Umum');
            $table->string('prioritas', 20)->default('normal'); // normal, penting, mendesak
            $table->string('target_audiens', 20)->default('semua'); // semua, admin, siswa
            $table->string('status', 20)->default('draft'); // draft, terbit, terjadwal, arsip
            $table->boolean('is_pinned')->default(false);
            $table->timestamp('tanggal_terbit')->nullable();
            $table->timestamp('tanggal_berakhir')->nullable();
            $table->string('lampiran_path')->nullable();
            $table->string('lampiran_nama')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('status');
            $table->index('prioritas');
            $table->index('target_audiens');
            $table->index('is_pinned');
            $table->index('tanggal_terbit');
            $table->index('tanggal_berakhir');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumuman');
    }
};
