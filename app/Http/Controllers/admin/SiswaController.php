<?php

namespace App\Http\Controllers\admin;

use App\Exports\SiswaExport;
use App\Http\Controllers\Controller;
use App\Imports\SiswaImport;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TingkatKelas;
use App\Models\User;
use App\Services\ActivityLogService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::with(['kelas', 'tingkat'])->get();
        $kelas = Kelas::all();
        $tingkatKelas = TingkatKelas::all();

        return view('pages.admin.siswa.index', compact('siswas', 'kelas', 'tingkatKelas'));
    }

    private function filteredQuery(Request $request): Builder
    {
        $query = Siswa::query()->with(['kelas', 'tingkat', 'tahunAjaran']);

        if ($request->filled('q')) {
            $q = trim((string) $request->q);
            $query->where(function (Builder $sub) use ($q) {
                $sub->where('nama_lengkap', 'like', "%{$q}%")
                    ->orWhere('NISN', 'like', "%{$q}%")
                    ->orWhere('NIS', 'like', "%{$q}%")
                    ->orWhere('username', 'like', "%{$q}%")
                    ->orWhere('nama_wali', 'like', "%{$q}%");
            });
        }

        return $query->orderBy('nama_lengkap');
    }

    public function exportExcel(Request $request)
    {
        $filename = 'data-siswa-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(new SiswaExport($this->filteredQuery($request)), $filename);
    }

    public function exportPdf(Request $request)
    {
        $items = $this->filteredQuery($request)->get();
        $filters = $request->only(['q']);

        $pdf = Pdf::loadView('pages.admin.siswa.export-pdf', [
            'items' => $items,
            'filters' => $filters,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('data-siswa-' . now()->format('Ymd-His') . '.pdf');
    }

    private function mapUserStatus(string $siswaStatus): string
    {
        return strtolower($siswaStatus) === 'aktif' ? 'aktif' : 'nonaktif';
    }

    private function makeUniqueEmail(string $username): string
    {
        $base = preg_replace('/[^a-zA-Z0-9._-]/', '', $username) ?: 'siswa';
        $email = $base . '@siswa.gmail.com';
        $counter = 1;

        while (User::where('email', $email)->exists()) {
            $email = $base . $counter . '@siswa.gmail.com';
            $counter++;
        }

        return $email;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'NISN' => 'required|digits:10|unique:siswa,NISN',
            'NIS' => 'required|string|unique:siswa,NIS',
            'nama_lengkap' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'max:100',
                'alpha_dash',
                Rule::unique('users', 'username'),
                Rule::unique('siswa', 'username'),
            ],
            'password' => ['nullable', 'string', 'min:6'],
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'kelas_id' => 'required|exists:kelas,id',
            'tingkat_id' => 'required|exists:tingkat_kelas,id',
            'tahun_masuk' => 'required|digits:4',
            'nama_wali' => 'required|string|max:255',
            'status' => 'required|in:Aktif,Nonaktif,Lulus,Pindah',
        ]);

        $plainPassword = ! empty($validated['password'])
            ? $validated['password']
            : $validated['NIS'];

        $siswa = DB::transaction(function () use ($validated, $request, $plainPassword) {
            $user = User::create([
                'name' => $validated['nama_lengkap'],
                'username' => $validated['username'],
                'email' => $this->makeUniqueEmail($validated['username']),
                'password' => $plainPassword, // Otomatis di-hash oleh cast 'password' => 'hashed' di model User
                'role' => 'siswa',
                'status' => $this->mapUserStatus($validated['status']),
            ]);

            return Siswa::create([
                'user_id' => $user->id,
                'tingkat_id' => $validated['tingkat_id'],
                'username' => $validated['username'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'NIS' => $validated['NIS'],
                'NISN' => $validated['NISN'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'kelas_id' => $validated['kelas_id'],
                'tahun_masuk' => $validated['tahun_masuk'],
                'nama_wali' => $validated['nama_wali'],
                'no_hp_wali' => $request->no_hp_wali,
                'status' => $validated['status'],
                'kategori_keringanan' => $request->kategori_keringanan ?? 'Reguler',
            ]);
        });

        app(ActivityLogService::class)->record(
            'data_master',
            'create',
            'Menambahkan data & akun siswa ' . $siswa->nama_lengkap . '.',
            $siswa,
            ['nis' => $siswa->NIS, 'status' => $siswa->status],
            $request
        );

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa dan akun login berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $validated = $request->validate([
            'NISN' => 'required|digits:10|unique:siswa,NISN,' . $id,
            'NIS' => 'required|string|unique:siswa,NIS,' . $id,
            'nama_lengkap' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'max:100',
                'alpha_dash',
                Rule::unique('siswa', 'username')->ignore($siswa->id),
                Rule::unique('users', 'username')->ignore($siswa->user_id),
            ],
            'password' => ['nullable', 'string', 'min:6'],
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'kelas_id' => 'required|exists:kelas,id',
            'tingkat_id' => 'required|exists:tingkat_kelas,id',
            'tahun_masuk' => 'required|digits:4',
            'nama_wali' => 'required|string|max:255',
            'status' => 'required|in:Aktif,Nonaktif,Lulus,Pindah',
        ]);

        DB::transaction(function () use ($request, $validated, $siswa) {
            $siswa->update([
                'tingkat_id' => $validated['tingkat_id'],
                'username' => $validated['username'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'NIS' => $validated['NIS'],
                'NISN' => $validated['NISN'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'kelas_id' => $validated['kelas_id'],
                'tahun_masuk' => $validated['tahun_masuk'],
                'nama_wali' => $validated['nama_wali'],
                'no_hp_wali' => $request->no_hp_wali,
                'status' => $validated['status'],
                'kategori_keringanan' => $request->kategori_keringanan ?? $siswa->kategori_keringanan ?? 'Reguler',
            ]);

            if ($siswa->user_id && (int) $siswa->user_id !== 1) {
                $user = User::find($siswa->user_id);
                if ($user) {
                    $userData = [
                        'name' => $validated['nama_lengkap'],
                        'username' => $validated['username'],
                        'role' => 'siswa',
                        'status' => $this->mapUserStatus($validated['status']),
                    ];

                    if (! empty($validated['password'])) {
                        $userData['password'] = $validated['password'];
                    }

                    $user->update($userData);
                }
            }
        });

        app(ActivityLogService::class)->record(
            'data_master',
            'update',
            'Memperbarui data siswa ' . $siswa->nama_lengkap . '.',
            $siswa,
            ['nis' => $siswa->NIS, 'status' => $siswa->status],
            $request
        );

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        $name = $siswa->nama_lengkap;
        $metadata = ['nis' => $siswa->NIS, 'status' => $siswa->status];
        $linkedUserId = $siswa->user_id;

        DB::transaction(function () use ($siswa, $linkedUserId) {
            $siswa->delete();

            if ($linkedUserId && (int) $linkedUserId !== 1) {
                User::where('id', $linkedUserId)->where('role', 'siswa')->delete();
            }
        });

        app(ActivityLogService::class)->record(
            'data_master',
            'delete',
            'Menghapus data siswa ' . $name . '.',
            null,
            $metadata,
            $request
        );

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }

    public function downloadTemplate()
    {
        $headers = ['nisn', 'nis', 'nama_lengkap', 'username', 'password', 'jenis_kelamin', 'nama_kelas', 'nama_tingkat', 'tahun_masuk', 'nama_wali', 'no_hp_wali', 'status', 'kategori_keringanan'];
        $example = ['0123456789', '12345', 'Nama Siswa', 'username.siswa', 'passwordSiswa123', 'Laki-laki', 'PPLG 1', 'X', '2025', 'Nama Wali', '081234567890', 'Aktif', 'Reguler'];

        return Excel::download(new class($headers, $example) implements \Maatwebsite\Excel\Concerns\FromArray, \Maatwebsite\Excel\Concerns\ShouldAutoSize, \Maatwebsite\Excel\Concerns\WithHeadings, \Maatwebsite\Excel\Concerns\WithStyles {
            public function __construct(private array $headers, private array $example) {}
            public function array(): array { return [$this->example]; }
            public function headings(): array { return $this->headers; }
            public function styles(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet): array { return [1 => ['font' => ['bold' => true]]]; }
        }, 'template-import-siswa.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ]);

        $import = new SiswaImport();

        try {
            Excel::import($import, $request->file('file'));
        } catch (\Throwable $e) {
            return back()->with('error', 'File tidak dapat dibaca. Pastikan format file Excel/CSV valid.');
        }

        if (! empty($import->errors)) {
            return back()
                ->with('error', 'Import dibatalkan. Tidak ada data yang disimpan.')
                ->with('import_errors', $import->errors);
        }

        app(ActivityLogService::class)->record(
            'data_master',
            'create',
            'Import data siswa: ' . $import->importedCount . ' baris berhasil.',
            null,
            ['jumlah' => $import->importedCount],
            $request
        );

        return redirect()->route('admin.siswa.index')
            ->with('success', 'Import berhasil. ' . $import->importedCount . ' data siswa dan akun login ditambahkan.');
    }
}