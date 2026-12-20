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
        $tahunAjaranAktif = DB::table('tahun_ajaran')->where('is_active', true)->orderByDesc('id')->first();
        $tahunAjaranSemua = DB::table('tahun_ajaran')->get(['id', 'tahun']);
        $tahunAktifMulai = (int) substr((string) ($tahunAjaranAktif->tahun ?? ''), 0, 4);
        $tahunAjaranLalu = $tahunAjaranSemua
            ->filter(fn ($item) => (int) substr((string) $item->tahun, 0, 4) < $tahunAktifMulai)
            ->sortByDesc(fn ($item) => (int) substr((string) $item->tahun, 0, 4))
            ->values();
        $tahunAjaranDipilih = $request->filled('tahun_ajaran_id')
            ? $tahunAjaranLalu->firstWhere('id', (int) $request->input('tahun_ajaran_id'))
            : $tahunAjaranLalu->first();
        $tingkatPetugas = $user->tingkat_id
            ? DB::table('tingkat_kelas')->where('id', $user->tingkat_id)->value('nama_tingkat')
            : null;

        $statusBelumLunas = ['menunggu', 'menunggu_verifikasi', 'ditolak', 'gagal', 'belum', 'sebagian'];
        $jumlahTransaksiBelumLunas = 0;
        if ($tahunAjaranDipilih && $user->tingkat_id && $tingkatPetugas) {
            $jumlahTransaksiBelumLunas = DB::table('transaksi_spp')
                ->join('siswa', 'siswa.id', '=', 'transaksi_spp.siswa_id')
                ->where('transaksi_spp.tahun_ajaran_id', $tahunAjaranDipilih->id)
                ->whereIn('transaksi_spp.status', $statusBelumLunas)
                ->where(function ($query) use ($tingkatPetugas, $user) {
                    $query->where('transaksi_spp.tingkat_saat_bayar', $tingkatPetugas)
                        ->orWhere(function ($fallback) use ($user) {
                            $fallback->whereNull('transaksi_spp.tingkat_saat_bayar')
                                ->where('siswa.tingkat_id', $user->tingkat_id);
                        });
                })
                ->count();
        }

        $jumlahArsipBelumLunas = $tingkatPetugas
            ? DB::table('tunggakan_siswa')->where('tingkat', $tingkatPetugas)->where('status_lunas', 'Belum Lunas')->count()
            : 0;
        $gunakanArsip = $jumlahTransaksiBelumLunas === 0 && $jumlahArsipBelumLunas > 0;

        if ($gunakanArsip) {
            $baseQuery = DB::table('tunggakan_siswa')
                ->join('jenis_tagihan', 'jenis_tagihan.id', '=', 'tunggakan_siswa.jenis_tagihan_id')
                ->leftJoin('siswa', 'siswa.NISN', '=', 'tunggakan_siswa.nisn_siswa')
                ->leftJoin('kelas', 'kelas.id', '=', 'siswa.kelas_id')
                ->leftJoin('jurusans', 'jurusans.id', '=', 'kelas.jurusan_id')
                ->where('tunggakan_siswa.status_lunas', 'Belum Lunas');

            if ($tingkatPetugas) {
                $baseQuery->where('tunggakan_siswa.tingkat', $tingkatPetugas);
            } else {
                $baseQuery->whereRaw('1 = 0');
            }
        } else {
            $baseQuery = DB::table('transaksi_spp')
                ->join('siswa', 'siswa.id', '=', 'transaksi_spp.siswa_id')
                ->leftJoin('kelas', 'kelas.id', '=', 'siswa.kelas_id')
                ->leftJoin('jurusans', 'jurusans.id', '=', 'kelas.jurusan_id')
                ->join('tahun_ajaran', 'tahun_ajaran.id', '=', 'transaksi_spp.tahun_ajaran_id')
                ->whereIn('transaksi_spp.status', $statusBelumLunas);

            if ($user->tingkat_id && $tingkatPetugas) {
                $baseQuery->where(function ($query) use ($tingkatPetugas, $user) {
                    $query->where('transaksi_spp.tingkat_saat_bayar', $tingkatPetugas)
                        ->orWhere(function ($fallback) use ($user) {
                            $fallback->whereNull('transaksi_spp.tingkat_saat_bayar')
                                ->where('siswa.tingkat_id', $user->tingkat_id);
                        });
                });
            } else {
                $baseQuery->whereRaw('1 = 0');
            }

            if ($tahunAjaranDipilih) {
                $baseQuery->where('transaksi_spp.tahun_ajaran_id', $tahunAjaranDipilih->id);
            } else {
                $baseQuery->whereRaw('1 = 0');
            }
        }

        if ($request->filled('cari')) {
            $search = trim($request->string('cari')->toString());
            $baseQuery->where(function ($query) use ($search, $gunakanArsip) {
                if ($gunakanArsip) {
                    $query->where('tunggakan_siswa.nama_siswa', 'like', "%{$search}%")
                        ->orWhere('tunggakan_siswa.nisn_siswa', 'like', "%{$search}%")
                        ->orWhere('siswa.NIS', 'like', "%{$search}%");
                } else {
                    $query->where('siswa.nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('siswa.NIS', 'like', "%{$search}%")
                        ->orWhere('siswa.NISN', 'like', "%{$search}%");
                }
            });
        }

        if ($request->filled('jurusan')) {
            $baseQuery->where('jurusans.id', $request->input('jurusan'));
        }

        $jumlahSiswa = (clone $baseQuery)->count();
        $totalTunggakan = (clone $baseQuery)->sum($gunakanArsip
            ? 'tunggakan_siswa.sisa_tunggakan'
            : 'transaksi_spp.nominal_bayar');

        if ($gunakanArsip) {
            $tunggakan = $baseQuery
                ->select([
                    'tunggakan_siswa.id as transaksi_id',
                    'tunggakan_siswa.nisn_siswa as NISN',
                    'tunggakan_siswa.nama_siswa as nama_lengkap',
                    'tunggakan_siswa.total_tagihan',
                    'tunggakan_siswa.sudah_dibayar',
                    'tunggakan_siswa.sisa_tunggakan',
                    'tunggakan_siswa.status_lunas as status_pembayaran',
                    'jenis_tagihan.nama_tagihan',
                    'siswa.NIS',
                    'kelas.nama_kelas',
                    'jurusans.nama_jurusan',
                ])
                ->addSelect(DB::raw("'Arsip (tahun ajaran tidak tercatat)' as tahun_ajaran"))
                ->orderByDesc('tunggakan_siswa.sisa_tunggakan');
        } else {
            $tunggakan = $baseQuery
                ->select([
                    'transaksi_spp.id as transaksi_id',
                    'transaksi_spp.nominal_bayar as sisa_tunggakan',
                    'transaksi_spp.status as status_pembayaran',
                    'transaksi_spp.tanggal_bayar',
                    'siswa.id',
                    'siswa.NIS',
                    'siswa.NISN',
                    'siswa.nama_lengkap',
                    'siswa.tingkat_id',
                    'kelas.nama_kelas',
                    'jurusans.nama_jurusan',
                    'tahun_ajaran.tahun as tahun_ajaran',
                ])
                ->orderByDesc('tahun_ajaran.id');
        }

        $tunggakan = $tunggakan
            ->orderBy('siswa.nama_lengkap')
            ->paginate(15)
            ->withQueryString();

        $jurusanOptions = DB::table('siswa')
            ->join('kelas', 'kelas.id', '=', 'siswa.kelas_id')
            ->join('jurusans', 'jurusans.id', '=', 'kelas.jurusan_id')
            ->where('siswa.tingkat_id', $user->tingkat_id ?? 0)
            ->whereNull('siswa.deleted_at')
            ->select('jurusans.id', 'jurusans.nama_jurusan')
            ->distinct()
            ->orderBy('jurusans.nama_jurusan')
            ->get();

        return view('pages.petugas-keuangan.tunggakan', [
            'tingkatPetugas' => $tingkatPetugas ?? 'Belum ditentukan',
            'tahunAjaranAktif' => $tahunAjaranAktif,
            'tahunAjaranLalu' => $tahunAjaranLalu,
            'tahunAjaranDipilih' => $tahunAjaranDipilih,
            'gunakanArsip' => $gunakanArsip,
            'tunggakan' => $tunggakan,
            'jumlahSiswa' => $jumlahSiswa,
            'totalTunggakan' => (float) $totalTunggakan,
            'jurusanOptions' => $jurusanOptions,
            'cari' => $request->input('cari', ''),
            'jurusanDipilih' => $request->input('jurusan', ''),
        ]);
    }
}
