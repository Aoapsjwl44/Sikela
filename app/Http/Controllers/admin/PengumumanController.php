<?php

namespace App\Http\Controllers\admin;

use App\Exports\PengumumanExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PengumumanRequest;
use App\Models\Pengumuman;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class PengumumanController extends Controller
{
    private function filteredQuery(Request $request): Builder
    {
        $query = Pengumuman::query()->with(['creator', 'updater']);

        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $kategori = (string) $request->query('kategori', '');
        $prioritas = (string) $request->query('prioritas', '');
        $target = (string) $request->query('target_audiens', '');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('ringkasan', 'like', "%{$q}%")
                    ->orWhere('isi', 'like', "%{$q}%");
            });
        }

        if ($status !== '') {
            $now = now();
            if ($status === 'draft') {
                $query->where('status', 'draft');
            } elseif ($status === 'arsip') {
                $query->where('status', 'arsip');
            } elseif ($status === 'terjadwal') {
                $query->where('status', 'terjadwal')->where(function ($q2) use ($now) {
                    $q2->whereNull('tanggal_terbit')->orWhere('tanggal_terbit', '>', $now);
                })->where(function ($q2) use ($now) {
                    $q2->whereNull('tanggal_berakhir')->orWhere('tanggal_berakhir', '>=', $now);
                });
            } elseif ($status === 'terbit') {
                $query->where(function ($q2) use ($now) {
                    $q2->where('status', 'terbit')
                        ->orWhere(function ($q3) use ($now) {
                            $q3->where('status', 'terjadwal')->whereNotNull('tanggal_terbit')->where('tanggal_terbit', '<=', $now);
                        });
                })->where(function ($q2) use ($now) {
                    $q2->whereNull('tanggal_berakhir')->orWhere('tanggal_berakhir', '>=', $now);
                });
            } elseif ($status === 'kedaluwarsa') {
                $query->whereIn('status', ['terbit', 'terjadwal'])->whereNotNull('tanggal_berakhir')->where('tanggal_berakhir', '<', $now);
            }
        }

        if ($kategori !== '') {
            $query->where('kategori', $kategori);
        }

        if ($prioritas !== '') {
            $query->where('prioritas', $prioritas);
        }

        if ($target !== '') {
            $query->where('target_audiens', $target);
        }

        return $query
            ->orderByDesc('is_pinned')
            ->orderByRaw("CASE WHEN status = 'terjadwal' THEN 0 ELSE 1 END")
            ->orderByDesc('tanggal_terbit')
            ->orderByDesc('created_at');
    }

    public function index(Request $request): View
    {
        $this->ensureAdmin($request);

        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $kategori = (string) $request->query('kategori', '');
        $prioritas = (string) $request->query('prioritas', '');
        $target = (string) $request->query('target_audiens', '');

        $pengumuman = $this->filteredQuery($request)->paginate(10)->withQueryString();

        $stats = [
            'total' => Pengumuman::count(),
            'terbit' => Pengumuman::published()->count(),
            'draft' => Pengumuman::where('status', 'draft')->count(),
            'terjadwal' => Pengumuman::where('status', 'terjadwal')
                ->where(function ($q2) {
                    $q2->whereNull('tanggal_terbit')->orWhere('tanggal_terbit', '>', now());
                })
                ->count(),
        ];

        $kategoriOptions = Pengumuman::query()->whereNotNull('kategori')->where('kategori', '!=', '')->distinct()->orderBy('kategori')->pluck('kategori');

        return view('pages.admin.pengumuman.index', compact('pengumuman', 'stats', 'kategoriOptions', 'q', 'status', 'kategori', 'prioritas', 'target'));
    }

    public function exportExcel(Request $request)
    {
        $this->ensureAdmin($request);

        return Excel::download(new PengumumanExport($this->filteredQuery($request)), 'data-pengumuman-' . now()->format('Ymd-His') . '.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $this->ensureAdmin($request);
        $items = $this->filteredQuery($request)->get();

        $pdf = Pdf::loadView('pages.admin.pengumuman.export-pdf', [
            'items' => $items,
            'filters' => $request->only(['q', 'status', 'kategori', 'prioritas', 'target_audiens']),
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('data-pengumuman-' . now()->format('Ymd-His') . '.pdf');
    }

    public function store(PengumumanRequest $request): RedirectResponse
    {
        $data = $this->payload($request);
        $data['created_by'] = $request->user()->id;
        $data['updated_by'] = $request->user()->id;
        $data['slug'] = Pengumuman::makeUniqueSlug($data['judul']);

        if ($request->hasFile('lampiran')) {
            [$path, $name] = $this->storeLampiran($request);
            $data['lampiran_path'] = $path;
            $data['lampiran_nama'] = $name;
        }

        Pengumuman::create($data);

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil dibuat.');
    }

    public function show(Request $request, Pengumuman $pengumuman): View
    {
        $this->ensureAdmin($request);
        $pengumuman->load(['creator', 'updater']);

        return view('pages.admin.pengumuman.show', compact('pengumuman'));
    }

    public function update(PengumumanRequest $request, Pengumuman $pengumuman): RedirectResponse
    {
        $data = $this->payload($request);
        $data['updated_by'] = $request->user()->id;
        if ($pengumuman->judul !== $data['judul']) {
            $data['slug'] = Pengumuman::makeUniqueSlug($data['judul'], $pengumuman->id);
        }

        if ($request->boolean('hapus_lampiran') && $pengumuman->lampiran_path) {
            Storage::disk('public')->delete($pengumuman->lampiran_path);
            $data['lampiran_path'] = null;
            $data['lampiran_nama'] = null;
        }

        if ($request->hasFile('lampiran')) {
            if ($pengumuman->lampiran_path) {
                Storage::disk('public')->delete($pengumuman->lampiran_path);
            }
            [$path, $name] = $this->storeLampiran($request);
            $data['lampiran_path'] = $path;
            $data['lampiran_nama'] = $name;
        }

        $pengumuman->update($data);

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Request $request, Pengumuman $pengumuman): RedirectResponse
    {
        $this->ensureAdmin($request);
        if ($pengumuman->lampiran_path) {
            Storage::disk('public')->delete($pengumuman->lampiran_path);
        }
        $pengumuman->delete();

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function payload(PengumumanRequest $request): array
    {
        $data = $request->validated();
        unset($data['lampiran'], $data['hapus_lampiran']);

        $status = $data['status'];
        $tanggalTerbit = $data['tanggal_terbit'] ?? null;

        // Pengumuman terbit/terjadwal wajib punya tanggal terbit agar filter status tetap konsisten.
        if (in_array($status, ['terbit', 'terjadwal'], true) && empty($tanggalTerbit)) {
            $data['tanggal_terbit'] = now();
        }

        $data['is_pinned'] = $request->boolean('is_pinned');
        $data['ringkasan'] = $data['ringkasan'] ?: null;
        $data['kategori'] = $data['kategori'] ?: 'Umum';

        return $data;
    }

    private function storeLampiran(PengumumanRequest $request): array
    {
        $file = $request->file('lampiran');
        $name = $file->getClientOriginalName();
        $path = $file->store('pengumuman-lampiran', 'public');

        return [$path, $name];
    }

    private function ensureAdmin(Request $request): void
    {
        $user = $request->user();
        abort_unless($user && $user->role === 'admin', 403);
    }
}
