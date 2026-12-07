@extends('layouts.siswa')

@section('page-title', 'Status Pengajuan Layanan')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-slate-100">
        <h3 class="font-bold text-slate-800">Tracking Pengajuan Layanan Saya</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-xs font-bold uppercase tracking-wider">
                    <th class="py-3.5 px-6">No. Tiket</th>
                    <th class="py-3.5 px-6">Jenis Layanan</th>
                    <th class="py-3.5 px-6">Tanggal</th>
                    <th class="py-3.5 px-6">Status</th>
                    <th class="py-3.5 px-6">Catatan Petugas</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <tr>
                    <td class="py-4 px-6 font-mono text-xs font-semibold text-emerald-700">#LYN-0012</td>
                    <td class="py-4 px-6 font-semibold text-slate-800">Surat Keterangan Aktif Sekolah</td>
                    <td class="py-4 px-6">01 Des 2026</td>
                    <td class="py-4 px-6">
                        <span class="px-2.5 py-1 text-xs font-semibold bg-amber-100 text-amber-700 rounded-full">Diproses</span>
                    </td>
                    <td class="py-4 px-6 text-slate-600 text-xs">Sedang menunggu tanda tangan Kepala Sekolah.</td>
                </tr>
                <tr>
                    <td class="py-4 px-6 font-mono text-xs font-semibold text-emerald-700">#LYN-0008</td>
                    <td class="py-4 px-6 font-semibold text-slate-800">Legalisir Rapor Semester 1-2</td>
                    <td class="py-4 px-6">18 Nov 2026</td>
                    <td class="py-4 px-6">
                        <span class="px-2.5 py-1 text-xs font-semibold bg-emerald-100 text-emerald-700 rounded-full">Selesai</span>
                    </td>
                    <td class="py-4 px-6 text-emerald-700 font-medium text-xs">Berkas sudah bisa diambil di ruang TU.</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection