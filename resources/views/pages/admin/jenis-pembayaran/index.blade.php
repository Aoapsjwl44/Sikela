@extends('layouts.admin.admin')

@section('title', 'Jenis Pembayaran & Tarif - SIKELA')

@section('content')
<main class="flex-1 space-y-6 px-4 py-6 pb-24 sm:px-6 lg:px-8">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-label-sm text-light-outline">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
                <span>/</span><span>Monitoring Keuangan</span><span>/</span><span class="text-light-primary">Jenis Pembayaran &amp; Tarif</span>
            </nav>
            <h2 class="mt-1 font-headline text-headline-md tracking-tight text-light-on-surface">Jenis Pembayaran &amp; Tarif</h2>
            <p class="mt-1 font-body text-body-sm text-light-outline">Referensi tarif SPP per tingkat kelas yang digunakan sebagai dasar pemantauan tunggakan dan pembayaran.</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white px-4 py-3 shadow-sm">
            <p class="font-label text-label-sm text-light-outline">Sumber data</p>
            <p class="mt-0.5 font-label text-label-md text-light-on-surface">Tabel <span class="font-mono text-mono-sm">tingkat_kelas</span></p>
        </div>
    </div>

    <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <article class="rounded-xl border border-light-outline-variant bg-white p-5 shadow-sm shadow-slate-200/40">
            <p class="font-label text-label-md text-light-outline">Jenis Pembayaran Aktif</p>
            <p class="mt-3 font-headline text-headline-lg tracking-tight text-light-on-surface tabular-nums">1</p>
            <p class="mt-2 font-body text-body-sm text-light-outline">SPP bulanan per tingkat (sesuai skema transaksi saat ini).</p>
        </article>
        <article class="rounded-xl border border-emerald-200/70 bg-emerald-50/40 p-5 shadow-sm shadow-emerald-100/40">
            <p class="font-label text-label-md text-emerald-800/80">Tingkat Kelas Terdaftar</p>
            <p class="mt-3 font-headline text-headline-lg tracking-tight text-emerald-950 tabular-nums">{{ $tingkatKelas->count() }}</p>
            <p class="mt-2 font-body text-body-sm text-emerald-800/70">Tingkat yang memiliki acuan nominal SPP.</p>
        </article>
        <article class="rounded-xl border border-light-outline-variant bg-white p-5 shadow-sm shadow-slate-200/40">
            <p class="font-label text-label-md text-light-outline">Total Siswa (per tingkat)</p>
            <p class="mt-3 font-headline text-headline-lg tracking-tight text-light-on-surface tabular-nums">{{ $totalSiswaAktif }}</p>
            <p class="mt-2 font-body text-body-sm text-light-outline">Akumulasi relasi siswa pada data tingkat.</p>
        </article>
    </section>

    <section class="rounded-xl border border-light-outline-variant bg-white shadow-sm shadow-slate-200/40">
        <div class="border-b border-light-outline-variant px-5 py-4">
            <h3 class="font-headline text-title-lg text-light-on-surface">Tarif SPP per Tingkat</h3>
            <p class="mt-0.5 font-body text-body-sm text-light-outline">Nominal ini menjadi acuan perhitungan tunggakan pada modul monitoring.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] border-collapse text-left">
                <thead>
                    <tr class="border-b border-light-outline-variant bg-slate-50/80 font-label text-label-sm uppercase tracking-[0.06em] text-light-outline">
                        <th class="px-5 py-3.5">Tingkat</th>
                        <th class="px-5 py-3.5">Jenis Pembayaran</th>
                        <th class="px-5 py-3.5 text-right">Nominal SPP</th>
                        <th class="px-5 py-3.5 text-right">Jumlah Siswa</th>
                        <th class="px-5 py-3.5">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant font-body text-body-sm">
                    @forelse($tingkatKelas as $t)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-4 font-medium text-light-on-surface">{{ $t->nama_tingkat }}</td>
                        <td class="px-5 py-4 text-light-on-surface">SPP Bulanan</td>
                        <td class="px-5 py-4 text-right font-mono text-mono-sm tabular-nums text-light-on-surface">Rp {{ number_format((float) $t->nominal_spp, 0, ',', '.') }}</td>
                        <td class="px-5 py-4 text-right tabular-nums text-light-outline">{{ $t->siswa_count }}</td>
                        <td class="px-5 py-4 text-light-outline">Tarif dasar per bulan untuk tingkat {{ $t->nama_tingkat }}.</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-14 text-center">
                            <p class="font-label text-label-lg text-light-on-surface">Belum ada data tingkat kelas.</p>
                            <p class="mt-1 font-body text-body-sm text-light-outline">Tambahkan data tingkat kelas agar tarif SPP dapat dipantau.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="rounded-xl border border-slate-200 bg-slate-50/70 p-5">
        <h3 class="font-label text-label-lg text-light-on-surface">Catatan cakupan</h3>
        <ul class="mt-2 space-y-1 font-body text-body-sm text-light-outline">
            <li>• Modul monitoring saat ini berfokus pada transaksi SPP yang sudah tercatat di sistem.</li>
            <li>• Status pembayaran yang dipantau: <span class="font-medium text-slate-700">lunas</span>, <span class="font-medium text-slate-700">menunggu_verifikasi</span>, dan <span class="font-medium text-slate-700">ditolak</span> (jika ada).</li>
            <li>• Untuk menambah jenis pembayaran lain (non-SPP), diperlukan skema kategori/transaksi tambahan.</li>
        </ul>
    </section>
</main>
@endsection
