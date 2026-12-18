<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TingkatKelas extends Model
{
    use HasFactory;

    protected $table = 'tingkat_kelas';

    protected $fillable = [
        'nama_tingkat',
        'jurusan',
        'nominal_spp',
    ];

    protected function casts(): array
    {
        return [
            'nominal_spp' => 'decimal:2',
        ];
    }

    // Relasi balik ke siswa.
    public function siswa(): HasMany
    {
        return $this->hasMany(Siswa::class, 'tingkat_id');
    }
}
