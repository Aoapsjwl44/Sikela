<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    protected function casts(): array
    {
        return [
            'tanggal_transaksi' => 'date',
            'nominal' => 'decimal:2',
        ];
    }

    public function bendahara(): BelongsTo
    {
        return $this->belongsTo(User::class, 'bendahara_id');
    }
}
