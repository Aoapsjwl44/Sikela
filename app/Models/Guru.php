<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    protected $table = 'gurus';

    protected $fillable = [
        'nip',
        'nama',
        'jk',
        'telepon',
        'tempat_Lahir',
        'tgl_lhr',
        'status',
        'alamat',
    ];

    protected function casts(): array
    {
        return [
            'tgl_lhr' => 'date',
        ];
    }
}
