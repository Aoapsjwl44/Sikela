@extends('layouts.siswa.siswa')

@section('page-title', 'Pusat Bantuan & Kontak')

@section('content')
<div class="mx-auto max-w-5xl space-y-6 px-4 py-6">
    
    <!-- Banner -->
    <div class="rounded-2xl bg-gradient-to-r from-emerald-900 to-teal-800 p-6 text-white shadow-md">
        <h1 class="text-xl font-bold md:text-2xl">Pusat Bantuan & Kontak Petugas</h1>
        <p class="mt-1 text-sm text-emerald-100">
            Butuh bantuan terkait pembayaran SPP atau kendala teknis akun? Hubungi petugas kami di bawah ini.
        </p>
    </div>

    <!-- Grid Kontak -->
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <!-- Kartu 1: Keuangan -->
        <div class="flex flex-col justify-between rounded-2xl border border-stone-200 bg-white p-5 shadow-xs">
            <div>
                <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-800">Keuangan & SPP</span>
                <h3 class="mt-4 font-bold text-stone-800">Ibu Siti Aminah, S.E.</h3>
                <p class="text-xs text-stone-500">Staff Bendahara & Tata Usaha</p>
                <p class="mt-3 text-xs leading-relaxed text-stone-600">
                    Melayani konfirmasi bukti transfer manual/QRIS dan koreksi nominal pembayaran.
                </p>
            </div>
            <div class="mt-5 border-t border-stone-100 pt-4">
                <a href="https://wa.me/6281234567890?text=Halo%20Bu%20Siti,%20saya%20ingin%20konfirmasi%20pembayaran%20SPP." 
                   target="_blank"
                   class="flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-emerald-700">
                    Chat WhatsApp Keuangan
                </a>
            </div>
        </div>

        <!-- Kartu 2: IT / Admin -->
        <div class="flex flex-col justify-between rounded-2xl border border-stone-200 bg-white p-5 shadow-xs">
            <div>
                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800">Teknis & Akun</span>
                <h3 class="mt-4 font-bold text-stone-800">Bapak Ahmad Fauzi, S.Kom.</h3>
                <p class="text-xs text-stone-500">Admin Sistem SIKELA</p>
                <p class="mt-3 text-xs leading-relaxed text-stone-600">
                    Melayani kendala login, lupa password, atau gangguan saat upload bukti bayar.
                </p>
            </div>
            <div class="mt-5 border-t border-stone-100 pt-4">
                <a href="https://wa.me/6289876543210?text=Halo%20Pak%20Ahmad,%20saya%20mengalami%20kendala%20teknis%20di%20SIKELA." 
                   target="_blank"
                   class="flex w-full items-center justify-center gap-2 rounded-xl border border-stone-300 bg-stone-50 px-4 py-2.5 text-xs font-semibold text-stone-700 transition hover:bg-stone-100">
                    Chat WhatsApp Admin IT
                </a>
            </div>
        </div>
    </div>

</div>
@endsection