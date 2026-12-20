<?php

namespace App\Services;

use App\Models\Siswa;
use App\Models\TransaksiSpp;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class MonitoringKeuanganService
{
    public function normalizeFilters(array $filters): array
    {
        $now = Carbon::now();
        $periode = trim((string) ($filters['periode'] ?? 'bulan_ini'));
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
        $activeTahunAjaranId = \App\Models\TahunAjaran::activeId();
        $tahunAjaranId = $filters['tahun_ajaran_id'] ?? $activeTahunAjaranId;
        if (is_string($tahunAjaranId) && trim($tahunAjaranId) === '') {
            $tahunAjaranId = $activeTahunAjaranId;
        }

        return [
            'periode' => $periode,
            'start' => $start,
            'end' => $end,
            'status' => '',
            'metode' => '',
            'q' => trim((string) ($filters['q'] ?? '')),
            'tahun_ajaran_id' => $tahunAjaranId,
            'bulan' => '',
            'sort' => 'terbaru',
            'kelas_id' => '',
        ];
    }

    public function transaksiQuery(array $filters): Builder
    {
        $f = $this->normalizeFilters($filters);
        $q = TransaksiSpp::query()->with(['siswa.kelas', 'petugas', 'tahunAjaran']);

        if (! empty($f['start']) && ! empty($f['end'])) {
            $q->whereBetween('tanggal_bayar', [$f['start'], $f['end']]);
        }

        if (! empty($f['tahun_ajaran_id'])) {
            $q->where('tahun_ajaran_id', $f['tahun_ajaran_id']);
        }

        if ($f['q'] !== '') {
            $term = $f['q'];
            $q->where(function ($sub) use ($term) {
                $sub->where('kode_transaksi', 'like', "%{$term}%")
                    ->orWhere('catatan', 'like', "%{$term}%")
                    ->orWhere('tingkat_saat_bayar', 'like', "%{$term}%")
                    ->orWhereHas('siswa', function ($s) use ($term) {
                        $s->where('nama_lengkap', 'like', "%{$term}%")
                            ->orWhere('NIS', 'like', "%{$term}%")
                            ->orWhere('NISN', 'like', "%{$term}%");
                    })
                    ->orWhereHas('tahunAjaran', function ($t) use ($term) {
                        $t->where('tahun', 'like', "%{$term}%");
                    });
            });
        }

        return $q->orderByDesc('tanggal_bayar')->orderByDesc('id');
    }

    public function summary(array $filters): array
    {
        $f = $this->normalizeFilters($filters);
        $base = TransaksiSpp::query();
        if (! empty($f['start']) && ! empty($f['end'])) {
            $base->whereBetween('tanggal_bayar', [$f['start'], $f['end']]);
        }
        if (! empty($f['tahun_ajaran_id'])) {
            $base->where('tahun_ajaran_id', $f['tahun_ajaran_id']);
        }

        $totalMasuk = (clone $base)->where('status', 'lunas')->sum('nominal_bayar');
        $totalMenunggu = (clone $base)->where('status', 'menunggu_verifikasi')->sum('nominal_bayar');
        $totalDitolak = (clone $base)->where('status', 'ditolak')->sum('nominal_bayar');
        $jumlahTransaksi = (clone $base)->count();
        $jumlahLunas = (clone $base)->where('status', 'lunas')->count();

        $prevMasuk = 0.0;
        $delta = (float) $totalMasuk;
        $deltaPct = null;
        if (! empty($f['start']) && ! empty($f['end'])) {
            $days = max(1, $f['start']->diffInDays($f['end']) + 1);
            $prevEnd = $f['start']->copy()->subDay()->endOfDay();
            $prevStart = $prevEnd->copy()->subDays($days - 1)->startOfDay();
            $prevMasukQuery = TransaksiSpp::whereBetween('tanggal_bayar', [$prevStart, $prevEnd])->where('status', 'lunas');
            if (! empty($f['tahun_ajaran_id'])) {
                $prevMasukQuery->where('tahun_ajaran_id', $f['tahun_ajaran_id']);
            }
            $prevMasuk = (float) $prevMasukQuery->sum('nominal_bayar');
            $delta = (float) $totalMasuk - $prevMasuk;
            $deltaPct = $prevMasuk > 0 ? round(($delta / $prevMasuk) * 100, 1) : null;
        }

        return [
            'total_masuk' => (float) $totalMasuk,
            'total_menunggu' => (float) $totalMenunggu,
            'total_ditolak' => (float) $totalDitolak,
            'jumlah_transaksi' => (int) $jumlahTransaksi,
            'jumlah_lunas' => (int) $jumlahLunas,
            'prev_masuk' => (float) $prevMasuk,
            'delta' => $delta,
            'delta_pct' => $deltaPct,
            'start' => $f['start'],
            'end' => $f['end'],
            'periode' => $f['periode'],
            'tahun_ajaran_id' => $f['tahun_ajaran_id'],
        ];
    }

    public function trend(array $filters): array
    {
        $f = $this->normalizeFilters($filters);
        $labels = [];
        $masuk = [];
        $menunggu = [];

        if (empty($f['start']) || empty($f['end'])) {
            $baseTrend = TransaksiSpp::query();
            if (! empty($f['tahun_ajaran_id'])) {
                $baseTrend->where('tahun_ajaran_id', $f['tahun_ajaran_id']);
            }
            $minDate = (clone $baseTrend)->min('tanggal_bayar');
            $maxDate = (clone $baseTrend)->max('tanggal_bayar');
            if ($minDate && $maxDate) {
                $cursor = Carbon::parse($minDate)->startOfMonth();
                $last = Carbon::parse($maxDate)->startOfMonth();
                while ($cursor <= $last) {
                    $labels[] = $cursor->format('M Y');
                    $mStart = $cursor->copy()->startOfMonth();
                    $mEnd = $cursor->copy()->endOfMonth();
                    $masukQ = TransaksiSpp::whereBetween('tanggal_bayar', [$mStart, $mEnd])->where('status', 'lunas');
                    $menungguQ = TransaksiSpp::whereBetween('tanggal_bayar', [$mStart, $mEnd])->where('status', 'menunggu_verifikasi');
                    if (! empty($f['tahun_ajaran_id'])) { $masukQ->where('tahun_ajaran_id', $f['tahun_ajaran_id']); $menungguQ->where('tahun_ajaran_id', $f['tahun_ajaran_id']); }
                    $masuk[] = (float) $masukQ->sum('nominal_bayar');
                    $menunggu[] = (float) $menungguQ->sum('nominal_bayar');
                    $cursor->addMonth();
                }
            }
            return compact('labels', 'masuk', 'menunggu');
        }

        $start = $f['start']->copy();
        $end = $f['end']->copy();
        $diffDays = $start->diffInDays($end);

        if ($diffDays <= 31) {
            $cursor = $start->copy()->startOfDay();
            while ($cursor <= $end) {
                $labels[] = $cursor->format('d M');
                $dayStart = $cursor->copy()->startOfDay();
                $dayEnd = $cursor->copy()->endOfDay();
                $masukQ = TransaksiSpp::whereBetween('tanggal_bayar', [$dayStart, $dayEnd])->where('status', 'lunas');
                $menungguQ = TransaksiSpp::whereBetween('tanggal_bayar', [$dayStart, $dayEnd])->where('status', 'menunggu_verifikasi');
                if (! empty($f['tahun_ajaran_id'])) { $masukQ->where('tahun_ajaran_id', $f['tahun_ajaran_id']); $menungguQ->where('tahun_ajaran_id', $f['tahun_ajaran_id']); }
                $masuk[] = (float) $masukQ->sum('nominal_bayar');
                $menunggu[] = (float) $menungguQ->sum('nominal_bayar');
                $cursor->addDay();
            }
        } else {
            $cursor = $start->copy()->startOfMonth();
            $last = $end->copy()->startOfMonth();
            while ($cursor <= $last) {
                $labels[] = $cursor->format('M Y');
                $mStart = $cursor->copy()->startOfMonth();
                $mEnd = $cursor->copy()->endOfMonth();
                $masukQ = TransaksiSpp::whereBetween('tanggal_bayar', [$mStart, $mEnd])->where('status', 'lunas');
                $menungguQ = TransaksiSpp::whereBetween('tanggal_bayar', [$mStart, $mEnd])->where('status', 'menunggu_verifikasi');
                if (! empty($f['tahun_ajaran_id'])) { $masukQ->where('tahun_ajaran_id', $f['tahun_ajaran_id']); $menungguQ->where('tahun_ajaran_id', $f['tahun_ajaran_id']); }
                $masuk[] = (float) $masukQ->sum('nominal_bayar');
                $menunggu[] = (float) $menungguQ->sum('nominal_bayar');
                $cursor->addMonth();
            }
        }

        return compact('labels', 'masuk', 'menunggu');
    }

    public function statusBreakdown(array $filters): array
    {
        $f = $this->normalizeFilters($filters);
        $base = TransaksiSpp::query();
        if (! empty($f['start']) && ! empty($f['end'])) {
            $base->whereBetween('tanggal_bayar', [$f['start'], $f['end']]);
        }
        if (! empty($f['tahun_ajaran_id'])) {
            $base->where('tahun_ajaran_id', $f['tahun_ajaran_id']);
        }
        $rows = (clone $base)
            ->selectRaw("COALESCE(status,'lunas') as status, COUNT(*) as jumlah, SUM(nominal_bayar) as total")
            ->groupBy('status')
            ->orderByDesc('total')
            ->get();

        return $rows->map(fn ($r) => [
            'status' => $r->status ?: 'lunas',
            'jumlah' => (int) $r->jumlah,
            'total' => (float) $r->total,
        ])->all();
    }

    /**
     * Tunggakan SPP per tahun ajaran (bukan per bulan).
     */
    public function tunggakanData(array $filters): array
    {
        $q = trim((string) ($filters['q'] ?? ''));
        $tahunAjaranId = $filters['tahun_ajaran_id'] ?? (\App\Models\TahunAjaran::activeId() ?? '');
        $kelasId = $filters['kelas_id'] ?? '';
        $statusFilter = trim((string) ($filters['status'] ?? 'belum_lunas'));

        $siswaQuery = Siswa::query()->with(['kelas', 'tingkat', 'tahunAjaran'])->where('status', 'Aktif');

        if ($q !== '') {
            $siswaQuery->where(function ($sub) use ($q) {
                $sub->where('nama_lengkap', 'like', "%{$q}%")
                    ->orWhere('NIS', 'like', "%{$q}%")
                    ->orWhere('NISN', 'like', "%{$q}%");
            });
        }

        if (! empty($kelasId)) {
            $siswaQuery->where('kelas_id', $kelasId);
        }

        if (! empty($tahunAjaranId)) {
            $siswaQuery->where('tahun_ajaran_id', $tahunAjaranId);
        }

        $siswas = $siswaQuery->orderBy('nama_lengkap')->get();

        $rows = [];
        foreach ($siswas as $siswa) {
            $nominalSpp = (float) ($siswa->kelas?->nominal ?? 0);

            $paidQuery = TransaksiSpp::where('siswa_id', $siswa->id)
                ->whereIn('status', ['lunas', 'menunggu_verifikasi']);
            if (! empty($tahunAjaranId)) {
                $paidQuery->where('tahun_ajaran_id', $tahunAjaranId);
            }
            $isLunas = $paidQuery->exists();

            if ($statusFilter === 'belum_lunas' && $isLunas) {
                continue;
            }
            if ($statusFilter === 'lunas' && ! $isLunas) {
                continue;
            }

            $rows[] = [
                'siswa' => $siswa,
                'siswa_id' => $siswa->id,
                'nama' => $siswa->nama_lengkap ?? '-',
                'nis' => $siswa->NIS ?? '-',
                'nisn' => $siswa->NISN ?? '-',
                'periode' => 'Tahunan',
                'tahun_ajaran_id' => $tahunAjaranId,
                'tahun_ajaran' => $siswa->tahunAjaran?->tahun ?? ($siswa->kelas?->tahunAjaran?->tahun ?? '-'),
                'nominal' => $isLunas ? 0 : $nominalSpp,
                'nominal_per_tahun' => $nominalSpp,
                'kelas' => $siswa->kelas?->nama_kelas ?? '-',
                'tingkat' => $siswa->tingkat?->nama_tingkat ?? ($siswa->kelas?->tingkat_kelas ?? '-'),
                'status' => $isLunas ? 'Lunas' : 'Belum lunas',
            ];
        }

        $totalNominal = array_sum(array_map(fn ($r) => $r['status'] === 'Belum lunas' ? (float) $r['nominal'] : 0, $rows));
        $jumlahSiswaMenunggak = count(array_filter($rows, fn ($r) => $r['status'] === 'Belum lunas'));

        return [
            'rows' => $rows,
            'total_nominal' => $totalNominal,
            'jumlah_tunggakan' => $jumlahSiswaMenunggak,
            'jumlah_siswa_menunggak' => $jumlahSiswaMenunggak,
            'jumlah_siswa_lunas' => count(array_filter($rows, fn ($r) => $r['status'] === 'Lunas')),
            'filters' => [
                'q' => $q,
                'tahun_ajaran_id' => $tahunAjaranId,
                'kelas_id' => $kelasId,
                'status' => $statusFilter,
            ],
        ];
    }
}
