<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\ChatbotLog;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\TransaksiSpp;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun')->get();
        $selectedTahunAjaranId = $request->filled('tahun_ajaran_id')
            ? (int) $request->input('tahun_ajaran_id')
            : (TahunAjaran::activeId());
        $tahunAjaranAktif = $selectedTahunAjaranId ? $tahunAjarans->firstWhere('id', $selectedTahunAjaranId) : TahunAjaran::active();
        $tahunAjaranAktifId = $tahunAjaranAktif?->id;

        $siswaQuery = Siswa::query();
        if ($tahunAjaranAktifId) {
            $siswaQuery->where(function ($q) use ($tahunAjaranAktifId) {
                $q->where('tahun_ajaran_id', $tahunAjaranAktifId)
                    ->orWhereHas('riwayatKelas', fn ($r) => $r->where('tahun_ajaran_id', $tahunAjaranAktifId));
            });
        }

        $totalSiswa = (clone $siswaQuery)->count();
        $siswaAktif = (clone $siswaQuery)->where('status', 'Aktif')->count();
        $totalGuru = Guru::count();
        $totalUser = User::count();

        $transaksiBase = TransaksiSpp::query();
        if ($tahunAjaranAktifId) {
            $transaksiBase->where('tahun_ajaran_id', $tahunAjaranAktifId);
        }

        $totalTagihanNominal = (float) (clone $transaksiBase)->sum('nominal_bayar');
        $totalPembayaranNominal = (float) (clone $transaksiBase)->where('status', 'lunas')->sum('nominal_bayar');
        $totalTunggakanNominal = (float) (clone $transaksiBase)->whereIn('status', ['belum', 'menunggu_verifikasi', 'ditolak'])->sum('nominal_bayar');

        $pembayaranHariIni = (float) (clone $transaksiBase)->whereDate('tanggal_bayar', Carbon::today())->sum('nominal_bayar');
        $transaksiHariIniCount = (int) (clone $transaksiBase)->whereDate('tanggal_bayar', Carbon::today())->count();

        $countLunas = (int) (clone $transaksiBase)->where('status', 'lunas')->count();
        $countSebagian = (int) (clone $transaksiBase)->where('status', 'sebagian')->count();
        $countBelum = (int) (clone $transaksiBase)->whereIn('status', ['belum', 'menunggu_verifikasi', 'ditolak'])->count();
        $totalTagihanCount = $countLunas + $countSebagian + $countBelum;

        $siswaMenunggakCount = (int) (clone $transaksiBase)->whereIn('status', ['belum', 'menunggu_verifikasi', 'ditolak'])->distinct('siswa_id')->count('siswa_id');
        $menungguVerifikasiCount = (int) (clone $transaksiBase)->where('status', 'menunggu_verifikasi')->count();

        $transaksiTerbaru = (clone $transaksiBase)->with(['siswa', 'tahunAjaran'])
            ->orderByDesc('tanggal_bayar')
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        // Grafik 6 bulan terakhir (berdasarkan data aktual tahun ajaran aktif)
        $chartLabels = [];
        $chartPemasukan = [];
        $chartTagihan = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->startOfMonth()->subMonths($i);
            $chartLabels[] = $month->locale('id')->isoFormat('MMM Y');

            $pemasukanQuery = TransaksiSpp::where('status', 'lunas')
                ->whereYear('tanggal_bayar', $month->year)
                ->whereMonth('tanggal_bayar', $month->month);
            $tagihanQuery = TransaksiSpp::whereYear('tanggal_bayar', $month->year)
                ->whereMonth('tanggal_bayar', $month->month);
            if ($tahunAjaranAktifId) {
                $pemasukanQuery->where('tahun_ajaran_id', $tahunAjaranAktifId);
                $tagihanQuery->where('tahun_ajaran_id', $tahunAjaranAktifId);
            }

            $chartPemasukan[] = (float) $pemasukanQuery->sum('nominal_bayar');
            $chartTagihan[] = (float) $tagihanQuery->sum('nominal_bayar');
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
            'persenRealisasi',
            'tahunAjaranAktif',
            'tahunAjarans',
            'selectedTahunAjaranId'
        ));
    }
}
