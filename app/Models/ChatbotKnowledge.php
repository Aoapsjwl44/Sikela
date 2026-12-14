<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class ChatbotKnowledge extends Model
{
    use HasFactory;

    protected $table = 'chatbot_knowledge';

    protected $fillable = [
        'bot_type',
        'target_audience',
        'kategori',
        'kata_kunci',
        'pertanyaaan',
        'jawaban',
        'active',
        'prioritas',
    ];
<<<<<<< Updated upstream
=======

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'prioritas' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }

    public function scopeForBot(Builder $query, string $botType): Builder
    {
        return $query->where(function ($q) use ($botType) {
            $q->where('bot_type', $botType)
              ->orWhereNull('bot_type')
              ->orWhere('bot_type', '');
        });
    }
>>>>>>> Stashed changes
}
