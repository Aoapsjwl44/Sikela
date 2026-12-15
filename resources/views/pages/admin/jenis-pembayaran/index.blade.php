@extends('layouts.admin.admin')

@section('title', 'Jenis Pembayaran & Tarif - SIKELA')

@section('content')
<div class="space-y-4 pb-4">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
                <span>/</span><span>Monitoring Keuangan</span><span>/</span><span class="text-light-primary">Jenis Pembayaran &amp; Tarif</span>
            </nav>
            <h2 class="mt-1 font-headline text-[20px] font-semibold leading-7 tracking-tight text-light-on-surface">Jenis Pembayaran &amp; Tarif</h2>
            <p class="mt-1 font-body text-[12px] text-light-outline">Referensi tarif SPP per tingkat kelas yang digunakan sebagai dasar pemantauan tunggakan dan pembayaran.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.jenis-pembayaran.export.excel') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg class="h-4 w-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 12L12 16.5m0 0L16.5 12M12 16.5V3"/></svg>
                <span>Export Excel</span>
            </a>
            <a href="{{ route('admin.jenis-pembayaran.export.pdf') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                <span>Export PDF</span>
            </a>
        </div>
    </div>

    <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
            <p class="font-label text-[12px] text-light-outline">Jenis Pembayaran Aktif</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">1</p>
            <p class="mt-1.5 font-body text-[12px] text-light-outline">SPP bulanan per tingkat (sesuai skema transaksi saat ini).</p>
        </article>
        <article class="rounded-lg border border-emerald-200/70 bg-emerald-50/40 p-4 shadow-sm shadow-emerald-100/40">
            <p class="font-label text-[12px] text-emerald-800/80">Tingkat Kelas Terdaftar</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-emerald-950 tabular-nums">{{ $tingkatKelas->count() }}</p>
            <p class="mt-1.5 font-body text-[12px] text-emerald-800/70">Tingkat yang memiliki acuan nominal SPP.</p>
        </article>
        <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
            <p class="font-label text-[12px] text-light-outline">Total Siswa (per tingkat)</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">{{ $totalSiswaAktif }}</p>
            <p class="mt-1.5 font-body text-[12px] text-light-outline">Akumulasi relasi siswa pada data tingkat.</p>
        </article>
    </section>

    <section class="rounded-lg border border-light-outline-variant bg-white shadow-sm shadow-slate-200/40">
        <div class="border-b border-light-outline-variant px-4 py-3">
            <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Tarif SPP per Tingkat</h3>
            <p class="mt-0.5 font-body text-[12px] text-light-outline">Nominal ini menjadi acuan perhitungan tunggakan pada modul monitoring.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] border-collapse text-left">
                <thead>
                    <tr class="border-b border-light-outline-variant bg-slate-50/80 font-label text-[11px] uppercase tracking-[0.06em] text-light-outline">
                        <th class="px-3 py-2.5">Tingkat</th>
                        <th class="px-3 py-2.5">Jenis Pembayaran</th>
                        <th class="px-3 py-2.5 text-right">Nominal SPP</th>
                        <th class="px-3 py-2.5 text-right">Jumlah Siswa</th>
                        <th class="px-3 py-2.5">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant font-body text-[12px]">
                    @forelse($tingkatKelas as $t)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-4 py-3 font-medium text-light-on-surface">{{ $t->nama_tingkat }}</td>
                        <td class="px-4 py-3 text-light-on-surface">SPP Bulanan</td>
                        <td class="px-4 py-3 text-right font-mono text-[12px] tabular-nums text-light-on-surface">Rp {{ number_format((float) $t->nominal_spp, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right tabular-nums text-light-outline">{{ $t->siswa_count }}</td>
                        <td class="px-4 py-3 text-light-outline">Tarif dasar per bulan untuk tingkat {{ $t->nama_tingkat }}.</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center">
                            <p class="font-label text-[13px] text-light-on-surface">Belum ada data tingkat kelas.</p>
                            <p class="mt-1 font-body text-[12px] text-light-outline">Tambahkan data tingkat kelas agar tarif SPP dapat dipantau.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="rounded-xl border border-slate-200 bg-slate-50/70 p-5">
        <h3 class="font-label text-[13px] text-light-on-surface">Catatan cakupan</h3>
        <ul class="mt-2 space-y-1 font-body text-[12px] text-light-outline">
            <li>• Modul monitoring saat ini berfokus pada transaksi SPP yang sudah tercatat di sistem.</li>
            <li>• Status pembayaran yang dipantau: <span class="font-medium text-slate-700">lunas</span>, <span class="font-medium text-slate-700">menunggu_verifikasi</span>, dan <span class="font-medium text-slate-700">ditolak</span> (jika ada).</li>
            <li>• Untuk menambah jenis pembayaran lain (non-SPP), diperlukan skema kategori/transaksi tambahan.</li>
        </ul>
    </section>
</div>
@endsection
