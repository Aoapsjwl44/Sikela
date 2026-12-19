<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Siswa extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'siswa';

    protected $fillable = [
        'user_id',
        'tingkat_id',
        'username',
        'nama_lengkap',
        'NIS',
        'NISN',
        'jenis_kelamin',
        'tanggal_lahir',
        'kelas_id',
        'tahun_ajaran_id',
        'tahun_masuk',
        'nama_wali',
        'no_hp_wali',
        'status',
        'kategori_keringanan',
    ];

    protected function casts(): array
    {
        return [
            'tahun_masuk' => 'integer',
            'tanggal_lahir' => 'date:Y-m-d',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tingkat(): BelongsTo
    {
        return $this->belongsTo(TingkatKelas::class, 'tingkat_id');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function transaksiSpp(): HasMany
    {
        return $this->hasMany(TransaksiSpp::class, 'siswa_id');
    }

    public function riwayatKelas(): HasMany
    {
        return $this->hasMany(RiwayatKelas::class, 'siswa_id');
    }

    public function riwayatKelasUntukTahun(?int $tahunAjaranId): ?RiwayatKelas
    {
        if (! $tahunAjaranId) {
            return null;
        }

        if ($this->relationLoaded('riwayatKelas')) {
            return $this->riwayatKelas->firstWhere('tahun_ajaran_id', $tahunAjaranId);
        }

        return $this->riwayatKelas()->where('tahun_ajaran_id', $tahunAjaranId)->first();
    }
}