<?php

namespace App\Http\Controllers\admin;

use App\Exports\SiswaExport;
use App\Http\Controllers\Controller;
use App\Imports\SiswaImport;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\TingkatKelas;
use App\Models\User;
use App\Services\ActivityLogService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun')->get();
        $activeTahunAjaran = $tahunAjarans->firstWhere('is_active', true);
        $selectedTahunAjaranId = $request->filled('tahun_ajaran_id')
            ? (int) $request->input('tahun_ajaran_id')
            : ($activeTahunAjaran?->id);

        $siswasQuery = Siswa::with([
            'kelas.tahunAjaran',
            'tingkat',
            'tahunAjaran',
            'riwayatKelas' => fn ($q) => $q->when($selectedTahunAjaranId, fn ($qq) => $qq->where('tahun_ajaran_id', $selectedTahunAjaranId))
                ->with(['kelasTujuan', 'tingkat']),
        ]);

        if ($selectedTahunAjaranId) {
            $siswasQuery->where(function (Builder $q) use ($selectedTahunAjaranId) {
                $q->where('tahun_ajaran_id', $selectedTahunAjaranId)
                    ->orWhereHas('riwayatKelas', fn (Builder $r) => $r->where('tahun_ajaran_id', $selectedTahunAjaranId));
            });
        }

        $siswas = $siswasQuery->orderBy('nama_lengkap')->get();

        // Overlay penempatan kelas/tingkat/status sesuai tahun ajaran yang dipilih (arsip-aware).
        $siswas->each(function (Siswa $siswa) use ($selectedTahunAjaranId): void {
            $riwayat = $selectedTahunAjaranId ? $siswa->riwayatKelasUntukTahun($selectedTahunAjaranId) : null;
            if (! $riwayat) {
                return;
            }
            if ($riwayat->relationLoaded('kelasTujuan') && $riwayat->kelasTujuan) {
                $siswa->setRelation('kelas', $riwayat->kelasTujuan);
                $siswa->kelas_id = $riwayat->kelas_tujuan_id;
            }
            if ($riwayat->relationLoaded('tingkat') && $riwayat->tingkat) {
                $siswa->setRelation('tingkat', $riwayat->tingkat);
                $siswa->tingkat_id = $riwayat->tingkat_id;
            }
            if ($riwayat->status_akhir) {
                $siswa->status = $riwayat->status_akhir;
            }
            if ($riwayat->tahun_ajaran_id) {
                $siswa->tahun_ajaran_id = $riwayat->tahun_ajaran_id;
            }
        });

        $kelas = Kelas::query()
            ->when($selectedTahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $selectedTahunAjaranId))
            ->orderBy('tingkat_kelas')
            ->orderBy('nama_kelas')
            ->get();
        $tingkatKelas = TingkatKelas::orderByRaw("CASE nama_tingkat WHEN 'X' THEN 1 WHEN 'XI' THEN 2 WHEN 'XII' THEN 3 ELSE 99 END")->get();
        $showTingkatColumn = true;

        return view('pages.admin.siswa.index', compact('siswas', 'kelas', 'tingkatKelas', 'showTingkatColumn', 'tahunAjarans', 'activeTahunAjaran', 'selectedTahunAjaranId'));
    }

    private function filteredQuery(Request $request): Builder
    {
        $tahunAjaranId = $request->filled('tahun_ajaran_id') ? (int) $request->input('tahun_ajaran_id') : TahunAjaran::activeId();
        $query = Siswa::query()->with(['kelas', 'tingkat', 'tahunAjaran']);
        if ($tahunAjaranId) {
            $query->where(function (Builder $sub) use ($tahunAjaranId) {
                $sub->where('tahun_ajaran_id', $tahunAjaranId)
                    ->orWhereHas('riwayatKelas', fn (Builder $r) => $r->where('tahun_ajaran_id', $tahunAjaranId));
            });
        }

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

    private function makeUniqueEmail(string $name, string $nisn, ?int $ignoreUserId = null): string
    {
        $local = strtolower(trim((string) preg_replace('/[^a-z]+/', '.', strtolower($name)), '.'));
        $local = $local !== '' ? $local : 'siswa.sikela';

        $baseCandidates = [$local];
        $parts = array_values(array_filter(explode('.', $local)));
        if (count($parts) >= 2) {
            $first = $parts[0];
            $last = $parts[count($parts) - 1];
            $baseCandidates[] = $first . '.' . substr($last, 0, 1);
            $baseCandidates[] = substr($first, 0, 1) . '.' . $last;
            $baseCandidates[] = $last . '.' . $first;
            $baseCandidates[] = $local . '.siswa';
        }

        foreach ($baseCandidates as $candidate) {
            $candidate = trim((string) preg_replace('/[^a-z.]+/', '.', strtolower($candidate)), '.');
            if ($candidate === '') {
                continue;
            }
            $email = $candidate . '@gmail.com';
            $query = User::where('email', $email);
            if ($ignoreUserId) {
                $query->where('id', '!=', $ignoreUserId);
            }
            if (! $query->exists()) {
                return $email;
            }
        }

        // Fallback huruf-only deterministik (tanpa angka) bila nama benar-benar bentrok.
        $suffix = '';
        foreach (str_split(md5($name . '|' . $nisn)) as $ch) {
            if (ctype_alpha($ch)) {
                $suffix .= $ch;
            }
            if (strlen($suffix) >= 5) {
                break;
            }
        }
        $suffix = $suffix !== '' ? $suffix : 'sikela';

        return $local . '.' . $suffix . '@gmail.com';
    }

    private function birthDatePassword(mixed $tanggalLahir): string
    {
        return Carbon::parse($tanggalLahir)->format('Y-m-d');
    }

    private function resolveTingkatIdFromKelas(Kelas $kelas): ?int
    {
        $level = trim((string) $kelas->tingkat_kelas);
        if ($level === '' && preg_match('/^(XII|XI|X)\s+/i', trim((string) $kelas->nama_kelas), $m)) {
            $level = strtoupper($m[1]);
        }
        if ($level === '') {
            return null;
        }

        $tingkat = TingkatKelas::where('nama_tingkat', $level)->first();

        return $tingkat ? (int) $tingkat->id : null;
    }

    /**
     * Buat/sinkronkan akun login siswa (role siswa).
     * Username = NISN, password = tanggal lahir (YYYY-MM-DD).
     */
    private function syncSiswaAccount(array $validated, ?int $existingUserId = null): User
    {
        $username = $validated['NISN'];
        $password = $this->birthDatePassword($validated['tanggal_lahir']);
        $status = $this->mapUserStatus($validated['status']);

        $user = null;
        if ($existingUserId && (int) $existingUserId !== 1) {
            $user = User::find($existingUserId);
        }

        if (! $user) {
            $user = User::where('username', $username)->first();
        }

        if ($user) {
            $email = (string) ($user->email ?? '');
            $local = strtolower((string) strstr($email, '@', true));
            $needsEmail = $email === '' || ! str_ends_with(strtolower($email), '@gmail.com') || preg_match('/\d/', $local) === 1;

            $user->forceFill([
                'name' => $validated['nama_lengkap'],
                'username' => $username,
                'role' => 'siswa',
                'status' => $status,
                'password' => $password, // di-hash otomatis oleh cast model User
            ]);

            if ($needsEmail) {
                $user->email = $this->makeUniqueEmail($validated['nama_lengkap'], $username, (int) $user->id);
            }

            $user->save();
            return $user;
        }

        return User::create([
            'name' => $validated['nama_lengkap'],
            'username' => $username,
            'email' => $this->makeUniqueEmail($validated['nama_lengkap'], $username),
            'password' => $password, // di-hash otomatis oleh cast model User
            'role' => 'siswa',
            'status' => $status,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'NISN' => 'required|digits:10|unique:siswa,NISN',
            'NIS' => 'required|string|unique:siswa,NIS',
            'nama_lengkap' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date_format:Y-m-d',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'kelas_id' => 'required|exists:kelas,id',
            'tingkat_id' => 'nullable|exists:tingkat_kelas,id',
            'tahun_masuk' => 'required|digits:4',
            'nama_wali' => 'required|string|max:255',
            'status' => 'required|in:Aktif,Nonaktif,Lulus,Pindah',
            'no_hp_wali' => 'nullable|string|max:30',
            'kategori_keringanan' => 'nullable|string|max:50',
        ]);

        $kelas = Kelas::find($validated['kelas_id']);
        $tingkatId = $validated['tingkat_id'] ?? null;
        if (! $tingkatId && $kelas) {
            $tingkatId = $this->resolveTingkatIdFromKelas($kelas);
        }
        if (! $tingkatId) {
            return back()->withErrors(['tingkat_id' => 'Tingkat kelas tidak dapat ditentukan dari kelas yang dipilih.'])->withInput();
        }
        $validated['tingkat_id'] = $tingkatId;

        $siswa = DB::transaction(function () use ($validated) {
            $user = $this->syncSiswaAccount($validated);
            $activeTahunAjaran = TahunAjaran::active();

            $siswa = Siswa::create([
                'user_id' => $user->id,
                'tingkat_id' => $validated['tingkat_id'],
                'username' => $validated['NISN'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'NIS' => $validated['NIS'],
                'NISN' => $validated['NISN'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'kelas_id' => $validated['kelas_id'],
                'tahun_ajaran_id' => $activeTahunAjaran?->id,
                'tahun_masuk' => $validated['tahun_masuk'],
                'nama_wali' => $validated['nama_wali'],
                'no_hp_wali' => $validated['no_hp_wali'] ?? null,
                'status' => $validated['status'],
                'kategori_keringanan' => $validated['kategori_keringanan'] ?? 'Reguler',
            ]);

            if ($activeTahunAjaran) {
                \App\Models\RiwayatKelas::updateOrCreate(
                    ['siswa_id' => $siswa->id, 'tahun_ajaran_id' => $activeTahunAjaran->id],
                    [
                        'kelas_asal_id' => $siswa->kelas_id,
                        'kelas_tujuan_id' => $siswa->kelas_id,
                        'tingkat_id' => $siswa->tingkat_id,
                        'jenis' => 'pindah_kelas',
                        'status_akhir' => $siswa->status,
                        'keterangan' => 'Penempatan siswa pada tahun ajaran ' . $activeTahunAjaran->tahun . '.',
                        'tanggal_proses' => now()->toDateString(),
                    ]
                );
            }

            return $siswa;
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
            'tanggal_lahir' => 'required|date_format:Y-m-d',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'kelas_id' => 'required|exists:kelas,id',
            'tingkat_id' => 'nullable|exists:tingkat_kelas,id',
            'tahun_masuk' => 'required|digits:4',
            'nama_wali' => 'required|string|max:255',
            'status' => 'required|in:Aktif,Nonaktif,Lulus,Pindah',
            'no_hp_wali' => 'nullable|string|max:30',
            'kategori_keringanan' => 'nullable|string|max:50',
        ]);

        $kelas = Kelas::find($validated['kelas_id']);
        $tingkatId = $validated['tingkat_id'] ?? null;
        if (! $tingkatId && $kelas) {
            $tingkatId = $this->resolveTingkatIdFromKelas($kelas);
        }
        if (! $tingkatId) {
            return back()->withErrors(['tingkat_id' => 'Tingkat kelas tidak dapat ditentukan dari kelas yang dipilih.'])->withInput();
        }
        $validated['tingkat_id'] = $tingkatId;

        DB::transaction(function () use ($validated, $siswa) {
            $user = $this->syncSiswaAccount($validated, $siswa->user_id ? (int) $siswa->user_id : null);
            $activeTahunAjaran = TahunAjaran::active();
            $tahunAjaranId = $siswa->tahun_ajaran_id ?: $activeTahunAjaran?->id;

            $siswa->update([
                'user_id' => $user->id,
                'tingkat_id' => $validated['tingkat_id'],
                'username' => $validated['NISN'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'NIS' => $validated['NIS'],
                'NISN' => $validated['NISN'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'kelas_id' => $validated['kelas_id'],
                'tahun_ajaran_id' => $tahunAjaranId,
                'tahun_masuk' => $validated['tahun_masuk'],
                'nama_wali' => $validated['nama_wali'],
                'no_hp_wali' => $validated['no_hp_wali'] ?? null,
                'status' => $validated['status'],
                'kategori_keringanan' => $validated['kategori_keringanan'] ?? $siswa->kategori_keringanan ?? 'Reguler',
            ]);

            if ($tahunAjaranId) {
                \App\Models\RiwayatKelas::updateOrCreate(
                    ['siswa_id' => $siswa->id, 'tahun_ajaran_id' => $tahunAjaranId],
                    [
                        'kelas_asal_id' => $siswa->kelas_id,
                        'kelas_tujuan_id' => $siswa->kelas_id,
                        'tingkat_id' => $siswa->tingkat_id,
                        'jenis' => 'pindah_kelas',
                        'status_akhir' => $siswa->status,
                        'keterangan' => 'Pembaruan penempatan siswa pada tahun ajaran aktif.',
                        'tanggal_proses' => now()->toDateString(),
                    ]
                );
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

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct'],
        ]);

        $ids = collect($validated['ids'])->map(fn ($id) => (int) $id)->unique()->values();
        $siswas = Siswa::whereIn('id', $ids)->get();
        $deleted = 0;

        DB::transaction(function () use ($siswas, $request, &$deleted) {
            foreach ($siswas as $siswa) {
                $name = $siswa->nama_lengkap;
                $metadata = ['nis' => $siswa->NIS, 'status' => $siswa->status];
                $linkedUserId = $siswa->user_id;
                $siswa->delete();
                if ($linkedUserId && (int) $linkedUserId !== 1) {
                    User::where('id', $linkedUserId)->where('role', 'siswa')->delete();
                }
                $deleted++;
                app(ActivityLogService::class)->record('data_master', 'delete', 'Menghapus data siswa (massal) ' . $name . '.', null, $metadata, $request);
            }
        });

        return redirect()->route('admin.siswa.index')->with('success', $deleted . ' data siswa berhasil dihapus.');
    }

    public function downloadTemplate()
    {
        $headers = ['nisn', 'nis', 'nama_lengkap', 'tanggal_lahir', 'jenis_kelamin', 'nama_kelas', 'nama_tingkat', 'tahun_masuk', 'nama_wali', 'no_hp_wali', 'status', 'kategori_keringanan'];
        $example = ['0123456789', '12345', 'Nama Siswa', '2009-08-17', 'Laki-laki', 'PPLG 1', 'X', '2025', 'Budi Santoso', '081234567890', 'Aktif', 'Reguler'];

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
