<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatbotLog extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'chatbot_logs';

    // Kolom yang boleh diisi massal (sesuaikan dengan kolom di migration kamu)
    protected $fillable = [
        'user_id',
        'konteks',
        'pesan_user',
        'balasan_bot',
    ];

    // Relasi ke tabel users (opsional, berguna jika ingin menampilkan nama penanya di dashboard admin)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}