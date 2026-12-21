<?php

namespace App\Http\Controllers\admin;

use App\Exports\LaporanKeuanganExport;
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
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanController extends Controller
{
    public function __construct(private LaporanService $service) {}

    public function keuangan(Request $request)
    {
        $filters = $request->only(['q', 'tahun_ajaran_id', 'periode']);
        $isPrint = $request->boolean('print');

        $normalized = $this->service->pemasukanFilters($filters);
        $summary = $this->service->pemasukanSummary($filters);
        $perPageOptions = [10, 15, 20, 25];
        $perPage = (int) $request->query('per_page', 20);
        if (! in_array($perPage, $perPageOptions, true)) {
            $perPage = 20;
        }
        $rows = $this->service->pemasukanQuery($filters)->paginate($perPage)->withQueryString();
        $allRows = $isPrint ? $this->service->pemasukanQuery($filters)->get() : collect();
        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun')->get();
        $activeTahunAjaran = $tahunAjarans->firstWhere('is_active', true);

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
        $filters = $request->only(['q', 'tahun_ajaran_id', 'periode']);
        $isPrint = $request->boolean('print');

        $normalized = $this->service->pengeluaranFilters($filters);
        $summary = $this->service->pengeluaranSummary($filters);
        $perPageOptions = [10, 15, 20, 25];
        $perPage = (int) $request->query('per_page', 20);
        if (! in_array($perPage, $perPageOptions, true)) {
            $perPage = 20;
        }
        $rows = $this->service->pengeluaranQuery($filters)->paginate($perPage)->withQueryString();
        $allRows = $isPrint ? $this->service->pengeluaranQuery($filters)->get() : collect();
        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun')->get();
        $activeTahunAjaran = $tahunAjarans->firstWhere('is_active', true);

        $view = $isPrint
            ? 'pages.admin.laporan.tunggakan.print'
            : 'pages.admin.laporan.tunggakan.index';

        return view($view, compact('rows', 'allRows', 'summary', 'normalized', 'tahunAjarans', 'activeTahunAjaran', 'perPage', 'perPageOptions'));
    }

    public function exportKeuanganExcel(Request $request)
    {
        $filters = $request->only(['q', 'tahun_ajaran_id', 'periode']);
        $filename = 'laporan-pemasukan-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(new LaporanKeuanganExport($this->service->pemasukanQuery($filters)), $filename);
    }

    public function exportKeuanganPdf(Request $request)
    {
        $filters = $request->only(['q', 'tahun_ajaran_id', 'periode']);
        $normalized = $this->service->pemasukanFilters($filters);
        $summary = $this->service->pemasukanSummary($filters);
        $rows = $this->service->pemasukanQuery($filters)->get();

        $pdf = Pdf::loadView('pages.admin.laporan.keuangan.export-pdf', [
            'rows' => $rows,
            'summary' => $summary,
            'normalized' => $normalized,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-pemasukan-' . now()->format('Ymd-His') . '.pdf');
    }

    public function exportTunggakanExcel(Request $request)
    {
        $filters = $request->only(['q', 'tahun_ajaran_id', 'periode']);
        $rows = $this->service->pengeluaranQuery($filters)->get();

        $export = new class($rows) implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles {
            private int $no = 0;
            public function __construct(private $rows) {}
            public function collection() { return $this->rows; }
            public function headings(): array { return ['No', 'Kode Transaksi', 'Tanggal', 'Keterangan', 'Nominal (Rp)']; }
            public function map($row): array {
                $this->no++;
                return [
                    $this->no,
                    $row->kode_transaksi ?? '-',
                    optional(\Carbon\Carbon::parse($row->tanggal_transaksi))->format('d/m/Y'),
                    $row->keterangan ?? '-',
                    (float) $row->nominal,
                ];
            }
            public function styles(Worksheet $sheet): array { return [1 => ['font' => ['bold' => true]]]; }
        };

        return Excel::download($export, 'laporan-pengeluaran-' . now()->format('Ymd-His') . '.xlsx');
    }

    public function exportTunggakanPdf(Request $request)
    {
        $filters = $request->only(['q', 'tahun_ajaran_id', 'periode']);
        $normalized = $this->service->pengeluaranFilters($filters);
        $summary = $this->service->pengeluaranSummary($filters);
        $rows = $this->service->pengeluaranQuery($filters)->get();

        $pdf = Pdf::loadView('pages.admin.laporan.tunggakan.export-pdf', [
            'rows' => $rows,
            'summary' => $summary,
            'normalized' => $normalized,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-pengeluaran-' . now()->format('Ymd-His') . '.pdf');
    }
}