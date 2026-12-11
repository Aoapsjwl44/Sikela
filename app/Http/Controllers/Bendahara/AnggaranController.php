<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\PengajuanDana;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnggaranController extends Controller
{
    public function index()
    {
        // Ambil semua daftar pengajuan dana
        $anggarans = PengajuanDana::latest()->get();

        return view('pages.bendahara.anggaran.index', compact('anggarans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_pengajuan'   => 'required|string|max:150',
            'nominal_pengajuan' => 'required|numeric',
            'rincian_pengajuan' => 'required|string',
        ]);

        PengajuanDana::create([
            'kode_pengajuan'    => 'ANG-' . date('Ymd') . '-' . rand(100, 999),
            'bendahara_id'      => Auth::id() ?? 1,
            'judul_pengajuan'   => $request->judul_pengajuan,
            'rincian_pengajuan' => $request->rincian_pengajuan,
            'nominal_pengajuan' => $request->nominal_pengajuan,
            'status_pengajuan'  => 'pending', // Sesuai default enum migrasi
            'tanggal_pengajuan' => now(),
        ]);

        return redirect()->route('bendahara.anggaran')->with('success', 'Pengajuan anggaran berhasil dibuat!');
    }

    // Aksi Bendahara: Teruskan / Setujui (Sesuaikan dengan enum migrasi)
    public function teruskan($id)
    {
        $anggaran = PengajuanDana::findOrFail($id);
        
        // Karena enum migrasi hanya ada 'pending', 'disetujui', 'ditolak', 
        // kita ubah status menjadi 'disetujui' atau tambahkan 'diteruskan' di migrasi jika butuh.
        $anggaran->update([
            'status_pengajuan' => 'disetujui',
            'disetujui_oleh'   => Auth::id() ?? 1,
        ]);

        return back()->with('success', 'Pengajuan berhasil diproses.');
    }

    // Aksi Bendahara: Kembalikan untuk Revisi / Tolak
    public function revisi(Request $request, $id)
    {
        $anggaran = PengajuanDana::findOrFail($id);
        
        $anggaran->update([
            'status_pengajuan'  => 'ditolak', // Atau sesuaikan dengan status di migrasi
            'catatan_pengajuan' => $request->catatan,
        ]);

        return back()->with('success', 'Pengajuan dikembalikan/ditolak.');
    }
}