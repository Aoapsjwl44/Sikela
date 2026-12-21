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
        $q = TransaksiSpp::query()->with(['siswa.kelas.jurusan', 'petugas', 'tahunAjaran']);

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
     * Mendukung sisa pembayaran parsial dan sisa tunggakan carry-over dari tahun ajaran sebelumnya.
     */
    public function tunggakanData(array $filters): array
    {
        $q = trim((string) ($filters['q'] ?? ''));
        $tahunAjaranId = $filters['tahun_ajaran_id'] ?? (\App\Models\TahunAjaran::activeId() ?? '');
        $kelasId = $filters['kelas_id'] ?? '';
        $statusFilter = trim((string) ($filters['status'] ?? 'belum_lunas'));

        $selectedTahunAjaran = ! empty($tahunAjaranId)
            ? \App\Models\TahunAjaran::find($tahunAjaranId)
            : null;

        $previousTahunAjaran = null;
        if ($selectedTahunAjaran) {
            $previousTahunAjaran = \App\Models\TahunAjaran::query()
                ->when($selectedTahunAjaran->tanggal_mulai, fn ($q2) => $q2->whereDate('tanggal_mulai', '<', $selectedTahunAjaran->tanggal_mulai))
                ->when(! $selectedTahunAjaran->tanggal_mulai, fn ($q2) => $q2->where('id', '<', $selectedTahunAjaran->id))
                ->orderByDesc('tanggal_mulai')
                ->orderByDesc('id')
                ->first();
        }

        $siswaQuery = Siswa::query()->with(['kelas.tahunAjaran', 'tingkat', 'tahunAjaran'])->where('status', 'Aktif');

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
            $siswaQuery->where(function ($sq) use ($tahunAjaranId) {
                $sq->where('tahun_ajaran_id', $tahunAjaranId)
                    ->orWhereHas('riwayatKelas', fn ($r) => $r->where('tahun_ajaran_id', $tahunAjaranId));
            });
        }

        $siswas = $siswaQuery->orderBy('nama_lengkap')->get();
        $kelasBySiswaTa = collect();
        if (! empty($tahunAjaranId) && $siswas->isNotEmpty()) {
            $kelasBySiswaTa = \App\Models\RiwayatKelas::query()
                ->with(['kelasTujuan.tahunAjaran', 'kelasAsal.tahunAjaran'])
                ->whereIn('siswa_id', $siswas->pluck('id'))
                ->where('tahun_ajaran_id', $tahunAjaranId)
                ->orderByDesc('tanggal_proses')
                ->orderByDesc('id')
                ->get()
                ->keyBy('siswa_id');
        }

        $rows = [];
        foreach ($siswas as $siswa) {
            $riwayat = $kelasBySiswaTa->get($siswa->id);
            $kelasForYear = $riwayat?->kelasTujuan ?? $riwayat?->kelasAsal ?? $siswa->kelas;
            $nominalSpp = (float) ($kelasForYear?->nominal ?? $siswa->kelas?->nominal ?? 0);

            $paidQuery = TransaksiSpp::where('siswa_id', $siswa->id)
                ->whereIn('status', ['lunas', 'menunggu_verifikasi']);
            if (! empty($tahunAjaranId)) {
                $paidQuery->where('tahun_ajaran_id', $tahunAjaranId);
            }
            $totalDibayar = (float) $paidQuery->sum('nominal_bayar');
            $sisa = max(0, $nominalSpp - $totalDibayar);
            $isLunas = $nominalSpp > 0 ? $sisa <= 0 : $totalDibayar > 0;

            $status = $isLunas ? 'Lunas' : 'Belum lunas';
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
                'tahun_ajaran' => $selectedTahunAjaran?->tahun ?? ($siswa->tahunAjaran?->tahun ?? ($kelasForYear?->tahunAjaran?->tahun ?? '-')),
                'nominal' => $isLunas ? 0 : $sisa,
                'nominal_per_tahun' => $nominalSpp,
                'sudah_dibayar' => $totalDibayar,
                'sisa_tunggakan' => $sisa,
                'kelas' => $kelasForYear?->nama_kelas ?? ($siswa->kelas?->nama_kelas ?? '-'),
                'tingkat' => $siswa->tingkat?->nama_tingkat ?? ($kelasForYear?->tingkat_kelas ?? ($siswa->kelas?->tingkat_kelas ?? '-')),
                'status' => $status,
            ];
        }

        // Carry-over: sisa tunggakan tahun ajaran sebelumnya yang belum lunas, ditampilkan saat tahun ajaran berikutnya dipilih.
        if ($previousTahunAjaran && ! empty($tahunAjaranId)) {
            $carrySiswaQuery = Siswa::query()->with(['kelas.tahunAjaran', 'tingkat', 'tahunAjaran'])->where('status', 'Aktif');
            if ($q !== '') {
                $carrySiswaQuery->where(function ($sub) use ($q) {
                    $sub->where('nama_lengkap', 'like', "%{$q}%")
                        ->orWhere('NIS', 'like', "%{$q}%")
                        ->orWhere('NISN', 'like', "%{$q}%");
                });
            }
            // Carry-over tetap ditampilkan untuk siswa yang terkait dengan tahun sebelumnya,
            // namun bila filter kelas dipilih, batasi ke kelas tersebut.
            if (! empty($kelasId)) {
                $carrySiswaQuery->where('kelas_id', $kelasId);
            }
            $carrySiswaQuery->where(function ($sq) use ($previousTahunAjaran) {
                $sq->where('tahun_ajaran_id', $previousTahunAjaran->id)
                    ->orWhereHas('riwayatKelas', fn ($r) => $r->where('tahun_ajaran_id', $previousTahunAjaran->id));
            });
            $carrySiswas = $carrySiswaQuery->orderBy('nama_lengkap')->get();

            $prevKelasBySiswa = \App\Models\RiwayatKelas::query()
                ->with(['kelasTujuan.tahunAjaran', 'kelasAsal.tahunAjaran'])
                ->whereIn('siswa_id', $carrySiswas->pluck('id'))
                ->where('tahun_ajaran_id', $previousTahunAjaran->id)
                ->orderByDesc('tanggal_proses')
                ->orderByDesc('id')
                ->get()
                ->keyBy('siswa_id');

            foreach ($carrySiswas as $siswa) {
                $prevRiwayat = $prevKelasBySiswa->get($siswa->id);
                $prevKelas = $prevRiwayat?->kelasTujuan ?? $prevRiwayat?->kelasAsal ?? $siswa->kelas;
                $nominalPrev = (float) ($prevKelas?->nominal ?? 0);
                $dibayarPrev = (float) TransaksiSpp::where('siswa_id', $siswa->id)
                    ->where('tahun_ajaran_id', $previousTahunAjaran->id)
                    ->whereIn('status', ['lunas', 'menunggu_verifikasi'])
                    ->sum('nominal_bayar');
                $sisaPrev = max(0, $nominalPrev - $dibayarPrev);

                if ($nominalPrev <= 0 || $sisaPrev <= 0) {
                    continue;
                }

                $status = 'Belum lunas';
                if ($statusFilter === 'lunas') {
                    continue;
                }

                $rows[] = [
                    'siswa' => $siswa,
                    'siswa_id' => $siswa->id,
                    'nama' => $siswa->nama_lengkap ?? '-',
                    'nis' => $siswa->NIS ?? '-',
                    'nisn' => $siswa->NISN ?? '-',
                    'periode' => 'Sisa TA ' . ($previousTahunAjaran->tahun ?? '-'),
                    'tahun_ajaran_id' => $previousTahunAjaran->id,
                    'tahun_ajaran' => $previousTahunAjaran->tahun ?? '-',
                    'nominal' => $sisaPrev,
                    'nominal_per_tahun' => $nominalPrev,
                    'sudah_dibayar' => $dibayarPrev,
                    'sisa_tunggakan' => $sisaPrev,
                    'kelas' => $prevKelas?->nama_kelas ?? ($siswa->kelas?->nama_kelas ?? '-'),
                    'tingkat' => $siswa->tingkat?->nama_tingkat ?? ($prevKelas?->tingkat_kelas ?? ($siswa->kelas?->tingkat_kelas ?? '-')),
                    'status' => $status,
                    'is_carry_over' => true,
                ];
            }
        }

        $totalNominal = array_sum(array_map(fn ($r) => $r['status'] === 'Belum lunas' ? (float) $r['nominal'] : 0, $rows));
        $jumlahSiswaMenunggak = count(array_unique(array_map(fn ($r) => $r['siswa_id'], array_filter($rows, fn ($r) => $r['status'] === 'Belum lunas'))));
        $jumlahTunggakan = count(array_filter($rows, fn ($r) => $r['status'] === 'Belum lunas'));

        return [
            'rows' => $rows,
            'total_nominal' => $totalNominal,
            'jumlah_tunggakan' => $jumlahTunggakan,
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
