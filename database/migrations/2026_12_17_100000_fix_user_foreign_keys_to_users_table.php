<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Perbaiki FK yang salah arah ke tabel `user` (singular) menjadi `users`.
        $this->repointForeign('kas_umum', 'bendahara_id', 'kas_umum_bendahara_id_foreign');
        $this->repointForeign('pengajuan_dana', 'bendahara_id', 'pengajuan_dana_bendahara_id_foreign');
        $this->repointForeign('pengajuan_dana', 'disetujui_oleh', 'pengajuan_dana_disetujui_oleh_foreign');
        $this->repointForeign('chatbot_logs', 'user_id', 'chatbot_logs_user_id_foreign');
    }

    public function down(): void
    {
        // Tidak dikembalikan ke tabel `user` (singular) karena struktur yang benar adalah `users`.
    }

    private function repointForeign(string $table, string $column, string $foreignName): void
    {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column) || ! Schema::hasTable('users')) {
            return;
        }

        try {
            Schema::table($table, function (Blueprint $blueprint) use ($foreignName) {
                $blueprint->dropForeign($foreignName);
            });
        } catch (\Throwable $e) {
            // FK mungkin bernama berbeda / tidak ada; lanjut coba tambah FK yang benar.
        }

        try {
            Schema::table($table, function (Blueprint $blueprint) use ($column) {
                $blueprint->foreign($column)->references('id')->on('users');
            });
        } catch (\Throwable $e) {
            // Jika FK sudah benar / tidak bisa diubah pada engine ini, biarkan tanpa memblokir migrate.
        }
    }
};
