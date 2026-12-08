<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TingkatKelas extends Model
{
    use HasFactory;

    // Sesuaikan dengan nama tabel di database kamu
    protected $table = 'tingkat_kelas';

    protected $fillable = [
        // Masukkan kolom yang ada pada tabel tingkat_kelas, contoh:
        'nama_tingkat', 
        'nominal_spp',
    ];

    protected function casts(): array
    {
        return [
            'nominal_spp' => 'decimal:2',
        ];
    }

    // Relasi balik ke siswa (jika diperlukan)
    public function siswa(): HasMany
    {
        return $this->hasMany(Siswa::class, 'tingkat_id');
    }
}