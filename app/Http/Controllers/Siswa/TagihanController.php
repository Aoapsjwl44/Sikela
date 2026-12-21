<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use App\Models\TransaksiSpp;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TagihanController extends Controller
{
    public function index()
    {
        return view('pages.siswa.tagihan.index');
    }

    public function bayar()
    {
        $tahunAjaran = TahunAjaran::where('is_active', 1)->first()
            ?? TahunAjaran::orderByDesc('id')->first();

        $siswa = Auth::user()?->siswa;
        $tingkatSaatBayar = $siswa?->tingkatKelas?->nama_tingkat
            ?? $siswa?->kelas?->tingkat_kelas
            ?? 'X';

        return view('pages.siswa.tagihan.bayar', [
            'tahunAjaranId'    => $tahunAjaran?->id ?? '',
            'tingkatSaatBayar' => $tingkatSaatBayar,
        ]);
    }

    public function store(Request $request)
    {
        $siswa = Auth::user()?->siswa;
        if (! $siswa) {
            return back()
                ->withInput()
                ->withErrors(['siswa' => 'Akun ini belum terhubung ke data siswa.']);
        }

        // Ambil tingkat otomatis dari data siswa jika form tidak mengirim atau nilainya kosong
        $tingkatDefault = $siswa->tingkatKelas?->nama_tingkat
            ?? $siswa->kelas?->tingkat_kelas
            ?? 'X';

        if (! $request->filled('tingkat_saat_bayar')) {
            $request->merge(['tingkat_saat_bayar' => (string) $tingkatDefault]);
        }

        $request->validate([
            'tahun_ajaran_id'    => 'required|exists:tahun_ajaran,id',
            'tingkat_saat_bayar' => 'nullable|string|max:20',
            'nominal_bayar'      => 'required|numeric|min:0',
            'metode_pembayaran'  => 'required|in:tunai,transfer',
            'tanggal_bayar'      => 'required|date',
            'catatan'            => 'nullable|string',
            'bukti_bayar'        => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $siswaId = $siswa->id;

        $existing = TransaksiSpp::where('siswa_id', $siswaId)
            ->where('tahun_ajaran_id', $request->tahun_ajaran_id)
            ->whereNotIn('status', ['ditolak', 'gagal'])
            ->first();

        $transaksiDitolak = TransaksiSpp::where('siswa_id', $siswaId)
            ->where('tahun_ajaran_id', $request->tahun_ajaran_id)
            ->whereIn('status', ['ditolak', 'gagal'])
            ->latest('id')
            ->first();

        if ($existing) {
            return back()
                ->withInput()
                ->withErrors(['tahun_ajaran_id' => 'Pembayaran SPP untuk tahun ajaran ini sudah tercatat dan belum ditolak.']);
        }

        $payload = [
            'kode_transaksi'     => 'SPP-' . now()->format('YmdHis') . '-' . $siswaId . '-' . Str::upper(Str::random(4)),
            'siswa_id'           => $siswaId,
            'petugas_id'         => null,
            'tahun_ajaran_id'    => $request->tahun_ajaran_id,
            'tingkat_saat_bayar' => $request->tingkat_saat_bayar ?: (string) $tingkatDefault,
            'nominal_bayar'      => $request->nominal_bayar,
            'metode_pembayaran'  => $request->metode_pembayaran,
            'catatan'            => $request->catatan,
            'status'             => 'menunggu_verifikasi',
            'tanggal_bayar'      => $request->tanggal_bayar,
        ];

        if ($request->hasFile('bukti_bayar')) {
            $payload['bukti_bayar'] = $request->file('bukti_bayar')->store('bukti-spp', 'public');
        }

        if ($transaksiDitolak) {
            $buktiLama = $transaksiDitolak->bukti_bayar;
            $transaksi = $transaksiDitolak;
            $transaksi->forceFill(array_merge($payload, [
                'nomor_kuitansi' => null,
                'catatan_verifikasi' => null,
                'verified_at' => null,
                'verified_by' => null,
            ]))->save();

            if ($buktiLama && $buktiLama !== ($payload['bukti_bayar'] ?? null)) {
                Storage::disk('public')->delete($buktiLama);
            }
        } else {
            $transaksi = TransaksiSpp::create($payload);
        }

        app(ActivityLogService::class)->record(
            'keuangan',
            $transaksiDitolak ? 'update' : 'create',
            $transaksiDitolak
                ? 'Mengirim ulang data pembayaran SPP setelah pengajuan sebelumnya ditolak.'
                : 'Mengirim data pembayaran SPP tahunan.',
            $transaksi,
            ['kode_transaksi' => $transaksi->kode_transaksi],
            $request
        );

        return redirect()
            ->route('siswa.pembayaran.index')
            ->with('success', 'Bukti pembayaran berhasil dikirim dan tercatat di riwayat transaksi.');
    }
}