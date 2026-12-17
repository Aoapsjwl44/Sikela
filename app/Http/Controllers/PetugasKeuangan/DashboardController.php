<?php

namespace App\Http\Controllers\PetugasKeuangan;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('pages.petugas-keuangan.dashboard');
    }
}