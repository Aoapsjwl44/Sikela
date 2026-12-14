<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('transaksi_spp')) {
            Schema::table('transaksi_spp', function (Blueprint $table) {
                if (!Schema::hasColumn('transaksi_spp', 'kode_transaksi')) {
                    $table->string('kode_transaksi', 40)->nullable()->unique()->after('id');
                }
                if (!Schema::hasColumn('transaksi_spp', 'status')) {
                    $table->string('status', 30)->default('lunas')->after('nominal_bayar');
                }
                if (!Schema::hasColumn('transaksi_spp', 'bukti_bayar')) {
                    $table->string('bukti_bayar')->nullable()->after('metode_pembayaran');
                }
                if (!Schema::hasColumn('transaksi_spp', 'catatan_verifikasi')) {
                    $table->text('catatan_verifikasi')->nullable()->after('catatan');
                }
                if (!Schema::hasColumn('transaksi_spp', 'verified_at')) {
                    $table->timestamp('verified_at')->nullable()->after('catatan_verifikasi');
                }
                if (!Schema::hasColumn('transaksi_spp', 'verified_by')) {
                    $table->unsignedBigInteger('verified_by')->nullable()->after('verified_at');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('transaksi_spp')) {
            Schema::table('transaksi_spp', function (Blueprint $table) {
                if (Schema::hasColumn('transaksi_spp', 'verified_by')) {
                    $table->dropColumn('verified_by');
                }
                if (Schema::hasColumn('transaksi_spp', 'verified_at')) {
                    $table->dropColumn('verified_at');
                }
                if (Schema::hasColumn('transaksi_spp', 'catatan_verifikasi')) {
                    $table->dropColumn('catatan_verifikasi');
                }
                if (Schema::hasColumn('transaksi_spp', 'bukti_bayar')) {
                    $table->dropColumn('bukti_bayar');
                }
                if (Schema::hasColumn('transaksi_spp', 'status')) {
                    $table->dropColumn('status');
                }
                if (Schema::hasColumn('transaksi_spp', 'kode_transaksi')) {
                    $table->dropUnique(['kode_transaksi']);
                    $table->dropColumn('kode_transaksi');
                }
            });
        }
    }
};