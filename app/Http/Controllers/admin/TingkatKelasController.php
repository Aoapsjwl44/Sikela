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
    private function jurusanOptions(): array
    {
        return ['PPLG', 'TJKT', 'MPLB', 'AKL', 'DKV', 'OTOMOTIF'];
    }

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $tingkatKelas = TingkatKelas::query()
            ->withCount('siswa')
            ->orderBy('nama_tingkat')
            ->orderBy('jurusan')
            ->get();

        $jurusanOptions = $this->jurusanOptions();

        return view('pages.admin.tingkat-kelas.index', compact('tingkatKelas', 'jurusanOptions', 'q'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_tingkat' => ['required', 'string', 'max:255'],
            'jurusan' => ['required', Rule::in($this->jurusanOptions())],
            'nominal_spp' => ['required', 'numeric', 'min:0'],
        ]);

        $tingkat = TingkatKelas::create([
            'nama_tingkat' => $validated['nama_tingkat'],
            'jurusan' => $validated['jurusan'],
            'nominal_spp' => $validated['nominal_spp'],
        ]);

        app(ActivityLogService::class)->record(
            'data_master',
            'create',
            'Menambahkan tingkat kelas '.$tingkat->nama_tingkat.' ('.$tingkat->jurusan.').',
            $tingkat,
            ['jurusan' => $tingkat->jurusan, 'nominal_spp' => (string) $tingkat->nominal_spp],
            $request
        );

        return redirect()->route('admin.tingkat-kelas.index')->with('success', 'Tingkat kelas berhasil ditambahkan.');
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $tingkat = TingkatKelas::findOrFail($id);

        $validated = $request->validate([
            'nama_tingkat' => ['required', 'string', 'max:255'],
            'jurusan' => ['required', Rule::in($this->jurusanOptions())],
            'nominal_spp' => ['required', 'numeric', 'min:0'],
        ]);

        $tingkat->update([
            'nama_tingkat' => $validated['nama_tingkat'],
            'jurusan' => $validated['jurusan'],
            'nominal_spp' => $validated['nominal_spp'],
        ]);

        app(ActivityLogService::class)->record(
            'data_master',
            'update',
            'Memperbarui tingkat kelas '.$tingkat->nama_tingkat.' ('.$tingkat->jurusan.').',
            $tingkat,
            ['jurusan' => $tingkat->jurusan, 'nominal_spp' => (string) $tingkat->nominal_spp],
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
        $jurusan = $tingkat->jurusan;
        $tingkat->delete();

        app(ActivityLogService::class)->record(
            'data_master',
            'delete',
            'Menghapus tingkat kelas '.$nama.' ('.$jurusan.').',
            null,
            ['nama_tingkat' => $nama, 'jurusan' => $jurusan],
            $request
        );

        return redirect()->route('admin.tingkat-kelas.index')->with('success', 'Tingkat kelas berhasil dihapus.');
    }
}
