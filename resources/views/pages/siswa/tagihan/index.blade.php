@extends('layouts.siswa.siswa')

@section('page-title', 'Tagihan Saya')

@section('content')
<div class="space-y-6">
    <div class="rounded-2xl border border-rose-900/15 bg-gradient-to-r from-emerald-50 to-amber-50 p-6 shadow-sm">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-rose-800">Tagihan bulan ini</span>
                <h1 class="mt-1 text-2xl font-bold text-rose-950">SPP Desember 2026</h1>
                <p class="mt-2 text-sm text-slate-600">Jatuh tempo 10 Desember 2026</p>
            </div>
            <div class="sm:text-right">
                <p class="text-sm text-slate-600">Total yang perlu dibayar</p>
                <p class="mt-1 text-3xl font-bold text-rose-950">Rp 350.000</p>
                <span class="mt-2 inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">Belum lunas</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Tagihan belum lunas</p>
            <p class="mt-2 text-2xl font-bold text-slate-800">Rp 350.000</p>
            <p class="mt-1 text-xs text-slate-500">1 tagihan menunggu pembayaran</p>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pembayaran terakhir</p>
            <p class="mt-2 text-2xl font-bold text-emerald-700">Rp 350.000</p>
            <p class="mt-1 text-xs text-slate-500">SPP November 2026 · 01 Nov 2026</p>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-bold text-slate-800">Rincian Tagihan</h2>
                <p class="mt-1 text-xs text-slate-500">Daftar tagihan dan status pembayarannya.</p>
            </div>
            <a href="{{ route('siswa.pembayaran.riwayat') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">
                Lihat riwayat pembayaran
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left">
                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Periode</th>
                        <th class="px-5 py-3.5">Jatuh tempo</th>
                        <th class="px-5 py-3.5">Nominal</th>
                        <th class="px-5 py-3.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <tr>
                        <td class="px-5 py-4">
                            <span class="block font-semibold text-slate-800">SPP Desember 2026</span>
                            <span class="mt-1 block text-xs text-slate-500">Tagihan bulanan</span>
                        </td>
                        <td class="px-5 py-4 text-slate-600">10 Des 2026</td>
                        <td class="px-5 py-4 font-bold text-slate-800">Rp 350.000</td>
                        <td class="px-5 py-4">
                            <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">Belum lunas</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-5 py-4">
                            <span class="block font-semibold text-slate-800">SPP November 2026</span>
                            <span class="mt-1 block text-xs text-slate-500">Tagihan bulanan</span>
                        </td>
                        <td class="px-5 py-4 text-slate-600">Dibayar 01 Nov 2026</td>
                        <td class="px-5 py-4 font-bold text-slate-800">Rp 350.000</td>
                        <td class="px-5 py-4">
                            <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Lunas</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
