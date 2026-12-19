<?php

namespace App\Http\Controllers\admin;

use App\Exports\JenisPembayaranExport;
use App\Exports\TransaksiSppExport;
use App\Exports\TunggakanExport;
use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Models\TransaksiSpp;
use App\Services\MonitoringKeuanganService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MonitoringKeuanganController extends Controller
{
    public function __construct(private MonitoringKeuanganService $service) {}

    public function jenisPembayaran(Request $request)
    {
        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun')->get();
        $selectedTahunAjaranId = $request->filled('tahun_ajaran_id')
            ? (int) $request->input('tahun_ajaran_id')
            : (TahunAjaran::activeId());
        $activeTahunAjaran = $selectedTahunAjaranId ? $tahunAjarans->firstWhere('id', $selectedTahunAjaranId) : $tahunAjarans->firstWhere('is_active', true);

        $kelasRows = Kelas::query()
            ->with('tahunAjaran')
            ->withCount([
                'siswa',
                'siswa as siswa_aktif_count' => function ($q) use ($selectedTahunAjaranId) {
                    $q->where('status', 'Aktif');
                    if ($selectedTahunAjaranId) {
                        $q->where(function ($sq) use ($selectedTahunAjaranId) {
                            $sq->where('tahun_ajaran_id', $selectedTahunAjaranId)
                                ->orWhereHas('riwayatKelas', fn ($r) => $r->where('tahun_ajaran_id', $selectedTahunAjaranId));
                        });
                    }
                },
            ])
            ->when($selectedTahunAjaranId, function ($q) use ($selectedTahunAjaranId) {
                $q->where('tahun_ajaran_id', $selectedTahunAjaranId);
            })
            ->orderByRaw("CASE tingkat_kelas WHEN 'X' THEN 1 WHEN 'XI' THEN 2 WHEN 'XII' THEN 3 ELSE 99 END")
            ->orderBy('nama_kelas')
            ->get();

        $jenisTagihanAktif = \App\Models\JenisTagihan::query()
            ->when(\Illuminate\Support\Facades\Schema::hasColumn('jenis_tagihan', 'is_aktif'), fn ($q) => $q->where('is_aktif', true))
            ->orderBy('nama_tagihan')
            ->get();

        $totalSiswaAktif = (int) $kelasRows->sum('siswa_aktif_count');

        return view('pages.admin.jenis-pembayaran.index', [
            'kelasRows' => $kelasRows,
            'jenisTagihanAktif' => $jenisTagihanAktif,
            'tahunAjarans' => $tahunAjarans,
            'totalSiswaAktif' => $totalSiswaAktif,
            'selectedTahunAjaranId' => $selectedTahunAjaranId,
            'activeTahunAjaran' => $activeTahunAjaran,
        ]);
    }

    public function updateTarifKelas(Request $request, Kelas $kelas)
    {
        $validated = $request->validate([
            'nominal' => ['required', 'numeric', 'min:0'],
        ], [
            'nominal.required' => 'Nominal SPP wajib diisi.',
            'nominal.numeric' => 'Nominal SPP harus berupa angka.',
            'nominal.min' => 'Nominal SPP tidak boleh negatif.',
        ]);

        $kelas->update(['nominal' => $validated['nominal']]);

        return redirect()
            ->route('admin.jenis-pembayaran.index', array_filter(['tahun_ajaran_id' => $request->input('tahun_ajaran_id')]))
            ->with('success', 'Nominal SPP kelas ' . $kelas->nama_kelas . ' (' . $kelas->tingkat_kelas . ') berhasil diperbarui.');
    }

    public function tunggakan(Request $request)
    {
        $filters = $request->only(['q', 'tahun_ajaran_id', 'kelas_id', 'status']);
        $data = $this->service->tunggakanData($filters);
        $filters = $data['filters'] ?? $filters;

        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun')->get();
        $selectedTahunAjaranId = $filters['tahun_ajaran_id'] ?? (TahunAjaran::activeId());
        $kelasList = Kelas::when($selectedTahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $selectedTahunAjaranId))
            ->orderByRaw("CASE tingkat_kelas WHEN 'X' THEN 1 WHEN 'XI' THEN 2 WHEN 'XII' THEN 3 ELSE 99 END")
            ->orderBy('nama_kelas')->get();

        $page = max(1, (int) $request->query('page', 1));
        $perPage = 25;
        $rows = collect($data['rows']);
        $total = $rows->count();
        $items = $rows->slice(($page - 1) * $perPage, $perPage)->values();
        $lastPage = max(1, (int) ceil($total / $perPage));

        $exportQuery = array_filter([
            'q' => $filters['q'] ?? null,
            'tahun_ajaran_id' => $filters['tahun_ajaran_id'] ?? null,
            'kelas_id' => $filters['kelas_id'] ?? null,
            'status' => $filters['status'] ?? null,
        ], fn ($v) => $v !== null && $v !== '');

        return view('pages.admin.tunggakan.index', [
            'items' => $items,
            'totalNominal' => $data['total_nominal'],
            'jumlahTunggakan' => $data['jumlah_tunggakan'],
            'jumlahSiswaMenunggak' => $data['jumlah_siswa_menunggak'],
            'tahunAjarans' => $tahunAjarans,
            'kelasList' => $kelasList,
            'filters' => $filters,
            'exportQuery' => $exportQuery,
            'page' => $page,
            'lastPage' => $lastPage,
            'total' => $total,
            'perPage' => $perPage,
        ]);
    }

    public function transaksi(Request $request)
    {
        $filters = $request->only(['q', 'tahun_ajaran_id']);
        $normalized = $this->service->normalizeFilters($filters);
        $summary = $this->service->summary($filters);
        $trend = $this->service->trend($filters);
        $breakdown = $this->service->statusBreakdown($filters);
        $transaksis = $this->service->transaksiQuery($filters)->paginate(15)->withQueryString();

        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun')->get();
        $activeTahunAjaran = $tahunAjarans->firstWhere('is_active', true);

        return view('pages.admin.transaksi.index', compact(
            'transaksis', 'summary', 'trend', 'breakdown', 'tahunAjarans', 'normalized', 'activeTahunAjaran'
        ));
    }

    public function showTransaksi(TransaksiSpp $transaksi)
    {
        $transaksi->load(['siswa.kelas', 'petugas', 'tahunAjaran', 'verifier']);

        return response()->json([
            'id' => $transaksi->id,
            'kode_transaksi' => $transaksi->kode_transaksi ?? '-',
            'siswa' => $transaksi->siswa->nama_lengkap ?? '-',
            'nis' => $transaksi->siswa->NIS ?? '-',
            'kelas' => $transaksi->siswa->kelas->nama_kelas ?? '-',
            'tahun_ajaran' => $transaksi->tahunAjaran->tahun ?? '-',
            'periode' => $transaksi->tahunAjaran->tahun ?? 'Tahunan',
            'nominal_bayar' => (float) $transaksi->nominal_bayar,
            'nominal_bayar_fmt' => 'Rp '.number_format((float) $transaksi->nominal_bayar, 0, ',', '.'),
            'metode_pembayaran' => $transaksi->metode_pembayaran,
            'status' => $transaksi->status ?? 'lunas',
            'tanggal_bayar' => optional($transaksi->tanggal_bayar)->format('d M Y H:i'),
            'petugas' => $transaksi->petugas->name ?? '-',
            'catatan' => $transaksi->catatan ?? '-',
            'catatan_verifikasi' => $transaksi->catatan_verifikasi ?? '-',
            'bukti_bayar' => $transaksi->bukti_bayar ? asset('storage/'.$transaksi->bukti_bayar) : null,
        ]);
    }

    public function exportTransaksi(Request $request): StreamedResponse
    {
        $filters = $request->only(['q', 'tahun_ajaran_id']);
        $filename = 'riwayat-transaksi-spp-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($filters) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Kode',
                'Tanggal Bayar',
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

            $this->service->transaksiQuery($filters)->chunk(200, function ($rows) use ($handle) {
                foreach ($rows as $transaksi) {
                    fputcsv($handle, [
                        $transaksi->kode_transaksi ?? '-',
                        optional($transaksi->tanggal_bayar)->format('Y-m-d H:i'),
                        $transaksi->siswa->nama_lengkap ?? '-',
                        $transaksi->siswa->NIS ?? '-',
                        $transaksi->siswa->kelas->nama_kelas ?? '-',
                        $transaksi->tahunAjaran->tahun ?? '-',
                        (float) $transaksi->nominal_bayar,
                        $transaksi->metode_pembayaran,
                        $transaksi->status ?? 'lunas',
                        $transaksi->petugas->name ?? '-',
                        $transaksi->catatan ?? '',
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportTransaksiExcel(Request $request)
    {
        $filename = 'riwayat-transaksi-spp-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(new TransaksiSppExport($this->service->transaksiQuery($request->only(['q', 'tahun_ajaran_id']))), $filename);
    }

    public function exportTransaksiPdf(Request $request)
    {
        $filters = $request->only(['q', 'tahun_ajaran_id']);
        $items = $this->service->transaksiQuery($filters)->get();
        $summary = $this->service->summary($filters);

        $pdf = Pdf::loadView('pages.admin.transaksi.export-pdf', [
            'items' => $items,
            'filters' => $filters,
            'summary' => $summary,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('riwayat-transaksi-spp-' . now()->format('Ymd-His') . '.pdf');
    }

    public function exportJenisPembayaranExcel(Request $request)
    {
        $selectedTahunAjaranId = $request->filled('tahun_ajaran_id') ? (int) $request->input('tahun_ajaran_id') : TahunAjaran::activeId();
        $rows = $this->tarifSppPerKelas($selectedTahunAjaranId);

        return Excel::download(new JenisPembayaranExport($rows), 'jenis-pembayaran-' . now()->format('Ymd-His') . '.xlsx');
    }

    public function exportJenisPembayaranPdf(Request $request)
    {
        $selectedTahunAjaranId = $request->filled('tahun_ajaran_id') ? (int) $request->input('tahun_ajaran_id') : TahunAjaran::activeId();
        $items = $this->tarifSppPerKelas($selectedTahunAjaranId);
        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun')->get();
        $selectedTahunAjaran = $selectedTahunAjaranId ? $tahunAjarans->firstWhere('id', $selectedTahunAjaranId) : $tahunAjarans->firstWhere('is_active', true);

        $pdf = Pdf::loadView('pages.admin.jenis-pembayaran.export-pdf', [
            'items' => $items,
            'tahunAjarans' => $tahunAjarans,
            'selectedTahunAjaran' => $selectedTahunAjaran,
            'generatedAt' => now(),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('jenis-pembayaran-' . now()->format('Ymd-His') . '.pdf');
    }

    private function tarifSppPerKelas(?int $selectedTahunAjaranId = null)
    {
        return Kelas::query()
            ->with('tahunAjaran')
            ->withCount([
                'siswa',
                'siswa as siswa_aktif_count' => function ($q) use ($selectedTahunAjaranId) {
                    $q->where('status', 'Aktif');
                    if ($selectedTahunAjaranId) {
                        $q->where(function ($sq) use ($selectedTahunAjaranId) {
                            $sq->where('tahun_ajaran_id', $selectedTahunAjaranId)
                                ->orWhereHas('riwayatKelas', fn ($r) => $r->where('tahun_ajaran_id', $selectedTahunAjaranId));
                        });
                    }
                },
            ])
            ->when($selectedTahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $selectedTahunAjaranId))
            ->orderByRaw("CASE tingkat_kelas WHEN 'X' THEN 1 WHEN 'XI' THEN 2 WHEN 'XII' THEN 3 ELSE 99 END")
            ->orderBy('nama_kelas')
            ->get()
            ->map(function ($kelas) {
                return (object) [
                    'kelas' => $kelas,
                    'nama_kelas' => $kelas->nama_kelas,
                    'tingkat_kelas' => $kelas->tingkat_kelas,
                    'tahun_ajaran' => $kelas->tahunAjaran?->tahun ?? ($kelas->tahun_ajaran ?? '-'),
                    'nominal' => (float) ($kelas->nominal ?? 0),
                    'siswa_aktif_count' => (int) ($kelas->siswa_aktif_count ?? 0),
                    'keterangan' => 'Tarif SPP tahunan kelas ' . $kelas->nama_kelas . ' (' . $kelas->tingkat_kelas . ')',
                ];
            })
            ->values();
    }

    public function exportTunggakanExcel(Request $request)
    {
        $filters = $request->only(['q', 'tahun_ajaran_id', 'kelas_id', 'status']);
        $data = $this->service->tunggakanData($filters);

        return Excel::download(new TunggakanExport(collect($data['rows'])), 'data-tunggakan-' . now()->format('Ymd-His') . '.xlsx');
    }

    public function exportTunggakanPdf(Request $request)
    {
        $filters = $request->only(['q', 'tahun_ajaran_id', 'kelas_id', 'status']);
        $data = $this->service->tunggakanData($filters);
        $filters = $data['filters'] ?? $filters;

        $pdf = Pdf::loadView('pages.admin.tunggakan.export-pdf', [
            'rows' => $data['rows'],
            'summary' => [
                'total_nominal' => $data['total_nominal'],
                'jumlah_tunggakan' => $data['jumlah_tunggakan'],
                'jumlah_siswa_menunggak' => $data['jumlah_siswa_menunggak'],
            ],
            'filters' => $filters,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('data-tunggakan-' . now()->format('Ymd-His') . '.pdf');
    }
}
