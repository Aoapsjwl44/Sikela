<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\JenisTagihan;
use Illuminate\Http\Request;

class JenisTagihanController extends Controller
{
    public function index()
    {
        $tagihans = JenisTagihan::latest()->get();
        return view('pages.bendahara.tagihan.jenis', compact('tagihans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_tagihan' => 'required|string|max:255',
            'nominal' => 'required|numeric',
            'periode' => 'required|in:bulanan,sekali_bayar,berulang',
            'tanggal_mulai' => 'required|date',
            'batas_waktu' => 'required|date',
            'target_sasaran' => 'required|string',
        ]);

        JenisTagihan::create([
            'nama_tagihan' => $request->nama_tagihan,
            'deskripsi' => $request->deskripsi,
            'nominal' => $request->nominal,
            'periode' => $request->periode,
            'tanggal_mulai' => $request->tanggal_mulai,
            'batas_waktu' => $request->batas_waktu,
            'target_sasaran' => $request->target_sasaran,
            'is_aktif' => true,
        ]);

        return redirect()->route('bendahara.tagihan.jenis')->with('success', 'Jenis tagihan berhasil ditambahkan!');
    }

    public function toggleStatus($id)
    {
        $tagihan = JenisTagihan::findOrFail($id);
        $tagihan->update(['is_aktif' => !$tagihan->is_aktif]);

        return back()->with('success', 'Status tagihan berhasil diperbarui.');
    }
}