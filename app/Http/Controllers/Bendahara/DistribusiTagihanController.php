<?php
namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use App\Models\Siswa;
use App\Models\TingkatKelas;
use App\Notifications\BendaharaNotification;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class DistribusiTagihanController extends Controller
{
    public function index()
    {
        $tingkatOptions = TingkatKelas::orderByRaw("CASE nama_tingkat WHEN 'X' THEN 1 WHEN 'XI' THEN 2 WHEN 'XII' THEN 3 ELSE 99 END")->get();
        $jurusanOptions = Jurusan::orderBy('kode_jurusan')->get();
        return view('pages.bendahara.tagihan.distribusi', compact(
            'tingkatOptions',
            'jurusanOptions',
        ));
    }

    public function siswaOptions(Request $request)
    {
        $tingkatan = $request->string('tingkatan')->toString();
        $jurusan = (int) $request->input('jurusan');

        $siswas = Siswa::with(['tingkat', 'kelas.jurusan'])
            ->whereNull('deleted_at')
            ->whereHas('tingkat', function ($query) use ($tingkatan) {
                $query->where('nama_tingkat', $tingkatan);
            })
            ->whereHas('kelas.jurusan', function ($query) use ($jurusan) {
                $query->whereKey($jurusan);
            })
            ->whereHas('user')
            ->orderBy('nama_lengkap')
            ->get(['id', 'nama_lengkap', 'NIS']);

        return response()->json(['siswas' => $siswas]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'juduls' => 'required|string|max:255',
            'pesan' => 'required|string',
            'tingkatan' => 'required|string',
            'jurusan' => 'required|string',
            'metode_target' => 'required|in:semua,tertentu',
            'siswa_id' => 'nullable|integer|exists:siswa,id',
        ]);

        $querySiswa = Siswa::with(['user', 'tingkat', 'kelas.jurusan'])
            ->whereNull('deleted_at')
            ->whereHas('user');

        if ($request->metode_target === 'semua' && $request->string('tingkatan')->toString() !== 'semua') {
            $querySiswa->whereHas('tingkat', function ($query) use ($request) {
                $query->where('nama_tingkat', $request->tingkatan);
            });
        }
        if ($request->metode_target === 'semua' && $request->string('jurusan')->toString() !== 'semua') {
            $querySiswa->whereHas('kelas.jurusan', function ($query) use ($request) {
                $query->whereKey((int) $request->jurusan);
            });
        }

        if ($request->metode_target === 'tertentu') {
            $request->validate(['siswa_id' => 'required|integer|exists:siswa,id']);

            $tingkatan = $request->string('tingkatan')->toString();
            $jurusan = (int) $request->input('jurusan');
            $selectedSiswaMatchesFilter = Siswa::whereKey((int) $request->siswa_id)
                ->whereNull('deleted_at')
                ->whereHas('tingkat', fn ($query) => $query->where('nama_tingkat', $tingkatan))
                ->whereHas('kelas.jurusan', fn ($query) => $query->whereKey($jurusan))
                ->exists();

            if ($tingkatan === 'semua' || $jurusan === 0 || ! $selectedSiswaMatchesFilter) {
                throw ValidationException::withMessages([
                    'siswa_id' => 'Siswa yang dipilih harus sesuai dengan tingkat dan jurusan yang dipilih.',
                ]);
            }

            $querySiswa->whereKey((int) $request->siswa_id);
        }

        $siswas = $querySiswa->get();

        foreach ($siswas as $siswa) {
            if ($siswa->user) {
                $siswa->user->notify(new BendaharaNotification(
                    $request->juduls,
                    $request->pesan,
                ));
            }
        }

        return redirect()->route('bendahara.tagihan.distribusi')
            ->with('success', 'Pengumuman dan informasi keuangan berhasil dikirim ke ' . $siswas->count() . ' siswa!');
    }
}