<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatbotLog extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'chatbot_logs';

    // Kolom yang boleh diisi massal
    protected $fillable = [
        'user_id',
        'konteks',
        'pesan_user',
        'balasan_bot',
    ];

    // Relasi ke tabel users
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
