<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\KasUmum;
use App\Models\PengajuanDana;
use App\Models\TunggakanSiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'tahun' => ['nullable', 'integer', 'between:2000,2100'],
        ]);
        $tahun = (int) ($validated['tahun'] ?? date('Y'));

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
            ->whereYear('tanggal_transaksi', $tahun)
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
            ->whereYear('tanggal_bayar', $tahun)
            ->selectRaw('DATE(tanggal_bayar) as tanggal, SUM(nominal_bayar) as total')
            ->groupBy('tanggal')
            ->get();

        foreach ($pembayaranSppTahunan as $pembayaran) {
            $indexBulan = (int) date('n', strtotime($pembayaran->tanggal)) - 1;
            $chartData[$indexBulan]['pemasukan'] += (float) $pembayaran->total;
        }

        $totalPemasukan = KasUmum::where('tipe_transaksi', 'pemasukan_non_spp')
            ->whereYear('tanggal_transaksi', $tahun)
            ->sum('nominal');

        $totalPengeluaran = KasUmum::where('tipe_transaksi', 'pengeluaran')
            ->whereYear('tanggal_transaksi', $tahun)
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
            'tahun',
            'chartData'
        ));
    }
}