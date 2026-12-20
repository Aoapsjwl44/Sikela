@extends('layouts.admin.admin')

@section('title', 'Persetujuan Pengajuan Anggaran')

@section('content')
<div class="space-y-5">
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <h1 class="font-headline text-headline-sm text-slate-900">Persetujuan Pengajuan Anggaran</h1>
        <p class="mt-1 font-body text-body-sm text-slate-500">Daftar pengajuan dana Bendahara yang menunggu pemeriksaan Admin.</p>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ session('error') }}</div>
    @endif

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Kode</th>
                        <th class="px-4 py-3">Pengajuan</th>
                        <th class="px-4 py-3">Pemohon</th>
                        <th class="px-4 py-3 text-right">Nominal</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($anggarans as $item)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs">{{ $item->kode_pengajuan }}</td>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-800">{{ $item->judul_pengajuan }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ $item->rincian_pengajuan }}</p>
                                @if($item->catatan_pengajuan)
                                    <p class="mt-1 text-xs text-rose-600">Catatan: {{ $item->catatan_pengajuan }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->bendahara->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format($item->nominal_pengajuan, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                @if($item->status_pengajuan === 'pending')
                                    <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-800">Pending</span>
                                @elseif($item->status_pengajuan === 'disetujui')
                                    <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-800">Disetujui</span>
                                @else
                                    <span class="rounded-full bg-rose-100 px-2.5 py-1 text-xs font-semibold text-rose-800">Ditolak</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($item->status_pengajuan === 'pending')
                                    <div class="flex justify-center gap-2">
                                        <form action="{{ route('admin.anggaran.setujui', $item->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="rounded-lg bg-emerald-700 px-3 py-2 text-xs font-semibold text-white">Setujui</button>
                                        </form>
                                        <form action="{{ route('admin.anggaran.tolak', $item->id) }}" method="POST" class="flex gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <input name="catatan_pengajuan" type="text" maxlength="2000" placeholder="Catatan penolakan" class="w-40 rounded-lg border-slate-300 text-xs">
                                            <button type="submit" class="rounded-lg bg-rose-600 px-3 py-2 text-xs font-semibold text-white">Tolak</button>
                                        </form>
                                    </div>
                                @else
                                    <p class="text-center text-xs text-slate-400">Sudah diproses</p>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-400">Belum ada pengajuan anggaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
