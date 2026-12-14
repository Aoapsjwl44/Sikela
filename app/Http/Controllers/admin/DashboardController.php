<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\ChatbotLog;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\TransaksiSpp;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();
        $siswaAktif = Siswa::where('status', 'Aktif')->count();
        $totalGuru = Guru::count();
        $totalUser = User::count();

        $totalTagihanNominal = (float) TransaksiSpp::sum('nominal_bayar');
        $totalPembayaranNominal = (float) TransaksiSpp::where('status', 'lunas')->sum('nominal_bayar');
        $totalTunggakanNominal = (float) TransaksiSpp::whereIn('status', ['belum', 'menunggu_verifikasi', 'ditolak'])->sum('nominal_bayar');

        $pembayaranHariIni = (float) TransaksiSpp::whereDate('tanggal_bayar', Carbon::today())->sum('nominal_bayar');
        $transaksiHariIniCount = (int) TransaksiSpp::whereDate('tanggal_bayar', Carbon::today())->count();

        $countLunas = (int) TransaksiSpp::where('status', 'lunas')->count();
        $countSebagian = (int) TransaksiSpp::where('status', 'sebagian')->count();
        $countBelum = (int) TransaksiSpp::whereIn('status', ['belum', 'menunggu_verifikasi', 'ditolak'])->count();
        $totalTagihanCount = $countLunas + $countSebagian + $countBelum;

        $siswaMenunggakCount = (int) TransaksiSpp::whereIn('status', ['belum', 'menunggu_verifikasi', 'ditolak'])->distinct('siswa_id')->count('siswa_id');
        $menungguVerifikasiCount = (int) TransaksiSpp::where('status', 'menunggu_verifikasi')->count();

        $transaksiTerbaru = TransaksiSpp::with(['siswa'])
            ->orderByDesc('tanggal_bayar')
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        // Grafik 6 bulan terakhir (berdasarkan data aktual)
        $chartLabels = [];
        $chartPemasukan = [];
        $chartTagihan = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->startOfMonth()->subMonths($i);
            $chartLabels[] = $month->locale('id')->isoFormat('MMM Y');

            $chartPemasukan[] = (float) TransaksiSpp::where('status', 'lunas')
                ->whereYear('tanggal_bayar', $month->year)
                ->whereMonth('tanggal_bayar', $month->month)
                ->sum('nominal_bayar');

            $chartTagihan[] = (float) TransaksiSpp::whereYear('tanggal_bayar', $month->year)
                ->whereMonth('tanggal_bayar', $month->month)
                ->sum('nominal_bayar');
        }

        // Statistik chatbot (real, agregat)
        $chatbotStats = [
            'total' => 0,
            'terjawab' => 0,
            'tidak_terjawab' => 0,
        ];
        try {
            if (DB::getSchemaBuilder()->hasTable('chatbot_logs')) {
                $chatbotStats['total'] = (int) ChatbotLog::count();
                $chatbotStats['terjawab'] = (int) ChatbotLog::where('is_answered', true)->count();
                $chatbotStats['tidak_terjawab'] = (int) ChatbotLog::where('is_answered', false)->count();
            }
        } catch (\Throwable) {
            // Jangan gagalkan dashboard jika tabel chatbot belum siap.
        }

        $persenRealisasi = $totalTagihanNominal > 0
            ? round(($totalPembayaranNominal / $totalTagihanNominal) * 100, 1)
            : 0.0;

        return view('pages.admin.dashboard', compact(
            'totalSiswa',
            'siswaAktif',
            'totalGuru',
            'totalUser',
            'totalTagihanNominal',
            'totalPembayaranNominal',
            'totalTunggakanNominal',
            'pembayaranHariIni',
            'transaksiHariIniCount',
            'countLunas',
            'countSebagian',
            'countBelum',
            'totalTagihanCount',
            'siswaMenunggakCount',
            'menungguVerifikasiCount',
            'transaksiTerbaru',
            'chartLabels',
            'chartPemasukan',
            'chartTagihan',
            'chatbotStats',
            'persenRealisasi'
        ));
    }
}
