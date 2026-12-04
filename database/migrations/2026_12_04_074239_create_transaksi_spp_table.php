<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaksi_spp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id');
            $table->foreignId('petugas_id');
            $table->foreignId('tahun_ajaran_id');
            $table->string('tingkat_saat_bayar', 20);
            $table->enum('bulan_saat_bayar', ['januari', 'februari', 'maret', 'april', 'mei', 'juni', 'juli', 'agustus', 'september', 'oktober', 'november', 'desember']);
            $table->decimal('nominal_bayar', 12, 2);
            $table->enum('metode_pembayaran', ['tunai', 'transfer'])->default('tunai');
            $table->text('catatan')->nullable();
            $table->timestamp('tanggal_bayar')->useCurrent();
            $table->timestamps();

            $table->unique(['siswa_id', 'tahun_ajaran_id', 'bulan_saat_bayar'], 'unique_transaksi_spp');



        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_spp');
    }
};
