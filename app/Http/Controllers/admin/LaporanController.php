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
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function __construct(private LaporanService $service) {}

    public function keuangan(Request $request)
    {
        $filters = $request->only(['q', 'tahun_ajaran_id', 'metode_pembayaran', 'periode']);
        $isPrint = $request->boolean('print');

        // Saat diarahkan dari Dashboard (Detail transaksi), sesuaikan filter agar data transaksi tampil.
        $highlightId = $request->integer('highlight');
        if ($highlightId > 0) {
            $target = \App\Models\TransaksiSpp::query()->select(['id', 'tahun_ajaran_id', 'kode_transaksi'])->find($highlightId);
            if ($target) {
                if (empty($filters['tahun_ajaran_id']) && ! empty($target->tahun_ajaran_id)) {
                    $filters['tahun_ajaran_id'] = $target->tahun_ajaran_id;
                }
                if (empty($filters['q']) && ! empty($target->kode_transaksi)) {
                    $filters['q'] = $target->kode_transaksi;
                }
                if (empty($filters['periode'])) {
                    $filters['periode'] = 'semua';
                }
            }
        }

        // Normalisasi dipakai untuk menampilkan filter aktif di halaman laporan.
        $normalized = $this->service->keuanganFilters($filters);
        $summary = $this->service->keuanganSummary($filters);
        $rows = $this->service->keuanganQuery($filters)->paginate(20)->withQueryString();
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

        return view($view, compact('rows', 'allRows', 'summary', 'normalized', 'tahunAjarans', 'activeTahunAjaran', 'metodeOptions'));
    }

    public function exportKeuangan(Request $request): StreamedResponse
    {
        $filters = $request->only(['q', 'tahun_ajaran_id', 'metode_pembayaran', 'periode']);
        $filename = 'laporan-keuangan-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($filters) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Kode',
                'Tanggal',
                'Siswa',
                'NIS',
                'Kelas',
                'Tahun Ajaran',
                'Nominal',
                'Metode',
                'Status',
                'Petugas',
                'Catatan',
            ]);

            $this->service->keuanganQuery($filters)->chunk(200, function ($items) use ($handle) {
                foreach ($items as $transaksi) {
                    fputcsv($handle, [
                        $transaksi->kode_transaksi ?? '-',
                        optional($transaksi->tanggal_bayar)->format('Y-m-d H:i'),
                        $transaksi->siswa->nama_lengkap ?? '-',
                        $transaksi->siswa->NIS ?? '-',
                        $transaksi->siswa->kelas->nama_kelas ?? '-',
                        $transaksi->tahunAjaran->tahun ?? '-',
                        (float) $transaksi->nominal_bayar,
                        $transaksi->metode_pembayaran ?? '-',
                        $transaksi->status ?? 'lunas',
                        $transaksi->petugas->name ?? '-',
                        $transaksi->catatan ?? '',
                    ]);
                }
            });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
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
        $perKelas = $data['per_kelas'];
        $summary = [
            'total_nominal' => $data['total_nominal'],
            'jumlah_tunggakan' => $data['jumlah_tunggakan'],
            'jumlah_siswa_menunggak' => $data['jumlah_siswa_menunggak'],
        ];

        if ($isPrint) {
            return view(
                'pages.admin.laporan.tunggakan.print',
                compact('rows', 'summary', 'perKelas', 'tahunAjarans', 'kelasList', 'filters', 'activeTahunAjaran')
            );
        }

        // Data tunggakan berupa array hasil komputasi, sehingga pagination dibuat manual.
        $page = max(1, (int) $request->query('page', 1));
        $perPage = 25;
        $total = $rows->count();
        $items = $rows->slice(($page - 1) * $perPage, $perPage)->values();
        $lastPage = max(1, (int) ceil($total / $perPage));

        return view(
            'pages.admin.laporan.tunggakan.index',
            compact(
                'items',
                'summary',
                'perKelas',
                'tahunAjarans',
                'kelasList',
                'filters',
                'page',
                'lastPage',
                'total',
                'perPage',
                'activeTahunAjaran'
            )
        );
    }

    public function exportTunggakan(Request $request): StreamedResponse
    {
        $filters = $request->only(['q', 'tahun_ajaran_id', 'kelas_id', 'status']);
        $data = $this->service->tunggakanData($filters);
        $filename = 'laporan-tunggakan-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($data) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Nama Siswa',
                'NIS',
                'Kelas',
                'Tingkat',
                'Tahun Ajaran',
                'Periode',
                'Nominal Acuan',
                'Status',
            ]);

            foreach ($data['rows'] as $row) {
                fputcsv($handle, [
                    $row['nama'] ?? '-',
                    $row['nis'] ?? '-',
                    $row['kelas'] ?? '-',
                    $row['tingkat'] ?? '-',
                    $row['tahun_ajaran'] ?? '-',
                    $row['periode'] ?? 'Tahunan',
                    $row['nominal'] ?? 0,
                    $row['status'] ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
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
            'perKelas' => $data['per_kelas'],
            'filters' => $filters,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-tunggakan-' . now()->format('Ymd-His') . '.pdf');
    }
}
