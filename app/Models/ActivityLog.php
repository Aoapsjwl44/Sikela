<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    use HasFactory;

    public const CATEGORY_PENGGUNA = 'pengguna';
    public const CATEGORY_KEUANGAN = 'keuangan';
    public const CATEGORY_DATA_MASTER = 'data_master';
    public const CATEGORY_CHATBOT = 'chatbot';

    public const ACTION_CREATE = 'create';
    public const ACTION_UPDATE = 'update';
    public const ACTION_DELETE = 'delete';

    public const CATEGORY_LABELS = [
        self::CATEGORY_PENGGUNA => 'Aktivitas Pengguna',
        self::CATEGORY_KEUANGAN => 'Aktivitas Keuangan',
        self::CATEGORY_DATA_MASTER => 'Aktivitas Data Master',
        self::CATEGORY_CHATBOT => 'Aktivitas Chatbot',
    ];

    public const ACTION_LABELS = [
        self::ACTION_CREATE => 'Penambahan',
        self::ACTION_UPDATE => 'Perubahan',
        self::ACTION_DELETE => 'Penghapusan',
    ];

    protected $table = 'activity_logs';

    protected $fillable = [
        'user_id',
        'category',
        'action',
        'description',
        'subject_type',
        'subject_id',
        'metadata',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function categoryLabel(): string
    {
        return self::CATEGORY_LABELS[$this->category] ?? ucfirst(str_replace('_', ' ', (string) $this->category));
    }

    public function actionLabel(): string
    {
        return self::ACTION_LABELS[$this->action] ?? ucfirst(str_replace('_', ' ', (string) $this->action));
    }
}
