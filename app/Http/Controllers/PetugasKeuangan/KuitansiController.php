<?php

namespace App\Http\Controllers\PetugasKeuangan;

use App\Http\Controllers\Controller;
use App\Models\TransaksiSpp;
use Illuminate\Http\Request;

class KuitansiController extends Controller
{
    public function show(int $id)
    {
        $query = TransaksiSpp::with(['siswa.kelas', 'petugas', 'tahunAjaran']);
        $user = auth()->user();

        if ($user->tingkat_id !== null) {
            $query->whereHas('siswa', function ($builder) use ($user) {
                $builder->where('tingkat_id', $user->tingkat_id);
            });
        }

        $transaksi = $query->findOrFail($id);

        return view('pages.petugas-keuangan.kuitansi.detail', compact('transaksi'));
    }

    public function index(Request $request)
    {
        $user = auth()->user();

        if ($user === null) {
            abort(403, 'Silakan login terlebih dahulu.');
        }

        $query = TransaksiSpp::with(['siswa', 'petugas'])
            ->whereNotNull('nomor_kuitansi');

        if ($user->tingkat_id !== null) {
            $query->whereHas('siswa', function ($builder) use ($user) {
                $builder->where('tingkat_id', $user->tingkat_id);
            });
        }

        if ($request->filled('cari')) {
            $search = $request->input('cari');
            $query->where(function ($builder) use ($search) {
                $builder->where('nomor_kuitansi', 'like', "%{$search}%")
                    ->orWhere('kode_transaksi', 'like', "%{$search}%")
                    ->orWhereHas('siswa', function ($siswa) use ($search) {
                        $siswa->where('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('NIS', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_bayar', '>=', $request->input('tanggal_mulai'));
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal_bayar', '<=', $request->input('tanggal_selesai'));
        }

        $totalKuitansi = (clone $query)->count();
        $totalPembayaran = (clone $query)->sum('nominal_bayar');
        $kuitansi = $query->latest('tanggal_bayar')->paginate(10)->withQueryString();

        return view(
            'pages.petugas-keuangan.kuitansi.index',
            compact('kuitansi', 'totalKuitansi', 'totalPembayaran')
        );
    }
}
