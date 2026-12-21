@extends('layouts.siswa.siswa')

@section('page-title', 'Pembayaran Tagihan')

@section('content')
@php
    $nominalTagihanAwal = (float) ($nominalTagihan ?? $nominalBayar ?? 3500000);
    $sudahDibayar = (float) ($sudahDibayar ?? $totalSudahBayar ?? 0);
    $sisaTagihan = max(0, $nominalTagihanAwal - $sudahDibayar);
    $nominalInputDefault = $sisaTagihan > 0 ? $sisaTagihan : $nominalTagihanAwal;
    $nominalTampil = old('nominal_bayar', $nominalInputDefault);

    $siswaLogin = Auth::user()?->siswa;
    $namaSiswa = $siswaLogin->nama_lengkap ?? $siswaLogin->nama ?? Auth::user()?->name ?? 'Siswa';
    $nisnSiswa = $siswaLogin->nisn ?? $siswaLogin->NISN ?? Auth::user()?->nisn ?? '-';
    $kelasSiswa = $siswaLogin?->kelas?->nama_kelas
        ?? $siswaLogin?->kelas?->nama
        ?? (is_string($siswaLogin?->kelas ?? null) ? $siswaLogin->kelas : null)
        ?? Auth::user()?->kelas
        ?? 'X';
@endphp

<div class="w-full min-w-0 space-y-5 pt-4 pb-28 sm:pt-6 sm:pb-28" x-data="{
    paymentMethod: 'qris',
    copied: false,
    fileName: '',
    copyRekening(nomor) {
        navigator.clipboard.writeText(nomor);
        this.copied = true;
        setTimeout(() => this.copied = false, 2500);
    }
}">

    <!-- Tombol Kembali -->
    <div>
        <a href="{{ url('/siswa/tagihan') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 transition-colors hover:text-emerald-700">
            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali ke Daftar Tagihan</span>
        </a>
    </div>

    <!-- Header & Ringkasan Nominal Tagihan -->
    <div class="flex flex-col justify-between gap-4 rounded-2xl border border-emerald-600/50 bg-gradient-to-r from-emerald-800 via-emerald-700 to-teal-800 p-4 text-white shadow-lg sm:flex-row sm:items-center sm:p-6">
        <div class="min-w-0 flex-1">
            <span class="block text-xs font-bold uppercase tracking-wider text-amber-300">Rincian Pembayaran</span>
            <h1 class="mt-0.5 text-lg font-bold leading-snug sm:text-xl">{{ $judulTagihan ?? 'SPP Bulan Desember 2026' }}</h1>
            <p class="mt-1 break-words text-xs text-emerald-100">
                NISN: {{ $nisnSiswa }} &bull; {{ $namaSiswa }}
            </p>
            @if($sudahDibayar > 0)
                <p class="mt-1.5 text-xs font-semibold text-amber-200">
                    Total tagihan: Rp {{ number_format($nominalTagihanAwal, 0, ',', '.') }} &bull; Sudah dibayar: Rp {{ number_format($sudahDibayar, 0, ',', '.') }}
                </p>
            @endif
        </div>

        <div class="w-full shrink-0 rounded-xl border border-amber-400/30 bg-slate-900/35 px-4 py-3 text-left backdrop-blur-md sm:w-auto sm:px-5 sm:text-right">
            <span class="block text-[11px] uppercase tracking-wider text-amber-300/80">Sisa yang Harus Dibayar</span>
            <span class="mt-0.5 block whitespace-nowrap text-xl font-bold tracking-wide text-white sm:text-2xl">
                Rp {{ number_format($sisaTagihan, 0, ',', '.') }}
            </span>
        </div>
    </div>

    <div class="grid min-w-0 grid-cols-1 gap-5 lg:grid-cols-12 lg:gap-6">

        <!-- Kolom Kiri (7 Kolom): Pilihan Metode QRIS / Rekening -->
        <div class="flex min-w-0 flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm lg:col-span-7">

            <!-- Tab Switcher Metode Pembayaran -->
            <div class="grid grid-cols-2 gap-1.5 border-b border-slate-100 bg-slate-50/70 p-1.5">
                <button type="button"
                        @click="paymentMethod = 'qris'"
                        :class="paymentMethod === 'qris' ? 'bg-white text-emerald-800 shadow-sm border-slate-200/80' : 'text-slate-500 hover:text-slate-700 border-transparent'"
                        class="flex min-w-0 items-center justify-center gap-1.5 rounded-xl border px-2.5 py-2.5 text-xs font-bold transition-all sm:gap-2 sm:px-4">
                    <span>📱</span>
                    <span class="truncate">Scan QRIS Sekolah</span>
                </button>
                <button type="button"
                        @click="paymentMethod = 'transfer'"
                        :class="paymentMethod === 'transfer' ? 'bg-white text-emerald-800 shadow-sm border-slate-200/80' : 'text-slate-500 hover:text-slate-700 border-transparent'"
                        class="flex min-w-0 items-center justify-center gap-1.5 rounded-xl border px-2.5 py-2.5 text-xs font-bold transition-all sm:gap-2 sm:px-4">
                    <span>🏦</span>
                    <span class="truncate">Transfer Rekening</span>
                </button>
            </div>

            <!-- Konten Tab 1: QRIS Statis -->
            <div x-show="paymentMethod === 'qris'" class="flex flex-1 flex-col items-center justify-center p-4 text-center sm:p-6">
                <span class="mb-3 rounded-full border border-emerald-200/60 bg-emerald-50 px-3 py-1 text-[11px] font-bold text-emerald-700">
                    Mendukung Dana, OVO, GoPay, ShopeePay &amp; Mobile Banking
                </span>

                <!-- Kotak Gambar QRIS -->
                <div class="mb-4 rounded-2xl border-2 border-dashed border-slate-300 bg-white p-3 shadow-sm sm:p-4">
                    <img src="{{ asset('images/qris-sekolah.png') }}"
                         alt="QRIS Pembayaran SIKELA Sekolah"
                         class="mx-auto h-44 w-44 rounded-lg object-contain sm:h-56 sm:w-56"
                         onerror="this.src='https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=SIKELA-SEKOLAH-PEMBAYARAN'">
                </div>

                <h4 class="text-sm font-bold text-slate-800">SMK / SMA SIKELA INDONESIA</h4>
                <p class="mt-1 max-w-xs text-xs leading-relaxed text-slate-500">
                    Scan kode QR di atas, masukkan nominal sesuai yang kamu bayarkan secara manual, lalu screenshot bukti bayarnya.
                </p>

                <a href="{{ asset('images/qris-sekolah.png') }}" download="QRIS-SIKELA-Sekolah.png"
                   class="mt-4 inline-flex items-center gap-1.5 rounded-xl bg-emerald-50 px-4 py-2 text-xs font-bold text-emerald-700 transition-colors hover:bg-emerald-100 hover:text-emerald-800">
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span>Simpan Gambar QRIS</span>
                </a>
            </div>

            <!-- Konten Tab 2: Nomor Rekening Sekolah -->
            <div x-show="paymentMethod === 'transfer'" style="display: none;" class="flex flex-1 flex-col justify-center space-y-4 p-4 sm:p-6">
                <p class="text-xs leading-relaxed text-slate-500">
                    Silakan transfer sesuai nominal yang dibayarkan ke salah satu rekening resmi bendahara sekolah berikut ini:
                </p>

                <!-- Rekening 1: Bank BRI -->
                <div class="flex flex-col justify-between gap-3 rounded-2xl border border-slate-200 bg-slate-50/60 p-4 sm:flex-row sm:items-center sm:gap-4">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded bg-blue-600 px-2 py-0.5 text-[10px] font-bold text-white">BANK BRI</span>
                            <span class="text-xs font-semibold text-slate-500">Rekening Utama</span>
                        </div>
                        <p class="mt-1.5 break-all text-base font-bold tracking-wider text-slate-800 sm:text-lg">0123-01-004567-50-8</p>
                        <p class="mt-0.5 break-words text-xs text-slate-600">a.n. <strong class="font-semibold">Bendahara Yayasan SIKELA</strong></p>
                    </div>
                    <button type="button"
                            @click="copyRekening('012301004567508')"
                            class="w-full shrink-0 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-emerald-700 shadow-sm transition-all hover:border-emerald-300 hover:bg-emerald-50 sm:w-auto">
                        <span x-show="!copied">Salin No. Rek</span>
                        <span x-show="copied" style="display: none;" class="text-emerald-600">&#10003; Tersalin!</span>
                    </button>
                </div>

                <!-- Rekening 2: Bank BSI -->
                <div class="flex flex-col justify-between gap-3 rounded-2xl border border-slate-200 bg-slate-50/60 p-4 sm:flex-row sm:items-center sm:gap-4">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded bg-teal-600 px-2 py-0.5 text-[10px] font-bold text-white">BANK BSI</span>
                            <span class="text-xs font-semibold text-slate-500">Rekening Syariah</span>
                        </div>
                        <p class="mt-1.5 break-all text-base font-bold tracking-wider text-slate-800 sm:text-lg">7123456789</p>
                        <p class="mt-0.5 break-words text-xs text-slate-600">a.n. <strong class="font-semibold">Operasional Sekolah SIKELA</strong></p>
                    </div>
                    <button type="button"
                            @click="copyRekening('7123456789')"
                            class="w-full shrink-0 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-emerald-700 shadow-sm transition-all hover:border-emerald-300 hover:bg-emerald-50 sm:w-auto">
                        Salin No. Rek
                    </button>
                </div>

                <div class="rounded-xl border border-amber-200/70 bg-amber-50 p-3 text-[11px] leading-relaxed text-amber-800">
                    <strong>Penting:</strong> Cantumkan <strong>NISN &amp; Nama Siswa</strong> pada berita transfer untuk mempercepat proses pengecekan oleh bendahara.
                </div>
            </div>

        </div>

        <!-- Kolom Kanan (5 Kolom): Form Upload Bukti Pembayaran -->
        <div class="flex min-w-0 flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm sm:p-6 lg:col-span-5">
            <form action="{{ url('/siswa/tagihan/store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                @if ($errors->any())
                    <div class="rounded-xl border border-rose-200 bg-rose-50 p-3 text-xs text-rose-700">
                        <ul class="list-disc space-y-1 pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <input type="hidden" name="tahun_ajaran_id" value="{{ old('tahun_ajaran_id', $tahunAjaranId ?? '') }}">
                <input type="hidden" name="tingkat_saat_bayar" value="{{ old('tingkat_saat_bayar', $tingkatSaatBayar ?? $kelasSiswa) }}">

                <div>
                    <h3 class="text-base font-bold text-slate-800">Konfirmasi Pembayaran</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Isi nominal yang dibayarkan dan unggah bukti transfer agar segera diverifikasi.</p>
                </div>

                <!-- Input Nominal Pembayaran -->
                <div>
                    <label for="nominal_bayar" class="mb-1.5 block text-xs font-bold text-slate-700">Nominal yang Dibayar (Rp)</label>
                    <input
                        id="nominal_bayar"
                        type="number"
                        name="nominal_bayar"
                        min="1"
                        max="{{ (int) $sisaTagihan }}"
                        step="1"
                        value="{{ $nominalTampil }}"
                        required
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-800 focus:border-emerald-600 focus:outline-none"
                    >
                </div>

                <!-- Pilihan Metode yang Digunakan -->
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-slate-700">Metode yang Digunakan</label>
                    <select name="metode_pembayaran" class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-xs text-slate-700 focus:border-emerald-600 focus:outline-none">
                        <option value="qris" {{ old('metode_pembayaran') === 'qris' ? 'selected' : '' }}>QRIS</option>
                        <option value="transfer" {{ old('metode_pembayaran') === 'transfer' ? 'selected' : '' }}>Transfer Bank (BRI / BSI)</option>
                    </select>
                </div>

                <!-- Input Tanggal Bayar -->
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-slate-700">Tanggal Transfer</label>
                    <input type="date" name="tanggal_bayar" value="{{ old('tanggal_bayar', date('Y-m-d')) }}" required
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-700 focus:border-emerald-600 focus:outline-none">
                </div>

                <!-- Area Upload Bukti Transfer -->
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-slate-700">Bukti Pembayaran (JPG/PNG)</label>
                    <label class="flex h-32 w-full cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50/50 p-4 text-center transition-all hover:border-emerald-500 hover:bg-emerald-50/30">
                        <svg class="mb-1.5 h-7 w-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span x-show="!fileName" class="text-xs font-semibold text-slate-600">Klik untuk pilih foto bukti bayar</span>
                        <span x-show="fileName" x-text="fileName" class="break-all text-xs font-bold text-emerald-700"></span>
                        <span class="mt-0.5 text-[10px] text-slate-400">Maksimal ukuran file 2MB</span>
                        <input type="file" name="bukti_bayar" accept="image/*" required class="hidden"
                               @change="fileName = $event.target.files[0] ? $event.target.files[0].name : ''">
                    </label>
                </div>

                <!-- Catatan Opsional -->
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-slate-700">Catatan (Opsional)</label>
                    <input type="text" name="catatan" value="{{ old('catatan') }}" placeholder="Misal: Bayar atas nama Budi XI RPL 1"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-700 focus:border-emerald-600 focus:outline-none">
                </div>

                <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#0B5D47] py-3 text-xs font-bold text-white shadow-md transition-all hover:bg-[#084B39]">
                    <span>Kirim Bukti Pembayaran</span>
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </button>
            </form>
        </div>

    </div>
</div>
@endsection