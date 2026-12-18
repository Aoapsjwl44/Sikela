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
        $start = $now->copy()->startOfMonth();
        $end = $now->copy()->endOfMonth();

        return [
            'periode' => 'bulan_ini',
            'start' => $start,
            'end' => $end,
            'status' => '',
            'metode' => '',
            'q' => trim((string) ($filters['q'] ?? '')),
            'tahun_ajaran_id' => '',
            'bulan' => '',
            'sort' => 'terbaru',
            'kelas_id' => '',
        ];
    }

    public function transaksiQuery(array $filters): Builder
    {
        $f = $this->normalizeFilters($filters);
        $q = TransaksiSpp::query()->with(['siswa.kelas', 'petugas', 'tahunAjaran']);

        $q->whereBetween('tanggal_bayar', [$f['start'], $f['end']]);

        if ($f['q'] !== '') {
            $term = $f['q'];
            $q->where(function ($sub) use ($term) {
                $sub->where('kode_transaksi', 'like', "%{$term}%")
                    ->orWhere('bulan_saat_bayar', 'like', "%{$term}%")
                    ->orWhere('catatan', 'like', "%{$term}%")
                    ->orWhereHas('siswa', function ($s) use ($term) {
                        $s->where('nama_lengkap', 'like', "%{$term}%")
                            ->orWhere('NIS', 'like', "%{$term}%")
                            ->orWhere('NISN', 'like', "%{$term}%");
                    });
            });
        }

        return $q->orderByDesc('tanggal_bayar')->orderByDesc('id');
    }

    public function summary(array $filters): array
    {
        $f = $this->normalizeFilters($filters);
        $base = TransaksiSpp::query()->whereBetween('tanggal_bayar', [$f['start'], $f['end']]);

        $totalMasuk = (clone $base)->where('status', 'lunas')->sum('nominal_bayar');
        $totalMenunggu = (clone $base)->where('status', 'menunggu_verifikasi')->sum('nominal_bayar');
        $totalDitolak = (clone $base)->where('status', 'ditolak')->sum('nominal_bayar');
        $jumlahTransaksi = (clone $base)->count();
        $jumlahLunas = (clone $base)->where('status', 'lunas')->count();

        $days = max(1, $f['start']->diffInDays($f['end']) + 1);
        $prevEnd = $f['start']->copy()->subDay()->endOfDay();
        $prevStart = $prevEnd->copy()->subDays($days - 1)->startOfDay();
        $prevMasuk = TransaksiSpp::whereBetween('tanggal_bayar', [$prevStart, $prevEnd])->where('status', 'lunas')->sum('nominal_bayar');

        $delta = (float) $totalMasuk - (float) $prevMasuk;
        $deltaPct = ((float) $prevMasuk) > 0 ? round(($delta / ((float) $prevMasuk)) * 100, 1) : null;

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
        ];
    }

    public function trend(array $filters): array
    {
        $f = $this->normalizeFilters($filters);
        $start = $f['start']->copy();
        $end = $f['end']->copy();
        $diffDays = $start->diffInDays($end);

        $labels = [];
        $masuk = [];
        $menunggu = [];

        if ($diffDays <= 31) {
            $cursor = $start->copy()->startOfDay();
            while ($cursor <= $end) {
                $labels[] = $cursor->format('d M');
                $dayStart = $cursor->copy()->startOfDay();
                $dayEnd = $cursor->copy()->endOfDay();
                $masuk[] = (float) TransaksiSpp::whereBetween('tanggal_bayar', [$dayStart, $dayEnd])->where('status', 'lunas')->sum('nominal_bayar');
                $menunggu[] = (float) TransaksiSpp::whereBetween('tanggal_bayar', [$dayStart, $dayEnd])->where('status', 'menunggu_verifikasi')->sum('nominal_bayar');
                $cursor->addDay();
            }
        } else {
            $cursor = $start->copy()->startOfMonth();
            $last = $end->copy()->startOfMonth();
            while ($cursor <= $last) {
                $labels[] = $cursor->format('M Y');
                $mStart = $cursor->copy()->startOfMonth();
                $mEnd = $cursor->copy()->endOfMonth();
                $masuk[] = (float) TransaksiSpp::whereBetween('tanggal_bayar', [$mStart, $mEnd])->where('status', 'lunas')->sum('nominal_bayar');
                $menunggu[] = (float) TransaksiSpp::whereBetween('tanggal_bayar', [$mStart, $mEnd])->where('status', 'menunggu_verifikasi')->sum('nominal_bayar');
                $cursor->addMonth();
            }
        }

        return compact('labels', 'masuk', 'menunggu');
    }

    public function statusBreakdown(array $filters): array
    {
        $f = $this->normalizeFilters($filters);
        $base = TransaksiSpp::query()->whereBetween('tanggal_bayar', [$f['start'], $f['end']]);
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

    public function tunggakanData(array $filters): array
    {
        $q = trim((string) ($filters['q'] ?? ''));

        $bulanList = ['januari','februari','maret','april','mei','juni','juli','agustus','september','oktober','november','desember'];
        $targetBulans = $bulanList;

        $siswaQuery = Siswa::query()->with(['kelas', 'tingkat', 'tahunAjaran'])->where('status', 'Aktif');
        if ($q !== '') {
            $siswaQuery->where(function ($sub) use ($q) {
                $sub->where('nama_lengkap', 'like', "%{$q}%")
                    ->orWhere('NIS', 'like', "%{$q}%")
                    ->orWhere('NISN', 'like', "%{$q}%");
            });
        }
        $siswas = $siswaQuery->orderBy('nama_lengkap')->get();

        $rows = [];
        foreach ($siswas as $siswa) {
            $nominalSpp = (float) ($siswa->tingkat->nominal_spp ?? 0);
            foreach ($targetBulans as $b) {
                $paid = TransaksiSpp::where('siswa_id', $siswa->id)
                    ->where('bulan_saat_bayar', $b)
                    ->whereIn('status', ['lunas', 'menunggu_verifikasi'])
                    ->exists();
                if (!$paid) {
                    $rows[] = [
                        'siswa' => $siswa,
                        'bulan' => $b,
                        'tahun_ajaran_id' => '',
                        'nominal' => $nominalSpp,
                        'kelas' => $siswa->kelas->nama_kelas ?? '-',
                        'tingkat' => $siswa->tingkat->nama_tingkat ?? '-',
                    ];
                }
            }
        }

        $totalNominal = array_sum(array_column($rows, 'nominal'));
        $jumlahSiswaMenunggak = count(array_unique(array_map(fn ($r) => $r['siswa']->id, $rows)));

        return [
            'rows' => $rows,
            'total_nominal' => $totalNominal,
            'jumlah_tunggakan' => count($rows),
            'jumlah_siswa_menunggak' => $jumlahSiswaMenunggak,
        ];
    }
}
