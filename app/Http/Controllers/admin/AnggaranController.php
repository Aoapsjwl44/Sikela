<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanDana;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnggaranController extends Controller
{
    public function index()
    {
        $anggarans = PengajuanDana::with(['bendahara', 'approver'])->latest()->get();

        return view('pages.admin.anggaran.index', compact('anggarans'));
    }

    public function setujui(int $id)
    {
        $anggaran = PengajuanDana::findOrFail($id);

        if ($anggaran->status_pengajuan !== 'pending') {
            return back()->with('error', 'Pengajuan sudah diproses.');
        }

        $anggaran->update([
            'status_pengajuan' => 'disetujui',
            'disetujui_oleh' => Auth::id(),
            'catatan_pengajuan' => null,
        ]);

        return back()->with('success', 'Pengajuan anggaran disetujui.');
    }

    public function tolak(Request $request, int $id)
    {
        $request->validate([
            'catatan_pengajuan' => ['nullable', 'string', 'max:2000'],
        ]);

        $anggaran = PengajuanDana::findOrFail($id);

        if ($anggaran->status_pengajuan !== 'pending') {
            return back()->with('error', 'Pengajuan sudah diproses.');
        }

        $anggaran->update([
            'status_pengajuan' => 'ditolak',
            'disetujui_oleh' => Auth::id(),
            'catatan_pengajuan' => $request->catatan_pengajuan,
        ]);

        return back()->with('success', 'Pengajuan anggaran ditolak.');
    }
}
