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
        'pertanyaan',
        'jawaban',
        'active',
        'prioritas',
    ];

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
        $isFinanceAudience = function (Builder $q): void {
            $q->where('target_audience', 'pembayaran_siswa')
                ->orWhere('target_audience', 'like', '%keuangan%');
        };

        if ($botType === 'keuangan') {
            return $query->where(function (Builder $q) use ($isFinanceAudience): void {
                $q->where('bot_type', 'keuangan')
                    ->orWhere($isFinanceAudience);
            });
        }

        return $query->where(function (Builder $q) use ($isFinanceAudience): void {
            $q->where(function (Builder $bot): void {
                $bot->where('bot_type', 'umum')
                    ->orWhereNull('bot_type')
                    ->orWhere('bot_type', '');
            })->where(function (Builder $audience) use ($isFinanceAudience): void {
                $audience->whereNull('target_audience')
                    ->orWhere('target_audience', '')
                    ->orWhere(function (Builder $other) use ($isFinanceAudience): void {
                        $other->where('target_audience', '!=', 'pembayaran_siswa')
                            ->where('target_audience', 'not like', '%keuangan%');
                    });
            });
        });
    }
}
