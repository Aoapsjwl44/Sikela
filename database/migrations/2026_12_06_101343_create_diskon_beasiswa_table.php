<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diskon_beasiswa', function (Blueprint $table) {
            $table->id();
            $table->string('nama_program'); // Conto: Beasiswa Prestasi, Keringanan Yatim
            $table->enum('jenis_potongan', ['nominal', 'persen']); // Pilihan potongan nominal rupiah atawa persen
            $table->decimal('nilai_potongan', 15, 2); // Nilai nominal (misal 500000) atawa persen (misal 50)
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // Tabel relasi disaluyukeun janten ngarujuk kana jenis_tagihan
        Schema::create('siswa_diskon_beasiswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('diskon_beasiswa_id')->constrained('diskon_beasiswa')->onDelete('cascade');
            $table->string('nisn_siswa');
            $table->foreignId('jenis_tagihan_id')->constrained('jenis_tagihan')->onDelete('cascade'); // Diropéa tina master_tagihan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswa_diskon_beasiswa');
        Schema::dropIfExists('diskon_beasiswa');
    }
};