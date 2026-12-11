<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TunggakanSiswa extends Model
{
    use HasFactory;

    protected $table = 'tunggakan_siswa';

    protected $fillable = [
        'nisn_siswa',
        'nama_siswa',
        'tingkat',
        'jenis_tagihan_id',
        'total_tagihan',
        'sudah_dibayar',
        'sisa_tunggakan',
        'status_lunas',
    ];

    // Relasi kana tabel jenis_tagihan
    public function jenisTagihan()
    {
        return $this->belongsTo(JenisTagihan::class, 'jenis_tagihan_id');
    }
}
