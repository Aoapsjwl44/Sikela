<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\TingkatKelas;
use App\Models\TunggakanSiswa;
use Illuminate\Http\Request;

class TunggakanController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $tunggakans = TunggakanSiswa::with('jenisTagihan')
            ->when($request->filled('tingkat'), function ($query) use ($request) {
                $query->where('tingkat', $request->string('tingkat'));
            })
            ->when($status !== '' && in_array($status, ['Belum Lunas', 'Lunas'], true), function ($query) use ($status) {
                $query->where('status_lunas', $status);
            })
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_siswa', 'like', "%{$q}%")
                        ->orWhere('nisn_siswa', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('pages.bendahara.tunggakan.index', [
            'tunggakans' => $tunggakans,
            'tingkatOptions' => TingkatKelas::orderByRaw("CASE nama_tingkat WHEN 'X' THEN 1 WHEN 'XI' THEN 2 WHEN 'XII' THEN 3 ELSE 99 END")->get(),
            'filters' => [
                'q' => $q,
                'tingkat' => (string) $request->query('tingkat', ''),
                'status' => $status,
            ],
        ]);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'sisa_tunggakan' => 'required|numeric|min:0',
        ]);

        $tunggakan = TunggakanSiswa::findOrFail($id);
        $tunggakan->update([
            'sisa_tunggakan' => $validated['sisa_tunggakan'],
            'status_lunas' => (float) $validated['sisa_tunggakan'] <= 0 ? 'Lunas' : 'Belum Lunas',
        ]);

        return redirect()->route('bendahara.tunggakan.index')
            ->with('success', 'Data tunggakan berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        TunggakanSiswa::findOrFail($id)->delete();

        return redirect()->route('bendahara.tunggakan.index')
            ->with('success', 'Data tunggakan berhasil dihapus.');
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct'],
        ]);

        $ids = collect($validated['ids'])->map(fn ($id) => (int) $id)->unique()->values();
        $deleted = TunggakanSiswa::whereIn('id', $ids)->delete();

        return redirect()->route('bendahara.tunggakan.index')
            ->with('success', $deleted . ' data tunggakan berhasil dihapus.');
    }
}
