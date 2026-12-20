<?php

namespace App\Http\Controllers\PetugasKeuangan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'jenis' => ['nullable', 'in:harian,bulanan,tahunan'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date'],
            'tahun' => ['nullable', 'integer', 'between:2000,2100'],
            'tahun_mulai' => ['nullable', 'integer', 'between:2000,2100'],
            'tahun_selesai' => ['nullable', 'integer', 'between:2000,2100'],
        ]);

        $user = $request->user();
        $tingkatPetugas = $user->tingkat_id
            ? DB::table('tingkat_kelas')->where('id', $user->tingkat_id)->value('nama_tingkat')
            : null;

        $jenis = $filters['jenis'] ?? 'bulanan';
        $tanggalMulai = $filters['tanggal_mulai'] ?? now()->startOfMonth()->toDateString();
        $tanggalSelesai = $filters['tanggal_selesai'] ?? now()->endOfMonth()->toDateString();
        $tahun = (int) ($filters['tahun'] ?? now()->year);

        $transaksiQuery = DB::table('transaksi_spp')
            ->join('siswa', 'siswa.id', '=', 'transaksi_spp.siswa_id')
            ->where('transaksi_spp.status', 'lunas')
            ->where('siswa.status', 'Aktif')
            ->whereNull('siswa.deleted_at');

        // Petugas tanpa tingkat yang ditugaskan tidak boleh melihat rekap lintas tingkat.
        if ($user->tingkat_id) {
            $transaksiQuery->where('siswa.tingkat_id', $user->tingkat_id);
        } else {
            $transaksiQuery->whereRaw('1 = 0');
        }

        $transaksi = $transaksiQuery
            ->get(['transaksi_spp.tanggal_bayar', 'transaksi_spp.nominal_bayar']);

        $tahunTersedia = $transaksi
            ->map(fn ($item) => Carbon::parse($item->tanggal_bayar)->year)
            ->push(now()->year)
            ->merge([
                $filters['tahun'] ?? null,
                $filters['tahun_mulai'] ?? null,
                $filters['tahun_selesai'] ?? null,
            ])
            ->filter(fn ($year) => $year !== null)
            ->map(fn ($year) => (int) $year)
            ->unique()
            ->sort()
            ->values();

        $tahunMulai = (int) ($filters['tahun_mulai'] ?? $tahunTersedia->first());
        $tahunSelesai = (int) ($filters['tahun_selesai'] ?? $tahunTersedia->last());
        if ($tahunMulai > $tahunSelesai) {
            [$tahunMulai, $tahunSelesai] = [$tahunSelesai, $tahunMulai];
        }

        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
            4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        if ($jenis === 'harian') {
            $rekap = $transaksi
                ->filter(function ($item) use ($tanggalMulai, $tanggalSelesai) {
                    $tanggal = Carbon::parse($item->tanggal_bayar)->toDateString();

                    return $tanggal >= $tanggalMulai && $tanggal <= $tanggalSelesai;
                })
                ->groupBy(fn ($item) => Carbon::parse($item->tanggal_bayar)->toDateString())
                ->map(fn ($items, $tanggal) => [
                    'tanggal' => $tanggal,
                    'transaksi' => $items->count(),
                    'pemasukan' => (float) $items->sum('nominal_bayar'),
                ])
                ->sortKeys()
                ->values();

            $judulTabel = 'Rekap Pemasukan Harian';
            $labelKolom = 'Tanggal';
        } elseif ($jenis === 'bulanan') {
            $transaksiTahun = $transaksi->filter(fn ($item) => Carbon::parse($item->tanggal_bayar)->year === $tahun);
            $kelompokBulan = $transaksiTahun->groupBy(fn ($item) => Carbon::parse($item->tanggal_bayar)->month);
            $rekap = collect(range(1, 12))->map(fn ($bulan) => [
                'bulan' => $bulan,
                'tahun' => $tahun,
                'transaksi' => ($kelompokBulan->get($bulan) ?? collect())->count(),
                'pemasukan' => (float) ($kelompokBulan->get($bulan)?->sum('nominal_bayar') ?? 0),
            ]);

            $judulTabel = 'Rekap Pemasukan Bulanan';
            $labelKolom = 'Bulan';
        } else {
            $transaksiPeriode = $transaksi->filter(function ($item) use ($tahunMulai, $tahunSelesai) {
                $tahunTransaksi = Carbon::parse($item->tanggal_bayar)->year;

                return $tahunTransaksi >= $tahunMulai && $tahunTransaksi <= $tahunSelesai;
            });
            $kelompokTahun = $transaksiPeriode->groupBy(fn ($item) => Carbon::parse($item->tanggal_bayar)->year);
            $rekap = collect(range($tahunMulai, $tahunSelesai))->map(fn ($tahunRekap) => [
                'tahun' => $tahunRekap,
                'transaksi' => ($kelompokTahun->get($tahunRekap) ?? collect())->count(),
                'pemasukan' => (float) ($kelompokTahun->get($tahunRekap)?->sum('nominal_bayar') ?? 0),
            ]);

            $judulTabel = 'Rekap Pemasukan Tahunan';
            $labelKolom = 'Tahun';
        }

        $totalTransaksi = $rekap->sum('transaksi');
        $totalPemasukan = $rekap->sum('pemasukan');
        $jumlahPeriode = $rekap->where('transaksi', '>', 0)->count();

        return view('pages.petugas-keuangan.rekapitulasi', compact(
            'tingkatPetugas',
            'jenis',
            'tahun',
            'tanggalMulai',
            'tanggalSelesai',
            'tahunMulai',
            'tahunSelesai',
            'tahunTersedia',
            'namaBulan',
            'rekap',
            'judulTabel',
            'labelKolom',
            'totalTransaksi',
            'totalPemasukan',
            'jumlahPeriode',
        ));
    }
}
