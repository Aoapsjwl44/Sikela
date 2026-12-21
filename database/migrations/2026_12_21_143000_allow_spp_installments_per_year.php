<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const UNIQUE_INDEX = 'unique_transaksi_spp';

    private const SUPPORTING_INDEX = 'transaksi_spp_siswa_tahun_lookup_idx';

    public function up(): void
    {
        if (! Schema::hasTable('transaksi_spp') || ! Schema::hasIndex('transaksi_spp', self::UNIQUE_INDEX)) {
            return;
        }

        if (! Schema::hasIndex('transaksi_spp', self::SUPPORTING_INDEX)) {
            Schema::table('transaksi_spp', function (Blueprint $table) {
                $table->index(['siswa_id', 'tahun_ajaran_id'], self::SUPPORTING_INDEX);
            });
        }

        Schema::table('transaksi_spp', function (Blueprint $table) {
            $table->dropUnique(self::UNIQUE_INDEX);
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('transaksi_spp') || ! Schema::hasIndex('transaksi_spp', self::SUPPORTING_INDEX)) {
            return;
        }

        $hasDuplicatePayments = DB::table('transaksi_spp')
            ->whereNotNull('siswa_id')
            ->whereNotNull('tahun_ajaran_id')
            ->select('siswa_id', 'tahun_ajaran_id')
            ->groupBy('siswa_id', 'tahun_ajaran_id')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($hasDuplicatePayments) {
            throw new \RuntimeException('Cannot restore one-transaction-per-year constraint while installment records exist.');
        }

        if (! Schema::hasIndex('transaksi_spp', self::UNIQUE_INDEX)) {
            Schema::table('transaksi_spp', function (Blueprint $table) {
                $table->unique(['siswa_id', 'tahun_ajaran_id'], self::UNIQUE_INDEX);
            });
        }

        Schema::table('transaksi_spp', function (Blueprint $table) {
            $table->dropIndex(self::SUPPORTING_INDEX);
        });
    }
};
