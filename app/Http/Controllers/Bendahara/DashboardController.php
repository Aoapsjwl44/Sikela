<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\KasUmum;
use App\Models\PengajuanDana;
use App\Models\TahunAjaran;
use App\Models\TunggakanSiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'tahun_ajaran_id' => ['nullable', 'integer', 'exists:tahun_ajaran,id'],
        ]);
        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun')->get();
        $selectedTahunAjaranId = $request->filled('tahun_ajaran_id')
            ? (int) $validated['tahun_ajaran_id']
            : (TahunAjaran::activeId() ?? $tahunAjarans->first()?->id);
        $selectedTahunAjaran = $selectedTahunAjaranId ? $tahunAjarans->firstWhere('id', $selectedTahunAjaranId) : null;
        $dateRange = $selectedTahunAjaran?->tanggal_mulai && $selectedTahunAjaran?->tanggal_selesai
            ? [$selectedTahunAjaran->tanggal_mulai->toDateString(), $selectedTahunAjaran->tanggal_selesai->toDateString()]
            : null;

        $chartData = array_fill(0, 12, [
            'bulan' => '',
            'pemasukan' => 0,
            'pengeluaran' => 0,
        ]);
        $namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        foreach ($namaBulan as $index => $bulan) {
            $chartData[$index]['bulan'] = $bulan;
        }

        $kasTahunan = KasUmum::query()
            ->whereIn('tipe_transaksi', ['pemasukan_non_spp', 'pengeluaran'])
            ->when($dateRange, fn ($query) => $query->whereBetween('tanggal_transaksi', $dateRange))
            ->select('tanggal_transaksi', 'tipe_transaksi')
            ->selectRaw('SUM(nominal) as total')
            ->groupBy('tanggal_transaksi', 'tipe_transaksi')
            ->get();

        foreach ($kasTahunan as $transaksi) {
            $indexBulan = (int) date('n', strtotime($transaksi->tanggal_transaksi)) - 1;
            $jenis = $transaksi->tipe_transaksi === 'pengeluaran' ? 'pengeluaran' : 'pemasukan';
            $chartData[$indexBulan][$jenis] += (float) $transaksi->total;
        }

        $pembayaranSppTahunan = DB::table('transaksi_spp')
            ->when($selectedTahunAjaranId, fn ($query) => $query->where('tahun_ajaran_id', $selectedTahunAjaranId))
            ->when($dateRange, fn ($query) => $query->whereBetween('tanggal_bayar', $dateRange))
            ->selectRaw('DATE(tanggal_bayar) as tanggal, SUM(nominal_bayar) as total')
            ->groupBy('tanggal')
            ->get();

        foreach ($pembayaranSppTahunan as $pembayaran) {
            $indexBulan = (int) date('n', strtotime($pembayaran->tanggal)) - 1;
            $chartData[$indexBulan]['pemasukan'] += (float) $pembayaran->total;
        }

        $totalPemasukan = KasUmum::where('tipe_transaksi', 'pemasukan_non_spp')
            ->when($dateRange, fn ($query) => $query->whereBetween('tanggal_transaksi', $dateRange))
            ->sum('nominal');

        $totalPengeluaran = KasUmum::where('tipe_transaksi', 'pengeluaran')
            ->when($dateRange, fn ($query) => $query->whereBetween('tanggal_transaksi', $dateRange))
            ->sum('nominal');

        $totalPemasukanNonSppKeseluruhan = KasUmum::where('tipe_transaksi', 'pemasukan_non_spp')
            ->sum('nominal');
        $totalPemasukanSppKeseluruhan = DB::table('transaksi_spp')->sum('nominal_bayar');
        $totalPengeluaranKeseluruhan = KasUmum::where('tipe_transaksi', 'pengeluaran')
            ->sum('nominal');
        $saldoKas = $totalPemasukanNonSppKeseluruhan
            + $totalPemasukanSppKeseluruhan
            - $totalPengeluaranKeseluruhan;

        $totalTagihanSiswa = TunggakanSiswa::sum('sisa_tunggakan');
        $pembayaranDiterima = DB::table('transaksi_spp')->sum('nominal_bayar');

        // 7. Data Pengajuan Anggaran yang statusnya pending/diajukan
        $anggaranPending = PengajuanDana::where('status_pengajuan', 'pending')->take(3)->get();

        // 8. Daftar Transaksi Terbaru
        $transaksiTerbaru = KasUmum::latest('tanggal_transaksi')->take(5)->get();

        return view('pages.bendahara.dashboard', compact(
            'totalPemasukan',
            'totalPengeluaran',
            'saldoKas',
            'totalTagihanSiswa',
            'pembayaranDiterima',
            'anggaranPending',
            'transaksiTerbaru',
            'chartData',
            'tahunAjarans',
            'selectedTahunAjaranId',
            'selectedTahunAjaran'
        ));
    }
}