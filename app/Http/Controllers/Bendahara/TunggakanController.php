<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\TunggakanSiswa;
use Illuminate\Http\Request;

class TunggakanController extends Controller
{
    public function index(Request $request)
    {
        $tunggakans = TunggakanSiswa::with('jenisTagihan')
            ->when($request->filled('tingkat'), function ($query) use ($request) {
                $query->where('tingkat', $request->string('tingkat'));
            })
            ->latest()
            ->get();

        return view('pages.bendahara.tunggakan.index', compact('tunggakans'));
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
}
