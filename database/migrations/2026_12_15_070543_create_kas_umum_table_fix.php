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
        // Guard: tabel sudah dibuat oleh migration sebelumnya.
        if (Schema::hasTable('kas_umum')) {
            return;
        }

        Schema::create('kas_umum', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi', 30)->unique();
            $table->foreignId('bendahara_id')->constrained('users')->onDelete('restrict');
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
