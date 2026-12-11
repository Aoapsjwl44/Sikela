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
        Schema::create('gurus', function (Blueprint $table) {
            $table->id();
            $table->string('nip', 30)->nullable()->unique(); 
            $table->string('nama', 150); 
            $table->enum('jk', ['Laki-laki', 'Perempuan']); 
            $table->string('telepon', 20)->nullable(); 
            $table->string('tempat_Lahir', 100)->nullable(); 
            $table->date('tgl_lhr')->nullable(); 
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif'); 
            $table->text('alamat')->nullable(); 
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gurus');
    }
};