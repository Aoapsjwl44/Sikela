<?php

namespace App\Models;

<<<<<<< HEAD
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
=======
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
>>>>>>> 3f50351 (admin update)

class ChatbotLog extends Model
{
    use HasFactory;

<<<<<<< HEAD
    // Nama tabel di database
    protected $table = 'chatbot_logs';

    // Kolom yang boleh diisi massal (sesuaikan dengan kolom di migration kamu)
=======
    protected $table = 'chatbot_logs';

>>>>>>> 3f50351 (admin update)
    protected $fillable = [
        'user_id',
        'konteks',
        'pesan_user',
        'balasan_bot',
    ];

<<<<<<< HEAD
    // Relasi ke tabel users (opsional, berguna jika ingin menampilkan nama penanya di dashboard admin)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
=======
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
>>>>>>> 3f50351 (admin update)
