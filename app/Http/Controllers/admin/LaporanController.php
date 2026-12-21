<?php

namespace App\Http\Controllers\admin;

use App\Exports\LaporanKeuanganExport;
use App\Exports\TunggakanExport;
use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\KasUmum;
use App\Models\TahunAjaran;
use App\Services\LaporanService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function __construct(private LaporanService $service) {}

    public function keuangan(Request $request)
    {
        $filters = $request->only(['q', 'tahun_ajaran_id', 'metode_pembayaran', 'periode']);
        $isPrint = $request->boolean('print');

        // Normalisasi dipakai untuk menampilkan filter aktif di halaman laporan.
        $normalized = $this->service->keuanganFilters($filters);
        $summary = $this->service->keuanganSummary($filters);
        $perPageOptions = [10, 15, 20, 25];
        $perPage = (int) $request->query('per_page', 20);
        if (! in_array($perPage, $perPageOptions, true)) {
            $perPage = 20;
        }
        $rows = $this->service->keuanganQuery($filters)->paginate($perPage)->withQueryString();
        $allRows = $isPrint ? $this->service->keuanganQuery($filters)->get() : collect();
        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun')->get();
        $activeTahunAjaran = $tahunAjarans->firstWhere('is_active', true);
        $metodeOptions = \App\Models\TransaksiSpp::query()
            ->select('metode_pembayaran')
            ->whereNotNull('metode_pembayaran')
            ->where('metode_pembayaran', '<>', '')
            ->distinct()
            ->orderBy('metode_pembayaran')
            ->pluck('metode_pembayaran');

        $kasUmumQuery = KasUmum::query()->with('bendahara');
        if (! empty($normalized['start']) && ! empty($normalized['end'])) {
            $kasUmumQuery->whereBetween('tanggal_transaksi', [$normalized['start'], $normalized['end']]);
        }
        if (! empty($normalized['tahun_ajaran_id'])) {
            $selectedTahunAjaran = $tahunAjarans->firstWhere('id', (int) $normalized['tahun_ajaran_id']);
            if ($selectedTahunAjaran?->tanggal_mulai && $selectedTahunAjaran?->tanggal_selesai) {
                $kasUmumQuery->whereBetween('tanggal_transaksi', [
                    $selectedTahunAjaran->tanggal_mulai->toDateString(),
                    $selectedTahunAjaran->tanggal_selesai->toDateString(),
                ]);
            }
        }
        if ($normalized['q'] !== '') {
            $kodeColumn = Schema::hasColumn('kas_umum', 'kode_transaksi') ? 'kode_transaksi'
                : (Schema::hasColumn('kas_umum', 'kode_transaki') ? 'kode_transaki' : null);
            $kasUmumQuery->where(function ($query) use ($normalized, $kodeColumn) {
                $term = $normalized['q'];
                $query->where('keterangan', 'like', "%{$term}%");
                if ($kodeColumn) {
                    $query->orWhere($kodeColumn, 'like', "%{$term}%");
                }
            });
        }
        $kasUmumRows = $kasUmumQuery->orderByDesc('tanggal_transaksi')->orderByDesc('id')->get();
        $kasUmumSummary = [
            'pemasukan' => (float) $kasUmumRows->where('tipe_transaksi', 'pemasukan_non_spp')->sum('nominal'),
            'pengeluaran' => (float) $kasUmumRows->where('tipe_transaksi', 'pengeluaran')->sum('nominal'),
        ];

        $view = $isPrint
            ? 'pages.admin.laporan.keuangan.print'
            : 'pages.admin.laporan.keuangan.index';

        return view($view, compact(
            'rows', 'allRows', 'summary', 'normalized', 'tahunAjarans', 'activeTahunAjaran',
            'metodeOptions', 'perPage', 'perPageOptions', 'kasUmumRows', 'kasUmumSummary'
        ));
    }

    public function tunggakan(Request $request)
    {
        $filters = $request->only(['q', 'tahun_ajaran_id', 'kelas_id', 'status']);
        $data = $this->service->tunggakanData($filters);
        $filters = $data['filters'] ?? $filters;
        $isPrint = $request->boolean('print');

        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun')->get();
        $activeTahunAjaran = $tahunAjarans->firstWhere('is_active', true);
        $selectedTahunAjaranId = $filters['tahun_ajaran_id'] ?? $activeTahunAjaran?->id;
        $kelasList = Kelas::when($selectedTahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $selectedTahunAjaranId))
            ->orderBy('tingkat_kelas')->orderBy('nama_kelas')->get();

        $rows = collect($data['rows']);
        $summary = [
            'total_nominal' => $data['total_nominal'],
            'jumlah_tunggakan' => $data['jumlah_tunggakan'],
            'jumlah_siswa_menunggak' => $data['jumlah_siswa_menunggak'],
        ];

        if ($isPrint) {
            return view(
                'pages.admin.laporan.tunggakan.print',
                compact('rows', 'summary', 'tahunAjarans', 'kelasList', 'filters', 'activeTahunAjaran')
            );
        }

        // Data tunggakan berupa array hasil komputasi, sehingga pagination dibuat manual.
        $perPageOptions = [10, 15, 25];
        $perPage = (int) $request->query('per_page', 25);
        if (! in_array($perPage, $perPageOptions, true)) {
            $perPage = 25;
        }
        $total = $rows->count();
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, (int) $request->query('page', 1)), $lastPage);
        $items = $rows->slice(($page - 1) * $perPage, $perPage)->values();
        $pagination = new LengthAwarePaginator($items, $total, $perPage, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);

        return view(
            'pages.admin.laporan.tunggakan.index',
            compact(
                'items',
                'summary',
                'tahunAjarans',
                'kelasList',
                'filters',
                'page',
                'lastPage',
                'total',
                'perPage',
                'perPageOptions',
                'pagination',
                'activeTahunAjaran'
            )
        );
    }

    public function exportKeuanganExcel(Request $request)
    {
        $filters = $request->only(['q', 'tahun_ajaran_id', 'metode_pembayaran', 'periode']);
        $filename = 'laporan-keuangan-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(new LaporanKeuanganExport($this->service->keuanganQuery($filters)), $filename);
    }

    public function exportKeuanganPdf(Request $request)
    {
        $filters = $request->only(['q', 'tahun_ajaran_id', 'metode_pembayaran', 'periode']);
        $normalized = $this->service->keuanganFilters($filters);
        $summary = $this->service->keuanganSummary($filters);
        $rows = $this->service->keuanganQuery($filters)->get();

        $pdf = Pdf::loadView('pages.admin.laporan.keuangan.export-pdf', [
            'rows' => $rows,
            'summary' => $summary,
            'normalized' => $normalized,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-keuangan-' . now()->format('Ymd-His') . '.pdf');
    }

    public function exportTunggakanExcel(Request $request)
    {
        $data = $this->service->tunggakanData($request->only(['q', 'tahun_ajaran_id', 'kelas_id', 'status']));

        return Excel::download(new TunggakanExport(collect($data['rows'])), 'laporan-tunggakan-' . now()->format('Ymd-His') . '.xlsx');
    }

    public function exportTunggakanPdf(Request $request)
    {
        $filters = $request->only(['q', 'tahun_ajaran_id', 'kelas_id', 'status']);
        $data = $this->service->tunggakanData($filters);
        $filters = $data['filters'] ?? $filters;

        $pdf = Pdf::loadView('pages.admin.laporan.tunggakan.export-pdf', [
            'rows' => $data['rows'],
            'summary' => [
                'total_nominal' => $data['total_nominal'],
                'jumlah_tunggakan' => $data['jumlah_tunggakan'],
                'jumlah_siswa_menunggak' => $data['jumlah_siswa_menunggak'],
            ],
            'filters' => $filters,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-tunggakan-' . now()->format('Ymd-His') . '.pdf');
    }
}
