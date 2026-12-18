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

<div class="w-full min-w-0 max-w-full space-y-5 sm:space-y-6">

    <!-- Banner -->
    <div class="flex min-w-0 flex-col gap-4 rounded-2xl border border-emerald-600/50 bg-gradient-to-r from-emerald-800 via-emerald-700 to-teal-800 p-4 text-white shadow-lg sm:p-6 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0 flex-1">
            <span class="text-[11px] font-bold uppercase tracking-wider text-amber-300 sm:text-xs">Portal Siswa SIKELA</span>
            <h1 class="mt-1 break-words text-lg font-bold leading-snug sm:text-2xl">Selamat datang, {{ $nama }}</h1>
            <p class="mt-1 text-xs leading-relaxed text-emerald-100 sm:text-sm">
                Pantau tagihan, riwayat pembayaran, dan informasi layanan sekolah di satu tempat.
            </p>
        </div>

        <div class="grid w-full shrink-0 grid-cols-2 gap-3 rounded-xl border border-amber-400/30 bg-slate-900/25 px-3.5 py-3 text-xs backdrop-blur-md sm:flex sm:w-auto sm:items-center sm:gap-5 sm:px-5 sm:py-3.5 sm:text-sm">
            <div class="min-w-0">
                <span class="block text-[11px] text-amber-300/80 sm:text-xs">NIS / NISN</span>
                <span class="block truncate font-semibold tracking-wide text-white">{{ $nis }}</span>
            </div>
            <div class="min-w-0 border-l border-white/15 pl-3 sm:pl-5">
                <span class="block text-[11px] text-amber-300/80 sm:text-xs">Kelas</span>
                <span class="block truncate font-semibold text-white">{{ $kelasNama }}</span>
            </div>
        </div>
    </div>

    <!-- Aksi cepat -->
    <div class="min-w-0 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm sm:p-6">
        <h3 class="mb-3.5 text-xs font-bold uppercase tracking-wider text-slate-500 sm:mb-4">Aksi Cepat</h3>
        <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-3 sm:gap-3.5 xl:grid-cols-5">
            <a href="{{ route('siswa.tagihan.index') }}" class="group flex w-full min-w-0 flex-col items-center justify-center rounded-xl border border-slate-100 p-3 text-center transition-all hover:border-emerald-300 hover:bg-emerald-50/40 sm:p-4">
                <div class="mx-auto mb-2 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 transition-transform group-hover:scale-110">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                </div>
                <span class="block w-full break-words text-xs font-semibold leading-tight text-slate-700 sm:text-sm">Lihat Tagihan</span>
            </a>

            <a href="{{ route('siswa.pembayaran.index') }}" class="group flex w-full min-w-0 flex-col items-center justify-center rounded-xl border border-slate-100 p-3 text-center transition-all hover:border-emerald-300 hover:bg-emerald-50/40 sm:p-4">
                <div class="mx-auto mb-2 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-100 text-teal-700 transition-transform group-hover:scale-110">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/></svg>
                </div>
                <span class="block w-full break-words text-xs font-semibold leading-tight text-slate-700 sm:text-sm">Riwayat Pembayaran</span>
            </a>

            <a href="{{ route('siswa.pengumuman.index') }}" class="group flex w-full min-w-0 flex-col items-center justify-center rounded-xl border border-slate-100 p-3 text-center transition-all hover:border-emerald-300 hover:bg-emerald-50/40 sm:p-4">
                <div class="mx-auto mb-2 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sky-100 text-sky-700 transition-transform group-hover:scale-110">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6"/></svg>
                </div>
                <span class="block w-full break-words text-xs font-semibold leading-tight text-slate-700 sm:text-sm">Pengumuman</span>
            </a>

            <a href="{{ route('siswa.profil.index') }}" class="group flex w-full min-w-0 flex-col items-center justify-center rounded-xl border border-slate-100 p-3 text-center transition-all hover:border-emerald-300 hover:bg-emerald-50/40 sm:p-4">
                <div class="mx-auto mb-2 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-700 transition-transform group-hover:scale-110">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <span class="block w-full break-words text-xs font-semibold leading-tight text-slate-700 sm:text-sm">Profil Saya</span>
            </a>

            <a href="{{ route('siswa.kontak.index') }}" class="group col-span-2 flex w-full min-w-0 flex-col items-center justify-center rounded-xl border border-slate-100 p-3 text-center transition-all hover:border-emerald-300 hover:bg-emerald-50/40 sm:col-span-1 sm:p-4">
                <div class="mx-auto mb-2 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 transition-transform group-hover:scale-110">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="block w-full break-words text-xs font-semibold leading-tight text-slate-700 sm:text-sm">Pusat Bantuan</span>
            </a>
        </div>
    </div>

    <!-- Riwayat terbaru -->
    <div class="min-w-0 rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex items-center justify-between gap-2 border-b border-slate-100 px-4 py-4 sm:px-6 sm:py-5">
            <h3 class="text-sm font-bold text-slate-800 sm:text-base">Transaksi Terbaru</h3>
            <a href="{{ route('siswa.pembayaran.index') }}" class="shrink-0 text-xs font-bold text-emerald-600 hover:text-emerald-700 hover:underline">Lihat semua</a>
        </div>

        <div class="w-full max-w-full overflow-x-auto pb-1 [scrollbar-color:rgba(100,116,139,0.28)_transparent] [scrollbar-width:thin] [&::-webkit-scrollbar]:h-1.5 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-thumb]:bg-slate-300 hover:[&::-webkit-scrollbar-thumb]:bg-slate-400 [&::-webkit-scrollbar-track]:bg-transparent">
            <table class="w-full min-w-[540px] border-collapse text-left">
                <thead>
                    <tr class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-400 sm:text-xs">
                        <th class="px-4 py-3 sm:px-6 sm:py-3.5">Kode</th>
                        <th class="px-4 py-3 sm:px-6 sm:py-3.5">Tanggal</th>
                        <th class="px-4 py-3 sm:px-6 sm:py-3.5">Nominal</th>
                        <th class="px-4 py-3 sm:px-6 sm:py-3.5">Metode</th>
                        <th class="px-4 py-3 sm:px-6 sm:py-3.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs text-slate-600 sm:text-sm">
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
                        <tr class="transition-colors hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-4 py-3.5 font-medium text-slate-800 sm:px-6 sm:py-4">{{ $trx->kode_transaksi ?? ('#'.$trx->id) }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 sm:px-6 sm:py-4">{{ $trx->tanggal_bayar ? \Carbon\Carbon::parse($trx->tanggal_bayar)->locale('id')->translatedFormat('d M Y') : '-' }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 font-medium sm:px-6 sm:py-4">{{ $fmtRp($trx->nominal_bayar) }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 sm:px-6 sm:py-4">{{ $trx->metode_pembayaran ?: '-' }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 sm:px-6 sm:py-4">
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