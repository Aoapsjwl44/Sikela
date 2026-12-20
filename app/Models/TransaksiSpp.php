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
                $trx->kode_transaksi = 'TRX-TA'
                    .($trx->tahun_ajaran_id ?? 0)
                    .'-'
                    .($trx->tanggal_bayar?->format('Ymd') ?? now()->format('Ymd'))
                    .'-'
                    .strtoupper(Str::random(4));
            }
            if (empty($trx->nomor_kuitansi)) {
                $trx->nomor_kuitansi = static::generateNomorKuitansi($trx);
            }
        });
    }

    public static function generateNomorKuitansi(self $transaksi): string
    {
        $tanggal = $transaksi->tanggal_bayar?->format('Ymd') ?? now()->format('Ymd');
        $tahunAjaran = $transaksi->tahun_ajaran_id ?? 0;
        $prefix = "KUI-TRX-TA{$tahunAjaran}-{$tanggal}-";
        $nomorUrut = static::query()
            ->whereDate('tanggal_bayar', $transaksi->tanggal_bayar?->toDateString() ?? today()->toDateString())
            ->where('tahun_ajaran_id', $transaksi->tahun_ajaran_id)
            ->where('nomor_kuitansi', 'like', $prefix.'%')
            ->lockForUpdate()
            ->count() + 1;

        do {
            $nomorKuitansi = $prefix.str_pad((string) $nomorUrut, 4, '0', STR_PAD_LEFT);
            $nomorUrut++;
        } while (static::query()->where('nomor_kuitansi', $nomorKuitansi)->exists());

        return $nomorKuitansi;
    }

    /**
     * Relasi ke akun User berdasarkan siswa_id (jika akun siswa tersimpan di tabel users).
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
