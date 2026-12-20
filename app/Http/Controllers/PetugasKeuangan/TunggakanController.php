<?php

namespace App\Http\Controllers\PetugasKeuangan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TunggakanController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $tahunAjaran = DB::table('tahun_ajaran')->where('is_active', true)->first();
        $tingkatPetugas = $user->tingkat_id
            ? DB::table('tingkat_kelas')->where('id', $user->tingkat_id)->value('nama_tingkat')
            : null;

        $pembayaranLunas = DB::table('transaksi_spp')
            ->select('siswa_id')
            ->selectRaw('SUM(nominal_bayar) as total_dibayar')
            ->where('status', 'lunas')
            ->when($tahunAjaran, fn ($query) => $query->where('tahun_ajaran_id', $tahunAjaran->id))
            ->when(! $tahunAjaran, fn ($query) => $query->whereRaw('1 = 0'))
            ->groupBy('siswa_id');

        $baseQuery = DB::table('siswa')
            ->join('kelas', 'kelas.id', '=', 'siswa.kelas_id')
            ->leftJoin('jurusans', 'jurusans.id', '=', 'kelas.jurusan_id')
            ->leftJoinSub($pembayaranLunas, 'pembayaran_spp', function ($join) {
                $join->on('pembayaran_spp.siswa_id', '=', 'siswa.id');
            })
            ->where('siswa.status', 'Aktif')
            ->whereNull('siswa.deleted_at')
            ->whereRaw('COALESCE(kelas.nominal, 0) > COALESCE(pembayaran_spp.total_dibayar, 0)');

        if ($user->tingkat_id) {
            $baseQuery->where('siswa.tingkat_id', $user->tingkat_id);
        } else {
            $baseQuery->whereRaw('1 = 0');
        }

        if ($tahunAjaran) {
            $baseQuery->where(function ($query) use ($tahunAjaran) {
                $query->whereNull('siswa.tahun_ajaran_id')
                    ->orWhere('siswa.tahun_ajaran_id', $tahunAjaran->id);
            });
        } else {
            $baseQuery->whereRaw('1 = 0');
        }

        if ($request->filled('cari')) {
            $search = trim($request->string('cari')->toString());
            $baseQuery->where(function ($query) use ($search) {
                $query->where('siswa.nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('siswa.NIS', 'like', "%{$search}%")
                    ->orWhere('siswa.NISN', 'like', "%{$search}%");
            });
        }

        if ($request->filled('jurusan')) {
            $baseQuery->where('jurusans.id', $request->input('jurusan'));
        }

        $jumlahSiswa = (clone $baseQuery)->count('siswa.id');
        $totalTunggakan = (clone $baseQuery)
            ->selectRaw('SUM(COALESCE(kelas.nominal, 0) - COALESCE(pembayaran_spp.total_dibayar, 0)) as total_tunggakan')
            ->value('total_tunggakan') ?? 0;

        $tunggakan = $baseQuery
            ->select([
                'siswa.id',
                'siswa.NIS',
                'siswa.NISN',
                'siswa.nama_lengkap',
                'siswa.tingkat_id',
                'kelas.nama_kelas',
                'kelas.nominal as total_tagihan',
                'jurusans.nama_jurusan',
                'pembayaran_spp.total_dibayar',
            ])
            ->selectRaw('COALESCE(kelas.nominal, 0) - COALESCE(pembayaran_spp.total_dibayar, 0) as sisa_tunggakan')
            ->orderByDesc('sisa_tunggakan')
            ->orderBy('siswa.nama_lengkap')
            ->paginate(15)
            ->withQueryString();

        $jurusanOptions = DB::table('jurusans')
            ->join('kelas', 'kelas.jurusan_id', '=', 'jurusans.id')
            ->join('siswa', 'siswa.kelas_id', '=', 'kelas.id')
            ->where('siswa.status', 'Aktif')
            ->whereNull('siswa.deleted_at')
            ->when($user->tingkat_id, fn ($query) => $query->where('siswa.tingkat_id', $user->tingkat_id))
            ->select('jurusans.id', 'jurusans.nama_jurusan')
            ->distinct()
            ->orderBy('jurusans.nama_jurusan')
            ->get();

        return view('pages.petugas-keuangan.tunggakan', [
            'tingkatPetugas' => $tingkatPetugas ?? 'Belum ditentukan',
            'tahunAjaran' => $tahunAjaran,
            'tunggakan' => $tunggakan,
            'jumlahSiswa' => $jumlahSiswa,
            'totalTunggakan' => (float) $totalTunggakan,
            'jurusanOptions' => $jurusanOptions,
            'cari' => $request->input('cari', ''),
            'jurusanDipilih' => $request->input('jurusan', ''),
        ]);
    }
}
