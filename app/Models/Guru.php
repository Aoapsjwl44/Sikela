<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    // Nama tabel yang terkait dengan model ini
    protected $table = 'gurus'; 

    // Kolom-kolom yang diizinkan untuk diisi secara massal (Mass Assignment)
    protected $fillable = [
        'nip',
        'nama',
        'jk',
        'telepon',
        'tempat_Lahir',
        'tgl_Lahir',
        'status',
        'alamat',
    ];
}