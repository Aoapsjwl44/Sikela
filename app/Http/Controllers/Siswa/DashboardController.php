<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\TransaksiSpp;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $siswa = $user?->siswa()->with(['kelas', 'tingkat'])->first();

        $totalTagihanBelumLunas = 0.0;
        $jumlahBelumLunas = 0;
        $jumlahMenungguVerifikasi = 0;
        $jumlahLunas = 0;
        $transaksiTerbaru = collect();

        if ($siswa) {
            $base = TransaksiSpp::where('siswa_id', $siswa->id);
            $totalTagihanBelumLunas = (float) (clone $base)->whereIn('status', ['belum', 'ditolak', 'menunggu_verifikasi', 'sebagian'])->sum('nominal_bayar');
            $jumlahBelumLunas = (int) (clone $base)->whereIn('status', ['belum', 'ditolak', 'sebagian'])->count();
            $jumlahMenungguVerifikasi = (int) (clone $base)->where('status', 'menunggu_verifikasi')->count();
            $jumlahLunas = (int) (clone $base)->where('status', 'lunas')->count();

            $transaksiTerbaru = (clone $base)
                ->orderByDesc('tanggal_bayar')
                ->orderByDesc('created_at')
                ->limit(5)
                ->get();
        }

        return view('pages.siswa.dashboard-siswa', compact(
            'siswa',
            'totalTagihanBelumLunas',
            'jumlahBelumLunas',
            'jumlahMenungguVerifikasi',
            'jumlahLunas',
            'transaksiTerbaru'
        ));
    }
}
