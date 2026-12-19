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
            'tahun_ajaran_id'   => 'required|exists:tahun_ajaran,id',
            'tingkat_saat_bayar'=> 'required|string|max:20',
            'nominal_bayar'     => 'required|numeric|min:0',
            'metode_pembayaran' => 'required|in:tunai,transfer',
            'catatan'           => 'nullable|string',
            'bukti_bayar'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $siswaId = Auth::user()?->siswa?->id ?? Auth::id();
        $existing = TransaksiSpp::where('siswa_id', $siswaId)
            ->where('tahun_ajaran_id', $request->tahun_ajaran_id)
            ->first();
        if ($existing) {
            return back()->withInput()->withErrors(['tahun_ajaran_id' => 'Pembayaran SPP untuk tahun ajaran ini sudah tercatat.']);
        }

        $payload = [
            'siswa_id'          => $siswaId,
            'petugas_id'        => null,
            'tahun_ajaran_id'   => $request->tahun_ajaran_id,
            'tingkat_saat_bayar'=> $request->tingkat_saat_bayar,
            'nominal_bayar'     => $request->nominal_bayar,
            'metode_pembayaran' => $request->metode_pembayaran,
            'catatan'           => $request->catatan,
            'status'            => 'menunggu_verifikasi',
        ];

        if ($request->hasFile('bukti_bayar')) {
            $payload['bukti_bayar'] = $request->file('bukti_bayar')->store('bukti-spp', 'public');
        }

        $transaksi = TransaksiSpp::create($payload);

        app(ActivityLogService::class)->record(
            'keuangan',
            'create',
            'Mengirim data pembayaran SPP tahunan.',
            $transaksi,
            ['kode_transaksi' => $transaksi->kode_transaksi, 'status' => $transaksi->status ?? 'menunggu_verifikasi'],
            $request
        );

        return redirect()->route('siswa.tagihan.index')
                         ->with('success', 'Bukti pembayaran berhasil dikirim dan sedang menunggu verifikasi.');
    }
}
