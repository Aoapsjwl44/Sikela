<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TransaksiSpp;
use Illuminate\Support\Facades\Auth;

class PembayaranController extends Controller
{
    /**
     * Menampilkan halaman utama riwayat pembayaran
     * Mengarah langsung ke file: resources/views/pages/siswa/pembayaran/index.blade.php
     */
    public function index()
    {
        $siswaId = Auth::id();
        
        // Ambil data transaksi/riwayat SPP milik siswa yang sedang login
        $riwayats = TransaksiSpp::where('siswa_id', $siswaId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pages.siswa.pembayaran.index', compact('riwayats'));
    }
}