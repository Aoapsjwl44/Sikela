<?php

namespace App\Http\Controllers\Bendahara;

use App\Exports\KasUmumLaporanExport;
use App\Http\Controllers\Controller;
use App\Models\KasUmum;
use App\Models\TahunAjaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class KasUmumController extends Controller
{
    // Halaman Pemasukan
    public function pemasukan(Request $request)
    {
        $filters = $request->validate([
            'jenis' => ['nullable', Rule::in(['umum', 'spp'])],
            'bulan' => ['nullable', 'integer', 'between:1,12'],
            'tahun_ajaran_id' => ['nullable', 'integer', 'exists:tahun_ajaran,id'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $jenis = $filters['jenis'] ?? 'umum';
        $bulan = $filters['bulan'] ?? null;
        $search = trim($filters['search'] ?? '');
        $months = $this->months();
        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun')->get();
        $selectedTahunAjaranId = $request->filled('tahun_ajaran_id')
            ? (int) $filters['tahun_ajaran_id']
            : (TahunAjaran::activeId() ?? $tahunAjarans->first()?->id);
        $selectedTahunAjaran = $selectedTahunAjaranId
            ? $tahunAjarans->firstWhere('id', $selectedTahunAjaranId)
            : null;

        if ($jenis === 'spp') {
            $pemasukans = DB::table('transaksi_spp')
                ->join('siswa', 'transaksi_spp.siswa_id', '=', 'siswa.id')
                ->leftJoin('tahun_ajaran', 'transaksi_spp.tahun_ajaran_id', '=', 'tahun_ajaran.id')
                ->select(
                    'transaksi_spp.*',
                    'siswa.nama_lengkap as nama_siswa',
                    'siswa.NIS as nis_siswa',
                    'tahun_ajaran.tahun as tahun_ajaran'
                )
                ->when($bulan, fn (QueryBuilder $query) => $query->whereMonth('transaksi_spp.tanggal_bayar', $bulan))
                ->when($selectedTahunAjaranId, fn (QueryBuilder $query) => $query->where('transaksi_spp.tahun_ajaran_id', $selectedTahunAjaranId))
                ->when($search !== '', function (QueryBuilder $query) use ($search) {
                    $query->where(function (QueryBuilder $query) use ($search) {
                        $query->where('siswa.nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('siswa.NIS', 'like', "%{$search}%")
                            ->orWhere('transaksi_spp.catatan', 'like', "%{$search}%");
                    });
                })
                ->orderByDesc('transaksi_spp.tanggal_bayar')
                ->get();
        } else {
            $pemasukans = KasUmum::where('tipe_transaksi', 'pemasukan_non_spp')
                ->when($bulan, fn (Builder $query) => $query->whereMonth('tanggal_transaksi', $bulan))
                ->when($selectedTahunAjaran?->tanggal_mulai && $selectedTahunAjaran?->tanggal_selesai, fn (Builder $query) => $query->whereBetween(
                    'tanggal_transaksi',
                    [$selectedTahunAjaran->tanggal_mulai->toDateString(), $selectedTahunAjaran->tanggal_selesai->toDateString()]
                ))
                ->when($search !== '', function (Builder $query) use ($search) {
                    $query->where(function (Builder $query) use ($search) {
                        $query->where('keterangan', 'like', "%{$search}%")
                            ->orWhere('kode_transaksi', 'like', "%{$search}%");
                    });
                })
                ->latest('tanggal_transaksi')
                ->get();
        }

        return view('pages.bendahara.transaksi.pemasukan', compact(
            'pemasukans', 'jenis', 'bulan', 'search', 'months',
            'tahunAjarans', 'selectedTahunAjaranId'
        ));
    }

    // Simpan Pemasukan
    public function storePemasukan(Request $request)
    {
        return $this->storeTransaksi($request, 'pemasukan_non_spp', '', 'bendahara.transaksi.pemasukan');
    }

    // Halaman Pengeluaran
    public function pengeluaran(Request $request)
    {
        $filters = $request->validate([
            'bulan' => ['nullable', 'integer', 'between:1,12'],
            'tahun_ajaran_id' => ['nullable', 'integer', 'exists:tahun_ajaran,id'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $bulan = $filters['bulan'] ?? null;
        $search = trim($filters['search'] ?? '');
        $months = $this->months();
        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun')->get();
        $selectedTahunAjaranId = $request->filled('tahun_ajaran_id')
            ? (int) $filters['tahun_ajaran_id']
            : (TahunAjaran::activeId() ?? $tahunAjarans->first()?->id);
        $selectedTahunAjaran = $selectedTahunAjaranId ? $tahunAjarans->firstWhere('id', $selectedTahunAjaranId) : null;

        $pengeluarans = KasUmum::where('tipe_transaksi', 'pengeluaran')
            ->when($bulan, fn (Builder $query) => $query->whereMonth('tanggal_transaksi', $bulan))
            ->when($selectedTahunAjaran?->tanggal_mulai && $selectedTahunAjaran?->tanggal_selesai, fn (Builder $query) => $query->whereBetween(
                'tanggal_transaksi',
                [$selectedTahunAjaran->tanggal_mulai->toDateString(), $selectedTahunAjaran->tanggal_selesai->toDateString()]
            ))
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $query) use ($search) {
                    $query->where('keterangan', 'like', "%{$search}%")
                        ->orWhere('kode_transaksi', 'like', "%{$search}%");
                });
            })
            ->latest('tanggal_transaksi')
            ->get();

        return view('pages.bendahara.transaksi.pengeluaran', compact(
            'pengeluarans', 'bulan', 'search', 'months', 'tahunAjarans', 'selectedTahunAjaranId'
        ));
    }

    public function bukti(string $proof)
    {
        $transaksi = ctype_digit($proof)
            ? KasUmum::find($proof)
            : KasUmum::where('bukti_transaksi', $proof)->first();

        abort_unless($transaksi, 404);
        abort_unless($transaksi->bukti_transaksi, 404);

        $disk = Storage::disk('public');
        $path = $transaksi->bukti_transaksi;

        abort_unless($disk->exists($path), 404);

        $mimeType = $disk->mimeType($path) ?: 'application/octet-stream';
        $fileName = basename($path);

        return response()->file($disk->path($path), [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . addcslashes($fileName, '"\\') . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function updatePemasukan(Request $request, KasUmum $transaksi)
    {
        return $this->updateTransaksi($request, $transaksi, 'pemasukan_non_spp', 'bendahara.transaksi.pemasukan');
    }

    public function deletePemasukan(KasUmum $transaksi)
    {
        return $this->deleteTransaksi($transaksi, 'pemasukan_non_spp', 'bendahara.transaksi.pemasukan');
    }

    public function updatePengeluaran(Request $request, KasUmum $transaksi)
    {
        return $this->updateTransaksi($request, $transaksi, 'pengeluaran', 'bendahara.transaksi.pengeluaran');
    }

    public function deletePengeluaran(KasUmum $transaksi)
    {
        return $this->deleteTransaksi($transaksi, 'pengeluaran', 'bendahara.transaksi.pengeluaran');
    }

    // Simpan Pengeluaran
    public function storePengeluaran(Request $request)
    {
        return $this->storeTransaksi($request, 'pengeluaran', '', 'bendahara.transaksi.pengeluaran');
    }

    // Halaman Laporan Kas Umum
    public function laporan(Request $request)
    {
        $bulan = $request->input('bulan');
        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun')->get();
        $selectedTahunAjaranId = $request->filled('tahun_ajaran_id')
            ? (int) $request->input('tahun_ajaran_id')
            : (TahunAjaran::activeId() ?? $tahunAjarans->first()?->id);
        $tipe = $request->input('tipe');
        $search = $request->input('search');

        $query = $this->buildLaporanQuery($request);
        $laporans = (clone $query)
            ->orderByDesc('tanggal_transaksi')
            ->orderBy('sumber')
            ->orderBy('sumber_id')
            ->paginate(25)
            ->withQueryString();

        $totalPemasukan = (clone $query)
            ->whereIn('tipe_transaksi', ['pemasukan_non_spp', 'pemasukan_spp'])
            ->sum('nominal');

        $totalPengeluaran = (clone $query)
            ->where('tipe_transaksi', 'pengeluaran')
            ->sum('nominal');

        $saldo = $totalPemasukan - $totalPengeluaran;

        return view('pages.bendahara.laporan.index', compact(
            'laporans',
            'totalPemasukan',
            'totalPengeluaran',
            'saldo',
            'bulan',
            'tipe',
            'search',
            'tahunAjarans',
            'selectedTahunAjaranId'
        ));
    }

    // Export Laporan ke PDF
    public function exportPdf(Request $request)
    {
        $bulan = $request->input('bulan');
        $selectedTahunAjaranId = $request->filled('tahun_ajaran_id')
            ? (int) $request->input('tahun_ajaran_id')
            : (TahunAjaran::activeId() ?? TahunAjaran::query()->orderByDesc('tahun')->value('id'));
        $tahun = TahunAjaran::find($selectedTahunAjaranId)?->tahun;
        $tipe = $request->input('tipe');
        $search = $request->input('search');

        $query = $this->buildLaporanQuery($request);
        $laporans = (clone $query)
            ->orderBy('tanggal_transaksi')
            ->orderBy('sumber')
            ->orderBy('sumber_id')
            ->get();

        $totalPemasukan = (clone $query)
            ->whereIn('tipe_transaksi', ['pemasukan_non_spp', 'pemasukan_spp'])
            ->sum('nominal');

        $totalPengeluaran = (clone $query)
            ->where('tipe_transaksi', 'pengeluaran')
            ->sum('nominal');

        $saldo = $totalPemasukan - $totalPengeluaran;

        $pdf = Pdf::loadView('pages.bendahara.laporan.pdf', compact(
            'laporans',
            'totalPemasukan',
            'totalPengeluaran',
            'saldo',
            'bulan',
            'tahun',
            'tipe',
            'search'
        ))->setPaper('a4', 'portrait');

        $fileName = 'laporan-kas-umum-' . ($tahun ?? 'semua') . ($bulan ? '-' . $bulan : '') . '.pdf';

        return $pdf->download($fileName);
    }

    // Export Laporan ke Excel
    public function exportExcel(Request $request)
    {
        $bulan = $request->input('bulan');
        $selectedTahunAjaranId = $request->filled('tahun_ajaran_id')
            ? (int) $request->input('tahun_ajaran_id')
            : (TahunAjaran::activeId() ?? TahunAjaran::query()->orderByDesc('tahun')->value('id'));
        $tahun = TahunAjaran::find($selectedTahunAjaranId)?->tahun;

        $query = $this->buildLaporanQuery($request)
            ->orderBy('tanggal_transaksi')
            ->orderBy('sumber')
            ->orderBy('sumber_id');
        $fileName = 'laporan-kas-umum-' . ($tahun ?? 'semua') . ($bulan ? '-' . $bulan : '') . '.xlsx';

        return Excel::download(new KasUmumLaporanExport($query), $fileName);
    }

    // Helper Query Filter Laporan agar konsisten untuk Halaman, PDF, dan Excel
    private function buildLaporanQuery(Request $request): QueryBuilder
    {
        $filters = $request->validate([
            'bulan' => ['nullable', 'integer', 'between:1,12'],
            'tahun_ajaran_id' => ['nullable', 'integer', 'exists:tahun_ajaran,id'],
            'tipe' => ['nullable', Rule::in(['pemasukan', 'pengeluaran'])],
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $bulan = $filters['bulan'] ?? null;
        $selectedTahunAjaranId = $request->filled('tahun_ajaran_id')
            ? (int) $filters['tahun_ajaran_id']
            : (TahunAjaran::activeId() ?? TahunAjaran::query()->orderByDesc('tahun')->value('id'));
        $selectedTahunAjaran = $selectedTahunAjaranId ? TahunAjaran::find($selectedTahunAjaranId) : null;
        $tipe = $filters['tipe'] ?? null;
        $search = trim($filters['search'] ?? '');

        $kodeColumn = \Illuminate\Support\Facades\Schema::hasColumn('kas_umum', 'kode_transaksi') ? 'kode_transaksi'
            : (\Illuminate\Support\Facades\Schema::hasColumn('kas_umum', 'kode_transaki') ? 'kode_transaki' : 'id');
        $kasUmum = DB::table('kas_umum')
            ->selectRaw(
                "'kas_umum' as sumber, id as sumber_id, {$kodeColumn} as kode_transaksi, tipe_transaksi, nominal, tanggal_transaksi, keterangan, NULL as nama_siswa, NULL as nis_siswa, NULL as bulan_spp, NULL as metode_pembayaran"
            );
        $spp = DB::table('transaksi_spp')
            ->leftJoin('siswa', 'transaksi_spp.siswa_id', '=', 'siswa.id')
            ->selectRaw(
                "'spp' as sumber, transaksi_spp.id as sumber_id, NULL as kode_transaksi, 'pemasukan_spp' as tipe_transaksi, transaksi_spp.nominal_bayar as nominal, transaksi_spp.tanggal_bayar as tanggal_transaksi, transaksi_spp.catatan as keterangan, siswa.nama_lengkap as nama_siswa, siswa.NIS as nis_siswa, NULL as bulan_spp, transaksi_spp.metode_pembayaran as metode_pembayaran"
            );
        $query = DB::query()->fromSub($kasUmum->unionAll($spp), 'laporan');

        if (!empty($bulan)) {
            $query->whereMonth('tanggal_transaksi', $bulan);
        }

        if ($selectedTahunAjaran?->tanggal_mulai && $selectedTahunAjaran?->tanggal_selesai) {
            $query->whereBetween('tanggal_transaksi', [
                $selectedTahunAjaran->tanggal_mulai->toDateString(),
                $selectedTahunAjaran->tanggal_selesai->toDateString(),
            ]);
        }

        if ($tipe === 'pemasukan') {
            $query->whereIn('tipe_transaksi', ['pemasukan_non_spp', 'pemasukan_spp']);
        } elseif ($tipe === 'pengeluaran') {
            $query->where('tipe_transaksi', 'pengeluaran');
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $like = '%' . $search . '%';
                $q->where('keterangan', 'like', $like)
                    ->orWhere('kode_transaksi', 'like', $like)
                    ->orWhere('nama_siswa', 'like', $like)
                    ->orWhere('nis_siswa', 'like', $like)
                    ->orWhere('sumber_id', 'like', $like);
            });
        }

        return $query;
    }

    // Helper Private Method agar kode simpan tidak menulis ulang (DRY principle)
    private function storeTransaksi(Request $request, $tipe, $prefixKode, $routeRedirect)
    {
        $request->validate([
            'nominal' => 'required|numeric|min:0.01',
            'tanggal_transaksi' => 'required|date',
            'keterangan' => 'nullable|string|max:5000',
            'bukti_transaksi' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $buktiPath = null;
        if ($request->hasFile('bukti_transaksi')) {
            $folder = $tipe === 'pengeluaran' ? 'bukti-pengeluaran' : 'bukti-pemasukan';
            $buktiPath = $request->file('bukti_transaksi')->store($folder, 'public');
        }

        $tahunAjaran = DB::table('tahun_ajaran')->where('is_active', true)->first();
        $tahunAjaranId = $tahunAjaran?->id ?? 1;
        $tanggalKode = Carbon::parse($request->tanggal_transaksi)->format('Ymd');
        $kodePrefix = 'TRX-TA' . $tahunAjaranId . '-' . $tanggalKode . '-';

        $lastSequence = KasUmum::where('kode_transaksi', 'like', $kodePrefix . '%')
            ->pluck('kode_transaksi')
            ->map(function ($kode) use ($kodePrefix) {
                $suffix = substr((string) $kode, strlen($kodePrefix));
                return ctype_digit($suffix) ? (int) $suffix : 0;
            })
            ->max();

        $sequence = ((int) $lastSequence) + 1;
        $kodeTransaksi = $kodePrefix . str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);

        KasUmum::create([
            'kode_transaksi' => $kodeTransaksi,
            'bendahara_id' => Auth::id() ?? 1,
            'tipe_transaksi' => $tipe,
            'nominal' => $request->nominal,
            'keterangan' => $request->keterangan,
            'bukti_transaksi' => $buktiPath,
            'tanggal_transaksi' => $request->tanggal_transaksi,
        ]);

        return redirect()->route($routeRedirect)->with('success', 'Data berhasil disimpan!');
    }

    private function updateTransaksi(Request $request, KasUmum $transaksi, string $tipe, string $routeRedirect)
    {
        abort_unless($transaksi->tipe_transaksi === $tipe, 404);

        $validated = $request->validate([
            'nominal' => ['required', 'numeric', 'min:0.01'],
            'tanggal_transaksi' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:5000'],
            'bukti_transaksi' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        if ($request->hasFile('bukti_transaksi')) {
            if ($transaksi->bukti_transaksi) {
                Storage::disk('public')->delete($transaksi->bukti_transaksi);
            }
            $folder = $tipe === 'pengeluaran' ? 'bukti-pengeluaran' : 'bukti-pemasukan';
            $validated['bukti_transaksi'] = $request->file('bukti_transaksi')->store($folder, 'public');
        }

        $transaksi->update($validated);

        return redirect()->route($routeRedirect, $request->query())->with('success', 'Data berhasil diperbarui!');
    }

    private function deleteTransaksi(KasUmum $transaksi, string $tipe, string $routeRedirect)
    {
        abort_unless($transaksi->tipe_transaksi === $tipe, 404);

        if ($transaksi->bukti_transaksi) {
            Storage::disk('public')->delete($transaksi->bukti_transaksi);
        }
        $transaksi->delete();

        return redirect()->route($routeRedirect)->with('success', 'Data berhasil dihapus!');
    }

    private function months(): array
    {
        return [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
    }


    public function bulkDeletePemasukan(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct'],
        ]);
        $ids = collect($validated['ids'])->map(fn ($id) => (int) $id)->unique()->values();
        $items = \App\Models\KasUmum::whereIn('id', $ids)->where('tipe_transaksi', 'pemasukan_non_spp')->get();
        $deleted = 0;
        foreach ($items as $trx) {
            if ($trx->bukti_transaksi) { \Illuminate\Support\Facades\Storage::disk('public')->delete($trx->bukti_transaksi); }
            $trx->delete();
            $deleted++;
        }
        return redirect()->route('bendahara.transaksi.pemasukan')->with('success', $deleted . ' transaksi pemasukan berhasil dihapus.');
    }

    public function bulkDeletePengeluaran(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct'],
        ]);
        $ids = collect($validated['ids'])->map(fn ($id) => (int) $id)->unique()->values();
        $items = \App\Models\KasUmum::whereIn('id', $ids)->where('tipe_transaksi', 'pengeluaran')->get();
        $deleted = 0;
        foreach ($items as $trx) {
            if ($trx->bukti_transaksi) { \Illuminate\Support\Facades\Storage::disk('public')->delete($trx->bukti_transaksi); }
            $trx->delete();
            $deleted++;
        }
        return redirect()->route('bendahara.transaksi.pengeluaran')->with('success', $deleted . ' transaksi pengeluaran berhasil dihapus.');
    }

}

