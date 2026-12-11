<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tunggakan_siswa', function (Blueprint $table) {
            $table->id();
            $table->string('nisn_siswa');
            $table->string('nama_siswa');
            $table->string('tingkat'); // Kelas 10, 11, 12
            $table->foreignId('jenis_tagihan_id')->constrained('jenis_tagihan')->onDelete('cascade');
            $table->decimal('total_tagihan', 12, 2);
            $table->decimal('sudah_dibayar', 12, 2)->default(0);
            $table->decimal('sisa_tunggakan', 12, 2);
            $table->enum('status_lunas', ['Belum Lunas', 'Lunas'])->default('Belum Lunas');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tunggakan_siswa');
    }
};