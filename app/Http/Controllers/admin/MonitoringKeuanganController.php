<?php

namespace App\Http\Controllers\admin;

use App\Exports\JenisPembayaranExport;
use App\Exports\TransaksiSppExport;
use App\Exports\TunggakanExport;
use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Models\TingkatKelas;
use App\Models\TransaksiSpp;
use App\Services\MonitoringKeuanganService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MonitoringKeuanganController extends Controller
{
    public function __construct(private MonitoringKeuanganService $service) {}

    public function jenisPembayaran()
    {
        $tingkatKelas = TingkatKelas::withCount('siswa')->orderBy('nama_tingkat')->get();
        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun')->get();
        $totalSiswaAktif = $tingkatKelas->sum('siswa_count');

        return view('pages.admin.jenis-pembayaran.index', compact('tingkatKelas', 'tahunAjarans', 'totalSiswaAktif'));
    }

    public function tunggakan(Request $request)
    {
        $filters = $request->only(['tahun_ajaran_id', 'kelas_id', 'q', 'bulan_saat_bayar']);
        $data = $this->service->tunggakanData($filters);

        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun')->get();
        $kelasList = Kelas::orderBy('tingkat_kelas')->orderBy('nama_kelas')->get();
        $bulanList = [
            'januari',
            'februari',
            'maret',
            'april',
            'mei',
            'juni',
            'juli',
            'agustus',
            'september',
            'oktober',
            'november',
            'desember',
        ];

        // Pagination manual sederhana untuk array hasil komputasi.
        $page = max(1, (int) $request->query('page', 1));
        $perPage = 25;
        $rows = collect($data['rows']);
        $total = $rows->count();
        $items = $rows->slice(($page - 1) * $perPage, $perPage)->values();
        $lastPage = max(1, (int) ceil($total / $perPage));

        return view('pages.admin.tunggakan.index', [
            'items' => $items,
            'totalNominal' => $data['total_nominal'],
            'jumlahTunggakan' => $data['jumlah_tunggakan'],
            'jumlahSiswaMenunggak' => $data['jumlah_siswa_menunggak'],
            'tahunAjarans' => $tahunAjarans,
            'kelasList' => $kelasList,
            'bulanList' => $bulanList,
            'filters' => $filters,
            'page' => $page,
            'lastPage' => $lastPage,
            'total' => $total,
            'perPage' => $perPage,
        ]);
    }

    public function transaksi(Request $request)
    {
        $filters = $request->all();
        $normalized = $this->service->normalizeFilters($filters);
        $summary = $this->service->summary($filters);
        $trend = $this->service->trend($filters);
        $breakdown = $this->service->statusBreakdown($filters);
        $transaksis = $this->service->transaksiQuery($filters)->paginate(15)->withQueryString();

        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun')->get();
        $bulanList = [
            'januari',
            'februari',
            'maret',
            'april',
            'mei',
            'juni',
            'juli',
            'agustus',
            'september',
            'oktober',
            'november',
            'desember',
        ];

        return view('pages.admin.transaksi.index', compact(
            'transaksis', 'summary', 'trend', 'breakdown', 'tahunAjarans', 'bulanList', 'normalized'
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
            'bulan_saat_bayar' => $transaksi->bulan_saat_bayar,
            'tahun_ajaran' => $transaksi->tahunAjaran->tahun ?? '-',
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
        $filters = $request->all();
        $filename = 'riwayat-transaksi-spp-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($filters) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Kode',
                'Tanggal Bayar',
                'Siswa',
                'NIS',
                'Kelas',
                'Bulan',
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
                        $transaksi->bulan_saat_bayar,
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

        return Excel::download(new TransaksiSppExport($this->service->transaksiQuery($request->all())), $filename);
    }

    public function exportTransaksiPdf(Request $request)
    {
        $filters = $request->all();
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

    public function exportJenisPembayaranExcel()
    {
        $rows = TingkatKelas::withCount('siswa')->orderBy('nama_tingkat')->get();

        return Excel::download(new JenisPembayaranExport($rows), 'jenis-pembayaran-' . now()->format('Ymd-His') . '.xlsx');
    }

    public function exportJenisPembayaranPdf()
    {
        $items = TingkatKelas::withCount('siswa')->orderBy('nama_tingkat')->get();
        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun')->get();

        $pdf = Pdf::loadView('pages.admin.jenis-pembayaran.export-pdf', [
            'items' => $items,
            'tahunAjarans' => $tahunAjarans,
            'generatedAt' => now(),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('jenis-pembayaran-' . now()->format('Ymd-His') . '.pdf');
    }

    public function exportTunggakanExcel(Request $request)
    {
        $filters = $request->only(['tahun_ajaran_id', 'kelas_id', 'q', 'bulan_saat_bayar']);
        $data = $this->service->tunggakanData($filters);

        return Excel::download(new TunggakanExport(collect($data['rows'])), 'data-tunggakan-' . now()->format('Ymd-His') . '.xlsx');
    }

    public function exportTunggakanPdf(Request $request)
    {
        $filters = $request->only(['tahun_ajaran_id', 'kelas_id', 'q', 'bulan_saat_bayar']);
        $data = $this->service->tunggakanData($filters);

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
