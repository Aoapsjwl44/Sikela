<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('jenis_tagihan') || !Schema::hasColumn('jenis_tagihan', 'periode')) {
            return;
        }

        try {
            $driver = DB::getDriverName();
            if ($driver === 'mysql') {
                DB::statement("ALTER TABLE `jenis_tagihan` MODIFY `periode` VARCHAR(30) NOT NULL");
            }
            // sqlite: no-op (fresh rebuild uses new schema; sqlite tests use create migration)
        } catch (\Throwable $e) {
            // aman jika sudah string / tidak mendukung
        }
    }

    public function down(): void
    {
        // tidak dikembalikan ke enum untuk menghindari kehilangan nilai
    }
};
