<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kelas;

class KelasController extends Controller
{
    public function index()
    {
        // Ambil data kelas beserta relasi siswanya langsung dari database
        $kelas = Kelas::with(['siswa'])->get();

        return view('pages.admin.kelas.index', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'tingkat' => 'required|string|max:10',
            'status' => 'required|string',
        ]);

        Kelas::create($request->all());

        return redirect()->route('admin.kelas.index')->with('success', 'Data kelas baru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);
        
        $request->validate([
            'nama' => 'required|string|max:100',
            'tingkat' => 'required|string|max:10',
            'status' => 'required|string',
        ]);

        $kelas->update($request->all());

        return redirect()->route('admin.kelas.index')->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        
        if ($kelas->siswa()->where('status', 'Aktif')->count() > 0) {
            $kelas->update(['status' => 'Nonaktif']);
            return redirect()->route('admin.kelas.index')->with('success', 'Kelas masih memiliki siswa aktif, status diubah menjadi Nonaktif.');
        }

        $kelas->delete();

        return redirect()->route('admin.kelas.index')->with('success', 'Data kelas berhasil dihapus.');
    }
}