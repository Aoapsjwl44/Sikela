<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan_chatbot_umum', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_bot')->unique(); // contoh: 'umum'
            $table->string('nama_bot');
            $table->text('deskripsi')->nullable();
            $table->text('pesan_sambutan')->nullable();
            $table->text('pesan_fallback')->nullable(); // pesan ketika pertanyaan tidak ditemukan
            $table->text('pesan_pengalihan')->nullable(); // pesan ke petugas sekolah
            $table->integer('maks_panjang_jawaban')->default(450);
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_chatbot_umum');
    }
};