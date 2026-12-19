<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use App\Services\ActivityLogService;
use App\Services\TahunAjaranService;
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
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'is_active' => 'nullable|boolean',
        ]);

        $isActive = $request->boolean('is_active');

        $tahunAjaran = TahunAjaran::create([
            'tahun' => $validated['tahun'],
            'tanggal_mulai' => $validated['tanggal_mulai'] ?? null,
            'tanggal_selesai' => $validated['tanggal_selesai'] ?? null,
            'is_active' => false,
        ]);

        $message = 'Tahun ajaran berhasil ditambahkan.';
        if ($isActive) {
            $result = app(TahunAjaranService::class)->activate($tahunAjaran);
            $message = $this->activationMessage($tahunAjaran->tahun, $result);
        }

        app(ActivityLogService::class)->record('data_master', 'create', 'Menambahkan tahun ajaran '.$tahunAjaran->tahun.'.', $tahunAjaran, ['is_active' => (bool) $tahunAjaran->fresh()->is_active], $request);

        return redirect()->route('admin.tahun-ajaran.index')->with('success', $message);
    }

    public function update(Request $request, $id)
    {
        $tahunAjaran = TahunAjaran::findOrFail($id);
        $validated = $request->validate([
            'tahun' => 'required|string|max:20|unique:tahun_ajaran,tahun,'.$tahunAjaran->id,
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'is_active' => 'nullable|boolean',
        ]);

        $isActive = $request->boolean('is_active');

        $tahunAjaran->update([
            'tahun' => $validated['tahun'],
            'tanggal_mulai' => $validated['tanggal_mulai'] ?? null,
            'tanggal_selesai' => $validated['tanggal_selesai'] ?? null,
        ]);

        $message = 'Tahun ajaran berhasil diperbarui.';
        if ($isActive) {
            $result = app(TahunAjaranService::class)->activate($tahunAjaran);
            $message = $this->activationMessage($tahunAjaran->tahun, $result, true);
        }

        app(ActivityLogService::class)->record('data_master', 'update', 'Memperbarui tahun ajaran '.$tahunAjaran->tahun.'.', $tahunAjaran, ['is_active' => (bool) $tahunAjaran->fresh()->is_active], $request);

        return redirect()->route('admin.tahun-ajaran.index')->with('success', $message);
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
        $result = app(TahunAjaranService::class)->activate($tahunAjaran);

        app(ActivityLogService::class)->record('data_master', 'update', 'Mengaktifkan tahun ajaran '.$tahunAjaran->tahun.'.', $tahunAjaran, ['is_active' => true], $request);

        return redirect()->route('admin.tahun-ajaran.index')->with('success', $this->activationMessage($tahunAjaran->tahun, $result));
    }

    /**
     * @param  array{promoted:bool,summary:array{promoted:int,graduated:int,skipped:int,classes_created:int}}  $result
     */
    private function activationMessage(string $tahun, array $result, bool $updated = false): string
    {
        $prefix = $updated ? 'Tahun ajaran berhasil diperbarui dan diaktifkan' : 'Tahun ajaran aktif berhasil diubah';
        $prefix = $updated ? $prefix : $prefix;

        if (! ($result['promoted'] ?? false)) {
            return $updated
                ? 'Tahun ajaran berhasil diperbarui. Tahun ajaran '.$tahun.' sekarang aktif.'
                : 'Tahun ajaran aktif berhasil diubah ke '.$tahun.'.';
        }

        $s = $result['summary'] ?? [];
        $promoted = (int) ($s['promoted'] ?? 0);
        $graduated = (int) ($s['graduated'] ?? 0);
        $classes = (int) ($s['classes_created'] ?? 0);

        return 'Tahun ajaran '.$tahun.' berhasil diaktifkan. Promosi otomatis: '.$promoted.' siswa naik kelas, '.$graduated.' siswa lulus/alumni, '.$classes.' kelas dipetakan.';
    }
}
