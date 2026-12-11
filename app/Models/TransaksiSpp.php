<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
=======
use Illuminate\Database\Eloquent\Relations\BelongsTo;
>>>>>>> 3f50351 (admin update)

class TransaksiSpp extends Model
{
    use HasFactory;

<<<<<<< HEAD
    // Menghubungkan model ini secara eksplisit ke tabel 'transaksi_spp' di database
    protected $table = 'transaksi_spp';

    // Kolom-kolom yang diizinkan untuk diisi secara mass-assignment (dari form input)
=======
    protected $table = 'transaksi_spp';

>>>>>>> 3f50351 (admin update)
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

<<<<<<< HEAD
    /**
     * Relasi ke tabel User (untuk mengetahui siswa mana yang melakukan pembayaran ini)
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'siswa_id');
    }
}
=======
    protected function casts(): array
    {
        return [
            'nominal_bayar' => 'decimal:2',
            'tanggal_bayar' => 'datetime',
        ];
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
>>>>>>> 3f50351 (admin update)
