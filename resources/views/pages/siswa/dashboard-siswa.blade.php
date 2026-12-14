@extends('layouts.siswa.siswa')

@section('page-title', 'Dashboard Siswa')

@section('content')
@php
    $user = Auth::user();
    $nama = $siswa->nama_lengkap ?? $user->name ?? 'Siswa';
    $nis = $siswa->NIS ?? $siswa->NISN ?? '-';
    $kelasNama = $siswa?->kelas?->nama_kelas ?? $siswa?->kelas?->nama ?? '-';
    $fmtRp = fn($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
@endphp

<div class="space-y-6">

    <!-- Banner -->
    <div class="bg-gradient-to-r from-emerald-800 via-emerald-700 to-teal-800 rounded-2xl p-6 text-white shadow-lg flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border border-emerald-600/50">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-amber-300">Portal Siswa SIKELA</span>
            <h1 class="mt-1 text-2xl font-bold">Selamat datang, {{ $nama }}</h1>
            <p class="mt-1 text-sm text-emerald-100">
                Pantau tagihan, riwayat pembayaran, dan informasi layanan sekolah Anda di satu tempat.
            </p>
        </div>
        <div class="flex gap-6 rounded-xl border border-amber-400/30 bg-slate-900/25 px-5 py-3.5 text-sm backdrop-blur-md shrink-0">
            <div>
                <span class="block text-xs text-amber-300/80">NIS / NISN</span>
                <span class="font-semibold tracking-wide">{{ $nis }}</span>
            </div>
            <div class="border-l border-white/15 pl-6">
                <span class="block text-xs text-amber-300/80">Kelas</span>
                <span class="font-semibold">{{ $kelasNama }}</span>
            </div>
        </div>
    </div>

    @if(!$siswa)
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-900">
            <p class="font-semibold">Data siswa belum terhubung ke akun ini.</p>
            <p class="mt-1 text-sm">Hubungi administrator sekolah agar akun Anda dikaitkan dengan data siswa.</p>
        </div>
    @endif

    <!-- Ringkasan -->
    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
        <div class="flex items-center justify-between rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Nominal Belum Tuntas</p>
                <h3 class="mt-1 text-2xl font-bold text-slate-800">{{ $fmtRp($totalTagihanBelumLunas) }}</h3>
                <span class="mt-2 inline-block rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-medium text-rose-600">
                    {{ $jumlahBelumLunas }} transaksi belum lunas/sebagian
                </span>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 10v1m8-6a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <div class="flex items-center justify-between rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Menunggu Verifikasi</p>
                <h3 class="mt-1 text-2xl font-bold text-slate-800">{{ $jumlahMenungguVerifikasi }} Transaksi</h3>
                <span class="mt-2 inline-block rounded-full border border-amber-200/60 bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-700">
                    Menunggu pemeriksaan petugas
                </span>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
            </div>
        </div>

        <div class="flex items-center justify-between rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pembayaran Lunas</p>
                <h3 class="mt-1 text-2xl font-bold text-slate-800">{{ $jumlahLunas }} Transaksi</h3>
                <span class="mt-2 inline-block rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">
                    Tercatat lunas di sistem
                </span>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
    </div>

    <!-- 3. Aksi Cepat -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm ">
        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4">Aksi Cepat</h3>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ url('/siswa/tagihan/bayar') }}" class="flex-1 basis-32 max-w-56 p-4 rounded-xl border border-slate-100 hover:border-emerald-300 hover:bg-emerald-50/40 transition-all text-center group">
                <div class="w-10 h-10 bg-emerald-100 text-emerald-700 rounded-xl mx-auto flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                    💳
    <!-- Aksi cepat -->
    <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
        <h3 class="mb-4 text-sm font-bold uppercase tracking-wider text-slate-500">Aksi Cepat</h3>
        <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
            <a href="{{ route('siswa.tagihan.index') }}" class="group rounded-xl border border-slate-100 p-4 text-center transition-all hover:border-emerald-300 hover:bg-emerald-50/40">
                <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 transition-transform group-hover:scale-110">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                </div>
                <span class="block text-sm font-semibold text-slate-700">Lihat Tagihan</span>
            </a>
            <a href="https://wa.me/6281234567890?text=Halo%20Bendahara,%20saya%20ingin%20bertanya%20mengenai%20pembayaran%20sekolah." target="_blank" class="flex-1 basis-32 max-w-56 p-4 rounded-xl border border-slate-100 hover:border-emerald-300 hover:bg-emerald-50/40 transition-all text-center group">
                <div class="w-10 h-10 bg-green-100 text-green-700 rounded-xl mx-auto flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                    💬
            <a href="{{ route('siswa.pembayaran.index') }}" class="group rounded-xl border border-slate-100 p-4 text-center transition-all hover:border-emerald-300 hover:bg-emerald-50/40">
                <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-xl bg-teal-100 text-teal-700 transition-transform group-hover:scale-110">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/></svg>
                </div>
                <span class="block text-sm font-semibold text-slate-700">Riwayat Pembayaran</span>
            </a>
            <a href="{{ route('siswa.pengumuman.index') }}" class="group rounded-xl border border-slate-100 p-4 text-center transition-all hover:border-emerald-300 hover:bg-emerald-50/40">
                <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-xl bg-sky-100 text-sky-700 transition-transform group-hover:scale-110">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6"/></svg>
                </div>
                <span class="block text-sm font-semibold text-slate-700">Pengumuman</span>
            </a>
            <a href="{{ route('siswa.profil.index') }}" class="group rounded-xl border border-slate-100 p-4 text-center transition-all hover:border-emerald-300 hover:bg-emerald-50/40">
                <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-700 transition-transform group-hover:scale-110">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <span class="block text-sm font-semibold text-slate-700">Profil Saya</span>
            </a>
            <a href="{{ route('siswa.kontak.index') }}" class="flex-1 basis-32 max-w-56 p-4 rounded-xl border border-slate-100 hover:border-emerald-300 hover:bg-emerald-50/40 transition-all text-center group">
                <div class="w-10 h-10 bg-emerald-100 text-emerald-700 rounded-xl mx-auto flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                    ❓
                </div>
                <span class="text-sm font-semibold text-slate-700 block">Pusat Bantuan</span>
            </a>
        </div>
    </div>

    <!-- Riwayat terbaru -->
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 p-6">
            <h3 class="text-base font-bold text-slate-800">Transaksi Terbaru</h3>
            <a href="{{ route('siswa.pembayaran.index') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 hover:underline">Lihat semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-400">
                        <th class="px-6 py-3.5">Kode</th>
                        <th class="px-6 py-3.5">Tanggal</th>
                        <th class="px-6 py-3.5">Nominal</th>
                        <th class="px-6 py-3.5">Metode</th>
                        <th class="px-6 py-3.5">Status</th>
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
                            <td class="px-6 py-4 font-medium text-slate-800">{{ $trx->kode_transaksi ?? ('#'.$trx->id) }}</td>
                            <td class="px-6 py-4">{{ $trx->tanggal_bayar ? \Carbon\Carbon::parse($trx->tanggal_bayar)->locale('id')->translatedFormat('d M Y') : '-' }}</td>
                            <td class="px-6 py-4 font-medium">{{ $fmtRp($trx->nominal_bayar) }}</td>
                            <td class="px-6 py-4">{{ $trx->metode_pembayaran ?: '-' }}</td>
                            <td class="px-6 py-4">
                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge }}">{{ $label }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-500">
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
