<?php

namespace App\Services;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\TingkatKelas;
use App\Models\TransaksiSpp;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class LaporanService
{
    public function keuanganFilters(array $filters): array
    {
        $periode = $filters['periode'] ?? 'bulan_ini';
        $now = Carbon::now();
        switch ($periode) {
            case 'hari_ini': $start = $now->copy()->startOfDay(); $end = $now->copy()->endOfDay(); break;
            case 'bulan_lalu': $start = $now->copy()->subMonthNoOverflow()->startOfMonth(); $end = $now->copy()->subMonthNoOverflow()->endOfMonth(); break;
            case 'tahun_ini': $start = $now->copy()->startOfYear(); $end = $now->copy()->endOfYear(); break;
            case 'custom':
                $start = !empty($filters['start_date']) ? Carbon::parse($filters['start_date'])->startOfDay() : $now->copy()->startOfMonth();
                $end = !empty($filters['end_date']) ? Carbon::parse($filters['end_date'])->endOfDay() : $now->copy()->endOfMonth();
                break;
            case 'bulan_ini':
            default:
                $periode = 'bulan_ini';
                $start = $now->copy()->startOfMonth(); $end = $now->copy()->endOfMonth(); break;
        }
        return [
            'periode' => $periode,
            'start' => $start,
            'end' => $end,
            'status' => $filters['status'] ?? '',
            'metode_pembayaran' => $filters['metode_pembayaran'] ?? '',
            'tahun_ajaran_id' => $filters['tahun_ajaran_id'] ?? '',
            'q' => trim((string)($filters['q'] ?? '')),
            'sort' => $filters['sort'] ?? 'terbaru',
        ];
    }

    public function keuanganQuery(array $filters): Builder
    {
        $f = $this->keuanganFilters($filters);
        $q = TransaksiSpp::query()->with(['siswa.kelas', 'petugas', 'tahunAjaran']);
        $q->whereBetween('tanggal_bayar', [$f['start'], $f['end']]);
        if ($f['status'] !== '') $q->where('status', $f['status']);
        if ($f['metode_pembayaran'] !== '') $q->where('metode_pembayaran', $f['metode_pembayaran']);
        if ($f['tahun_ajaran_id'] !== '') $q->where('tahun_ajaran_id', $f['tahun_ajaran_id']);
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
        match ($f['sort']) {
            'terlama' => $q->orderBy('tanggal_bayar')->orderBy('id'),
            'nominal_desc' => $q->orderByDesc('nominal_bayar'),
            'nominal_asc' => $q->orderBy('nominal_bayar'),
            default => $q->orderByDesc('tanggal_bayar')->orderByDesc('id'),
        };
        return $q;
    }

    public function keuanganSummary(array $filters): array
    {
        $f = $this->keuanganFilters($filters);
        $base = TransaksiSpp::query()->whereBetween('tanggal_bayar', [$f['start'], $f['end']]);
        if ($f['status'] !== '') $base->where('status', $f['status']);
        if ($f['metode_pembayaran'] !== '') $base->where('metode_pembayaran', $f['metode_pembayaran']);
        if ($f['tahun_ajaran_id'] !== '') $base->where('tahun_ajaran_id', $f['tahun_ajaran_id']);
        if ($f['q'] !== '') {
            $term = $f['q'];
            $base->where(function ($sub) use ($term) {
                $sub->where('kode_transaksi', 'like', "%{$term}%")
                    ->orWhere('bulan_saat_bayar', 'like', "%{$term}%")
                    ->orWhereHas('siswa', function ($s) use ($term) {
                        $s->where('nama_lengkap', 'like', "%{$term}%")->orWhere('NIS', 'like', "%{$term}%");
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
        $tahunAjaranId = $filters['tahun_ajaran_id'] ?? '';
        $kelasId = $filters['kelas_id'] ?? '';
        $q = trim((string)($filters['q'] ?? ''));
        $bulan = $filters['bulan_saat_bayar'] ?? '';
        $bulanList = ['januari','februari','maret','april','mei','juni','juli','agustus','september','oktober','november','desember'];
        $targetBulans = $bulan !== '' ? [$bulan] : $bulanList;

        $siswaQuery = Siswa::query()->with(['kelas', 'tingkat', 'tahunAjaran'])->where('status', 'Aktif');
        if ($kelasId !== '') $siswaQuery->where('kelas_id', $kelasId);
        if ($tahunAjaranId !== '') $siswaQuery->where('tahun_ajaran_id', $tahunAjaranId);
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
                    ->when($tahunAjaranId !== '', fn($qq) => $qq->where('tahun_ajaran_id', $tahunAjaranId))
                    ->whereIn('status', ['lunas', 'menunggu_verifikasi'])
                    ->exists();
                if (!$paid) {
                    $rows[] = [
                        'siswa_id' => $siswa->id,
                        'nama' => $siswa->nama_lengkap,
                        'nis' => $siswa->NIS,
                        'kelas' => $siswa->kelas->nama_kelas ?? '-',
                        'tingkat' => $siswa->tingkat->nama_tingkat ?? '-',
                        'tahun_ajaran' => $siswa->tahunAjaran->tahun ?? '-',
                        'bulan' => $b,
                        'nominal' => $nominalSpp,
                        'status' => 'Belum tercatat lunas',
                    ];
                }
            }
        }

        $totalNominal = array_sum(array_column($rows, 'nominal'));
        $jumlahSiswaMenunggak = count(array_unique(array_column($rows, 'siswa_id')));

        // rekap per kelas
        $perKelas = [];
        foreach ($rows as $r) {
            $k = $r['kelas'];
            if (!isset($perKelas[$k])) $perKelas[$k] = ['kelas' => $k, 'jumlah' => 0, 'total' => 0];
            $perKelas[$k]['jumlah']++;
            $perKelas[$k]['total'] += $r['nominal'];
        }
        usort($perKelas, fn($a,$b) => $b['total'] <=> $a['total']);

        return [
            'rows' => $rows,
            'total_nominal' => $totalNominal,
            'jumlah_tunggakan' => count($rows),
            'jumlah_siswa_menunggak' => $jumlahSiswaMenunggak,
            'per_kelas' => $perKelas,
        ];
    }

    public function siswaQuery(array $filters): Builder
    {
        $q = Siswa::query()->with(['kelas', 'tahunAjaran', 'tingkat', 'user']);
        if (!empty($filters['tahun_ajaran_id'])) $q->where('tahun_ajaran_id', $filters['tahun_ajaran_id']);
        if (!empty($filters['kelas_id'])) $q->where('kelas_id', $filters['kelas_id']);
        if (!empty($filters['status'])) $q->where('status', $filters['status']);
        $term = trim((string)($filters['q'] ?? ''));
        if ($term !== '') {
            $q->where(function ($sub) use ($term) {
                $sub->where('nama_lengkap', 'like', "%{$term}%")
                    ->orWhere('NIS', 'like', "%{$term}%")
                    ->orWhere('NISN', 'like', "%{$term}%")
                    ->orWhere('username', 'like', "%{$term}%")
                    ->orWhere('nama_wali', 'like', "%{$term}%");
            });
        }
        $sort = $filters['sort'] ?? 'nama_asc';
        match ($sort) {
            'nama_desc' => $q->orderByDesc('nama_lengkap'),
            'terbaru' => $q->orderByDesc('id'),
            'terlama' => $q->orderBy('id'),
            default => $q->orderBy('nama_lengkap'),
        };
        return $q;
    }

    public function siswaSummary(array $filters): array
    {
        $base = $this->siswaQuery($filters);
        $all = (clone $base)->get();
        $total = $all->count();
        $aktif = $all->where('status', 'Aktif')->count();
        $nonaktif = $all->where('status', 'Nonaktif')->count();
        $lulus = $all->where('status', 'Lulus')->count();
        $pindah = $all->where('status', 'Pindah')->count();
        $perKelas = $all->groupBy(fn($s) => $s->kelas->nama_kelas ?? '-')->map(fn($g, $k) => ['kelas'=>$k,'jumlah'=>$g->count()])->sortByDesc('jumlah')->values()->all();
        return compact('total','aktif','nonaktif','lulus','pindah','perKelas');
    }
}
