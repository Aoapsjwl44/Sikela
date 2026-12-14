<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TingkatKelas;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::with(['kelas', 'tingkat'])->get();
        $kelas = Kelas::all();
        $tingkatKelas = TingkatKelas::all();

        return view('pages.admin.siswa.index', compact('siswas', 'kelas', 'tingkatKelas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'NISN' => 'required|digits:10|unique:siswa,NISN',
            'NIS' => 'required|string|unique:siswa,NIS',
            'nama_lengkap' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'kelas_id' => 'required|exists:kelas,id',
            'tingkat_id' => 'required|exists:tingkat_kelas,id',
            'tahun_masuk' => 'required|digits:4',
            'nama_wali' => 'required|string|max:255',
            'status' => 'required|in:Aktif,Nonaktif,Lulus,Pindah',
        ]);

        // Tabel siswa masih memakai kolom user_id dari skema lama, sehingga nilai default tetap disediakan.
        $siswa = Siswa::create([
            'user_id' => $request->user_id ?? 1,
            'tingkat_id' => $validated['tingkat_id'],
            'username' => $validated['username'],
            'nama_lengkap' => $validated['nama_lengkap'],
            'NIS' => $validated['NIS'],
            'NISN' => $validated['NISN'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'kelas_id' => $validated['kelas_id'],
            'tahun_masuk' => $validated['tahun_masuk'],
            'nama_wali' => $validated['nama_wali'],
            'no_hp_wali' => $request->no_hp_wali,
            'status' => $validated['status'],
            'kategori_keringanan' => $request->kategori_keringanan ?? 'Reguler',
        ]);

        app(ActivityLogService::class)->record('data_master', 'create', 'Menambahkan data siswa '.$siswa->nama_lengkap.'.', $siswa, ['nis' => $siswa->NIS, 'status' => $siswa->status], $request);

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'NISN' => 'required|digits:10|unique:siswa,NISN,'.$id,
            'NIS' => 'required|string|unique:siswa,NIS,'.$id,
            'nama_lengkap' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'kelas_id' => 'required|exists:kelas,id',
            'tingkat_id' => 'required|exists:tingkat_kelas,id',
            'tahun_masuk' => 'required|digits:4',
            'nama_wali' => 'required|string|max:255',
            'status' => 'required|in:Aktif,Nonaktif,Lulus,Pindah',
        ]);

        $siswa->update($request->all());

        app(ActivityLogService::class)->record('data_master', 'update', 'Memperbarui data siswa '.$siswa->nama_lengkap.'.', $siswa, ['nis' => $siswa->NIS, 'status' => $siswa->status], $request);

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        $name = $siswa->nama_lengkap;
        $metadata = ['nis' => $siswa->NIS, 'status' => $siswa->status];
        $siswa->delete();

        app(ActivityLogService::class)->record('data_master', 'delete', 'Menghapus data siswa '.$name.'.', null, $metadata, $request);

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }
}
