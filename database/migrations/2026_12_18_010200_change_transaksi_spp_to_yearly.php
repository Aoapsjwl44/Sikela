<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('transaksi_spp')) {
            return;
        }

        // Hapus duplikat per siswa+tahun_ajaran sebelum unique baru diterapkan (konversi bulanan -> tahunan).
        if (Schema::hasColumn('transaksi_spp', 'siswa_id') && Schema::hasColumn('transaksi_spp', 'tahun_ajaran_id')) {
            $rows = DB::table('transaksi_spp')
                ->select('id', 'siswa_id', 'tahun_ajaran_id', 'tanggal_bayar')
                ->orderByDesc('tanggal_bayar')
                ->orderByDesc('id')
                ->get();

            $seen = [];
            $deleteIds = [];
            foreach ($rows as $row) {
                $key = $row->siswa_id . '|' . ($row->tahun_ajaran_id ?? 'null');
                if (isset($seen[$key])) {
                    $deleteIds[] = $row->id;
                } else {
                    $seen[$key] = true;
                }
            }
            if (!empty($deleteIds)) {
                foreach (array_chunk($deleteIds, 500) as $chunk) {
                    DB::table('transaksi_spp')->whereIn('id', $chunk)->delete();
                }
            }
        }

        $driver = DB::getDriverName();
        $hadOldUnique = $this->indexExists('transaksi_spp', 'unique_transaksi_spp');
        $droppedForeignKeys = [];

        if ($driver === 'mysql' && $hadOldUnique) {
            // MySQL error 1553: index yang dipakai FK tidak bisa di-drop.
            // Pastikan ada index pendukung untuk FK siswa_id sebelum drop unique lama.
            $this->ensureSupportingIndexForForeignKeys('transaksi_spp', ['siswa_id', 'tahun_ajaran_id'], 'unique_transaksi_spp');

            // Jika masih terdeteksi FK yang bergantung pada index unique_transaksi_spp, lepas sementara.
            $droppedForeignKeys = $this->getForeignKeysUsingIndex('transaksi_spp', 'unique_transaksi_spp');
            foreach ($droppedForeignKeys as $fk) {
                try {
                    DB::statement('ALTER TABLE `transaksi_spp` DROP FOREIGN KEY `' . str_replace('`', '``', $fk->CONSTRAINT_NAME) . '`');
                } catch (\Throwable $e) {
                    // lanjutkan; akan dicoba lagi lewat Schema jika memungkinkan
                }
            }
        }

        if ($hadOldUnique) {
            try {
                Schema::table('transaksi_spp', function (Blueprint $table) {
                    $table->dropUnique('unique_transaksi_spp');
                });
            } catch (\Throwable $e) {
                // fallback MySQL mentah
                if ($driver === 'mysql') {
                    try {
                        DB::statement('ALTER TABLE `transaksi_spp` DROP INDEX `unique_transaksi_spp`');
                    } catch (\Throwable $e2) {
                        // index mungkin sudah tidak ada
                    }
                }
            }
        }

        Schema::table('transaksi_spp', function (Blueprint $table) {
            if (Schema::hasColumn('transaksi_spp', 'bulan_saat_bayar')) {
                $table->dropColumn('bulan_saat_bayar');
            }
        });

        // Tambah unique baru per siswa per tahun ajaran (idempoten).
        if (! $this->indexExists('transaksi_spp', 'unique_transaksi_spp')
            && Schema::hasColumn('transaksi_spp', 'siswa_id')
            && Schema::hasColumn('transaksi_spp', 'tahun_ajaran_id')) {
            try {
                Schema::table('transaksi_spp', function (Blueprint $table) {
                    $table->unique(['siswa_id', 'tahun_ajaran_id'], 'unique_transaksi_spp');
                });
            } catch (\Throwable $e) {
                // sudah ada / race-safe
            }
        }

        // Pasang kembali FK yang sempat dilepas.
        if ($driver === 'mysql' && !empty($droppedForeignKeys)) {
            foreach ($droppedForeignKeys as $fk) {
                $this->restoreForeignKey($fk);
            }
        }

        // Rapikan index pendukung sementara jika sudah tidak diperlukan.
        $this->dropIndexIfExists('transaksi_spp', 'transaksi_spp_siswa_id_tmp_idx');
    }

    public function down(): void
    {
        if (!Schema::hasTable('transaksi_spp')) {
            return;
        }

        $driver = DB::getDriverName();
        $hadUnique = $this->indexExists('transaksi_spp', 'unique_transaksi_spp');
        $droppedForeignKeys = [];

        if ($driver === 'mysql' && $hadUnique) {
            $this->ensureSupportingIndexForForeignKeys('transaksi_spp', ['siswa_id', 'tahun_ajaran_id'], 'unique_transaksi_spp');
            $droppedForeignKeys = $this->getForeignKeysUsingIndex('transaksi_spp', 'unique_transaksi_spp');
            foreach ($droppedForeignKeys as $fk) {
                try {
                    DB::statement('ALTER TABLE `transaksi_spp` DROP FOREIGN KEY `' . str_replace('`', '``', $fk->CONSTRAINT_NAME) . '`');
                } catch (\Throwable $e) {
                }
            }
        }

        if ($hadUnique) {
            try {
                Schema::table('transaksi_spp', function (Blueprint $table) {
                    $table->dropUnique('unique_transaksi_spp');
                });
            } catch (\Throwable $e) {
                if ($driver === 'mysql') {
                    try { DB::statement('ALTER TABLE `transaksi_spp` DROP INDEX `unique_transaksi_spp`'); } catch (\Throwable $e2) {}
                }
            }
        }

        Schema::table('transaksi_spp', function (Blueprint $table) {
            if (!Schema::hasColumn('transaksi_spp', 'bulan_saat_bayar')) {
                $table->string('bulan_saat_bayar', 20)->nullable()->after('tingkat_saat_bayar');
            }
        });

        // Kembalikan unique lama (best-effort; bisa gagal jika data sudah terlanjur tahunan duplikat).
        if (! $this->indexExists('transaksi_spp', 'unique_transaksi_spp')
            && Schema::hasColumn('transaksi_spp', 'siswa_id')
            && Schema::hasColumn('transaksi_spp', 'tahun_ajaran_id')
            && Schema::hasColumn('transaksi_spp', 'bulan_saat_bayar')) {
            try {
                Schema::table('transaksi_spp', function (Blueprint $table) {
                    $table->unique(['siswa_id', 'tahun_ajaran_id', 'bulan_saat_bayar'], 'unique_transaksi_spp');
                });
            } catch (\Throwable $e) {
                // abaikan jika data tidak kompatibel
            }
        }

        if ($driver === 'mysql' && !empty($droppedForeignKeys)) {
            foreach ($droppedForeignKeys as $fk) {
                $this->restoreForeignKey($fk);
            }
        }

        $this->dropIndexIfExists('transaksi_spp', 'transaksi_spp_siswa_id_tmp_idx');
    }

    private function indexExists(string $table, string $indexName): bool
    {
        try {
            $driver = DB::getDriverName();
            if ($driver === 'mysql') {
                return collect(DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]))->isNotEmpty();
            }
            if ($driver === 'sqlite') {
                $indexes = DB::select("PRAGMA index_list('{$table}')");
                foreach ($indexes as $idx) {
                    if (($idx->name ?? '') === $indexName) {
                        return true;
                    }
                }
                return false;
            }
        } catch (\Throwable $e) {
            return false;
        }

        return false;
    }

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        if (!$this->indexExists($table, $indexName)) {
            return;
        }
        try {
            Schema::table($table, function (Blueprint $tableBlueprint) use ($indexName) {
                $tableBlueprint->dropIndex($indexName);
            });
        } catch (\Throwable $e) {
            try {
                if (DB::getDriverName() === 'mysql') {
                    DB::statement("ALTER TABLE `{$table}` DROP INDEX `{$indexName}`");
                }
            } catch (\Throwable $e2) {
            }
        }
    }

    /**
     * Pastikan kolom FK punya index pendukung selain unique index yang akan di-drop.
     */
    private function ensureSupportingIndexForForeignKeys(string $table, array $columns, string $indexBeingDropped): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        foreach ($columns as $column) {
            if (!Schema::hasColumn($table, $column)) {
                continue;
            }

            $indexes = collect(DB::select("SHOW INDEX FROM `{$table}` WHERE Column_name = ?", [$column]));
            $hasOtherSupportingIndex = $indexes->contains(function ($idx) use ($indexBeingDropped, $column) {
                $name = (string) ($idx->Key_name ?? '');
                if ($name === '' || $name === $indexBeingDropped) {
                    return false;
                }
                // index yang kolom pertamanya adalah kolom FK ini cukup sebagai pendukung FK
                return (int) ($idx->Seq_in_index ?? 0) === 1;
            });

            if ($hasOtherSupportingIndex) {
                continue;
            }

            $tmpName = $table . '_' . $column . '_tmp_idx';
            if ($this->indexExists($table, $tmpName)) {
                continue;
            }

            try {
                Schema::table($table, function (Blueprint $tableBlueprint) use ($column, $tmpName) {
                    $tableBlueprint->index([$column], $tmpName);
                });
            } catch (\Throwable $e) {
                // jika gagal, biarkan langkah drop FK sementara yang menangani
            }
        }
    }

    /**
     * Ambil FK yang kolomnya termasuk dalam index target (umumnya siswa_id).
     */
    private function getForeignKeysUsingIndex(string $table, string $indexName): array
    {
        if (DB::getDriverName() !== 'mysql' || !$this->indexExists($table, $indexName)) {
            return [];
        }

        try {
            $indexColumns = collect(DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]))
                ->pluck('Column_name')
                ->filter()
                ->values()
                ->all();

            if (empty($indexColumns)) {
                return [];
            }

            $dbName = DB::getDatabaseName();
            $placeholders = implode(',', array_fill(0, count($indexColumns), '?'));
            $sql = "
                SELECT DISTINCT kcu.CONSTRAINT_NAME, kcu.COLUMN_NAME, kcu.REFERENCED_TABLE_NAME, kcu.REFERENCED_COLUMN_NAME
                FROM information_schema.KEY_COLUMN_USAGE kcu
                JOIN information_schema.TABLE_CONSTRAINTS tc
                  ON tc.CONSTRAINT_SCHEMA = kcu.CONSTRAINT_SCHEMA
                 AND tc.TABLE_NAME = kcu.TABLE_NAME
                 AND tc.CONSTRAINT_NAME = kcu.CONSTRAINT_NAME
                WHERE kcu.TABLE_SCHEMA = ?
                  AND kcu.TABLE_NAME = ?
                  AND tc.CONSTRAINT_TYPE = 'FOREIGN KEY'
                  AND kcu.COLUMN_NAME IN ({$placeholders})
            ";

            return DB::select($sql, array_merge([$dbName, $table], $indexColumns));
        } catch (\Throwable $e) {
            return [];
        }
    }

    private function restoreForeignKey(object $fk): void
    {
        $constraint = (string) ($fk->CONSTRAINT_NAME ?? '');
        $column = (string) ($fk->COLUMN_NAME ?? '');
        $refTable = (string) ($fk->REFERENCED_TABLE_NAME ?? '');
        $refColumn = (string) ($fk->REFERENCED_COLUMN_NAME ?? 'id');

        if ($constraint === '' || $column === '' || $refTable === '') {
            return;
        }

        // Hindari duplikasi FK.
        try {
            $dbName = DB::getDatabaseName();
            $exists = collect(DB::select(
                "SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = ? AND TABLE_NAME = ? AND CONSTRAINT_NAME = ? AND CONSTRAINT_TYPE = 'FOREIGN KEY'",
                [$dbName, 'transaksi_spp', $constraint]
            ))->isNotEmpty();
            if ($exists) {
                return;
            }
        } catch (\Throwable $e) {
            // lanjut coba create
        }

        // Pastikan kolom referensi valid (fallback aman untuk siswa_id).
        if (!Schema::hasTable($refTable) || !Schema::hasColumn($refTable, $refColumn)) {
            if ($column === 'siswa_id' && Schema::hasTable('siswa') && Schema::hasColumn('siswa', 'id')) {
                $refTable = 'siswa';
                $refColumn = 'id';
            } else {
                return;
            }
        }

        try {
            DB::statement(
                'ALTER TABLE `transaksi_spp` ADD CONSTRAINT `' . str_replace('`', '``', $constraint) . '` FOREIGN KEY (`' . str_replace('`', '``', $column) . '`) REFERENCES `' . str_replace('`', '``', $refTable) . '`(`' . str_replace('`', '``', $refColumn) . '`) ON DELETE CASCADE'
            );
        } catch (\Throwable $e) {
            // Jika constraint asli gagal dipasang ulang, coba nama default aman.
            try {
                $fallbackName = 'transaksi_spp_' . $column . '_fk_restore';
                $existsFallback = collect(DB::select(
                    "SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = ? AND TABLE_NAME = ? AND CONSTRAINT_NAME = ? AND CONSTRAINT_TYPE = 'FOREIGN KEY'",
                    [DB::getDatabaseName(), 'transaksi_spp', $fallbackName]
                ))->isNotEmpty();
                if ($existsFallback) {
                    return;
                }
                DB::statement(
                    'ALTER TABLE `transaksi_spp` ADD CONSTRAINT `' . $fallbackName . '` FOREIGN KEY (`' . str_replace('`', '``', $column) . '`) REFERENCES `' . str_replace('`', '``', $refTable) . '`(`' . str_replace('`', '``', $refColumn) . '`) ON DELETE CASCADE'
                );
            } catch (\Throwable $e2) {
                // biarkan; struktur data tetap bisa dipakai, FK bisa diperbaiki manual jika skema non-standar
            }
        }
    }
};
