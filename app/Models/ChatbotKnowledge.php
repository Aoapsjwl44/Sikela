<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatbotKnowledge extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'chatbot_knowledge';

    // Kolom yang boleh diisi massal (sesuaikan dengan kolom di migration kamu)
    protected $fillable = [
        'target_audience',
        'kata_kunci',
        'pertanyaaan',
        'jawaban',
    ];
}