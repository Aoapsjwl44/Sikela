@extends('layouts.admin.admin')

@section('title', 'Data Tunggakan - SIKELA')

@section('content')
<main class="flex-1 space-y-6 px-4 py-6 pb-24 sm:px-6 lg:px-8">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-label-sm text-light-outline">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
                <span>/</span><span>Monitoring Keuangan</span><span>/</span><span class="text-light-primary">Data Tunggakan</span>
            </nav>
            <h2 class="mt-1 font-headline text-headline-md tracking-tight text-light-on-surface">Data Tunggakan</h2>
            <p class="mt-1 font-body text-body-sm text-light-outline">Monitoring indikasi tunggakan SPP berdasarkan siswa aktif dan transaksi lunas/menunggu verifikasi yang tercatat.</p>
        </div>
    </div>

    <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <article class="rounded-xl border border-amber-200/70 bg-amber-50/50 p-5 shadow-sm shadow-amber-100/40">
            <p class="font-label text-label-md text-amber-800/80">Estimasi Nominal Tunggakan</p>
            <p class="mt-3 font-headline text-headline-lg tracking-tight text-amber-950 tabular-nums">Rp {{ number_format($totalNominal, 0, ',', '.') }}</p>
            <p class="mt-2 font-body text-body-sm text-amber-800/70">Nominal acuan dari tarif SPP tingkat siswa.</p>
        </article>
        <article class="rounded-xl border border-light-outline-variant bg-white p-5 shadow-sm shadow-slate-200/40">
            <p class="font-label text-label-md text-light-outline">Jumlah Item Tunggakan</p>
            <p class="mt-3 font-headline text-headline-lg tracking-tight text-light-on-surface tabular-nums">{{ number_format($jumlahTunggakan) }}</p>
            <p class="mt-2 font-body text-body-sm text-light-outline">Kombinasi siswa + bulan yang belum tercatat lunas/verifikasi.</p>
        </article>
        <article class="rounded-xl border border-light-outline-variant bg-white p-5 shadow-sm shadow-slate-200/40">
            <p class="font-label text-label-md text-light-outline">Siswa Memiliki Tunggakan</p>
            <p class="mt-3 font-headline text-headline-lg tracking-tight text-light-on-surface tabular-nums">{{ number_format($jumlahSiswaMenunggak) }}</p>
            <p class="mt-2 font-body text-body-sm text-light-outline">Siswa aktif dengan minimal satu bulan belum tercatat bayar.</p>
        </article>
    </section>

    <section class="rounded-xl border border-light-outline-variant bg-white shadow-sm shadow-slate-200/40">
        <div class="border-b border-light-outline-variant px-5 py-4">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h3 class="font-headline text-title-lg text-light-on-surface">Daftar Indikasi Tunggakan</h3>
                    <p class="mt-0.5 font-body text-body-sm text-light-outline">Gunakan filter untuk mempersempit data berdasarkan kelas, tahun ajaran, bulan, atau nama/NIS.</p>
                </div>
                <div class="rounded-lg bg-slate-50 px-3 py-2 font-label text-label-sm text-light-outline ring-1 ring-slate-200">{{ $total }} data</div>
            </div>

            <form method="GET" action="{{ route('admin.tunggakan.index') }}" class="mt-4 grid grid-cols-1 gap-3 md:grid-cols-12">
                <div class="md:col-span-3">
                    <label class="block font-label text-label-sm text-light-outline">Tahun Ajaran</label>
                    <select name="tahun_ajaran_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        <option value="">Semua / tidak difilter</option>
                        @foreach($tahunAjarans as $ta)
                            <option value="{{ $ta->id }}" {{ (string)($filters['tahun_ajaran_id'] ?? '') === (string)$ta->id ? 'selected' : '' }}>{{ $ta->tahun }} {{ $ta->is_active ? '(Aktif)' : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-3">
                    <label class="block font-label text-label-sm text-light-outline">Kelas</label>
                    <select name="kelas_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        <option value="">Semua kelas</option>
                        @foreach($kelasList as $k)
                            <option value="{{ $k->id }}" {{ (string)($filters['kelas_id'] ?? '') === (string)$k->id ? 'selected' : '' }}>{{ $k->nama_kelas }} ({{ $k->tingkat_kelas }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block font-label text-label-sm text-light-outline">Bulan</label>
                    <select name="bulan_saat_bayar" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        <option value="">Semua bulan</option>
                        @foreach($bulanList as $b)
                            <option value="{{ $b }}" {{ ($filters['bulan_saat_bayar'] ?? '') === $b ? 'selected' : '' }}>{{ ucfirst($b) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block font-label text-label-sm text-light-outline">Cari Siswa</label>
                    <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nama / NIS / NISN" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                </div>
                <div class="md:col-span-2 flex items-end gap-2">
                    <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-lg bg-slate-900 px-3 py-2.5 font-label text-label-sm text-white hover:bg-slate-800">Filter</button>
                    <a href="{{ route('admin.tunggakan.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3 py-2.5 font-label text-label-sm text-slate-700 hover:bg-slate-50">Reset</a>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[920px] border-collapse text-left">
                <thead>
                    <tr class="border-b border-light-outline-variant bg-slate-50/80 font-label text-label-sm uppercase tracking-[0.06em] text-light-outline">
                        <th class="px-5 py-3.5">Siswa</th>
                        <th class="px-5 py-3.5">Kelas</th>
                        <th class="px-5 py-3.5">Bulan</th>
                        <th class="px-5 py-3.5">Tingkat</th>
                        <th class="px-5 py-3.5 text-right">Nominal Acuan</th>
                        <th class="px-5 py-3.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant font-body text-body-sm">
                    @forelse($items as $row)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4">
                                <p class="font-medium text-light-on-surface">{{ $row['siswa']->nama_lengkap }}</p>
                                <p class="mt-0.5 text-xs text-light-outline">NIS {{ $row['siswa']->NIS ?? '-' }} · NISN {{ $row['siswa']->NISN ?? '-' }}</p>
                            </td>
                            <td class="px-5 py-4 text-light-on-surface">{{ $row['kelas'] }}</td>
                            <td class="px-5 py-4 capitalize text-light-on-surface">{{ $row['bulan'] }}</td>
                            <td class="px-5 py-4 text-light-outline">{{ $row['tingkat'] }}</td>
                            <td class="px-5 py-4 text-right font-mono text-mono-sm tabular-nums text-light-on-surface">Rp {{ number_format((float) $row['nominal'], 0, ',', '.') }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-1 font-label text-label-sm text-amber-700 ring-1 ring-amber-200">Belum tercatat lunas</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-14 text-center">
                                <p class="font-label text-label-lg text-light-on-surface">Tidak ada indikasi tunggakan untuk filter ini</p>
                                <p class="mt-1 font-body text-body-sm text-light-outline">Semua siswa aktif pada filter terpilih sudah memiliki transaksi lunas/menunggu verifikasi, atau data belum tersedia.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-light-outline-variant px-5 py-4">
            <p class="font-body text-body-sm text-light-outline">Menampilkan {{ $items->count() }} dari {{ $total }} data (halaman {{ $page }} / {{ $lastPage }}).</p>
            <div class="flex items-center gap-2">
                @php $q = request()->query(); @endphp
                <a href="{{ route('admin.tunggakan.index', array_merge($q, ['page' => max(1, $page-1)])) }}" class="rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-label-sm text-slate-700 hover:bg-slate-50 {{ $page <= 1 ? 'pointer-events-none opacity-50' : '' }}">Sebelumnya</a>
                <a href="{{ route('admin.tunggakan.index', array_merge($q, ['page' => min($lastPage, $page+1)])) }}" class="rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-label-sm text-slate-700 hover:bg-slate-50 {{ $page >= $lastPage ? 'pointer-events-none opacity-50' : '' }}">Berikutnya</a>
            </div>
        </div>
    </section>

    <section class="rounded-xl border border-slate-200 bg-slate-50/70 p-5">
        <h3 class="font-label text-label-lg text-light-on-surface">Cara pembacaan data</h3>
        <ul class="mt-2 space-y-1 font-body text-body-sm text-light-outline">
            <li>• Tunggakan dihitung dari <span class="font-medium text-slate-700">siswa berstatus Aktif</span> yang belum memiliki transaksi SPP (status <span class="font-medium text-slate-700">lunas</span> atau <span class="font-medium text-slate-700">menunggu verifikasi</span>) untuk bulan/tahun ajaran yang dipilih.</li>
            <li>• Nominal menggunakan acuan <span class="font-medium text-slate-700">nominal_spp</span> dari tingkat kelas siswa (bukan nilai tagihan faktur terpisah).</li>
            <li>• Jika filter tahun ajaran kosong, pengecekan dilakukan tanpa pembatas tahun ajaran.</li>
        </ul>
    </section>
</main>
@endsection
