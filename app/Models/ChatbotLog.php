<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatbotLog extends Model
{
    use HasFactory;

    protected $table = 'chatbot_logs';

    protected $fillable = [
        'user_id',
        'bot_type',
        'pesan_user',
        'balasan_bot',
        'konteks',
        'status',
        'waktu_respon',
        'metadata',
    ];

<<<<<<< Updated upstream
=======
    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'waktu_respon' => 'integer',
        ];
    }

>>>>>>> Stashed changes
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
