@extends('layouts.siswa.siswa')

@section('page-title', 'Dashboard Siswa')

@section('content')
@php
    $user = Auth::user();
    $nama = $siswa->nama_lengkap ?? $user->name ?? 'Siswa';
    $nis = $siswa->NIS ?? $siswa->nis ?? $siswa->NISN ?? $siswa->nisn ?? '-';
    $kelasNama = $siswa?->kelas?->nama_kelas ?? $siswa?->kelas?->nama ?? '-';
    $fmtRp = fn($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
@endphp

<div class="w-full min-w-0 space-y-6">

    <!-- Banner -->
    <div class="flex flex-col items-start justify-between gap-4 rounded-2xl border border-emerald-600/50 bg-gradient-to-r from-emerald-800 via-emerald-700 to-teal-800 p-4 text-white shadow-lg sm:p-6 md:flex-row md:items-center">
        <div class="min-w-0 flex-1">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-300">Portal Siswa SIKELA</span>
            <h1 class="mt-1 break-words text-xl font-bold sm:text-2xl">Selamat datang, {{ $nama }}</h1>
            <p class="mt-1 text-sm text-emerald-100">
                Pantau tagihan, riwayat pembayaran, dan informasi layanan sekolah Anda di satu tempat.
            </p>
        </div>
        <div class="flex w-full shrink-0 gap-5 rounded-xl border border-amber-400/30 bg-slate-900/25 px-4 py-3 text-sm backdrop-blur-md sm:w-auto sm:gap-6 sm:px-5 sm:py-3.5">
            <div class="min-w-0">
                <span class="block text-xs text-amber-300/80">NIS / NISN</span>
                <span class="font-semibold tracking-wide">{{ $nis }}</span>
            </div>
            <div class="min-w-0 border-l border-white/15 pl-5 sm:pl-6">
                <span class="block text-xs text-amber-300/80">Kelas</span>
                <span class="font-semibold">{{ $kelasNama }}</span>
            </div>
        </div>
    </div>

    <!-- Aksi cepat -->
    <div class="min-w-0 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm sm:p-6">
        <h3 class="mb-4 text-sm font-bold uppercase tracking-wider text-slate-500">Aksi Cepat</h3>
<<<<<<< Updated upstream
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-5">
            <a href="{{ route('siswa.tagihan.index') }}" class="group w-full min-w-0 rounded-xl border border-slate-100 p-4 text-center transition-all hover:border-emerald-300 hover:bg-emerald-50/40">
=======
        <div class="flex flex-wrap justify-center gap-3">
            <a href="{{ route('siswa.tagihan.index') }}" class="group basis-[calc(50%_-_0.375rem)] max-w-48 rounded-xl border border-slate-100 p-4 text-center transition-all hover:border-emerald-300 hover:bg-emerald-50/40 sm:basis-[calc(33.333%_-_0.5rem)] lg:basis-[calc(25%_-_0.5625rem)]">
>>>>>>> Stashed changes
                <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 transition-transform group-hover:scale-110">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                </div>
                <span class="block text-sm font-semibold text-slate-700">Lihat Tagihan</span>
            </a>
<<<<<<< Updated upstream
            <a href="{{ route('siswa.pembayaran.index') }}" class="group w-full min-w-0 rounded-xl border border-slate-100 p-4 text-center transition-all hover:border-emerald-300 hover:bg-emerald-50/40">
=======
            <a href="{{ route('siswa.pembayaran.index') }}" class="group basis-[calc(50%_-_0.375rem)] max-w-48 rounded-xl border border-slate-100 p-4 text-center transition-all hover:border-emerald-300 hover:bg-emerald-50/40 sm:basis-[calc(33.333%_-_0.5rem)] lg:basis-[calc(25%_-_0.5625rem)]">
>>>>>>> Stashed changes
                <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-xl bg-teal-100 text-teal-700 transition-transform group-hover:scale-110">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/></svg>
                </div>
                <span class="block text-sm font-semibold text-slate-700">Riwayat Pembayaran</span>
            </a>
<<<<<<< Updated upstream
            <a href="{{ route('siswa.pengumuman.index') }}" class="group w-full min-w-0 rounded-xl border border-slate-100 p-4 text-center transition-all hover:border-emerald-300 hover:bg-emerald-50/40">
                <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-xl bg-sky-100 text-sky-700 transition-transform group-hover:scale-110">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6"/></svg>
                </div>
                <span class="block text-sm font-semibold text-slate-700">Pengumuman</span>
            </a>
            <a href="{{ route('siswa.profil.index') }}" class="group w-full min-w-0 rounded-xl border border-slate-100 p-4 text-center transition-all hover:border-emerald-300 hover:bg-emerald-50/40">
=======
            <a href="{{ route('siswa.profil.index') }}" class="group basis-[calc(50%_-_0.375rem)] max-w-48 rounded-xl border border-slate-100 p-4 text-center transition-all hover:border-emerald-300 hover:bg-emerald-50/40 sm:basis-[calc(33.333%_-_0.5rem)] lg:basis-[calc(25%_-_0.5625rem)]">
>>>>>>> Stashed changes
                <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-700 transition-transform group-hover:scale-110">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <span class="block text-sm font-semibold text-slate-700">Profil Saya</span>
            </a>
<<<<<<< Updated upstream
            <a href="{{ route('siswa.kontak.index') }}" class="group col-span-2 w-full min-w-0 rounded-xl border border-slate-100 p-4 text-center transition-all hover:border-emerald-300 hover:bg-emerald-50/40 sm:col-span-1">
=======
            <a href="{{ route('siswa.kontak.index') }}" class="group basis-[calc(50%_-_0.375rem)] max-w-48 rounded-xl border border-slate-100 p-4 text-center transition-all hover:border-emerald-300 hover:bg-emerald-50/40 sm:basis-[calc(33.333%_-_0.5rem)] lg:basis-[calc(25%_-_0.5625rem)]">
>>>>>>> Stashed changes
                <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 transition-transform group-hover:scale-110">
                    ❓
                </div>
                <span class="block text-sm font-semibold text-slate-700">Pusat Bantuan</span>
            </a>
        </div>
    </div>

    <!-- Riwayat terbaru -->
    <div class="min-w-0 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-4 sm:px-6 sm:py-6">
            <h3 class="text-base font-bold text-slate-800">Transaksi Terbaru</h3>
            <a href="{{ route('siswa.pembayaran.index') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 hover:underline">Lihat semua</a>
        </div>
        <div class="w-full overflow-x-auto">
            <table class="w-full min-w-[600px] border-collapse text-left">
                <thead>
                    <tr class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-400">
                        <th class="px-4 py-3.5 sm:px-6">Kode</th>
                        <th class="px-4 py-3.5 sm:px-6">Tanggal</th>
                        <th class="px-4 py-3.5 sm:px-6">Nominal</th>
                        <th class="px-4 py-3.5 sm:px-6">Metode</th>
                        <th class="px-4 py-3.5 sm:px-6">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                    @forelse($transaksiTerbaru as $trx)
                        @php
                            $status = $trx->status ?? '-';
                            $badge = match($status) {
                                'lunas' => 'bg-emerald-100 text-emerald-700',
                                'menunggu_verifikasi' => 'bg-amber-100 text-amber-700',
                                'sebagian' => 'bg-sky-100 text-sky-700',
                                'ditolak' => 'bg-rose-100 text-rose-700',
                                default => 'bg-slate-100 text-slate-700',
                            };
                            $label = $status === 'menunggu_verifikasi' ? 'Menunggu Verifikasi' : ucfirst(str_replace('_',' ',$status));
                        @endphp
                        <tr>
                            <td class="whitespace-nowrap px-4 py-4 font-medium text-slate-800 sm:px-6">{{ $trx->kode_transaksi ?? ('#'.$trx->id) }}</td>
                            <td class="whitespace-nowrap px-4 py-4 sm:px-6">{{ $trx->tanggal_bayar ? \Carbon\Carbon::parse($trx->tanggal_bayar)->locale('id')->translatedFormat('d M Y') : '-' }}</td>
                            <td class="whitespace-nowrap px-4 py-4 font-medium sm:px-6">{{ $fmtRp($trx->nominal_bayar) }}</td>
                            <td class="whitespace-nowrap px-4 py-4 sm:px-6">{{ $trx->metode_pembayaran ?: '-' }}</td>
                            <td class="whitespace-nowrap px-4 py-4 sm:px-6">
                                <span class="whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge }}">{{ $label }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-slate-500 sm:px-6">
                                Belum ada transaksi tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection