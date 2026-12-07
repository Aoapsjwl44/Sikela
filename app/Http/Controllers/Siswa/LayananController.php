<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function pengajuan()
    {
        return view('pages.siswa.layanan.pengajuan');
    }

    public function status()
    {
        return view('pages.siswa.layanan.status');
    }
}