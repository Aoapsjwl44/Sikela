<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TransaksiSpp;
use App\Services\ActivityLogService;

class TagihanController extends Controller
{
    public function index()
    {
        return view('pages.siswa.tagihan.index');
    }

    public function bayar()
    {
        return view('pages.siswa.tagihan.bayar');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun_ajaran_id'   => 'required',
            'tingkat_saat_bayar'=> 'required|string|max:20',
            'bulan_saat_bayar'  => 'required|in:januari,februari,maret,april,mei,juni,juli,agustus,september,oktober,november,desember',
            'nominal_bayar'     => 'required|numeric|min:0',
            'metode_pembayaran' => 'required|in:tunai,transfer',
            'catatan'           => 'nullable|string',
            'bukti_bayar'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $transaksi = TransaksiSpp::create([
            'siswa_id'          => Auth::id(),
            'petugas_id'        => null,
            'tahun_ajaran_id'   => $request->tahun_ajaran_id,
            'tingkat_saat_bayar'=> $request->tingkat_saat_bayar,
            'bulan_saat_bayar'  => $request->bulan_saat_bayar,
            'nominal_bayar'     => $request->nominal_bayar,
            'metode_pembayaran' => $request->metode_pembayaran,
            'catatan'           => $request->catatan,
        ]);

        app(ActivityLogService::class)->record(
            'keuangan',
            'create',
            'Mengirim data pembayaran untuk periode '.$transaksi->bulan_saat_bayar.'.',
            $transaksi,
            ['kode_transaksi' => $transaksi->kode_transaksi, 'status' => $transaksi->status ?? 'menunggu_verifikasi'],
            $request
        );

        return redirect()->route('siswa.tagihan.index')
                         ->with('success', 'Bukti pembayaran berhasil dikirim dan sedang menunggu verifikasi!');
    }
}