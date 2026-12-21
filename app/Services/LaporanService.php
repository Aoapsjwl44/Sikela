<?php

namespace App\Services;

use App\Models\KasUmum;
use App\Models\TahunAjaran;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class LaporanService
{
    public function pemasukanFilters(array $filters): array
    {
        $now = Carbon::now();
        $periode = trim((string) ($filters['periode'] ?? 'semua'));
        $start = $now->copy()->startOfMonth();
        $end = $now->copy()->endOfMonth();

        if ($periode === 'semua') {
            $start = null;
            $end = null;
        } elseif ($periode === 'hari_ini') {
            $start = $now->copy()->startOfDay();
            $end = $now->copy()->endOfDay();
        } elseif ($periode === 'tahun_ini') {
            $start = $now->copy()->startOfYear();
            $end = $now->copy()->endOfYear();
        }

        $tahunAjaranId = trim((string) ($filters['tahun_ajaran_id'] ?? ''));

        return [
            'periode' => $periode,
            'start' => $start,
            'end' => $end,
            'tahun_ajaran_id' => $tahunAjaranId,
            'q' => trim((string) ($filters['q'] ?? '')),
            'sort' => 'terbaru',
        ];
    }

    private function applyKasFilters(Builder $q, array $f): Builder
    {
        if (! empty($f['start']) && ! empty($f['end'])) {
            $q->whereBetween('tanggal_transaksi', [$f['start']->toDateString(), $f['end']->toDateString()]);
        }

        if (! empty($f['tahun_ajaran_id'])) {
            $ta = TahunAjaran::find($f['tahun_ajaran_id']);
            if ($ta && $ta->tanggal_mulai && $ta->tanggal_selesai) {
                $q->whereBetween('tanggal_transaksi', [$ta->tanggal_mulai->toDateString(), $ta->tanggal_selesai->toDateString()]);
            }
        }

        if ($f['q'] !== '') {
            $term = $f['q'];
            $q->where(function ($sub) use ($term) {
                $sub->where('kode_transaksi', 'like', "%{$term}%")
                    ->orWhere('keterangan', 'like', "%{$term}%")
                    ->orWhere('nominal', 'like', "%{$term}%");
            });
        }

        return $q;
    }

    public function pemasukanQuery(array $filters): Builder
    {
        $f = $this->pemasukanFilters($filters);
        $q = KasUmum::query()->where('tipe_transaksi', 'pemasukan_non_spp');
        $this->applyKasFilters($q, $f);
        return $q->orderByDesc('tanggal_transaksi')->orderByDesc('id');
    }

    public function pemasukanSummary(array $filters): array
    {
        $f = $this->pemasukanFilters($filters);
        $base = KasUmum::query()->where('tipe_transaksi', 'pemasukan_non_spp');
        $this->applyKasFilters($base, $f);

        $total = (float) (clone $base)->sum('nominal');
        $count = (int) (clone $base)->count();
        $avg = $count > 0 ? $total / $count : 0;

        $latest = (clone $base)->max('tanggal_transaksi');

        return [
            'total' => $total,
            'count' => $count,
            'avg' => (float) $avg,
            'latest' => $latest,
            'start' => $f['start'],
            'end' => $f['end'],
            'periode' => $f['periode'],
        ];
    }

    public function pengeluaranFilters(array $filters): array
    {
        $now = Carbon::now();
        $periode = trim((string) ($filters['periode'] ?? 'semua'));
        $start = $now->copy()->startOfMonth();
        $end = $now->copy()->endOfMonth();

        if ($periode === 'semua') {
            $start = null;
            $end = null;
        } elseif ($periode === 'hari_ini') {
            $start = $now->copy()->startOfDay();
            $end = $now->copy()->endOfDay();
        } elseif ($periode === 'tahun_ini') {
            $start = $now->copy()->startOfYear();
            $end = $now->copy()->endOfYear();
        }

        $tahunAjaranId = trim((string) ($filters['tahun_ajaran_id'] ?? ''));

        return [
            'periode' => $periode,
            'start' => $start,
            'end' => $end,
            'tahun_ajaran_id' => $tahunAjaranId,
            'q' => trim((string) ($filters['q'] ?? '')),
            'sort' => 'terbaru',
        ];
    }

    public function pengeluaranQuery(array $filters): Builder
    {
        $f = $this->pengeluaranFilters($filters);
        $q = KasUmum::query()->where('tipe_transaksi', 'pengeluaran');
        $this->applyKasFilters($q, $f);
        return $q->orderByDesc('tanggal_transaksi')->orderByDesc('id');
    }

    public function pengeluaranSummary(array $filters): array
    {
        $f = $this->pengeluaranFilters($filters);
        $base = KasUmum::query()->where('tipe_transaksi', 'pengeluaran');
        $this->applyKasFilters($base, $f);

        $total = (float) (clone $base)->sum('nominal');
        $count = (int) (clone $base)->count();
        $avg = $count > 0 ? $total / $count : 0;
        $latest = (clone $base)->max('tanggal_transaksi');

        return [
            'total' => $total,
            'count' => $count,
            'avg' => (float) $avg,
            'latest' => $latest,
            'start' => $f['start'],
            'end' => $f['end'],
            'periode' => $f['periode'],
        ];
    }

    // ===== Backward-compatible wrappers (dipakai kode lama bila ada) =====
    public function keuanganFilters(array $filters): array { return $this->pemasukanFilters($filters); }
    public function keuanganQuery(array $filters): Builder { return $this->pemasukanQuery($filters); }
    public function keuanganSummary(array $filters): array
    {
        $s = $this->pemasukanSummary($filters);
        return [
            'total' => $s['total'],
            'lunas' => $s['total'],
            'menunggu' => 0,
            'count' => $s['count'],
            'siswa_count' => 0,
            'by_method' => collect(),
            'start' => $s['start'],
            'end' => $s['end'],
            'periode' => $s['periode'],
        ];
    }

    public function tunggakanData(array $filters): array
    {
        // Tetap sediakan bentuk data lama agar tidak merusak pemanggil lain yang tidak diubah.
        $rows = $this->pengeluaranQuery($filters)->get()->map(function ($k) {
            return [
                'nama' => $k->keterangan ?? '-',
                'nis' => $k->kode_transaksi ?? '-',
                'kelas' => '-',
                'tingkat' => '-',
                'tahun_ajaran' => '-',
                'periode' => $k->tanggal_transaksi ? Carbon::parse($k->tanggal_transaksi)->format('d M Y') : '-',
                'nominal' => (float) $k->nominal,
                'status' => 'Pengeluaran',
            ];
        })->all();

        $total = array_sum(array_map(fn($r) => (float) $r['nominal'], $rows));
        return [
            'rows' => $rows,
            'total_nominal' => $total,
            'jumlah_tunggakan' => count($rows),
            'jumlah_siswa_menunggak' => 0,
            'filters' => $this->pengeluaranFilters($filters),
        ];
    }
}