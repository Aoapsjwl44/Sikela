<?php

namespace App\Http\Controllers\PetugasKeuangan;

use App\Http\Controllers\Controller;
use App\Models\TransaksiSpp;
use Illuminate\Http\Request;

class KuitansiController extends Controller
{
    public function index(Request $request)
    {
    $user = auth()->user();

    if (!$user) {
        abort(403, 'Silakan login terlebih dahulu.');
    }

    $query = TransaksiSpp::with(['siswa', 'petugas'])
        ->whereNotNull('nomor_kuitansi');

    // Filter berdasarkan tingkat petugas
    if ($user->tingkat_id !== null) {
        $query->whereHas('siswa', function ($q) use ($user) {
            $q->where('tingkat_id', $user->tingkat_id);
        });
    }

    // Pencarian
    if ($request->filled('cari')) {
        $cari = $request->cari;

        $query->where(function ($q) use ($cari) {
            $q->where('nomor_kuitansi', 'like', "%{$cari}%")
                ->orWhereHas('siswa', function ($siswa) use ($cari) {
                    $siswa->where('nama', 'like', "%{$cari}%")
                        ->orWhere('nis', 'like', "%{$cari}%");
                });
        });
    }

    // Filter tanggal
    if ($request->filled('tanggal_mulai')) {
        $query->whereDate('tanggal_bayar', '>=', $request->tanggal_mulai);
    }

    if ($request->filled('tanggal_selesai')) {
        $query->whereDate('tanggal_bayar', '<=', $request->tanggal_selesai);
    }

    $totalKuitansi = (clone $query)->count();

    $totalPembayaran = (clone $query)->sum('nominal_bayar');

    $kuitansi = $query
        ->latest('tanggal_bayar')
        ->paginate(10)
        ->withQueryString();

    return view(
        'pages.petugas-keuangan.kuitansi.index',
        compact('kuitansi', 'totalKuitansi', 'totalPembayaran')
    );
    }
}