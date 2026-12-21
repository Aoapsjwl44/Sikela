<?php

namespace App\Http\Controllers\PetugasKeuangan;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use App\Models\TingkatKelas;
use App\Services\PetugasKeuangan\TagihanSppService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;

class TagihanController extends Controller
{
    public function index(Request $request, TagihanSppService $tagihanSppService)
    {
        $filters = $request->validate([
            'tahun_ajaran_id' => ['nullable', 'integer', Rule::exists('tahun_ajaran', 'id')],
            'cari' => ['nullable', 'string', 'max:100'],
            'kelas_id' => ['nullable', 'integer', Rule::exists('kelas', 'id')],
            'status' => ['nullable', Rule::in(['Belum Lunas', 'Sebagian', 'Lunas'])],
        ]);
        $tahunAjaranList = TahunAjaran::query()->get()
            ->sortByDesc(function (TahunAjaran $tahunAjaran) {
                preg_match('/\d{4}/', $tahunAjaran->tahun, $matches);

                return isset($matches[0]) ? (int) $matches[0] : 0;
            })
            ->values();
        $tahunAjaranAktif = $tahunAjaranList->firstWhere('is_active', true);
        $tahunAjaranDefault = $tahunAjaranAktif ?? $tahunAjaranList->first();
        $tahunAjaranId = $filters['tahun_ajaran_id'] ?? $tahunAjaranDefault?->id;
        $tahunAjaran = $tahunAjaranId
            ? $tahunAjaranList->firstWhere('id', (int) $tahunAjaranId)
            : null;
        $tingkat = $request->user()->tingkat_id
            ? TingkatKelas::find($request->user()->tingkat_id)
            : null;
        $tagihan = $tingkat && $tahunAjaran
            ? $tagihanSppService->untukTingkat($tingkat, $tahunAjaran)
            : collect();

        $kelasList = $tagihan
            ->filter(fn ($item) => $item['kelas_id'] !== null)
            ->map(fn ($item) => [
                'id' => $item['kelas_id'],
                'nama' => $item['kelas'],
            ])
            ->unique('id')
            ->sortBy('nama')
            ->values();

        $hasilTagihan = $tagihan;
        $cari = trim($filters['cari'] ?? '');
        if ($cari !== '') {
            $needle = mb_strtolower($cari);
            $hasilTagihan = $hasilTagihan->filter(fn ($item) => str_contains(
                mb_strtolower($item['nama'].' '.$item['nis'].' '.$item['kelas']),
                $needle
            ));
        }

        if (! empty($filters['kelas_id'])) {
            $hasilTagihan = $hasilTagihan->where('kelas_id', (int) $filters['kelas_id']);
        }

        if (! empty($filters['status'])) {
            $hasilTagihan = $hasilTagihan->where('status', $filters['status']);
        }

        $hasilTagihan = $hasilTagihan->values();
        $perPage = 20;
        $page = max(1, (int) $request->query('page', 1));
        $tagihanTerpaginasi = new LengthAwarePaginator(
            $hasilTagihan->forPage($page, $perPage)->values(),
            $hasilTagihan->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('pages.petugas-keuangan.tagihan', [
            'tingkatPetugas' => $tingkat?->nama_tingkat,
            'tingkatDitentukan' => (bool) $tingkat,
            'tahunAjaranList' => $tahunAjaranList,
            'tahunAjaranAktif' => $tahunAjaranAktif,
            'tahunAjaran' => $tahunAjaran,
            'kelasList' => $kelasList,
            'filters' => [
                'tahun_ajaran_id' => $tahunAjaran?->id,
                'cari' => $cari,
                'kelas_id' => $filters['kelas_id'] ?? '',
                'status' => $filters['status'] ?? '',
            ],
            'tagihanSiswa' => $tagihanTerpaginasi,
            'jumlahSiswa' => $hasilTagihan->count(),
            'totalTagihan' => $hasilTagihan->sum('tagihan'),
            'totalDibayar' => $hasilTagihan->sum('dibayar'),
            'totalTunggakan' => $hasilTagihan->sum('sisa'),
            'adaRiwayat' => $tagihan->isNotEmpty(),
        ]);
    }
}
