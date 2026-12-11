<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanDana extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_dana';

    protected $fillable = [
        'kode_pengajuan',
        'bendahara_id',
        'judul_pengajuan',
        'rincian_pengajuan',
        'nominal_pengajuan',
        'status_pengajuan',
        'disetujui_oleh',
        'catatan_pengajuan',
        'tanggal_pengajuan',
    ];

    // Relasi ke User (Pembuat / Bendahara)
    public function bendahara()
    {
        return $this->belongsTo(User::class, 'bendahara_id');
    }

    // Relasi ke User (Yang menyetujui)
    public function approver()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }
}