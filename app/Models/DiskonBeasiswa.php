<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiskonBeasiswa extends Model
{
    use HasFactory;

    protected $table = 'diskon_beasiswa';

    protected $fillable = [
        'nama_program',
        'jenis_potongan',
        'nilai_potongan',
        'keterangan',
    ];

    // Relasi kana tabel jenis_tagihan (opsional upami peryogi ditarik datana)
    public function jenisTagihans()
    {
        return $this->belongsToMany(JenisTagihan::class, 'siswa_diskon_beasiswa', 'diskon_beasiswa_id', 'jenis_tagihan_id');
    }
}