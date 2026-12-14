<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengaturanChatbotUmum extends Model
{
    use HasFactory;

    protected $table = 'pengaturan_chatbot_umum';

    protected $fillable = [
        'jenis_bot',
        'nama_bot',
        'deskripsi',
        'pesan_sambutan',
        'pesan_fallback',
        'pesan_pengalihan',
        'maks_panjang_jawaban',
        'status_aktif',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
        'maks_panjang_jawaban' => 'integer',
    ];
}
