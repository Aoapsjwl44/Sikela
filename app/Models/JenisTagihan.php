<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisTagihan extends Model
{
    use HasFactory;

    protected $table = 'jenis_tagihan';

    protected $fillable = [
        'nama_tagihan',
        'deskripsi',
        'nominal',
        'periode',
        'tanggal_mulai',
        'batas_waktu',
        'target_sasaran',
        'is_aktif',
    ];
}