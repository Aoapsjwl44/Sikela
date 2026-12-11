<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Guru; // Sesuaikan dengan lokasi Model Guru Anda jika berbeda

class GuruController extends Controller
{
    public function index()
    {
        // Ambil semua data guru dari database
        $guru = Guru::all(); 

        // Mengarahkan ke view di resources/views/pages/admin/guru/index.blade.php
        return view('pages.admin.guru.index', compact('guru'));
    }

    public function store(Request $request)
    {
        // Validasi opsional bisa ditambahkan di sini
        Guru::create($request->all());

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);
        $guru->update($request->all());

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);
        $guru->delete();

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil dihapus.');
    }
}