<?php
namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class DistribusiTagihanController extends Controller
{
    // Menampilkan halaman form kirim pengumuman
    public function index()
    {
        return view('pages.bendahara.tagihan.distribusi');
    }

    // Memproses pengiriman pengumuman / notifikasi ke siswa
    public function store(Request $request)
    {
        $request->validate([
            'juduls' => 'required|string|max:255',
            'pesan' => 'required|string',
            'tingkatan' => 'required',
            'jurusan' => 'required',
            'metode_target' => 'required|in:semua,tertentu',
        ]);

        // 1. Query mencari data siswa berdasarkan filter tingkatan & jurusan
        $querySiswa = User::where('role', 'siswa'); // Sesuaikan dengan kolom role di tabel user Anda

        if ($request->tingkatan !== 'semua') {
            $querySiswa->where('tingkatan', $request->tingkatan);
        }
        if ($request->jurusan !== 'semua') {
            $querySiswa->where('jurusan', $request->jurusan);
        }

        // Jika memilih siswa tertentu (berdasarkan nama atau NIS)
        if ($request->metode_target === 'tertentu' && $request->filled('siswa_tertentu')) {
            $querySiswa->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->siswa_tertentu . '%')
                  ->orWhere('nis', 'like', '%' . $request->siswa_tertentu . '%');
            });
        }

        $siswas = $querySiswa->get();

        // 2. Looping untuk mengirimkan notifikasi ke masing-masing siswa
        foreach ($siswas as $siswa) {
            // Contoh jika Anda punya tabel 'notifications' / 'notifikasis' di database:
            /*
            \App\Models\Notifikasi::create([
                'user_id' => $siswa->id,
                'judul' => $request->juduls,
                'pesan' => $request->pesan,
                'dibaca' => false,
            ]);
            */
        }

        return redirect()->route('bendahara.tagihan.distribusi')
            ->with('success', 'Pengumuman dan informasi keuangan berhasil dikirim ke ' . $siswas->count() . ' siswa!');
    }
}