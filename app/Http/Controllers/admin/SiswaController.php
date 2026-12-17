<?php

namespace App\Http\Controllers\admin;

use App\Exports\SiswaExport;
use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TingkatKelas;
use App\Models\User;
use App\Services\ActivityLogService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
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

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $sort = $request->input('sort', 'nama_asc');
        match ($sort) {
            'nama_desc' => $query->orderByDesc('nama_lengkap'),
            'terbaru' => $query->orderByDesc('id'),
            'terlama' => $query->orderBy('id'),
            default => $query->orderBy('nama_lengkap'),
        };

        return $query;
    }

    public function exportExcel(Request $request)
    {
        $filename = 'data-siswa-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(new SiswaExport($this->filteredQuery($request)), $filename);
    }

    public function exportPdf(Request $request)
    {
        $items = $this->filteredQuery($request)->get();
        $filters = $request->only(['q', 'kelas_id', 'jenis_kelamin', 'status']);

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
        $email = $base . '@siswa.sikela.local';
        $counter = 1;

        while (User::where('email', $email)->exists()) {
            $email = $base . $counter . '@siswa.sikela.local';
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
        $example = ['0123456789', '12345', 'Nama Siswa', 'username.siswa', 'passwordSiswa123', 'Laki-laki', 'X-A', 'X', '2025', 'Nama Wali', '081234567890', 'Aktif', 'Reguler'];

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

        try {
            $sheets = Excel::toArray([], $request->file('file'));
        } catch (\Throwable $e) {
            return back()->with('error', 'File tidak dapat dibaca. Pastikan format file Excel/CSV valid.');
        }

        $rows = $sheets[0] ?? [];
        if (count($rows) < 2) {
            return back()->with('error', 'File kosong atau tidak memiliki baris data.');
        }

        $headerMap = [];
        foreach (($rows[0] ?? []) as $idx => $value) {
            $key = strtolower(trim((string) $value));
            $key = str_replace([' ', '-'], '_', $key);
            if ($key !== '') {
                $headerMap[$key] = $idx;
            }
        }

        $requiredHeaders = ['nisn', 'nis', 'nama_lengkap', 'username', 'jenis_kelamin', 'nama_kelas', 'nama_tingkat', 'tahun_masuk', 'nama_wali', 'status'];
        $missing = array_values(array_diff($requiredHeaders, array_keys($headerMap)));
        if (! empty($missing)) {
            return back()->with('error', 'Header wajib tidak ditemukan: ' . implode(', ', $missing) . '. Gunakan template import yang disediakan.');
        }

        $errors = [];
        $validRows = [];
        $seenNisn = [];
        $seenNis = [];
        $seenUsername = [];

        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];
            if (! is_array($row) || collect($row)->filter(fn ($v) => trim((string) $v) !== '')->isEmpty()) {
                continue;
            }
            $line = $i + 1;
            $get = function (string $key) use ($row, $headerMap) {
                $idx = $headerMap[$key] ?? null;
                return $idx === null ? '' : trim((string) ($row[$idx] ?? ''));
            };

            $data = [
                'NISN' => $get('nisn'),
                'NIS' => $get('nis'),
                'nama_lengkap' => $get('nama_lengkap'),
                'username' => $get('username'),
                'password' => $get('password'),
                'jenis_kelamin' => $get('jenis_kelamin'),
                'nama_kelas' => $get('nama_kelas'),
                'nama_tingkat' => $get('nama_tingkat'),
                'tahun_masuk' => $get('tahun_masuk'),
                'nama_wali' => $get('nama_wali'),
                'no_hp_wali' => $get('no_hp_wali') ?: null,
                'status' => $get('status'),
                'kategori_keringanan' => $get('kategori_keringanan') ?: 'Reguler',
            ];

            $validator = Validator::make($data, [
                'NISN' => ['required', 'digits:10'],
                'NIS' => ['required', 'string', 'max:50'],
                'nama_lengkap' => ['required', 'string', 'max:255'],
                'username' => ['required', 'string', 'max:100', 'alpha_dash'],
                'password' => ['nullable', 'string', 'min:6'],
                'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
                'nama_kelas' => ['required', 'string', 'max:100'],
                'nama_tingkat' => ['required', 'string', 'max:50'],
                'tahun_masuk' => ['required', 'digits:4'],
                'nama_wali' => ['required', 'string', 'max:255'],
                'status' => ['required', 'in:Aktif,Nonaktif,Lulus,Pindah'],
                'kategori_keringanan' => ['nullable', 'string', 'max:50'],
            ]);

            if ($validator->fails()) {
                $errors[] = "Baris {$line}: " . implode(' ', $validator->errors()->all());
                continue;
            }

            if (isset($seenNisn[$data['NISN']])) {
                $errors[] = "Baris {$line}: NISN {$data['NISN']} duplikat di dalam file.";
                continue;
            }
            if (isset($seenNis[$data['NIS']])) {
                $errors[] = "Baris {$line}: NIS {$data['NIS']} duplikat di dalam file.";
                continue;
            }
            if (isset($seenUsername[$data['username']])) {
                $errors[] = "Baris {$line}: Username {$data['username']} duplikat di dalam file.";
                continue;
            }

            $seenNisn[$data['NISN']] = true;
            $seenNis[$data['NIS']] = true;
            $seenUsername[$data['username']] = true;

            if (Siswa::where('NISN', $data['NISN'])->exists()) {
                $errors[] = "Baris {$line}: NISN {$data['NISN']} sudah terdaftar.";
                continue;
            }
            if (Siswa::where('NIS', $data['NIS'])->exists()) {
                $errors[] = "Baris {$line}: NIS {$data['NIS']} sudah terdaftar.";
                continue;
            }
            if (Siswa::where('username', $data['username'])->exists() || User::where('username', $data['username'])->exists()) {
                $errors[] = "Baris {$line}: Username {$data['username']} sudah digunakan.";
                continue;
            }

            $tingkat = TingkatKelas::where('nama_tingkat', $data['nama_tingkat'])->first();
            if (! $tingkat) {
                $errors[] = "Baris {$line}: Tingkat '{$data['nama_tingkat']}' tidak ditemukan.";
                continue;
            }

            $kelas = Kelas::where('nama_kelas', $data['nama_kelas'])->where('tingkat_kelas', $data['nama_tingkat'])->first();
            if (! $kelas) {
                $kelas = Kelas::where('nama_kelas', $data['nama_kelas'])->first();
            }
            if (! $kelas) {
                $errors[] = "Baris {$line}: Kelas '{$data['nama_kelas']}' tidak ditemukan.";
                continue;
            }

            $validRows[] = [
                'tingkat_id' => $tingkat->id,
                'username' => $data['username'],
                'password' => $data['password'] !== '' ? $data['password'] : $data['NIS'],
                'nama_lengkap' => $data['nama_lengkap'],
                'NIS' => $data['NIS'],
                'NISN' => $data['NISN'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'kelas_id' => $kelas->id,
                'tahun_masuk' => $data['tahun_masuk'],
                'nama_wali' => $data['nama_wali'],
                'no_hp_wali' => $data['no_hp_wali'],
                'status' => $data['status'],
                'kategori_keringanan' => $data['kategori_keringanan'] ?: 'Reguler',
            ];
        }

        if (! empty($errors)) {
            return back()->with('error', 'Import dibatalkan. Tidak ada data yang disimpan.')->with('import_errors', $errors);
        }

        if (empty($validRows)) {
            return back()->with('error', 'Tidak ada baris data valid yang ditemukan.');
        }

        DB::transaction(function () use ($validRows) {
            foreach ($validRows as $row) {
                $user = User::create([
                    'name' => $row['nama_lengkap'],
                    'username' => $row['username'],
                    'email' => $this->makeUniqueEmail($row['username']),
                    'password' => $row['password'],
                    'role' => 'siswa',
                    'status' => $this->mapUserStatus($row['status']),
                ]);

                Siswa::create([
                    'user_id' => $user->id,
                    'tingkat_id' => $row['tingkat_id'],
                    'username' => $row['username'],
                    'nama_lengkap' => $row['nama_lengkap'],
                    'NIS' => $row['NIS'],
                    'NISN' => $row['NISN'],
                    'jenis_kelamin' => $row['jenis_kelamin'],
                    'kelas_id' => $row['kelas_id'],
                    'tahun_masuk' => $row['tahun_masuk'],
                    'nama_wali' => $row['nama_wali'],
                    'no_hp_wali' => $row['no_hp_wali'],
                    'status' => $row['status'],
                    'kategori_keringanan' => $row['kategori_keringanan'],
                ]);
            }
        });

        app(ActivityLogService::class)->record(
            'data_master',
            'create',
            'Import data siswa: ' . count($validRows) . ' baris berhasil.',
            null,
            ['jumlah' => count($validRows)],
            $request
        );

        return redirect()->route('admin.siswa.index')->with('success', 'Import berhasil. ' . count($validRows) . ' data siswa dan akun login ditambahkan.');
    }
}