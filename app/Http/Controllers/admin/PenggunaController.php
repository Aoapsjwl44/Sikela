<?php

namespace App\Http\Controllers\admin;

use App\Exports\UserExport;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Maatwebsite\Excel\Facades\Excel;

class PenggunaController extends Controller
{
    private function roleOptions(): array
    {
        return [
            'admin' => 'Admin',
            'bendahara' => 'Bendahara',
            'petugas_keuangan' => 'Petugas Keuangan',
            'siswa' => 'Siswa',
        ];
    }

    private function filteredQuery(Request $request): Builder
    {
        $query = User::query()->with('siswa')->latest('id');

        if ($request->filled('q')) {
            $q = trim((string) $request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('username', 'like', "%{$q}%");
            });
        }

        $status = (string) $request->query('status', 'semua');
        if (in_array($status, ['aktif', 'nonaktif'], true)) {
            $query->where('status', $status);
        }

        $role = (string) $request->query('role', 'semua');
        if (in_array($role, array_keys($this->roleOptions()), true)) {
            $query->where('role', $role);
        }

        return $query;
    }

    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 10);
        $perPage = in_array($perPage, [10, 15, 25, 50], true) ? $perPage : 10;

        $users = $this->filteredQuery($request)->paginate($perPage)->withQueryString();
        $roleOptions = $this->roleOptions();

        $stats = [
            'total' => User::count(),
            'aktif' => User::where('status', 'aktif')->count(),
            'nonaktif' => User::where('status', 'nonaktif')->count(),
            'admin' => User::where('role', 'admin')->count(),
        ];

        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'status' => in_array((string) $request->query('status', 'semua'), ['aktif', 'nonaktif'], true) ? (string) $request->query('status') : 'semua',
            'role' => in_array((string) $request->query('role', 'semua'), array_keys($roleOptions), true) ? (string) $request->query('role') : 'semua',
            'per_page' => $perPage,
        ];

        $perPageOptions = [10, 15, 25, 50];

        return view('pages.admin.pengguna.index', compact('users', 'roleOptions', 'stats', 'filters', 'perPage', 'perPageOptions'));
    }

    public function exportExcel(Request $request)
    {
        $filename = 'data-pengguna-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(new UserExport($this->filteredQuery($request)), $filename);
    }

    public function exportPdf(Request $request)
    {
        $items = $this->filteredQuery($request)->get();
        $filters = $request->only(['q']);
        $roleOptions = $this->roleOptions();

        $pdf = Pdf::loadView('pages.admin.pengguna.export-pdf', [
            'items' => $items,
            'filters' => $filters,
            'roleOptions' => $roleOptions,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('data-pengguna-' . now()->format('Ymd-His') . '.pdf');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['nullable', 'string', 'max:100', 'alpha_dash', Rule::unique('users', 'username')],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')],
            'role' => ['required', Rule::in(array_keys($this->roleOptions()))],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $createdUser = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'] ?: null,
            'email' => $validated['email'],
            'role' => $validated['role'],
            'status' => $validated['status'],
            'password' => Hash::make($validated['password']),
        ]);

        app(ActivityLogService::class)->record(
            'pengguna',
            'create',
            'Menambahkan akun pengguna '.$validated['name'].'.',
            $createdUser,
            ['role' => $validated['role'], 'status' => $validated['status']],
            $request
        );

        return redirect()->route('admin.pengguna.index')->with('success', 'Akun pengguna berhasil dibuat.');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['nullable', 'string', 'max:100', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(array_keys($this->roleOptions()))],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        if (Auth::id() === $user->id && $validated['status'] !== 'aktif') {
            return back()->withInput()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        if (Auth::id() === $user->id && $validated['role'] !== 'admin') {
            return back()->withInput()->with('error', 'Anda tidak dapat mengubah peran akun sendiri dari admin.');
        }

        $data = [
            'name' => $validated['name'],
            'username' => $validated['username'] ?: null,
            'email' => $validated['email'],
            'role' => $validated['role'],
            'status' => $validated['status'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        app(ActivityLogService::class)->record(
            'pengguna',
            'update',
            'Memperbarui data akun pengguna '.$user->name.'.',
            $user,
            ['role' => $user->role, 'status' => $user->status, 'password_changed' => ! empty($validated['password'])],
            $request
        );

        return redirect()->route('admin.pengguna.index')->with('success', 'Akun pengguna berhasil diperbarui.');
    }

    public function toggleStatus(User $user)
    {
        if (Auth::id() === $user->id) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $newStatus = $user->status === 'aktif' ? 'nonaktif' : 'aktif';
        $user->update(['status' => $newStatus]);

        app(ActivityLogService::class)->record(
            'pengguna',
            'update',
            'Mengubah status akun '.$user->name.' menjadi '.$newStatus.'.',
            $user,
            ['status' => $newStatus],
            request()
        );

        return redirect()->route('admin.pengguna.index')->with('success', 'Status akun pengguna berhasil diperbarui.');
    }

    public function bulkDestroy(Request $request)
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct'],
        ]);

        $ids = collect($validated['ids'])
            ->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => $id !== (int) $request->user()->id)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return back()->with('error', 'Pilih minimal satu akun lain (akun sendiri tidak dapat dihapus).');
        }

        $users = User::whereIn('id', $ids)->get();
        $adminRemaining = User::where('role', 'admin')->whereNotIn('id', $ids)->count();
        $hasAdminInSelection = $users->contains(fn ($u) => $u->role === 'admin');

        if ($hasAdminInSelection && $adminRemaining < 1) {
            return back()->with('error', 'Aksi dibatalkan: minimal harus ada satu akun administrator.');
        }

        $deleted = 0;
        DB::transaction(function () use ($users, $request, &$deleted) {
            foreach ($users as $user) {
                if ((int) $user->id === (int) $request->user()->id) {
                    continue;
                }
                if ($user->role === 'admin' && User::where('role', 'admin')->where('id', '!=', $user->id)->count() < 1) {
                    continue;
                }

                $deletedName = $user->name;
                $deletedMetadata = ['role' => $user->role, 'email' => $user->email];

                if ($user->role === 'siswa') {
                    $siswa = Siswa::where('user_id', $user->id)->first();
                    if ($siswa) {
                        $siswa->user_id = null;
                        $siswa->save();
                    }
                }

                $user->delete();
                $deleted++;

                app(ActivityLogService::class)->record(
                    'pengguna',
                    'delete',
                    'Menghapus akun pengguna (massal) '.$deletedName.'.',
                    null,
                    $deletedMetadata,
                    $request
                );
            }
        });

        if ($deleted === 0) {
            return back()->with('error', 'Tidak ada akun yang dapat dihapus.');
        }

        return back()->with('success', $deleted.' akun pengguna berhasil dihapus.');
    }

    public function destroy(User $user)
    {
        if (Auth::id() === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Akun administrator terakhir tidak dapat dihapus.');
        }

        $deletedName = $user->name;
        $deletedMetadata = ['role' => $user->role, 'email' => $user->email];
        $user->delete();

        app(ActivityLogService::class)->record(
            'pengguna',
            'delete',
            'Menghapus akun pengguna '.$deletedName.'.',
            null,
            $deletedMetadata,
            request()
        );

        return redirect()->route('admin.pengguna.index')->with('success', 'Akun pengguna berhasil dihapus.');
    }
}
