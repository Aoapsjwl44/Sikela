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
        Schema::create('kas_umum', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaki',30)->unique();
            $table->foreignId('kategori_keuangan_id')->constrained('kategori_keuangan')->onDelete('cascade');
            $table->foreignId('bendahara_id')->constrained('user')->onDelete('restrict');
            $table->enum('tipe_transaksi', ['pemasukan_non_spp', 'pengeluaran']);
            $table->decimal('nominal', 12, 2);
            $table->text('keterangan')->nullable();
            $table->string('bukti_transaksi')->nullable();
            $table->date('tanggal_transaksi')->useCurrent();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kas_umum');
    }
};
