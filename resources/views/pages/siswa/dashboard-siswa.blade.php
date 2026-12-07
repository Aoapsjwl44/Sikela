@extends('layouts.siswa.siswa')

@section('page-title', 'Dashboard Siswa')

@section('content')
@php
    $studentName = trim(Auth::user()->name ?? 'Budi Santoso');
    $studentName = $studentName !== '' ? $studentName : 'Budi Santoso';
@endphp
<div class="space-y-6">

    <!-- 1. Banner Selamat Datang & Profil Singkat (Emerald + Gold) -->
    <div class="bg-gradient-to-r from-emerald-800 via-emerald-700 to-teal-800 rounded-2xl p-6 text-white shadow-lg flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border border-emerald-600/50">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-amber-300">Selamat Datang Kembali</span>
            <h1 class="text-2xl font-bold mt-0.5">{{ $studentName }} 👋</h1>
            <p class="text-emerald-100 text-sm mt-1">
                Pantau status tagihan SPP, riwayat pembayaran, dan pengajuan layanan administrasi kamu di sini.
            </p>
        </div>
        <div class="bg-slate-900/30 backdrop-blur-md px-5 py-3.5 rounded-xl border border-amber-400/30 text-sm flex gap-6 shrink-0">
            <div>
                <span class="block text-amber-300/80 text-xs">NISN</span>
                <span class="font-semibold tracking-wide">{{ Auth::user()->nisn ?? '0012345678' }}</span>
            </div>
            <div class="border-l border-white/15 pl-6">
                <span class="block text-amber-300/80 text-xs">Kelas</span>
                <span class="font-semibold">{{ Auth::user()->kelas ?? 'XI RPL 1' }}</span>
            </div>
        </div>
    </div>

    <!-- 2. Ringkasan Statistik Keuangan & Layanan -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Card 1: Tagihan Belum Lunas -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Tagihan Belum Lunas</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">Rp 350.000</h3>
                <span class="inline-block mt-2 text-xs font-medium bg-red-50 text-red-600 px-2.5 py-0.5 rounded-full">
                    Jatuh Tempo: 10 Des 2026
                </span>
            </div>
            <div class="w-12 h-12 bg-red-50 text-red-600 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <!-- Card 2: Menunggu Verifikasi -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Menunggu Verifikasi</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">1 Transaksi</h3>
                <span class="inline-block mt-2 text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200/60 px-2.5 py-0.5 rounded-full">
                    Sedang dicek bendahara
                </span>
            </div>
            <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
            </div>
        </div>

        <!-- Card 3: Status Pengajuan Layanan -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pengajuan Surat</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">Diproses</h3>
                <span class="inline-block mt-2 text-xs font-medium bg-emerald-50 text-emerald-700 px-2.5 py-0.5 rounded-full">
                    Surat Keterangan Aktif
                </span>
            </div>
            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
        </div>

    </div>

    <!-- 3. Aksi Cepat -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4">Aksi Cepat</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ url('/siswa/tagihan') }}" class="p-4 rounded-xl border border-slate-100 hover:border-emerald-300 hover:bg-emerald-50/40 transition-all text-center group">
                <div class="w-10 h-10 bg-emerald-100 text-emerald-700 rounded-xl mx-auto flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                    💳
                </div>
                <span class="text-sm font-semibold text-slate-700 block">Bayar Tagihan</span>
            </a>
            <a href="{{ url('/siswa/layanan/pengajuan') }}" class="p-4 rounded-xl border border-slate-100 hover:border-emerald-300 hover:bg-emerald-50/40 transition-all text-center group">
                <div class="w-10 h-10 bg-teal-100 text-teal-700 rounded-xl mx-auto flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                    📄
                </div>
                <span class="text-sm font-semibold text-slate-700 block">Ajukan Surat</span>
            </a>
            <a href="#" class="p-4 rounded-xl border border-slate-100 hover:border-amber-300 hover:bg-amber-50/40 transition-all text-center group">
                <div class="w-10 h-10 bg-amber-100 text-amber-700 rounded-xl mx-auto flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                    🤖
                </div>
                <span class="text-sm font-semibold text-slate-700 block">Chatbot Bantuan</span>
            </a>
            <a href="https://wa.me/6281234567890?text=Halo%20Bendahara,%20saya%20ingin%20bertanya%20mengenai%20pembayaran%20sekolah." target="_blank" class="p-4 rounded-xl border border-slate-100 hover:border-emerald-300 hover:bg-emerald-50/40 transition-all text-center group">
                <div class="w-10 h-10 bg-green-100 text-green-700 rounded-xl mx-auto flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                    💬
                </div>
                <span class="text-sm font-semibold text-slate-700 block">Hubungi Bendahara</span>
            </a>
        </div>
    </div>

    <!-- 4. Tabel Riwayat Pembayaran Terbaru -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h3 class="text-base font-bold text-slate-800">Riwayat Pembayaran Terbaru</h3>
            <a href="{{ url('/siswa/riwayat') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 hover:underline">Lihat Semua →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-400 text-xs font-bold uppercase tracking-wider">
                        <th class="py-3.5 px-6">Jenis Tagihan</th>
                        <th class="py-3.5 px-6">Tanggal</th>
                        <th class="py-3.5 px-6">Nominal</th>
                        <th class="py-3.5 px-6">Metode</th>
                        <th class="py-3.5 px-6">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                    <tr>
                        <td class="py-4 px-6 font-semibold text-slate-800">SPP Bulan November 2026</td>
                        <td class="py-4 px-6">01 Nov 2026</td>
                        <td class="py-4 px-6 font-medium">Rp 350.000</td>
                        <td class="py-4 px-6">Transfer Bank</td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-1 text-xs font-semibold bg-emerald-100 text-emerald-700 rounded-full">Lunas</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="py-4 px-6 font-semibold text-slate-800">SPP Bulan Desember 2026</td>
                        <td class="py-4 px-6">01 Des 2026</td>
                        <td class="py-4 px-6 font-medium">Rp 350.000</td>
                        <td class="py-4 px-6">Transfer Bank</td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-1 text-xs font-semibold bg-amber-100 text-amber-700 rounded-full">Menunggu Verifikasi</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection