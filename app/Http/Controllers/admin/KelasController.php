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
    public function index()
    {
        $kelas = Kelas::with(['siswa', 'tahunAjaran'])->orderBy('tingkat_kelas')->orderBy('nama_kelas')->get();
        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun')->get();

        return view('pages.admin.kelas.index', compact('kelas', 'tahunAjarans'));
    }

    private function filteredQuery(Request $request): Builder
    {
        $query = Kelas::query()->with(['tahunAjaran'])->withCount('siswa');

        if ($request->filled('q')) {
            $q = trim((string) $request->q);
            $query->where(function (Builder $sub) use ($q) {
                $sub->where('nama_kelas', 'like', "%{$q}%")
                    ->orWhere('tingkat_kelas', 'like', "%{$q}%")
                    ->orWhere('tahun_ajaran', 'like', "%{$q}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tingkat_kelas')) {
            $query->where('tingkat_kelas', $request->tingkat_kelas);
        }

        return $query->orderBy('tingkat_kelas')->orderBy('nama_kelas');
    }

    public function exportExcel(Request $request)
    {
        $filename = 'data-kelas-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(new KelasExport($this->filteredQuery($request)), $filename);
    }

    public function exportPdf(Request $request)
    {
        $items = $this->filteredQuery($request)->get();
        $filters = $request->only(['q', 'status', 'tingkat_kelas']);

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
            'nama_kelas' => 'required|string|max:100',
            'tingkat_kelas' => 'required|string|max:10',
            'tahun_ajaran_id' => 'nullable|exists:tahun_ajaran,id',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        $tahunAjaran = null;
        if (! empty($validated['tahun_ajaran_id'])) {
            $tahunAjaran = TahunAjaran::find($validated['tahun_ajaran_id']);
        } else {
            $tahunAjaran = TahunAjaran::where('is_active', true)->first();
        }

        $kelas = Kelas::create([
            'nama_kelas' => $validated['nama_kelas'],
            'tingkat_kelas' => $validated['tingkat_kelas'],
            'tahun_ajaran_id' => $tahunAjaran?->id,
            'tahun_ajaran' => $tahunAjaran?->tahun ?? ($request->input('tahun_ajaran') ?: '-'),
            'status' => $validated['status'],
        ]);

        app(ActivityLogService::class)->record('data_master', 'create', 'Menambahkan data kelas '.$kelas->nama_kelas.'.', $kelas, ['tingkat' => $kelas->tingkat_kelas, 'status' => $kelas->status], $request);

        return redirect()->route('admin.kelas.index')->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:100',
            'tingkat_kelas' => 'required|string|max:10',
            'tahun_ajaran_id' => 'nullable|exists:tahun_ajaran,id',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        $tahunAjaran = ! empty($validated['tahun_ajaran_id']) ? TahunAjaran::find($validated['tahun_ajaran_id']) : null;

        $kelas->update([
            'nama_kelas' => $validated['nama_kelas'],
            'tingkat_kelas' => $validated['tingkat_kelas'],
            'tahun_ajaran_id' => $tahunAjaran?->id,
            'tahun_ajaran' => $tahunAjaran?->tahun ?? $kelas->tahun_ajaran,
            'status' => $validated['status'],
        ]);

        app(ActivityLogService::class)->record('data_master', 'update', 'Memperbarui data kelas '.$kelas->nama_kelas.'.', $kelas, ['tingkat' => $kelas->tingkat_kelas, 'status' => $kelas->status], $request);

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
        $headers = ['nama_kelas','tingkat_kelas','tahun_ajaran','status'];
        $example = ['X-A','X','2025/2026','Aktif'];
        return Excel::download(new class($headers,$example) implements \Maatwebsite\Excel\Concerns\FromArray,\Maatwebsite\Excel\Concerns\ShouldAutoSize,\Maatwebsite\Excel\Concerns\WithHeadings,\Maatwebsite\Excel\Concerns\WithStyles {
            public function __construct(private array $h, private array $e) {}
            public function array(): array { return [$this->e]; }
            public function headings(): array { return $this->h; }
            public function styles(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet): array { return [1=>['font'=>['bold'=>true]]]; }
        }, 'template-import-kelas.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate(['file'=>['required','file','mimes:xlsx,xls,csv','max:5120']]);
        try { $sheets = Excel::toArray([], $request->file('file')); } catch (\Throwable $e) { return back()->with('error','File tidak dapat dibaca. Pastikan format Excel/CSV valid.'); }
        $rows = $sheets[0] ?? [];
        if (count($rows) < 2) return back()->with('error','File kosong atau tidak memiliki baris data.');
        $headerMap=[];
        foreach (($rows[0] ?? []) as $idx=>$value){ $key=str_replace([' ','-'],'_',strtolower(trim((string)$value))); if($key!=='') $headerMap[$key]=$idx; }
        $required=['nama_kelas','tingkat_kelas','status'];
        $missing=array_values(array_diff($required,array_keys($headerMap)));
        if(!empty($missing)) return back()->with('error','Header wajib tidak ditemukan: '.implode(', ',$missing).'. Gunakan template import.');

        $errors=[]; $valid=[]; $seen=[];
        for($i=1;$i<count($rows);$i++){
            $row=$rows[$i];
            if(!is_array($row) || collect($row)->filter(fn($v)=>trim((string)$v)!=='')->isEmpty()) continue;
            $line=$i+1;
            $get=function(string $k) use($row,$headerMap){ $idx=$headerMap[$k]??null; return $idx===null?'':trim((string)($row[$idx]??'')); };
            $data=[
                'nama_kelas'=>$get('nama_kelas'),
                'tingkat_kelas'=>$get('tingkat_kelas'),
                'tahun_ajaran'=>$get('tahun_ajaran') ?: null,
                'status'=>$get('status'),
            ];
            $v=Validator::make($data,[
                'nama_kelas'=>['required','string','max:100'],
                'tingkat_kelas'=>['required','string','max:10'],
                'tahun_ajaran'=>['nullable','string','max:20'],
                'status'=>['required','in:Aktif,Nonaktif'],
            ]);
            if($v->fails()){ $errors[]="Baris {$line}: ".implode(' ',$v->errors()->all()); continue; }
            $dupKey=strtolower($data['nama_kelas'].'|'.$data['tingkat_kelas'].'|'.($data['tahun_ajaran']??''));
            if(isset($seen[$dupKey])){ $errors[]="Baris {$line}: kombinasi kelas/tingkat/tahun ajaran duplikat di file."; continue; }
            $seen[$dupKey]=true;
            $ta = $data['tahun_ajaran'] ? TahunAjaran::where('tahun',$data['tahun_ajaran'])->first() : TahunAjaran::where('is_active',true)->first();
            $valid[]=[
                'nama_kelas'=>$data['nama_kelas'],
                'tingkat_kelas'=>$data['tingkat_kelas'],
                'tahun_ajaran_id'=>$ta?->id,
                'tahun_ajaran'=>$ta?->tahun ?? ($data['tahun_ajaran'] ?: '-'),
                'status'=>$data['status'],
            ];
        }
        if(!empty($errors)) return back()->with('error','Import dibatalkan. Tidak ada data yang disimpan.')->with('import_errors',$errors);
        if(empty($valid)) return back()->with('error','Tidak ada baris data valid yang ditemukan.');
        DB::transaction(function() use($valid){ foreach($valid as $row){ Kelas::create($row); } });
        app(ActivityLogService::class)->record('data_master','create','Import data kelas: '.count($valid).' baris berhasil.',null,['jumlah'=>count($valid)],$request);
        return redirect()->route('admin.kelas.index')->with('success','Import berhasil. '.count($valid).' data kelas ditambahkan.');
    }
}
