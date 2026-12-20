<?php

namespace App\Http\Controllers\PetugasKeuangan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TagihanSiswaController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $tingkat = $user->tingkat_id
            ? DB::table('tingkat_kelas')->where('id', $user->tingkat_id)->first()
            : null;

        $query = DB::table('tunggakan_siswa')
            ->join('jenis_tagihan', 'jenis_tagihan.id', '=', 'tunggakan_siswa.jenis_tagihan_id')
            ->leftJoin('siswa', 'siswa.NISN', '=', 'tunggakan_siswa.nisn_siswa')
            ->leftJoin('kelas', 'kelas.id', '=', 'siswa.kelas_id')
            ->leftJoin('jurusans', 'jurusans.id', '=', 'kelas.jurusan_id')
            ->whereNull('siswa.deleted_at')
            ->where('siswa.status', 'Aktif');

        if ($tingkat) {
            $query->where('siswa.tingkat_id', $tingkat->id);
        } else {
            $query->whereRaw('1 = 0');
        }

        if ($request->filled('cari')) {
            $search = trim($request->string('cari')->toString());
            $query->where(function ($builder) use ($search) {
                $builder->where('tunggakan_siswa.nama_siswa', 'like', "%{$search}%")
                    ->orWhere('tunggakan_siswa.nisn_siswa', 'like', "%{$search}%")
                    ->orWhere('siswa.NIS', 'like', "%{$search}%")
                    ->orWhere('jenis_tagihan.nama_tagihan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('tunggakan_siswa.status_lunas', $request->input('status'));
        }

        if ($request->filled('jenis')) {
            $query->where('jenis_tagihan.id', $request->integer('jenis'));
        }

        $jumlahTagihan = (clone $query)->count();
        $totalTagihan = (clone $query)->sum('tunggakan_siswa.total_tagihan');
        $totalBelumLunas = (clone $query)
            ->where('tunggakan_siswa.status_lunas', 'Belum Lunas')
            ->sum('tunggakan_siswa.sisa_tunggakan');

        $tagihan = $query
            ->select([
                'tunggakan_siswa.id',
                'tunggakan_siswa.nisn_siswa',
                'tunggakan_siswa.nama_siswa',
                'tunggakan_siswa.total_tagihan',
                'tunggakan_siswa.sudah_dibayar',
                'tunggakan_siswa.sisa_tunggakan',
                'tunggakan_siswa.status_lunas',
                'jenis_tagihan.nama_tagihan',
                'jenis_tagihan.periode',
                'jenis_tagihan.batas_waktu',
                'siswa.NIS',
                'kelas.nama_kelas',
                'jurusans.nama_jurusan',
            ])
            ->orderByRaw("CASE WHEN tunggakan_siswa.status_lunas = 'Belum Lunas' THEN 0 ELSE 1 END")
            ->orderBy('tunggakan_siswa.nama_siswa')
            ->paginate(15)
            ->withQueryString();

        $jenisOptions = DB::table('jenis_tagihan')
            ->where('is_aktif', true)
            ->orderBy('nama_tagihan')
            ->get(['id', 'nama_tagihan']);

        return view('pages.petugas-keuangan.tagihan-siswa.index', [
            'tingkatPetugas' => $tingkat->nama_tingkat ?? 'Belum ditentukan',
            'tagihan' => $tagihan,
            'jumlahTagihan' => $jumlahTagihan,
            'totalTagihan' => (float) $totalTagihan,
            'totalBelumLunas' => (float) $totalBelumLunas,
            'jenisOptions' => $jenisOptions,
            'cari' => $request->input('cari', ''),
            'statusDipilih' => $request->input('status', ''),
            'jenisDipilih' => $request->input('jenis', ''),
        ]);
    }
}
