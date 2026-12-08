<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatbotKnowledge extends Model
{
    use HasFactory;

<<<<<<< HEAD
    // Nama tabel di database
    protected $table = 'chatbot_knowledge';

    // Kolom yang boleh diisi massal (sesuaikan dengan kolom di migration kamu)
=======
    protected $table = 'chatbot_knowledge';

>>>>>>> 3f50351 (admin update)
    protected $fillable = [
        'target_audience',
        'kata_kunci',
        'pertanyaaan',
        'jawaban',
    ];
<<<<<<< HEAD
}
=======
}
>>>>>>> 3f50351 (admin update)
