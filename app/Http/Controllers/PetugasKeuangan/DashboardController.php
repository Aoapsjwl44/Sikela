<?php

namespace App\Http\Controllers\PetugasKeuangan;

use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $tahunAjaran = DB::table('tahun_ajaran')->where('is_active', true)->first();

        $siswaAktif = DB::table('siswa')
            ->where('siswa.status', 'Aktif')
            ->whereNull('siswa.deleted_at');

        if ($user->tingkat_id) {
            $siswaAktif->where('siswa.tingkat_id', $user->tingkat_id);
        }

        $jumlahSiswa = (clone $siswaAktif)->count();
        $tahunAjaranId = $tahunAjaran->id ?? null;

        $transaksiTahunAjaran = DB::table('transaksi_spp')
            ->join('siswa', 'siswa.id', '=', 'transaksi_spp.siswa_id')
            ->where('siswa.status', 'Aktif')
            ->whereNull('siswa.deleted_at');

        if ($user->tingkat_id) {
            $transaksiTahunAjaran->where('siswa.tingkat_id', $user->tingkat_id);
        }

        if ($tahunAjaranId) {
            $transaksiTahunAjaran->where('transaksi_spp.tahun_ajaran_id', $tahunAjaranId);
        } else {
            $transaksiTahunAjaran->whereRaw('1 = 0');
        }

        $transaksiLunas = (clone $transaksiTahunAjaran)->where('transaksi_spp.status', 'lunas');
        $totalLunas = (clone $transaksiLunas)->count();
        $totalPemasukan = (clone $transaksiLunas)->sum('transaksi_spp.nominal_bayar');

        $pemasukanHariIni = (clone $transaksiLunas)
            ->whereDate('transaksi_spp.tanggal_bayar', today())
            ->sum('transaksi_spp.nominal_bayar');

        $pemasukanBulanIni = (clone $transaksiLunas)
            ->whereYear('transaksi_spp.tanggal_bayar', now()->year)
            ->whereMonth('transaksi_spp.tanggal_bayar', now()->month)
            ->sum('transaksi_spp.nominal_bayar');

        $transaksiBulanIni = (clone $transaksiTahunAjaran)
            ->whereYear('transaksi_spp.tanggal_bayar', now()->year)
            ->whereMonth('transaksi_spp.tanggal_bayar', now()->month)
            ->count();

        $siswaLunasIds = (clone $transaksiLunas)
            ->select('transaksi_spp.siswa_id')
            ->distinct()
            ->pluck('transaksi_spp.siswa_id');

        $siswaBelumLunas = (clone $siswaAktif)
            ->leftJoin('kelas', 'kelas.id', '=', 'siswa.kelas_id')
            ->when($tahunAjaranId, fn ($query) => $query->whereNotIn('siswa.id', $siswaLunasIds))
            ->when(! $tahunAjaranId, fn ($query) => $query->whereRaw('1 = 0'))
            ->get([
                'siswa.id',
                'siswa.nama_lengkap',
                'siswa.kelas_id',
                'kelas.nama_kelas',
                'kelas.nominal',
            ]);

        $jumlahBelumLunas = $tahunAjaranId ? $siswaBelumLunas->count() : 0;
        $totalTunggakan = $tahunAjaranId ? $siswaBelumLunas->sum(fn ($siswa) => (float) ($siswa->nominal ?? 0)) : 0;

        $recentTransactions = (clone $transaksiTahunAjaran)
            ->leftJoin('kelas', 'kelas.id', '=', 'siswa.kelas_id')
            ->orderByDesc('transaksi_spp.tanggal_bayar')
            ->limit(5)
            ->get([
                'siswa.nama_lengkap',
                'kelas.nama_kelas',
                'transaksi_spp.tanggal_bayar',
                'transaksi_spp.nominal_bayar',
                'transaksi_spp.status',
                'transaksi_spp.nomor_kuitansi',
            ])
            ->map(fn ($transaksi) => [
                'nama' => $transaksi->nama_lengkap,
                'kelas' => $transaksi->nama_kelas ?? '—',
                'tanggal' => Carbon::parse($transaksi->tanggal_bayar)->format('d/m/Y'),
                'jumlah' => 'Rp '.number_format((float) $transaksi->nominal_bayar, 0, ',', '.'),
                'status' => ucfirst($transaksi->status ?? 'menunggu'),
                'kuitansi' => $transaksi->nomor_kuitansi ? 'Tersedia' : 'Belum tersedia',
            ]);

        $riwayatVerifikasi = DB::table('transaksi_spp')
            ->join('siswa', 'siswa.id', '=', 'transaksi_spp.siswa_id')
            ->leftJoin('kelas', 'kelas.id', '=', 'siswa.kelas_id')
            ->leftJoin('users as verifier', 'verifier.id', '=', 'transaksi_spp.verified_by')
            ->whereNotNull('transaksi_spp.verified_at')
            ->when(
                $user->tingkat_id,
                fn ($query) => $query->where('siswa.tingkat_id', $user->tingkat_id),
                fn ($query) => $query->whereRaw('1 = 0')
            )
            ->orderByDesc('transaksi_spp.verified_at')
            ->orderByDesc('transaksi_spp.id')
            ->paginate(10, [
                'transaksi_spp.id',
                'siswa.nama_lengkap',
                'siswa.NIS',
                'kelas.nama_kelas',
                'transaksi_spp.nominal_bayar',
                'transaksi_spp.status',
                'transaksi_spp.verified_at',
                'transaksi_spp.verified_by',
                'transaksi_spp.catatan_verifikasi',
                'transaksi_spp.bukti_bayar',
                'verifier.name as nama_verifikator',
            ], 'riwayat_verifikasi_page');

        $tingkat = collect();
        if ($user->tingkat_id) {
            $namaTingkat = DB::table('tingkat_kelas')->where('id', $user->tingkat_id)->value('nama_tingkat');
            $tingkat->push([
                'nama' => $namaTingkat ?? 'Tingkat ditugaskan',
                'siswa' => $jumlahSiswa,
                'lunas' => $totalLunas,
                'tunggakan' => $jumlahBelumLunas,
                'pemasukan' => 'Rp '.number_format((float) $totalPemasukan, 0, ',', '.'),
            ]);
        }

        $pemasukanPerBulan = (clone $transaksiLunas)
            ->whereYear('transaksi_spp.tanggal_bayar', now()->year)
            ->get(['transaksi_spp.tanggal_bayar', 'transaksi_spp.nominal_bayar'])
            ->groupBy(fn ($transaksi) => Carbon::parse($transaksi->tanggal_bayar)->month)
            ->map(fn ($transaksiBulan) => $transaksiBulan->sum('nominal_bayar'));

        $grafikPemasukan = collect(range(1, 12))->map(fn ($bulan) => [
            'label' => Carbon::createFromDate(now()->year, $bulan, 1)->locale('id')->translatedFormat('M'),
            'nilai' => (float) ($pemasukanPerBulan[$bulan] ?? 0),
        ]);
        $maksimumGrafik = max(1, (float) $grafikPemasukan->max('nilai'));
        $grafikPoints = $grafikPemasukan->values()->map(fn ($bulan, $index) => [
            'x' => 28 + ($index * 84),
            'y' => round(250 - (($bulan['nilai'] / $maksimumGrafik) * 205), 2),
            'label' => $bulan['label'],
            'nilai' => $bulan['nilai'],
        ]);
        $grafikPath = $grafikPoints->map(fn ($point, $index) => ($index === 0 ? 'M' : 'L').$point['x'].','.$point['y'])->implode(' ');
        $grafikAreaPath = $grafikPath.' L 952,270 L 28,270 Z';
        $pemasukanTahunIni = $grafikPemasukan->sum('nilai');
        $pemasukanBulanBerjalan = (float) ($pemasukanPerBulan[now()->month] ?? 0);
        $pemasukanBulanSebelumnya = (float) ($pemasukanPerBulan[now()->subMonth()->month] ?? 0);
        $trenBulanan = $pemasukanBulanSebelumnya > 0
            ? (($pemasukanBulanBerjalan - $pemasukanBulanSebelumnya) / $pemasukanBulanSebelumnya) * 100
            : ($pemasukanBulanBerjalan > 0 ? 100 : 0);

        $transaksi = $recentTransactions;
        $tunggakan = $siswaBelumLunas->take(5)->map(fn ($siswa) => [
            'nama' => $siswa->nama_lengkap,
            'kelas' => $siswa->nama_kelas ?? '—',
            'bulan' => $tahunAjaran->tahun ?? 'Tahun ajaran aktif belum ditetapkan',
            'jumlah' => 'Rp '.number_format((float) ($siswa->nominal ?? 0), 0, ',', '.'),
        ]);

        $cards = [
            ['judul' => 'Pemasukan SPP Hari Ini', 'nilai' => 'Rp '.number_format((float) $pemasukanHariIni, 0, ',', '.'), 'keterangan' => 'Pembayaran lunas hari ini', 'ikon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'warna' => 'green'],
            ['judul' => 'Pemasukan Bulan Ini', 'nilai' => 'Rp '.number_format((float) $pemasukanBulanIni, 0, ',', '.'), 'keterangan' => 'Pembayaran lunas bulan ini', 'ikon' => 'M8 7V3m8 4V3M4 11h16 M5 5h14v16H5z', 'warna' => 'blue'],
            ['judul' => 'Total Transaksi', 'nilai' => number_format($transaksiBulanIni, 0, ',', '.'), 'keterangan' => 'Transaksi SPP bulan ini', 'ikon' => 'M3 5h18v14H3z M3 10h18 M7 15h4 M16 14l2 2 3-4', 'warna' => 'purple'],
            ['judul' => 'Siswa Sudah Membayar', 'nilai' => number_format($siswaLunasIds->count(), 0, ',', '.'), 'keterangan' => 'Siswa lunas pada tahun ajaran aktif', 'ikon' => 'M9 12l2 2 4-4 M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'warna' => 'green'],
            ['judul' => 'Siswa Belum Membayar', 'nilai' => number_format($jumlahBelumLunas, 0, ',', '.'), 'keterangan' => 'Siswa belum melunasi SPP tahunan', 'ikon' => 'M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm9-5v4m0 3h.01', 'warna' => 'red'],
            ['judul' => 'Total Tunggakan', 'nilai' => 'Rp '.number_format((float) $totalTunggakan, 0, ',', '.'), 'keterangan' => 'Estimasi berdasarkan nominal kelas', 'ikon' => 'M12 8v4m0 4h.01 M10 3h4l8 15H2z', 'warna' => 'yellow'],
        ];

        return view('pages.petugas-keuangan.dashboard', [
            'cards' => $cards,
            'tahunAjaranLabel' => $tahunAjaran->tahun ?? 'Belum ditetapkan',
            'tingkat' => $tingkat,
            'transaksi' => $transaksi,
            'riwayatVerifikasi' => $riwayatVerifikasi,
            'tunggakan' => $tunggakan,
            'grafikPemasukan' => $grafikPemasukan,
            'maksimumGrafik' => $maksimumGrafik,
            'grafikPoints' => $grafikPoints,
            'grafikPath' => $grafikPath,
            'grafikAreaPath' => $grafikAreaPath,
            'pemasukanTahunIni' => $pemasukanTahunIni,
            'pemasukanBulanBerjalan' => $pemasukanBulanBerjalan,
            'trenBulanan' => $trenBulanan,
        ]);
    }
}
