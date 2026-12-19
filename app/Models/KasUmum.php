<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KasUmum extends Model
{
    use HasFactory;

    protected $table = 'kas_umum';

    protected $fillable = [
        'kode_transaksi',
        'bendahara_id',
        'tipe_transaksi',
        'nominal',
        'keterangan',
        'bukti_transaksi',
        'tanggal_transaksi',
    ];
}
