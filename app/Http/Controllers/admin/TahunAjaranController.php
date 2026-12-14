<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;

class TahunAjaranController extends Controller
{
    public function index()
    {
        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun')->get();

        return view('pages.admin.tahun-ajaran.index', compact('tahunAjarans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun' => 'required|string|max:20|unique:tahun_ajaran,tahun',
            'is_active' => 'nullable|boolean',
        ]);

        $isActive = $request->boolean('is_active');
        if ($isActive) {
            TahunAjaran::query()->update(['is_active' => false]);
        }

        $tahunAjaran = TahunAjaran::create([
            'tahun' => $validated['tahun'],
            'is_active' => $isActive,
        ]);

        app(ActivityLogService::class)->record('data_master', 'create', 'Menambahkan tahun ajaran '.$tahunAjaran->tahun.'.', $tahunAjaran, ['is_active' => (bool) $tahunAjaran->is_active], $request);

        return redirect()->route('admin.tahun-ajaran.index')->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $tahunAjaran = TahunAjaran::findOrFail($id);
        $validated = $request->validate([
            'tahun' => 'required|string|max:20|unique:tahun_ajaran,tahun,'.$tahunAjaran->id,
            'is_active' => 'nullable|boolean',
        ]);

        $isActive = $request->boolean('is_active');
        if ($isActive) {
            TahunAjaran::where('id', '!=', $tahunAjaran->id)->update(['is_active' => false]);
        }

        $tahunAjaran->update([
            'tahun' => $validated['tahun'],
            'is_active' => $isActive,
        ]);

        app(ActivityLogService::class)->record('data_master', 'update', 'Memperbarui tahun ajaran '.$tahunAjaran->tahun.'.', $tahunAjaran, ['is_active' => (bool) $tahunAjaran->is_active], $request);

        return redirect()->route('admin.tahun-ajaran.index')->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        $tahunAjaran = TahunAjaran::findOrFail($id);
        if ($tahunAjaran->is_active) {
            return redirect()->route('admin.tahun-ajaran.index')->with('error', 'Tahun ajaran aktif tidak dapat dihapus.');
        }
        $name = $tahunAjaran->tahun;
        $tahunAjaran->delete();
        app(ActivityLogService::class)->record('data_master', 'delete', 'Menghapus tahun ajaran '.$name.'.', null, ['tahun' => $name], $request);

        return redirect()->route('admin.tahun-ajaran.index')->with('success', 'Tahun ajaran berhasil dihapus.');
    }

    public function activate(Request $request, $id)
    {
        $tahunAjaran = TahunAjaran::findOrFail($id);
        TahunAjaran::query()->update(['is_active' => false]);
        $tahunAjaran->update(['is_active' => true]);
        app(ActivityLogService::class)->record('data_master', 'update', 'Mengaktifkan tahun ajaran '.$tahunAjaran->tahun.'.', $tahunAjaran, ['is_active' => true], $request);

        return redirect()->route('admin.tahun-ajaran.index')->with('success', 'Tahun ajaran aktif berhasil diubah.');
    }
}
