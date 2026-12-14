<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Pengumuman extends Model
{
    use HasFactory;

    protected $table = 'pengumuman';

    protected $fillable = [
        'judul',
        'slug',
        'ringkasan',
        'isi',
        'kategori',
        'prioritas',
        'target_audiens',
        'status',
        'is_pinned',
        'tanggal_terbit',
        'tanggal_berakhir',
        'lampiran_path',
        'lampiran_nama',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'is_pinned' => 'boolean',
            'tanggal_terbit' => 'datetime',
            'tanggal_berakhir' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $item) {
            if (empty($item->slug)) {
                $item->slug = static::makeUniqueSlug($item->judul, $item->id);
            }
        });
    }

    public static function makeUniqueSlug(string $judul, ?int $ignoreId = null): string
    {
        $base = Str::slug($judul);
        $base = $base !== '' ? $base : 'pengumuman';
        $slug = $base;
        $i = 2;
        while (static::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopeForAudience(Builder $query, string $audience): Builder
    {
        return $query->whereIn('target_audiens', ['semua', $audience]);
    }

    public function scopePublished(Builder $query): Builder
    {
        $now = now();

        return $query->where(function ($q) use ($now) {
            $q->where('status', 'terbit')
                ->orWhere(function ($q2) use ($now) {
                    $q2->where('status', 'terjadwal')->whereNotNull('tanggal_terbit')->where('tanggal_terbit', '<=', $now);
                });
        })->where(function ($q) use ($now) {
            $q->whereNull('tanggal_berakhir')->orWhere('tanggal_berakhir', '>=', $now);
        });
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->effective_status) {
            'draft' => 'Draft',
            'terbit' => 'Terbit',
            'terjadwal' => 'Terjadwal',
            'arsip' => 'Arsip',
            'kedaluwarsa' => 'Kedaluwarsa',
            default => ucfirst((string) $this->status),
        };
    }

    public function getEffectiveStatusAttribute(): string
    {
        $now = now();

        if ($this->status === 'arsip') {
            return 'arsip';
        }

        if ($this->status === 'draft') {
            return 'draft';
        }

        if ($this->tanggal_berakhir && $this->tanggal_berakhir->lt($now) && in_array($this->status, ['terbit', 'terjadwal'], true)) {
            return 'kedaluwarsa';
        }

        if ($this->status === 'terjadwal') {
            if ($this->tanggal_terbit && $this->tanggal_terbit->lte($now)) {
                return 'terbit';
            }

            return 'terjadwal';
        }

        return $this->status ?: 'draft';
    }

    public function getIsVisibleToPublicAttribute(): bool
    {
        return in_array($this->effective_status, ['terbit'], true);
    }
}
