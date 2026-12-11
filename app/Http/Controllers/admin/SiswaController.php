<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\TingkatKelas;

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
        $request->validate([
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

        // Simpan data (user_id bisa disesuaikan jika menggunakan relasi otomatis dengan tabel users)
        Siswa::create([
            'user_id' => $request->user_id ?? 1, // Default atau disesuaikan dengan auth/form
            'tingkat_id' => $request->tingkat_id,
            'username' => $request->username,
            'nama_lengkap' => $request->nama_lengkap,
            'NIS' => $request->NIS,
            'NISN' => $request->NISN,
            'jenis_kelamin' => $request->jenis_kelamin,
            'kelas_id' => $request->kelas_id,
            'tahun_masuk' => $request->tahun_masuk,
            'nama_wali' => $request->nama_wali,
            'no_hp_wali' => $request->no_hp_wali,
            'status' => $request->status ?? 'Aktif',
            'kategori_keringanan' => $request->kategori_keringanan ?? 'Reguler',
        ]);

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'NISN' => 'required|digits:10|unique:siswa,NISN,' . $id,
            'NIS' => 'required|string|unique:siswa,NIS,' . $id,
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

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete(); // Soft delete akan otomatis berjalan

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }
}