<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\TingkatKelas;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TingkatKelasController extends Controller
{
    public function index(Request $request): View
    {
        $tahunAjarans = \App\Models\TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun')->get();
        $selectedTahunAjaranId = $request->filled('tahun_ajaran_id')
            ? (int) $request->input('tahun_ajaran_id')
            : (\App\Models\TahunAjaran::activeId());
        $activeTahunAjaran = $selectedTahunAjaranId ? $tahunAjarans->firstWhere('id', $selectedTahunAjaranId) : $tahunAjarans->firstWhere('is_active', true);

        $tingkatKelas = TingkatKelas::query()
            ->withCount(['siswa' => function ($sq) use ($selectedTahunAjaranId) {
                if ($selectedTahunAjaranId) {
                    $sq->where(function ($q2) use ($selectedTahunAjaranId) {
                        $q2->where('tahun_ajaran_id', $selectedTahunAjaranId)
                            ->orWhereHas('riwayatKelas', fn ($r) => $r->where('tahun_ajaran_id', $selectedTahunAjaranId));
                    });
                }
            }])
            ->orderByRaw("CASE nama_tingkat WHEN 'X' THEN 1 WHEN 'XI' THEN 2 WHEN 'XII' THEN 3 ELSE 99 END")
            ->get();

        return view('pages.admin.tingkat-kelas.index', compact('tingkatKelas', 'tahunAjarans', 'selectedTahunAjaranId', 'activeTahunAjaran'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_tingkat' => ['required', Rule::in(['X', 'XI', 'XII']), 'unique:tingkat_kelas,nama_tingkat'],
        ], [
            'nama_tingkat.in' => 'Tingkat kelas harus X, XI, atau XII.',
            'nama_tingkat.unique' => 'Tingkat kelas tersebut sudah ada.',
        ]);

        $tingkat = TingkatKelas::create([
            'nama_tingkat' => $validated['nama_tingkat'],
        ]);

        app(ActivityLogService::class)->record(
            'data_master',
            'create',
            'Menambahkan tingkat kelas '.$tingkat->nama_tingkat.'.',
            $tingkat,
            [],
            $request
        );

        return redirect()->route('admin.tingkat-kelas.index')->with('success', 'Tingkat kelas berhasil ditambahkan.');
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $tingkat = TingkatKelas::findOrFail($id);

        $validated = $request->validate([
            'nama_tingkat' => ['required', Rule::in(['X', 'XI', 'XII']), Rule::unique('tingkat_kelas', 'nama_tingkat')->ignore($tingkat->id)],
        ], [
            'nama_tingkat.in' => 'Tingkat kelas harus X, XI, atau XII.',
            'nama_tingkat.unique' => 'Tingkat kelas tersebut sudah ada.',
        ]);

        $tingkat->update([
            'nama_tingkat' => $validated['nama_tingkat'],
        ]);

        app(ActivityLogService::class)->record(
            'data_master',
            'update',
            'Memperbarui tingkat kelas '.$tingkat->nama_tingkat.'.',
            $tingkat,
            [],
            $request
        );

        return redirect()->route('admin.tingkat-kelas.index')->with('success', 'Tingkat kelas berhasil diperbarui.');
    }

    public function destroy(Request $request, string $id): RedirectResponse
    {
        $tingkat = TingkatKelas::withCount('siswa')->findOrFail($id);

        if ($tingkat->siswa_count > 0) {
            return redirect()->route('admin.tingkat-kelas.index')
                ->with('error', 'Tingkat kelas tidak dapat dihapus karena masih digunakan oleh data siswa.');
        }

        $nama = $tingkat->nama_tingkat;
        $tingkat->delete();

        app(ActivityLogService::class)->record(
            'data_master',
            'delete',
            'Menghapus tingkat kelas '.$nama.'.',
            null,
            ['nama_tingkat' => $nama],
            $request
        );

        return redirect()->route('admin.tingkat-kelas.index')->with('success', 'Tingkat kelas berhasil dihapus.');
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct'],
        ]);
        $ids = collect($validated['ids'])->map(fn ($id) => (int) $id)->unique()->values();
        $items = \App\Models\TingkatKelas::withCount('siswa')->whereIn('id', $ids)->get();
        $deleted = 0;
        $skipped = 0;
        foreach ($items as $tingkat) {
            if (($tingkat->siswa_count ?? 0) > 0) {
                $skipped++;
                continue;
            }
            $name = $tingkat->nama_tingkat;
            $tingkat->delete();
            $deleted++;
            app(\App\Services\ActivityLogService::class)->record('data_master', 'delete', 'Menghapus tingkat kelas (massal) ' . $name . '.', null, ['nama_tingkat' => $name], $request);
        }
        $msg = $deleted . ' tingkat kelas berhasil dihapus.';
        if ($skipped > 0) {
            $msg .= ' ' . $skipped . ' tingkat kelas dilewati karena masih memiliki siswa.';
        }

        return redirect()->route('admin.tingkat-kelas.index')->with($deleted === 0 ? 'error' : 'success', $msg);
    }
}
