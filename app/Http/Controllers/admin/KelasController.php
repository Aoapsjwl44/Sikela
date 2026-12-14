<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with(['siswa', 'tahunAjaran'])->orderBy('tingkat_kelas')->orderBy('nama_kelas')->get();
        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun')->get();

        return view('pages.admin.kelas.index', compact('kelas', 'tahunAjarans'));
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
}
