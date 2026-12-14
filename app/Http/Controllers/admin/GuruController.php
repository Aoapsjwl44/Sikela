<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;
use App\Services\ActivityLogService;

class GuruController extends Controller
{
    public function index()
    {
        $guru = Guru::all();

        return view('pages.admin.guru.index', compact('guru'));
    }

    public function store(Request $request)
    {
        $guru = Guru::create($request->all());
        app(ActivityLogService::class)->record('data_master', 'create', 'Menambahkan data guru '.$guru->nama.'.', $guru, ['nip' => $guru->nip], $request);

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);
        $guru->update($request->all());
        app(ActivityLogService::class)->record('data_master', 'update', 'Memperbarui data guru '.$guru->nama.'.', $guru, ['nip' => $guru->nip], $request);

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);
        $name = $guru->nama;
        $metadata = ['nip' => $guru->nip];
        $guru->delete();

        app(ActivityLogService::class)->record('data_master', 'delete', 'Menghapus data guru '.$name.'.', null, $metadata, $request);

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil dihapus.');
    }
}
