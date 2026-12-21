<?php

namespace App\Http\Controllers\admin;

use App\Exports\JenisPembayaranExport;
use App\Exports\TransaksiSppExport;
use App\Exports\TunggakanExport;
use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Models\TarifSpp;
use App\Models\TransaksiSpp;
use App\Services\MonitoringKeuanganService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Maatwebsite\Excel\Facades\Excel;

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
        $selectedJurusanId = $request->filled('jurusan_id') ? (int) $request->input('jurusan_id') : null;
        $jurusans = \Illuminate\Support\Facades\Schema::hasTable('jurusans')
            ? Jurusan::orderBy('kode_jurusan')->get()
            : collect();

        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'semua');
        $status = in_array($status, ['aktif', 'nonaktif', 'semua'], true) ? $status : 'semua';
        $perPage = (int) $request->query('per_page', 10);
        $perPage = in_array($perPage, [10, 15, 25, 50], true) ? $perPage : 10;

        $tagihanQuery = \App\Models\JenisTagihan::query();
        if ($q !== '') {
            $tagihanQuery->where(function ($sub) use ($q) {
                $sub->where('nama_tagihan', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%")
                    ->orWhere('target_sasaran', 'like', "%{$q}%")
                    ->orWhere('periode', 'like', "%{$q}%");
            });
        }
        if ($status === 'aktif') {
            $tagihanQuery->where('is_aktif', true);
        } elseif ($status === 'nonaktif') {
            $tagihanQuery->where('is_aktif', false);
        }
        // Selaraskan dengan tahun ajaran terpilih bila tanggal tagihan tersedia (overlap rentang TA).
        if ($selectedTahunAjaranId && $activeTahunAjaran && $activeTahunAjaran->tanggal_mulai && $activeTahunAjaran->tanggal_selesai) {
            $taStart = $activeTahunAjaran->tanggal_mulai->toDateString();
            $taEnd = $activeTahunAjaran->tanggal_selesai->toDateString();
            $tagihanQuery->where(function ($sub) use ($taStart, $taEnd) {
                $sub->whereNull('tanggal_mulai')
                    ->orWhere(function ($w) use ($taStart, $taEnd) {
                        $w->whereDate('tanggal_mulai', '<=', $taEnd)
                          ->where(function ($w2) use ($taStart) {
                              $w2->whereNull('batas_waktu')->orWhereDate('batas_waktu', '>=', $taStart);
                          });
                    });
            });
        }
        // Filter jurusan hanya jika target_sasaran menyebut jurusan/kode (opsional, tidak memaksa).
        if ($selectedJurusanId) {
            $jurusan = $jurusans->firstWhere('id', $selectedJurusanId);
            if ($jurusan) {
                $kode = $jurusan->kode_jurusan;
                $nama = $jurusan->nama_jurusan;
                $tagihanQuery->where(function ($sub) use ($kode, $nama) {
                    $sub->whereNull('target_sasaran')
                        ->orWhere('target_sasaran', '')
                        ->orWhere('target_sasaran', 'like', '%Semua%')
                        ->orWhere('target_sasaran', 'like', "%{$kode}%")
                        ->orWhere('target_sasaran', 'like', "%{$nama}%");
                });
            }
        }

        $tagihans = $tagihanQuery->orderByDesc('is_aktif')->orderBy('nama_tagihan')->paginate($perPage)->withQueryString();

        $jenisTagihanAktif = \App\Models\JenisTagihan::query()
            ->when(\Illuminate\Support\Facades\Schema::hasColumn('jenis_tagihan', 'is_aktif'), fn ($q2) => $q2->where('is_aktif', true))
            ->orderBy('nama_tagihan')
            ->get();

        // Ringkasan tarif (konteks TA/jurusan) tetap ditampilkan sebagai info pendukung.
        $tarifRows = $this->tarifSppPerTingkatJurusan($selectedTahunAjaranId, $selectedJurusanId);
        $totalSiswaAktif = (int) $tarifRows->sum('siswa_aktif_count');
        $totalRombel = (int) $tarifRows->sum('jumlah_rombel');

        return view('pages.admin.jenis-pembayaran.index', [
            'tagihans' => $tagihans,
            'filters' => ['q' => $q, 'status' => $status, 'per_page' => $perPage],
            'tarifRows' => $tarifRows,
            'jenisTagihanAktif' => $jenisTagihanAktif,
            'tahunAjarans' => $tahunAjarans,
            'jurusans' => $jurusans,
            'totalSiswaAktif' => $totalSiswaAktif,
            'totalRombel' => $totalRombel,
            'selectedTahunAjaranId' => $selectedTahunAjaranId,
            'selectedJurusanId' => $selectedJurusanId,
            'activeTahunAjaran' => $activeTahunAjaran,
        ]);
    }

    public function updateTarif(Request $request)
    {
        $validated = $request->validate([
            'tahun_ajaran_id' => ['required', 'integer', 'exists:tahun_ajaran,id'],
            'tingkat_kelas' => ['required', 'string', 'in:X,XI,XII'],
            'jurusan_id' => ['required', 'integer', 'exists:jurusans,id'],
            'nominal' => ['required', 'numeric', 'min:0'],
        ], [
            'nominal.required' => 'Nominal SPP wajib diisi.',
            'nominal.numeric' => 'Nominal SPP harus berupa angka.',
            'nominal.min' => 'Nominal SPP tidak boleh negatif.',
        ]);

        if (\Illuminate\Support\Facades\Schema::hasTable('tarif_spp')) {
            TarifSpp::updateOrCreate(
                [
                    'tahun_ajaran_id' => $validated['tahun_ajaran_id'],
                    'tingkat_kelas' => $validated['tingkat_kelas'],
                    'jurusan_id' => $validated['jurusan_id'],
                ],
                ['nominal' => $validated['nominal']]
            );
        }

        // Sinkronkan ke semua rombel pada tingkat+jurusan yang sama agar logika lama tetap konsisten.
        Kelas::query()
            ->where('tahun_ajaran_id', $validated['tahun_ajaran_id'])
            ->where('tingkat_kelas', $validated['tingkat_kelas'])
            ->where('jurusan_id', $validated['jurusan_id'])
            ->update(['nominal' => $validated['nominal']]);

        $jurusan = Jurusan::find($validated['jurusan_id']);

        return redirect()
            ->route('admin.jenis-pembayaran.index', array_filter(['tahun_ajaran_id' => $validated['tahun_ajaran_id']]))
            ->with('success', 'Nominal SPP tingkat ' . $validated['tingkat_kelas'] . ' - ' . ($jurusan->kode_jurusan ?? 'Jurusan') . ' berhasil diperbarui.');
    }

    // Backward-compatible endpoint (jika masih dipanggil): update 1 kelas -> set tarif tingkat+jurusan.
    public function updateTarifKelas(Request $request, Kelas $kelas)
    {
        $validated = $request->validate([
            'nominal' => ['required', 'numeric', 'min:0'],
        ], [
            'nominal.required' => 'Nominal SPP wajib diisi.',
            'nominal.numeric' => 'Nominal SPP harus berupa angka.',
            'nominal.min' => 'Nominal SPP tidak boleh negatif.',
        ]);

        if ($kelas->jurusan_id && $kelas->tahun_ajaran_id) {
            if (\Illuminate\Support\Facades\Schema::hasTable('tarif_spp')) {
                TarifSpp::updateOrCreate(
                    [
                        'tahun_ajaran_id' => $kelas->tahun_ajaran_id,
                        'tingkat_kelas' => $kelas->tingkat_kelas,
                        'jurusan_id' => $kelas->jurusan_id,
                    ],
                    ['nominal' => $validated['nominal']]
                );
            }

            Kelas::query()
                ->where('tahun_ajaran_id', $kelas->tahun_ajaran_id)
                ->where('tingkat_kelas', $kelas->tingkat_kelas)
                ->where('jurusan_id', $kelas->jurusan_id)
                ->update(['nominal' => $validated['nominal']]);
        } else {
            $kelas->update(['nominal' => $validated['nominal']]);
        }

        return redirect()
            ->route('admin.jenis-pembayaran.index', array_filter(['tahun_ajaran_id' => $request->input('tahun_ajaran_id') ?: $kelas->tahun_ajaran_id]))
            ->with('success', 'Nominal SPP berhasil diperbarui.');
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

        $perPageOptions = [10, 15, 25];
        $perPage = (int) $request->query('per_page', 25);
        if (! in_array($perPage, $perPageOptions, true)) {
            $perPage = 25;
        }
        $rows = collect($data['rows']);
        $total = $rows->count();
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, (int) $request->query('page', 1)), $lastPage);
        $items = $rows->slice(($page - 1) * $perPage, $perPage)->values();
        $pagination = new LengthAwarePaginator($items, $total, $perPage, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);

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
            'perPageOptions' => $perPageOptions,
            'pagination' => $pagination,
        ]);
    }

    public function transaksi(Request $request)
    {
        $filters = $request->only(['q', 'tahun_ajaran_id', 'periode']);
        $perPageOptions = [10, 15, 25];
        $perPage = (int) $request->query('per_page', 15);
        if (! in_array($perPage, $perPageOptions, true)) {
            $perPage = 15;
        }

        $normalized = $this->service->normalizeFilters($filters);
        $summary = $this->service->summary($filters);
        $trend = $this->service->trend($filters);
        $breakdown = $this->service->statusBreakdown($filters);
        $transaksis = $this->service->transaksiQuery($filters)->paginate($perPage)->withQueryString();

        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun')->get();
        $activeTahunAjaran = $tahunAjarans->firstWhere('is_active', true);

        return view('pages.admin.transaksi.index', compact(
            'transaksis', 'summary', 'trend', 'breakdown', 'tahunAjarans', 'normalized', 'activeTahunAjaran',
            'perPage', 'perPageOptions'
        ));
    }

    public function showTransaksi(TransaksiSpp $transaksi)
    {
        $transaksi->load(['siswa.kelas.jurusan', 'petugas', 'tahunAjaran', 'verifier']);

        $kelas = $transaksi->siswa?->kelas;
        $jurusan = $kelas?->jurusan?->kode_jurusan;
        $kelasLabel = $kelas?->nama_kelas ?? '-';
        if ($jurusan && $kelasLabel !== '-' && !str_contains($kelasLabel, $jurusan)) {
            $kelasLabel .= ' (' . $jurusan . ')';
        }

        return response()->json([
            'id' => $transaksi->id,
            'kode_transaksi' => $transaksi->kode_transaksi ?? '-',
            'siswa' => $transaksi->siswa->nama_lengkap ?? '-',
            'nis' => $transaksi->siswa->NIS ?? '-',
            'kelas' => $kelasLabel,
            'jurusan' => $jurusan ?? '-',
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

    public function exportTransaksiExcel(Request $request)
    {
        $filename = 'riwayat-transaksi-spp-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(new TransaksiSppExport($this->service->transaksiQuery($request->only(['q', 'tahun_ajaran_id', 'periode']))), $filename);
    }

    public function exportTransaksiPdf(Request $request)
    {
        $filters = $request->only(['q', 'tahun_ajaran_id', 'periode']);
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
        $rows = $this->tarifSppPerTingkatJurusan($selectedTahunAjaranId);

        return Excel::download(new JenisPembayaranExport($rows), 'jenis-pembayaran-' . now()->format('Ymd-His') . '.xlsx');
    }

    public function exportJenisPembayaranPdf(Request $request)
    {
        $selectedTahunAjaranId = $request->filled('tahun_ajaran_id') ? (int) $request->input('tahun_ajaran_id') : TahunAjaran::activeId();
        $items = $this->tarifSppPerTingkatJurusan($selectedTahunAjaranId);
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

    private function tarifSppPerTingkatJurusan(?int $selectedTahunAjaranId = null, ?int $selectedJurusanId = null)
    {
        $hasJurusan = \Illuminate\Support\Facades\Schema::hasTable('jurusans') && \Illuminate\Support\Facades\Schema::hasColumn('kelas', 'jurusan_id');

        $kelasRows = Kelas::query()
            ->with(array_values(array_filter(['tahunAjaran', $hasJurusan ? 'jurusan' : null])))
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
            ->when($selectedJurusanId && $hasJurusan, fn ($q) => $q->where('jurusan_id', $selectedJurusanId))
            ->orderByRaw("CASE tingkat_kelas WHEN 'X' THEN 1 WHEN 'XI' THEN 2 WHEN 'XII' THEN 3 ELSE 99 END")
            ->orderBy('nama_kelas')
            ->get();

        $tarifs = collect();
        if (\Illuminate\Support\Facades\Schema::hasTable('tarif_spp')) {
            $tarifs = TarifSpp::query()
                ->when($selectedTahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $selectedTahunAjaranId))
                ->get()
                ->keyBy(fn ($t) => $t->tahun_ajaran_id . '|' . $t->tingkat_kelas . '|' . $t->jurusan_id);
        }

        return $kelasRows
            ->groupBy(fn ($k) => $k->tahun_ajaran_id . '|' . $k->tingkat_kelas . '|' . ($k->jurusan_id ?? '0'))
            ->map(function ($group) use ($tarifs) {
                $first = $group->first();
                $key = $first->tahun_ajaran_id . '|' . $first->tingkat_kelas . '|' . $first->jurusan_id;
                $tarif = $tarifs->get($key);
                $nominal = (float) ($tarif?->nominal ?? $first->nominal ?? 0);
                $jurusanKode = $first->jurusan?->kode_jurusan ?? $first->nama_kelas;
                $jurusanNama = $first->jurusan?->nama_jurusan ?? $jurusanKode;
                $rombel = $group->pluck('nama_kelas')->unique()->values()->all();

                return (object) [
                    'tingkat_kelas' => $first->tingkat_kelas,
                    'jurusan_id' => $first->jurusan_id,
                    'jurusan_kode' => $jurusanKode,
                    'jurusan_nama' => $jurusanNama,
                    'nama_kelas' => $first->tingkat_kelas . ' - ' . $jurusanKode,
                    'rombel_list' => $rombel,
                    'jumlah_rombel' => $group->count(),
                    'tahun_ajaran_id' => $first->tahun_ajaran_id,
                    'tahun_ajaran' => $first->tahunAjaran?->tahun ?? ($first->tahun_ajaran ?? '-'),
                    'nominal' => $nominal,
                    'siswa_aktif_count' => (int) $group->sum('siswa_aktif_count'),
                    'keterangan' => 'Tarif SPP tahunan tingkat ' . $first->tingkat_kelas . ' jurusan ' . $jurusanKode,
                ];
            })
            ->values();
    }

    // Backward-compat alias for any older call sites.
    private function tarifSppPerKelas(?int $selectedTahunAjaranId = null)
    {
        return $this->tarifSppPerTingkatJurusan($selectedTahunAjaranId);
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
