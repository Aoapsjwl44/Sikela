<?php

namespace App\Http\Controllers\PetugasKeuangan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RekapController extends Controller
{
    public function index()
    {
        return view('pages.petugas-keuangan.rekapitulasi');
    }
}
