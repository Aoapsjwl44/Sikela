<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiSpp extends Model
{
    use HasFactory;

    // Menghubungkan model ini secara eksplisit ke tabel 'transaksi_spp' di database
    protected $table = 'transaksi_spp';

    // Kolom-kolom yang diizinkan untuk diisi secara mass-assignment (dari form input)
    protected $fillable = [
        'siswa_id',
        'petugas_id',
        'tahun_ajaran_id',
        'tingkat_saat_bayar',
        'bulan_saat_bayar',
        'nominal_bayar',
        'metode_pembayaran',
        'catatan',
        'tanggal_bayar',
    ];

    /**
     * Relasi ke tabel User (untuk mengetahui siswa mana yang melakukan pembayaran ini)
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'siswa_id');
    }
}