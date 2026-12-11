<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiSpp extends Model
{
    use HasFactory;

    // Menghubungkan model ini secara eksplisit ke tabel 'transaksi_spp' di database
    protected $table = 'transaksi_spp';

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

    protected function casts(): array
    {
        return [
            'nominal_bayar' => 'decimal:2',
            'tanggal_bayar' => 'datetime',
        ];
    }

    /**
     * Relasi ke tabel User (untuk mengetahui siswa mana yang melakukan pembayaran ini)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
