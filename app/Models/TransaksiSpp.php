<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class TransaksiSpp extends Model
{
    use HasFactory;

    protected $table = 'transaksi_spp';

    protected $fillable = [
        'kode_transaksi',
        'siswa_id',
        'petugas_id',
        'tahun_ajaran_id',
        'tingkat_saat_bayar',
        'bulan_saat_bayar',
        'nominal_bayar',
        'status',
        'metode_pembayaran',
        'bukti_bayar',
        'catatan',
        'catatan_verifikasi',
        'tanggal_bayar',
        'verified_at',
        'verified_by',
    ];

    protected function casts(): array
    {
        return [
            'nominal_bayar' => 'decimal:2',
            'tanggal_bayar' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $trx) {
            if (empty($trx->status)) {
                $trx->status = 'lunas';
            }
            if (empty($trx->kode_transaksi)) {
                $trx->kode_transaksi = 'TRX-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4));
            }
        });
    }

    /**
<<<<<<< HEAD
     * Relasi ke tabel User (untuk mengetahui siswa mana yang melakukan pembayaran ini)
=======
     * Relasi ke akun User berdasarkan siswa_id (jika akun siswa tersimpan di tabel users).
>>>>>>> 9be63e0a66e569e2835bd1f4e6f0d1d0f5e95bea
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

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}