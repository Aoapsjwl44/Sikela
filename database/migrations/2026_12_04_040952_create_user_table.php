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
        // Tabel kanonik adalah `users` (dibuat oleh migrasi default Laravel).
        // Migrasi ini dipertahankan agar riwayat migrasi tetap valid, tanpa membuat tabel `user` (singular).
        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('username')->unique()->nullable();
                $table->string('email')->unique()->nullable();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->enum('role', ['admin', 'bendahara', 'petugas_keuangan', 'siswa'])->default('siswa');
                $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
                $table->rememberToken();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Jangan drop tabel `users` di sini; tabel kanonik dikelola migrasi default Laravel.
        if (Schema::hasTable('user') && ! Schema::hasTable('users')) {
            Schema::dropIfExists('user');
        }
    }
};
