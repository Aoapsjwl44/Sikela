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
        if (Schema::hasTable('pengajuan_dana')) {
            return;
        }

        Schema::create('pengajuan_dana', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pengajuan', 30)->unique();
            $table->foreignId('bendahara_id')->constrained('users')->onDelete('restrict');
            $table->string('judul_pengajuan',150 );
            $table->text('rincian_pengajuan');
            $table->decimal('nominal_pengajuan', 15, 2);            
            $table->enum('status_pengajuan', ['pending', 'disetujui', 'ditolak'])->default('pending');
            $table->foreignId('disetujui_oleh')->nullable()->constrained('users')->onDelete('restrict');
            $table->text('catatan_pengajuan')->nullable();
            $table->date('tanggal_pengajuan')->useCurrent();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_dana');
    }
};
