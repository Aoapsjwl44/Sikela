<?php

namespace App\Http\Controllers\admin;

use App\Exports\LaporanKeuanganExport;
use App\Exports\TunggakanExport;
use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Services\LaporanService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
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

        $view = $isPrint
            ? 'pages.admin.laporan.keuangan.print'
            : 'pages.admin.laporan.keuangan.index';

        return view($view, compact('rows', 'allRows', 'summary', 'normalized', 'tahunAjarans', 'activeTahunAjaran', 'metodeOptions', 'perPage', 'perPageOptions'));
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
