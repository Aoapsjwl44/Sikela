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
        Schema::create('siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('tingkat_id')->constrained('tingkat_kelas')->onDelete('restrict');
            $table->string('username');
            $table->string('nama_lengkap');
            $table->string('NIS')->unique();
            $table->string('NISN', 10)->unique();
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            
            // Foreign key constraint for kelas_id
            $table->foreignId('kelas_id')->constrained('kelas')->onDelete('restrict');
            
            $table->year('tahun_masuk');
            $table->string('nama_wali');
            $table->string('no_hp_wali')->nullable();
            $table->enum('status', ['Aktif', 'Nonaktif', 'Lulus', 'Pindah'])->default('Aktif');
            $table->string('kategori_keringanan', 50)->default('Reguler');
            
            $table->timestamps();
            $table->softDeletes();
            });
            }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};
