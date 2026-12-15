<?php

namespace App\Http\Controllers\admin;

use App\Exports\GuruExport;
use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Services\ActivityLogService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class GuruController extends Controller
{
    public function index()
    {
        $guru = Guru::all();

        return view('pages.admin.guru.index', compact('guru'));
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

        if ($request->filled('jenis_kelamin')) {
            $query->where('jk', $request->jenis_kelamin);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $sort = $request->input('sort', 'nama_asc');
        match ($sort) {
            'nama_desc' => $query->orderByDesc('nama'),
            'terbaru' => $query->orderByDesc('id'),
            'terlama' => $query->orderBy('id'),
            default => $query->orderBy('nama'),
        };

        return $query;
    }

    public function exportExcel(Request $request)
    {
        $filename = 'data-guru-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(new GuruExport($this->filteredQuery($request)), $filename);
    }

    public function exportPdf(Request $request)
    {
        $items = $this->filteredQuery($request)->get();
        $filters = $request->only(['q', 'jenis_kelamin', 'status']);

        $pdf = Pdf::loadView('pages.admin.guru.export-pdf', [
            'items' => $items,
            'filters' => $filters,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('data-guru-' . now()->format('Ymd-His') . '.pdf');
    }

    public function store(Request $request)
    {
        $guru = Guru::create($request->all());
        app(ActivityLogService::class)->record('data_master', 'create', 'Menambahkan data guru '.$guru->nama.'.', $guru, ['nip' => $guru->nip], $request);

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);
        $guru->update($request->all());
        app(ActivityLogService::class)->record('data_master', 'update', 'Memperbarui data guru '.$guru->nama.'.', $guru, ['nip' => $guru->nip], $request);

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);
        $name = $guru->nama;
        $metadata = ['nip' => $guru->nip];
        $guru->delete();

        app(ActivityLogService::class)->record('data_master', 'delete', 'Menghapus data guru '.$name.'.', null, $metadata, $request);

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil dihapus.');
    }

    public function downloadTemplate()
    {
        $headers = ['nip', 'nama', 'jk', 'telepon', 'tempat_lahir', 'tgl_lahir', 'status', 'alamat'];
        $example = ['1987654321', 'Nama Guru', 'Laki-laki', '08123456789', 'Padang', '1990-01-01', 'Aktif', 'Alamat guru'];
        return Excel::download(new class($headers,$example) implements \Maatwebsite\Excel\Concerns\FromArray,\Maatwebsite\Excel\Concerns\ShouldAutoSize,\Maatwebsite\Excel\Concerns\WithHeadings,\Maatwebsite\Excel\Concerns\WithStyles {
            public function __construct(private array $h, private array $e) {}
            public function array(): array { return [$this->e]; }
            public function headings(): array { return $this->h; }
            public function styles(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet): array { return [1=>['font'=>['bold'=>true]]]; }
        }, 'template-import-guru.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate(['file' => ['required','file','mimes:xlsx,xls,csv','max:5120']]);
        try { $sheets = Excel::toArray([], $request->file('file')); } catch (\Throwable $e) { return back()->with('error','File tidak dapat dibaca. Pastikan format Excel/CSV valid.'); }
        $rows = $sheets[0] ?? [];
        if (count($rows) < 2) return back()->with('error','File kosong atau tidak memiliki baris data.');
        $headerMap = [];
        foreach (($rows[0] ?? []) as $idx => $value) { $key = str_replace([' ','-'],'_',strtolower(trim((string)$value))); if ($key !== '') $headerMap[$key] = $idx; }
        $required = ['nama','jk','status'];
        $missing = array_values(array_diff($required, array_keys($headerMap)));
        if (!empty($missing)) return back()->with('error','Header wajib tidak ditemukan: '.implode(', ',$missing).'. Gunakan template import.');

        $errors=[]; $valid=[]; $seenNip=[];
        for ($i=1; $i<count($rows); $i++) {
            $row=$rows[$i];
            if (!is_array($row) || collect($row)->filter(fn($v)=>trim((string)$v)!=='')->isEmpty()) continue;
            $line=$i+1;
            $get=function(string $k) use($row,$headerMap){ $idx=$headerMap[$k]??null; return $idx===null?'':trim((string)($row[$idx]??'')); };
            $data=[
                'nip'=>$get('nip') ?: null,
                'nama'=>$get('nama'),
                'jk'=>$get('jk'),
                'telepon'=>$get('telepon') ?: null,
                'tempat_Lahir'=>$get('tempat_lahir') ?: null,
                'tgl_Lahir'=>$get('tgl_lahir') ?: null,
                'status'=>$get('status'),
                'alamat'=>$get('alamat') ?: null,
            ];
            $v = Validator::make($data,[
                'nip'=>['nullable','string','max:50'],
                'nama'=>['required','string','max:255'],
                'jk'=>['required','in:Laki-laki,Perempuan'],
                'telepon'=>['nullable','string','max:30'],
                'tempat_Lahir'=>['nullable','string','max:100'],
                'tgl_Lahir'=>['nullable','date'],
                'status'=>['required','in:Aktif,Nonaktif'],
                'alamat'=>['nullable','string'],
            ]);
            if ($v->fails()) { $errors[]="Baris {$line}: ".implode(' ',$v->errors()->all()); continue; }
            if (!empty($data['nip'])) {
                if (isset($seenNip[$data['nip']])) { $errors[]="Baris {$line}: NIP {$data['nip']} duplikat di dalam file."; continue; }
                $seenNip[$data['nip']] = true;
                if (Guru::where('nip',$data['nip'])->exists()) { $errors[]="Baris {$line}: NIP {$data['nip']} sudah terdaftar."; continue; }
            }
            $valid[]=$data;
        }
        if (!empty($errors)) return back()->with('error','Import dibatalkan. Tidak ada data yang disimpan.')->with('import_errors',$errors);
        if (empty($valid)) return back()->with('error','Tidak ada baris data valid yang ditemukan.');
        DB::transaction(function() use($valid){ foreach($valid as $row){ Guru::create($row); } });
        app(ActivityLogService::class)->record('data_master','create','Import data guru: '.count($valid).' baris berhasil.',null,['jumlah'=>count($valid)],$request);
        return redirect()->route('admin.guru.index')->with('success','Import berhasil. '.count($valid).' data guru ditambahkan.');
    }
}

