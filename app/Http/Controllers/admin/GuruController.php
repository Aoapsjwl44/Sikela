<?php

namespace App\Http\Controllers\admin;

use App\Exports\GuruExport;
use App\Http\Controllers\Controller;
use App\Imports\GuruImport;
use App\Models\Guru;
use App\Models\TahunAjaran;
use App\Services\ActivityLogService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $tahunAjarans = collect();
        $selectedTahunAjaranId = null;

        if (class_exists(TahunAjaran::class)) {
            $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('id')->get();
            $selectedTahunAjaranId = $request->filled('tahun_ajaran_id')
                ? (int) $request->input('tahun_ajaran_id')
                : (int) ($tahunAjarans->firstWhere('is_active', true)?->id ?? $tahunAjarans->first()?->id ?? 0);
        }

        $guru = $this->filteredQuery($request)->get();

        return view('pages.admin.guru.index', compact(
            'guru',
            'tahunAjarans',
            'selectedTahunAjaranId'
        ));
    }

    private function filteredQuery(Request $request): Builder
    {
        $query = Guru::query();

        if ($request->filled('q')) {
            $q = trim((string) $request->q);
            $query->where(function (Builder $sub) use ($q) {
                $sub->where('nama', 'like', "%{$q}%")
                    ->orWhere('nip', 'like', "%{$q}%");
            });
        }

        return $query->orderBy('nama');
    }

    public function exportExcel(Request $request)
    {
        $filename = 'data-guru-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(new GuruExport($this->filteredQuery($request)), $filename);
    }

    public function exportPdf(Request $request)
    {
        $items = $this->filteredQuery($request)->get();
        $filters = $request->only(['q', 'tahun_ajaran_id']);

        $pdf = Pdf::loadView('pages.admin.guru.export-pdf', [
            'items' => $items,
            'filters' => $filters,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('data-guru-' . now()->format('Ymd-His') . '.pdf');
    }

    private function guruPayload(Request $request): array
    {
        $data = $request->validate([
            'nip' => ['nullable', 'string', 'max:30'],
            'nama' => ['required', 'string', 'max:150'],
            'jk' => ['required', 'in:Laki-laki,Perempuan'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'telp' => ['nullable', 'string', 'max:20'],
            'tempat_Lahir' => ['nullable', 'string', 'max:100'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tempatLahir' => ['nullable', 'string', 'max:100'],
            'tgl_lhr' => ['nullable', 'date'],
            'tgl_lahir' => ['nullable', 'date'],
            'tglLahir' => ['nullable', 'date'],
            'status' => ['required', 'in:Aktif,Nonaktif'],
            'alamat' => ['nullable', 'string'],
        ]);

        return [
            'nip' => $data['nip'] ?? null,
            'nama' => $data['nama'],
            'jk' => $data['jk'],
            'telepon' => $data['telepon'] ?? $data['telp'] ?? null,
            'tempat_Lahir' => $data['tempat_Lahir'] ?? $data['tempat_lahir'] ?? $data['tempatLahir'] ?? null,
            'tgl_lhr' => $data['tgl_lhr'] ?? $data['tgl_lahir'] ?? $data['tglLahir'] ?? null,
            'status' => $data['status'],
            'alamat' => $data['alamat'] ?? null,
        ];
    }

    public function store(Request $request)
    {
        $guru = Guru::create($this->guruPayload($request));
        app(ActivityLogService::class)->record(
            'data_master',
            'create',
            'Menambahkan data guru ' . $guru->nama . '.',
            $guru,
            ['nip' => $guru->nip],
            $request
        );

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);
        $guru->update($this->guruPayload($request));
        app(ActivityLogService::class)->record(
            'data_master',
            'update',
            'Memperbarui data guru ' . $guru->nama . '.',
            $guru,
            ['nip' => $guru->nip],
            $request
        );

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);
        $name = $guru->nama;
        $metadata = ['nip' => $guru->nip];
        $guru->delete();

        app(ActivityLogService::class)->record(
            'data_master',
            'delete',
            'Menghapus data guru ' . $name . '.',
            null,
            $metadata,
            $request
        );

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil dihapus.');
    }

    public function downloadTemplate()
    {
        $headers = ['nip', 'nama', 'jk', 'telepon', 'tempat_lahir', 'tgl_lahir', 'status', 'alamat'];
        $example = ['1987654321', 'Nama Guru', 'Laki-laki', '08123456789', 'Padang', '1990-01-01', 'Aktif', 'Alamat guru'];

        return Excel::download(
            new class($headers, $example) implements \Maatwebsite\Excel\Concerns\FromArray, \Maatwebsite\Excel\Concerns\ShouldAutoSize, \Maatwebsite\Excel\Concerns\WithHeadings, \Maatwebsite\Excel\Concerns\WithStyles {
                public function __construct(private array $h, private array $e) {}
                public function array(): array { return [$this->e]; }
                public function headings(): array { return $this->h; }
                public function styles(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet): array { return [1 => ['font' => ['bold' => true]]]; }
            },
            'template-import-guru.xlsx'
        );
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ]);

        $import = new GuruImport();

        try {
            Excel::import($import, $request->file('file'));
        } catch (\Throwable $e) {
            return back()->with('error', 'File tidak dapat dibaca. Pastikan format Excel/CSV valid.');
        }

        if (! empty($import->errors)) {
            return back()
                ->with('error', 'Import dibatalkan. Tidak ada data yang disimpan.')
                ->with('import_errors', $import->errors);
        }

        app(ActivityLogService::class)->record(
            'data_master',
            'create',
            'Import data guru: ' . $import->importedCount . ' baris berhasil.',
            null,
            ['jumlah' => $import->importedCount],
            $request
        );

        return redirect()->route('admin.guru.index')
            ->with('success', 'Import berhasil. ' . $import->importedCount . ' data guru ditambahkan.');
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct'],
        ]);

        $ids = collect($validated['ids'])->map(fn ($id) => (int) $id)->unique()->values();
        $items = Guru::whereIn('id', $ids)->get();
        $deleted = 0;
        foreach ($items as $guru) {
            $name = $guru->nama;
            $metadata = ['nip' => $guru->nip];
            $guru->delete();
            $deleted++;
            app(ActivityLogService::class)->record('data_master', 'delete', 'Menghapus data guru (massal) ' . $name . '.', null, $metadata, $request);
        }

        return redirect()->route('admin.guru.index')->with('success', $deleted . ' data guru berhasil dihapus.');
    }
}