<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_tagihan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tagihan');
            $table->text('deskripsi')->nullable();
            $table->decimal('nominal', 12, 2);
            $table->string('periode', 30); // bulanan/tahunan/sekali_bayar/berulang
            $table->date('tanggal_mulai');
            $table->date('batas_waktu');
            $table->string('target_sasaran'); // Contoh: Semua Kelas / Kelas XII
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_tagihan');
    }
};
