<?php

namespace App\Http\Controllers\admin;

use App\Exports\KelasExport;
use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Services\ActivityLogService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun')->get();
        $activeTahunAjaran = $tahunAjarans->firstWhere('is_active', true);
        $selectedTahunAjaranId = $request->filled('tahun_ajaran_id')
            ? (int) $request->input('tahun_ajaran_id')
            : ($activeTahunAjaran?->id);

        $kelasQuery = Kelas::with(['siswa', 'tahunAjaran'])
            ->orderBy('tingkat_kelas')
            ->orderBy('nama_kelas');

        if ($selectedTahunAjaranId) {
            $kelasQuery->where('tahun_ajaran_id', $selectedTahunAjaranId);
        }

        $kelas = $kelasQuery->get();
        $showTingkatColumn = true;

        return view('pages.admin.kelas.index', compact('kelas', 'tahunAjarans', 'showTingkatColumn', 'activeTahunAjaran', 'selectedTahunAjaranId'));
    }

    private static function normalizeLevel(?string $tingkatKelas): ?string
    {
        $level = strtoupper(trim((string) $tingkatKelas));
        return in_array($level, ['X', 'XI', 'XII'], true) ? $level : null;
    }

    private function filteredQuery(Request $request): Builder
    {
        $query = Kelas::query()->with(['tahunAjaran'])->withCount('siswa');
        $tahunAjaranId = $request->filled('tahun_ajaran_id') ? (int) $request->input('tahun_ajaran_id') : TahunAjaran::activeId();
        if ($tahunAjaranId) {
            $query->where('tahun_ajaran_id', $tahunAjaranId);
        }

        if ($request->filled('q')) {
            $q = trim((string) $request->q);
            $query->where(function (Builder $sub) use ($q) {
                $sub->where('nama_kelas', 'like', "%{$q}%")
                    ->orWhere('tingkat_kelas', 'like', "%{$q}%")
                    ->orWhere('tahun_ajaran', 'like', "%{$q}%");
            });
        }

        return $query->with(['tahunAjaran','jurusan'])->orderBy('tingkat_kelas')->orderBy('nama_kelas');
    }

    public function exportExcel(Request $request)
    {
        $filename = 'data-kelas-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(new KelasExport($this->filteredQuery($request)), $filename);
    }

    public function exportPdf(Request $request)
    {
        $items = $this->filteredQuery($request)->get();
        $filters = $request->only(['q']);

        $pdf = Pdf::loadView('pages.admin.kelas.export-pdf', [
            'items' => $items,
            'filters' => $filters,
            'generatedAt' => now(),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('data-kelas-' . now()->format('Ymd-His') . '.pdf');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => ['required', 'string', 'max:100'],
            'tingkat_kelas' => ['required', 'string', 'in:X,XI,XII'],
            'jurusan_id' => ['nullable', 'integer', 'exists:jurusans,id'],
            'tahun_ajaran_id' => 'nullable|exists:tahun_ajaran,id',
            'status' => 'required|in:Aktif,Nonaktif',
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'tingkat_kelas.required' => 'Tingkat kelas wajib dipilih.',
            'tingkat_kelas.in' => 'Tingkat kelas harus X, XI, atau XII.',
        ]);

        $tingkat = self::normalizeLevel($validated['tingkat_kelas'] ?? null);
        if ($tingkat === null) {
            return back()->withErrors(['tingkat_kelas' => 'Tingkat kelas harus X, XI, atau XII.'])->withInput();
        }

        $tahunAjaran = null;
        if (! empty($validated['tahun_ajaran_id'])) {
            $tahunAjaran = TahunAjaran::find($validated['tahun_ajaran_id']);
        } else {
            $tahunAjaran = TahunAjaran::where('is_active', true)->first();
        }

        $namaKelas = trim((string) $validated['nama_kelas']);
        $stripped = trim((string) preg_replace('/^(XII|XI|X)\s+/i', '', $namaKelas));
        if ($stripped !== '') { $namaKelas = $stripped; }
        $duplicate = Kelas::where('nama_kelas', $namaKelas)
            ->where('tingkat_kelas', $tingkat)
            ->where('tahun_ajaran', $tahunAjaran?->tahun ?? ($request->input('tahun_ajaran') ?: '-'))
            ->exists();
        if ($duplicate) {
            return back()->withErrors(['nama_kelas' => 'Kombinasi nama kelas, tingkat, dan tahun ajaran sudah ada.'])->withInput();
        }

        $kelas = Kelas::create([
            'nama_kelas' => $namaKelas,
            'tingkat_kelas' => $tingkat,
            'jurusan_id' => $validated['jurusan_id'] ?? null,
            'tahun_ajaran_id' => $tahunAjaran?->id,
            'tahun_ajaran' => $tahunAjaran?->tahun ?? ($request->input('tahun_ajaran') ?: '-'),
            'status' => $validated['status'],
        ]);

        app(ActivityLogService::class)->record('data_master', 'create', 'Menambahkan data kelas ' . $kelas->nama_kelas . ' (' . $kelas->tingkat_kelas . ').', $kelas, ['tingkat' => $kelas->tingkat_kelas, 'status' => $kelas->status], $request);

        return redirect()->route('admin.kelas.index')->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        $validated = $request->validate([
            'nama_kelas' => ['required', 'string', 'max:100'],
            'tingkat_kelas' => ['required', 'string', 'in:X,XI,XII'],
            'jurusan_id' => ['nullable', 'integer', 'exists:jurusans,id'],
            'tahun_ajaran_id' => 'nullable|exists:tahun_ajaran,id',
            'status' => 'required|in:Aktif,Nonaktif',
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'tingkat_kelas.required' => 'Tingkat kelas wajib dipilih.',
            'tingkat_kelas.in' => 'Tingkat kelas harus X, XI, atau XII.',
        ]);

        $tingkat = self::normalizeLevel($validated['tingkat_kelas'] ?? null);
        if ($tingkat === null) {
            return back()->withErrors(['tingkat_kelas' => 'Tingkat kelas harus X, XI, atau XII.'])->withInput();
        }

        $tahunAjaran = ! empty($validated['tahun_ajaran_id']) ? TahunAjaran::find($validated['tahun_ajaran_id']) : null;
        $namaKelas = trim((string) $validated['nama_kelas']);
        $stripped = trim((string) preg_replace('/^(XII|XI|X)\s+/i', '', $namaKelas));
        if ($stripped !== '') { $namaKelas = $stripped; }
        $tahunAjaranValue = $tahunAjaran?->tahun ?? $kelas->tahun_ajaran;

        $duplicate = Kelas::where('nama_kelas', $namaKelas)
            ->where('tingkat_kelas', $tingkat)
            ->where('tahun_ajaran', $tahunAjaranValue)
            ->where('id', '!=', $kelas->id)
            ->exists();
        if ($duplicate) {
            return back()->withErrors(['nama_kelas' => 'Kombinasi nama kelas, tingkat, dan tahun ajaran sudah ada.'])->withInput();
        }

        $kelas->update([
            'nama_kelas' => $namaKelas,
            'tingkat_kelas' => $tingkat,
            'jurusan_id' => $validated['jurusan_id'] ?? null,
            'tahun_ajaran_id' => $tahunAjaran?->id,
            'tahun_ajaran' => $tahunAjaranValue,
            'status' => $validated['status'],
        ]);

        app(ActivityLogService::class)->record('data_master', 'update', 'Memperbarui data kelas ' . $kelas->nama_kelas . ' (' . $kelas->tingkat_kelas . ').', $kelas, ['tingkat' => $kelas->tingkat_kelas, 'status' => $kelas->status], $request);

        return redirect()->route('admin.kelas.index')->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        if ($kelas->siswa()->where('status', 'Aktif')->count() > 0) {
            $kelas->update(['status' => 'Nonaktif']);
            app(ActivityLogService::class)->record('data_master', 'update', 'Menonaktifkan kelas '.$kelas->nama_kelas.' karena masih memiliki siswa aktif.', $kelas, ['status' => 'Nonaktif'], $request);

            return redirect()->route('admin.kelas.index')->with('success', 'Kelas masih memiliki siswa aktif, status diubah menjadi Nonaktif.');
        }

        $name = $kelas->nama_kelas;
        $kelas->delete();
        app(ActivityLogService::class)->record('data_master', 'delete', 'Menghapus data kelas '.$name.'.', null, ['nama_kelas' => $name], $request);

        return redirect()->route('admin.kelas.index')->with('success', 'Data kelas berhasil dihapus.');
    }

    public function downloadTemplate()
    {
        $headers = ['nama_kelas', 'tingkat_kelas', 'tahun_ajaran', 'status'];
        $example = ['PPLG 1', 'X', '2025/2026', 'Aktif'];
        return Excel::download(new class($headers, $example) implements \Maatwebsite\Excel\Concerns\FromArray, \Maatwebsite\Excel\Concerns\ShouldAutoSize, \Maatwebsite\Excel\Concerns\WithHeadings, \Maatwebsite\Excel\Concerns\WithStyles {
            public function __construct(private array $h, private array $e) {}
            public function array(): array { return [$this->e]; }
            public function headings(): array { return $this->h; }
            public function styles(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet): array { return [1 => ['font' => ['bold' => true]]]; }
        }, 'template-import-kelas.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120']]);
        try { $sheets = Excel::toArray([], $request->file('file')); } catch (\Throwable $e) { return back()->with('error', 'File tidak dapat dibaca. Pastikan format Excel/CSV valid.'); }
        $rows = $sheets[0] ?? [];
        if (count($rows) < 2) return back()->with('error', 'File kosong atau tidak memiliki baris data.');
        $headerMap = [];
        foreach (($rows[0] ?? []) as $idx => $value) { $key = str_replace([' ', '-'], '_', strtolower(trim((string) $value))); if ($key !== '') $headerMap[$key] = $idx; }
        $required = ['nama_kelas', 'status'];
        $missing = array_values(array_diff($required, array_keys($headerMap)));
        if (!empty($missing)) return back()->with('error', 'Header wajib tidak ditemukan: ' . implode(', ', $missing) . '. Gunakan template import.');

        $errors = []; $valid = []; $seen = [];
        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];
            if (!is_array($row) || collect($row)->filter(fn ($v) => trim((string) $v) !== '')->isEmpty()) continue;
            $line = $i + 1;
            $get = function (string $k) use ($row, $headerMap) { $idx = $headerMap[$k] ?? null; return $idx === null ? '' : trim((string) ($row[$idx] ?? '')); };
            $data = [
                'nama_kelas' => $get('nama_kelas'),
                'tingkat_kelas' => $get('tingkat_kelas'),
                'tahun_ajaran' => $get('tahun_ajaran') ?: null,
                'status' => $get('status'),
            ];

            // Kompatibilitas format lama: "X PPLG 1" (dengan/ tanpa kolom tingkat terpisah).
            if (preg_match('/^(XII|XI|X)\s+(.+)$/i', $data['nama_kelas'], $m)) {
                if ($data['tingkat_kelas'] === '') {
                    $data['tingkat_kelas'] = strtoupper($m[1]);
                }
                $data['nama_kelas'] = trim($m[2]);
            }

            $data['tingkat_kelas'] = strtoupper(trim((string) $data['tingkat_kelas']));

            $v = Validator::make($data, [
                'nama_kelas' => ['required', 'string', 'max:100'],
                'tingkat_kelas' => ['required', 'string', 'in:X,XI,XII'],
            'jurusan_id' => ['nullable', 'integer', 'exists:jurusans,id'],
                'tahun_ajaran' => ['nullable', 'string', 'max:20'],
                'status' => ['required', 'in:Aktif,Nonaktif'],
            ], [
                'tingkat_kelas.required' => 'Tingkat kelas wajib diisi (X, XI, atau XII).',
                'tingkat_kelas.in' => 'Tingkat kelas harus X, XI, atau XII.',
            ]);
            if ($v->fails()) { $errors[] = "Baris {$line}: " . implode(' ', $v->errors()->all()); continue; }
            $dupKey = strtolower($data['nama_kelas'] . '|' . $data['tingkat_kelas'] . '|' . ($data['tahun_ajaran'] ?? ''));
            if (isset($seen[$dupKey])) { $errors[] = "Baris {$line}: kombinasi kelas/tingkat/tahun ajaran duplikat di file."; continue; }
            $seen[$dupKey] = true;
            $ta = $data['tahun_ajaran'] ? TahunAjaran::where('tahun', $data['tahun_ajaran'])->first() : TahunAjaran::where('is_active', true)->first();
            $valid[] = [
                'nama_kelas' => $data['nama_kelas'],
                'tingkat_kelas' => $data['tingkat_kelas'],
                'tahun_ajaran_id' => $ta?->id,
                'tahun_ajaran' => $ta?->tahun ?? ($data['tahun_ajaran'] ?: '-'),
                'status' => $data['status'],
            ];
        }
        if (!empty($errors)) return back()->with('error', 'Import dibatalkan. Tidak ada data yang disimpan.')->with('import_errors', $errors);
        if (empty($valid)) return back()->with('error', 'Tidak ada baris data valid yang ditemukan.');
        DB::transaction(function () use ($valid) { foreach ($valid as $row) { Kelas::create($row); } });
        app(ActivityLogService::class)->record('data_master', 'create', 'Import data kelas: ' . count($valid) . ' baris berhasil.', null, ['jumlah' => count($valid)], $request);
        return redirect()->route('admin.kelas.index')->with('success', 'Import berhasil. ' . count($valid) . ' data kelas ditambahkan.');
    }


    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct'],
        ]);

        $ids = collect($validated['ids'])->map(fn ($id) => (int) $id)->unique()->values();
        $items = \App\Models\Kelas::whereIn('id', $ids)->get();
        $deleted = 0;
        $deactivated = 0;

        foreach ($items as $kelas) {
            if ($kelas->siswa()->where('status', 'Aktif')->count() > 0) {
                $kelas->update(['status' => 'Nonaktif']);
                $deactivated++;
                app(\App\Services\ActivityLogService::class)->record('data_master', 'update', 'Menonaktifkan kelas (massal) '.$kelas->nama_kelas.' karena masih memiliki siswa aktif.', $kelas, ['status' => 'Nonaktif'], $request);
                continue;
            }
            $name = $kelas->nama_kelas;
            $kelas->delete();
            $deleted++;
            app(\App\Services\ActivityLogService::class)->record('data_master', 'delete', 'Menghapus kelas (massal) ' . $name . '.', null, ['nama_kelas' => $name], $request);
        }

        $msg = $deleted . ' kelas dihapus.';
        if ($deactivated > 0) $msg .= ' ' . $deactivated . ' kelas dinonaktifkan karena masih memiliki siswa aktif.';
        return redirect()->route('admin.kelas.index')->with('success', $msg);
    }

}


