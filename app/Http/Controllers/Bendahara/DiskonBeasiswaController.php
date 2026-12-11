<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DiskonBeasiswa;
use App\Models\JenisTagihan;
use Illuminate\Support\Facades\DB;

class DiskonBeasiswaController extends Controller
{
    public function index()
    {
        $programDiskon = DiskonBeasiswa::all();
        $jenisTagihans = JenisTagihan::all(); // Kanggo pilihan dina form pas nerapkeun ka siswa
        
        // Lokasi view disaluyukeun sareng struktur folder anjeun
        return view('pages.bendahara.diskon.index', compact('programDiskon', 'jenisTagihans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_program' => 'required|string|max:255',
            'jenis_potongan' => 'required|in:nominal,persen',
            'nilai_potongan' => 'required|numeric',
        ]);

        DiskonBeasiswa::create([
            'nama_program' => $request->nama_program,
            'jenis_potongan' => $request->jenis_potongan,
            'nilai_potongan' => $request->nilai_potongan,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->back()->with('success', 'Program diskon/beasiswa berhasil ditambahkan.');
    }

    public function assignToSiswa(Request $request)
    {
        $request->validate([
            'diskon_beasiswa_id' => 'required|exists:diskon_beasiswa,id',
            'nisn_siswa' => 'required|string',
            'jenis_tagihan_id' => 'required|exists:jenis_tagihan,id', // Dilereskeun
        ]);

        DB::table('siswa_diskon_beasiswa')->insert([
            'diskon_beasiswa_id' => $request->diskon_beasiswa_id,
            'nisn_siswa' => $request->nisn_siswa,
            'jenis_tagihan_id' => $request->jenis_tagihan_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Beasiswa berhasil diterapkan ke siswa.');
    }
}