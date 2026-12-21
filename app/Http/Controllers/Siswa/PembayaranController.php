<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\TransaksiSpp;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    /**
     * Menampilkan halaman utama riwayat pembayaran
     * Mengarah langsung ke file: resources/views/pages/siswa/pembayaran/index.blade.php
     */
    public function index()
    {
        $siswa = Auth::user()?->siswa;
        $siswaId = $siswa?->id;

        // Ambil data transaksi/riwayat SPP milik siswa yang sedang login
        $riwayats = $siswaId
            ? TransaksiSpp::with('tahunAjaran')
                ->where('siswa_id', $siswaId)
                ->orderBy('created_at', 'desc')
                ->get()
            : collect();

        return view('pages.siswa.pembayaran.index', compact('riwayats'));
    }

    /**
     * Menyimpan data pembayaran tagihan siswa
     */
    public function store(Request $request)
    {
        $siswa = Auth::user()?->siswa;
        if (! $siswa) {
            return back()->with('error', 'Data siswa tidak ditemukan pada akun yang sedang login.');
        }

        $validated = $request->validate([
            'tagihan_id' => ['required'],
            'nominal' => ['required', 'numeric', 'min:1'],
            'metode_pembayaran' => ['nullable', 'string', 'max:50'],
            'tingkat_saat_bayar' => ['nullable'],
            'bukti_pembayaran' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        // Ambil tingkat_saat_bayar dari input jika ada, atau fallback ke tingkat siswa saat ini
        $tingkatSaatBayar = $validated['tingkat_saat_bayar']
            ?? $siswa->tingkat_id
            ?? optional($siswa->kelas)->tingkat_id;

        $buktiPath = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $buktiPath = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');
        }

        DB::transaction(function () use ($siswa, $validated, $tingkatSaatBayar, $buktiPath): void {
            TransaksiSpp::create([
                'siswa_id' => $siswa->id,
                'tagihan_id' => $validated['tagihan_id'],
                'tingkat_saat_bayar' => $tingkatSaatBayar,
                'nominal' => $validated['nominal'],
                'metode_pembayaran' => $validated['metode_pembayaran'] ?? 'transfer',
                'bukti_pembayaran' => $buktiPath,
                'status' => 'pending',
            ]);
        });

        return redirect()
            ->route('siswa.pembayaran.index')
            ->with('success', 'Pembayaran berhasil dikirim.');
    }

    /**
     * Mengunduh kuitansi pembayaran SPP dalam bentuk PDF
     */
    public function kuitansiPdf($id)
    {
        $siswa = Auth::user()?->siswa;
        if (! $siswa) {
            abort(403, 'Data siswa tidak ditemukan.');
        }

        $transaksi = TransaksiSpp::where('id', $id)
            ->where('siswa_id', $siswa->id)
            ->firstOrFail();

        $pdf = Pdf::loadView('pages.siswa.pembayaran.kuitansi-pdf', [
            'transaksi' => $transaksi,
            'siswa' => $siswa,
        ])->setPaper('a4', 'portrait');

        $filename = 'Kuitansi-' . ($transaksi->kode_transaksi ?? ('TRX-' . $transaksi->id)) . '.pdf';

        return $pdf->download($filename);
    }
}