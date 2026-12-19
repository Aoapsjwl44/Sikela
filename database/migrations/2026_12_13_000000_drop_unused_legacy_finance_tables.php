<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menghapus tabel fitur keuangan Admin versi lama yang sudah tidak digunakan:
     * kas_umum, pengajuan_dana, dan kategori_keuangan.
     *
     * Tabel `user` (singular) TIDAK dihapus karena masih direferensikan foreign key
     * oleh tabel aktif `siswa.user_id` dan `chatbot_logs.user_id`.
     *
     * Jalankan migration ini hanya setelah disetujui.
     */
    public function up(): void
    {
        // Urutan penting: tabel anak dihapus lebih dulu agar foreign key aman.
        Schema::dropIfExists('pengajuan_dana');
        Schema::dropIfExists('kas_umum');
        Schema::dropIfExists('kategori_keuangan');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('kategori_keuangan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori');
            $table->enum('jenis_kategori', ['pemasukan', 'pengeluaran']);

            $table->timestamps();
        });

        Schema::create('kas_umum', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaki', 30)->unique();
            $table->foreignId('kategori_keuangan_id')->constrained('kategori_keuangan')->onDelete('cascade');
            $table->foreignId('bendahara_id')->constrained('users')->onDelete('restrict');
            $table->enum('tipe_transaksi', ['pemasukan_non_spp', 'pengeluaran']);
            $table->decimal('nominal', 12, 2);
            $table->text('keterangan')->nullable();
            $table->string('bukti_transaksi')->nullable();
            $table->date('tanggal_transaksi')->useCurrent();

            $table->timestamps();
        });

        Schema::create('pengajuan_dana', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pengajuan', 30)->unique();
            $table->foreignId('bendahara_id')->constrained('users')->onDelete('restrict');
            $table->string('judul_pengajuan', 150);
            $table->text('rincian_pengajuan');
            $table->decimal('nominal_pengajuan', 15, 2);
            $table->enum('status_pengajuan', ['pending', 'disetujui', 'ditolak'])->default('pending');
            $table->foreignId('disetujui_oleh')->nullable()->constrained('users')->onDelete('restrict');
            $table->text('catatan_pengajuan')->nullable();
            $table->date('tanggal_pengajuan')->useCurrent();

            $table->timestamps();
        });
    }
};
