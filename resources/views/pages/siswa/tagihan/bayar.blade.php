@extends('layouts.siswa.siswa') {{-- Sesuaikan dengan path layout utama kamu --}}

@section('page-title', 'Pembayaran Tagihan')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{ 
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
        <a href="{{ url('/siswa/tagihan') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-emerald-700 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar Tagihan
        </a>
    </div>

    <!-- Header & Ringkasan Nominal Tagihan -->
    <div class="bg-gradient-to-r from-emerald-800 via-emerald-700 to-teal-800 rounded-2xl p-6 text-white shadow-lg flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border border-emerald-600/50">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-amber-300">Rincian Pembayaran</span>
            <h1 class="text-xl font-bold mt-0.5">SPP Bulan Desember 2026</h1>
            <p class="text-emerald-100 text-xs mt-1">
                NISN: {{ Auth::user()->nisn ?? '0012345678' }} • {{ Auth::user()->name ?? 'Budi Santoso' }}
            </p>
        </div>
        <div class="bg-slate-900/35 backdrop-blur-md px-5 py-3 rounded-xl border border-amber-400/30 text-right shrink-0">
            <span class="block text-amber-300/80 text-[11px] uppercase tracking-wider">Total yang Harus Dibayar</span>
            <span class="text-2xl font-bold tracking-wide text-white">Rp 350.000</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Kolom Kiri (7 Kolom): Pilihan Metode QRIS / Rekening -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
            
            <!-- Tab Switcher Metode Pembayaran -->
            <div class="grid grid-cols-2 border-b border-slate-100 bg-slate-50/70 p-1.5 gap-1.5">
                <button type="button" 
                        @click="paymentMethod = 'qris'"
                        :class="paymentMethod === 'qris' ? 'bg-white text-emerald-800 shadow-sm border-slate-200/80' : 'text-slate-500 hover:text-slate-700 border-transparent'"
                        class="py-2.5 px-4 rounded-xl text-xs font-bold border transition-all flex items-center justify-center gap-2">
                    <span>📱</span> Scan QRIS Sekolah
                </button>
                <button type="button" 
                        @click="paymentMethod = 'transfer'"
                        :class="paymentMethod === 'transfer' ? 'bg-white text-emerald-800 shadow-sm border-slate-200/80' : 'text-slate-500 hover:text-slate-700 border-transparent'"
                        class="py-2.5 px-4 rounded-xl text-xs font-bold border transition-all flex items-center justify-center gap-2">
                    <span>🏦</span> Transfer Rekening
                </button>
            </div>

            <!-- Konten Tab 1: QRIS Statis -->
            <div x-show="paymentMethod === 'qris'" class="p-6 text-center flex-1 flex flex-col items-center justify-center">
                <span class="px-3 py-1 bg-emerald-50 text-emerald-700 text-[11px] font-bold rounded-full border border-emerald-200/60 mb-3">
                    Mendukung Dana, OVO, GoPay, ShopeePay & Mobile Banking
                </span>

                <!-- Kotak Gambar QRIS -->
                <div class="p-4 bg-white border-2 border-dashed border-slate-300 rounded-2xl shadow-sm mb-4">
                    <!-- Ganti src dengan path gambar QRIS sekolah kamu di folder public/images/ -->
                    <img src="{{ asset('images/qris-sekolah.png') }}" 
                         alt="QRIS Pembayaran SIKELA Sekolah" 
                         class="w-56 h-56 object-contain mx-auto rounded-lg"
                         onerror="this.src='https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=SIKELA-SEKOLAH-PEMBAYARAN'">
                </div>

                <h4 class="text-sm font-bold text-slate-800">SMK / SMA SIKELA INDONESIA</h4>
                <p class="text-xs text-slate-500 mt-1 max-w-xs leading-relaxed">
                    Scan kode QR di atas, masukkan nominal <strong class="text-slate-700">Rp 350.000</strong> secara manual, lalu screenshot bukti bayarnya.
                </p>

                <!-- Tombol Download QRIS (Opsional untuk siswa yang bayar dari HP) -->
                <a href="{{ asset('images/qris-sekolah.png') }}" download="QRIS-SIKELA-Sekolah.png" 
                   class="mt-4 inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 px-4 py-2 rounded-xl transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Simpan Gambar QRIS
                </a>
            </div>

            <!-- Konten Tab 2: Nomor Rekening Sekolah -->
            <div x-show="paymentMethod === 'transfer'" style="display: none;" class="p-6 space-y-4 flex-1 flex flex-col justify-center">
                <p class="text-xs text-slate-500 leading-relaxed">
                    Silakan transfer sesuai nominal tagihan ke salah satu rekening resmi bendahara sekolah berikut ini:
                </p>

                <!-- Rekening 1: Bank BRI / BNI / Mandiri -->
                <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/60 flex items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 bg-blue-600 text-white text-[10px] font-bold rounded">BANK BRI</span>
                            <span class="text-xs font-semibold text-slate-500">Rekening Utama</span>
                        </div>
                        <p class="text-lg font-bold text-slate-800 tracking-wider mt-1.5">0123-01-004567-50-8</p>
                        <p class="text-xs text-slate-600 mt-0.5">a.n. <strong class="font-semibold">Bendahara Yayasan SIKELA</strong></p>
                    </div>
                    <button type="button" 
                            @click="copyRekening('012301004567508')"
                            class="px-3.5 py-2 bg-white hover:bg-emerald-50 text-emerald-700 border border-slate-200 hover:border-emerald-300 rounded-xl text-xs font-bold shadow-sm transition-all shrink-0">
                        <span x-show="!copied">Salin No. Rek</span>
                        <span x-show="copied" style="display: none;" class="text-emerald-600">✓ Tersalin!</span>
                    </button>
                </div>

                <!-- Rekening 2: Bank BSI / BJB (Opsional) -->
                <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/60 flex items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 bg-teal-600 text-white text-[10px] font-bold rounded">BANK BSI</span>
                            <span class="text-xs font-semibold text-slate-500">Rekening Syariah</span>
                        </div>
                        <p class="text-lg font-bold text-slate-800 tracking-wider mt-1.5">7123456789</p>
                        <p class="text-xs text-slate-600 mt-0.5">a.n. <strong class="font-semibold">Operasional Sekolah SIKELA</strong></p>
                    </div>
                    <button type="button" 
                            @click="copyRekening('7123456789')"
                            class="px-3.5 py-2 bg-white hover:bg-emerald-50 text-emerald-700 border border-slate-200 hover:border-emerald-300 rounded-xl text-xs font-bold shadow-sm transition-all shrink-0">
                        Salin No. Rek
                    </button>
                </div>

                <div class="p-3 bg-amber-50 border border-amber-200/70 rounded-xl text-[11px] text-amber-800 leading-relaxed">
                    <strong>Penting:</strong> Cantumkan <strong>NISN & Nama Siswa</strong> pada berita transfer untuk mempercepat proses pengecekan oleh bendahara.
                </div>
            </div>

        </div>

        <!-- Kolom Kanan (5 Kolom): Form Upload Bukti Pembayaran -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex flex-col justify-between">
            <form action="{{ url('/siswa/tagihan/store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <h3 class="text-base font-bold text-slate-800">Konfirmasi Pembayaran</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Unggah foto/screenshot bukti transfer agar segera diverifikasi.</p>
                </div>

                <!-- Pilihan Metode yang Digunakan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Metode yang Digunakan</label>
                    <select name="metode_pembayaran" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-700 focus:outline-none focus:border-emerald-600 bg-slate-50/50">
                        <option value="QRIS">QRIS Sekolah</option>
                        <option value="Transfer Bank BRI">Transfer Bank BRI</option>
                        <option value="Transfer Bank BSI">Transfer Bank BSI</option>
                    </select>
                </div>

                <!-- Input Tanggal Bayar -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Transfer</label>
                    <input type="date" name="tanggal_bayar" value="{{ date('Y-m-d') }}" required
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-700 focus:outline-none focus:border-emerald-600">
                </div>

                <!-- Area Upload Bukti Transfer -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Bukti Pembayaran (JPG/PNG)</label>
                    <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-slate-300 hover:border-emerald-500 rounded-2xl cursor-pointer bg-slate-50/50 hover:bg-emerald-50/30 transition-all p-4 text-center">
                        <svg class="w-7 h-7 text-slate-400 mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span x-show="!fileName" class="text-xs font-semibold text-slate-600">Klik untuk pilih foto bukti bayar</span>
                        <span x-show="fileName" x-text="fileName" class="text-xs font-bold text-emerald-700 break-all"></span>
                        <span class="text-[10px] text-slate-400 mt-0.5">Maksimal ukuran file 2MB</span>
                        <input type="file" name="bukti_bayar" accept="image/*" required class="hidden" 
                               @change="fileName = $event.target.files[0] ? $event.target.files[0].name : ''">
                    </label>
                </div>

                <!-- Catatan Opsional -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan (Opsional)</label>
                    <input type="text" name="catatan" placeholder="Misal: Bayar atas nama Budi XI RPL 1"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-700 focus:outline-none focus:border-emerald-600">
                </div>

                <button type="submit" class="w-full py-3 bg-[#0B5D47] hover:bg-[#084B39] text-white text-xs font-bold rounded-xl shadow-md transition-all flex items-center justify-center gap-2">
                    <span>Kirim Bukti Pembayaran</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </button>
            </form>
        </div>

    </div>
</div>
@endsection