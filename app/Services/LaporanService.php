<?php

namespace App\Services;

use App\Models\Siswa;
use App\Models\TransaksiSpp;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class LaporanService
{
    public function keuanganFilters(array $filters): array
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

        $activeTa = \App\Models\TahunAjaran::activeId() ?? '';
        $tahunAjaranId = $filters['tahun_ajaran_id'] ?? $activeTa;
        if (is_string($tahunAjaranId) && trim($tahunAjaranId) === '') {
            $tahunAjaranId = $activeTa;
        }

        return [
            'periode' => $periode,
            'start' => $start,
            'end' => $end,
            'status' => '',
            'metode_pembayaran' => trim((string) ($filters['metode_pembayaran'] ?? '')),
            'tahun_ajaran_id' => $tahunAjaranId,
            'q' => trim((string) ($filters['q'] ?? '')),
            'sort' => 'terbaru',
        ];
    }

    public function keuanganQuery(array $filters): Builder
    {
        $f = $this->keuanganFilters($filters);
        $q = TransaksiSpp::query()->with(['siswa.kelas', 'petugas', 'tahunAjaran']);
        if (! empty($f['start']) && ! empty($f['end'])) {
            $q->whereBetween('tanggal_bayar', [$f['start'], $f['end']]);
        }
        if (! empty($f['tahun_ajaran_id'])) {
            $q->where('tahun_ajaran_id', $f['tahun_ajaran_id']);
        }
        if (! empty($f['metode_pembayaran'])) {
            $q->where('metode_pembayaran', $f['metode_pembayaran']);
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

    public function keuanganSummary(array $filters): array
    {
        $f = $this->keuanganFilters($filters);
        $base = TransaksiSpp::query();
        if (! empty($f['start']) && ! empty($f['end'])) {
            $base->whereBetween('tanggal_bayar', [$f['start'], $f['end']]);
        }
        if (! empty($f['tahun_ajaran_id'])) {
            $base->where('tahun_ajaran_id', $f['tahun_ajaran_id']);
        }
        if (! empty($f['metode_pembayaran'])) {
            $base->where('metode_pembayaran', $f['metode_pembayaran']);
        }
        if ($f['q'] !== '') {
            $term = $f['q'];
            $base->where(function ($sub) use ($term) {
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

        $total = (clone $base)->sum('nominal_bayar');
        $lunas = (clone $base)->where('status', 'lunas')->sum('nominal_bayar');
        $menunggu = (clone $base)->where('status', 'menunggu_verifikasi')->sum('nominal_bayar');
        $count = (clone $base)->count();
        $siswaCount = (clone $base)->distinct('siswa_id')->count('siswa_id');

        $byMethod = (clone $base)->selectRaw("COALESCE(metode_pembayaran,'-') as metode, COUNT(*) as jumlah, SUM(nominal_bayar) as total")
            ->groupBy('metode')->orderByDesc('total')->get();

        return [
            'total' => (float)$total,
            'lunas' => (float)$lunas,
            'menunggu' => (float)$menunggu,
            'count' => (int)$count,
            'siswa_count' => (int)$siswaCount,
            'by_method' => $byMethod,
            'start' => $f['start'],
            'end' => $f['end'],
            'periode' => $f['periode'],
        ];
    }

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
            $nominalSpp = (float) ((\Illuminate\Support\Facades\Schema::hasTable('tarif_spp') ? \App\Models\TarifSpp::query()
                ->where('tahun_ajaran_id', $siswa->tahun_ajaran_id ?? $siswa->kelas?->tahun_ajaran_id)
                ->where('tingkat_kelas', $siswa->kelas?->tingkat_kelas)
                ->where('jurusan_id', $siswa->kelas?->jurusan_id)
                ->value('nominal') : null) ?? $siswa->kelas?->nominal ?? 0);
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
                'siswa_id' => $siswa->id,
                'nama' => $siswa->nama_lengkap ?? '-',
                'nis' => $siswa->NIS ?? '-',
                'kelas' => $siswa->kelas?->nama_kelas ?? '-',
                'tingkat' => $siswa->tingkat?->nama_tingkat ?? ($siswa->kelas?->tingkat_kelas ?? '-'),
                'tahun_ajaran' => $siswa->tahunAjaran?->tahun ?? '-',
                'periode' => 'Tahunan',
                'nominal' => $isLunas ? 0 : $nominalSpp,
                'status' => $isLunas ? 'Lunas' : 'Belum lunas',
            ];
        }

        $totalNominal = array_sum(array_map(fn ($r) => ($r['status'] ?? '') === 'Belum lunas' ? (float) $r['nominal'] : 0, $rows));
        $jumlahSiswaMenunggak = count(array_filter($rows, fn ($r) => ($r['status'] ?? '') === 'Belum lunas'));

        $perKelas = [];
        foreach ($rows as $r) {
            if (($r['status'] ?? '') !== 'Belum lunas') continue;
            $k = $r['kelas'];
            if (!isset($perKelas[$k])) $perKelas[$k] = ['kelas' => $k, 'jumlah' => 0, 'total' => 0];
            $perKelas[$k]['jumlah'] += 1;
            $perKelas[$k]['total'] += (float) $r['nominal'];
        }
        usort($perKelas, fn($a,$b) => $b['total'] <=> $a['total']);

        return [
            'rows' => $rows,
            'total_nominal' => $totalNominal,
            'jumlah_tunggakan' => $jumlahSiswaMenunggak,
            'jumlah_siswa_menunggak' => $jumlahSiswaMenunggak,
            'per_kelas' => $perKelas,
            'filters' => [
                'q' => $q,
                'tahun_ajaran_id' => $tahunAjaranId,
                'kelas_id' => $kelasId,
                'status' => $statusFilter,
            ],
        ];
    }

}


