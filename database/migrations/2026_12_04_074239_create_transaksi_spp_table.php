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
            $table->string('kode_transaksi')->nullable()->unique();
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            $table->foreignId('petugas_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('tahun_ajaran_id')->nullable()->constrained('tahun_ajaran')->nullOnDelete();
            $table->string('tingkat_saat_bayar')->nullable();
            $table->decimal('nominal_bayar', 12, 2);
            $table->enum('metode_pembayaran', ['tunai', 'transfer']);
            $table->string('bukti_bayar')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamp('tanggal_bayar')->useCurrent();
            $table->timestamps();

            // SPP dibayar per tahun ajaran (satu transaksi per siswa per tahun ajaran).
            $table->unique(['siswa_id', 'tahun_ajaran_id'], 'unique_transaksi_spp');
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
