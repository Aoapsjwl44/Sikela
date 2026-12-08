<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\User;
use App\Models\TransaksiSpp;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ringkasan Data Master dari Database
        $totalSiswa = Siswa::count();
        $totalGuru = Guru::count();
        $totalUser = User::count();

        // 2. Ringkasan Statistik Keuangan Utama
        $totalTagihanNominal = TransaksiSpp::sum('amount');
        $totalPembayaranNominal = TransaksiSpp::where('status', 'lunas')->sum('amount');
        $totalTunggakanNominal = TransaksiSpp::where('status', '!=', 'lunas')->sum('amount');
        
        $pembayaranHariIni = TransaksiSpp::whereDate('transaction_date', Carbon::today())->sum('amount');
        $transaksiHariIniCount = TransaksiSpp::whereDate('transaction_date', Carbon::today())->count();

        // 3. Status Tagihan untuk Doughnut Chart & Ringkasan
        $countLunas = TransaksiSpp::where('status', 'lunas')->count();
        $countSebagian = TransaksiSpp::where('status', 'sebagian')->count();
        $countBelum = TransaksiSpp::where('status', 'belum')->count();
        $totalTagihanCount = $countLunas + $countSebagian + $countBelum;

        // Hitung siswa unik yang memiliki tunggakan
        $siswaMenunggakCount = TransaksiSpp::where('status', '!=', 'lunas')->distinct('siswa_id')->count('siswa_id');

        // 4. Tabel Transaksi Terbaru (Maksimal 5 baris)
        $transaksiTerbaru = TransaksiSpp::with('siswa')
                                ->orderBy('created_at', 'desc')
                                ->limit(5)
                                ->get();

        return view('admin.dashboard', compact(
            'totalSiswa', 'totalGuru', 'totalUser',
            'totalTagihanNominal', 'totalPembayaranNominal', 'totalTunggakanNominal',
            'pembayaranHariIni', 'transaksiHariIniCount',
            'countLunas', 'countSebagian', 'countBelum', 'totalTagihanCount',
            'siswaMenunggakCount', 'transaksiTerbaru'
        ));
    }
}