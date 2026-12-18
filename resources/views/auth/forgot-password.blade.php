<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lupa Password — SIKELA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .sikela-input {
            transition: border-color 320ms cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 320ms cubic-bezier(0.22, 1, 0.36, 1),
                        background-color 320ms cubic-bezier(0.22, 1, 0.36, 1);
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
        }
        .sikela-input:focus {
            outline: none;
            border-color: #059669;
            background-color: #f4fbf8;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.14);
        }
        .sikela-label,
        .sikela-icon {
            transition: color 320ms cubic-bezier(0.22, 1, 0.36, 1);
        }
        .sikela-group:focus-within .sikela-label,
        .sikela-group:focus-within .sikela-icon {
            color: #047857;
        }
    </style>
</head>
<body class="min-h-screen bg-[#eef4f0] text-slate-900 antialiased flex flex-col justify-between selection:bg-emerald-700 selection:text-amber-100">

    <!-- Header Atas -->
    <header class="w-full max-w-6xl mx-auto px-5 sm:px-8 pt-6 flex items-center justify-between">
        <a href="{{ Route::has('landing.home') ? route('landing.home') : url('/') }}" class="inline-flex items-center gap-3 group">
            <span class="h-10 w-10 rounded-xl bg-gradient-to-br from-emerald-800 via-emerald-700 to-emerald-900 text-amber-300 border border-amber-400/40 flex items-center justify-center font-bold text-sm tracking-wide shadow-sm group-hover:border-amber-300 transition duration-300 ease-out">
                SK
            </span>
            <div class="leading-tight">
                <span class="block text-base font-bold tracking-tight text-slate-900 group-hover:text-emerald-800 transition duration-300 ease-out">SIKELA</span>
                <span class="block text-xs text-slate-500">Keuangan & Layanan Pendukung</span>
            </div>
        </a>

        <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-medium text-slate-600 hover:text-amber-700 transition duration-300 ease-out">
            <span>←</span>
            <span>Kembali ke Login</span>
        </a>
    </header>

    <!-- Konten Utama -->
    <main class="w-full max-w-6xl mx-auto px-5 sm:px-8 py-8 my-auto">
        <div class="w-full max-w-5xl mx-auto bg-white rounded-2xl border border-emerald-900/10 shadow-[0_24px_60px_-22px_rgba(6,78,59,0.20)] overflow-hidden grid grid-cols-1 lg:grid-cols-12">

            <!-- Panel Kiri: Hijau Emerald & Aksen Keemasan -->
            <aside class="lg:col-span-5 bg-gradient-to-br from-emerald-950 via-emerald-900 to-[#052e23] text-white p-8 sm:p-10 flex flex-col justify-between relative overflow-hidden">
                <div class="pointer-events-none absolute -top-24 -right-24 h-64 w-64 rounded-full bg-amber-400/10 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-24 -left-20 h-64 w-64 rounded-full bg-emerald-400/15 blur-3xl"></div>

                <div class="relative z-10">
                    <span class="inline-flex items-center gap-2 rounded-full bg-amber-400/15 border border-amber-300/35 px-3.5 py-1 text-xs font-semibold text-amber-300 tracking-wide">
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-300"></span>
                        Pemulihan Akun
                    </span>

                    <h1 class="mt-6 text-2xl sm:text-[28px] font-bold tracking-tight leading-snug text-white">
                        Atur Ulang Password <span class="text-amber-300">SIKELA</span>
                    </h1>
                    <p class="mt-3.5 text-sm text-emerald-100/85 leading-relaxed">
                        Masukkan alamat email yang terdaftar pada akun Anda. Kami akan mengirimkan tautan untuk membuat password baru.
                    </p>

                    <ul class="mt-7 space-y-3.5 border-t border-amber-300/20 pt-6 text-xs sm:text-sm text-emerald-50/95">
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-amber-400/15 text-amber-300 border border-amber-300/30">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            <span>Cek kotak masuk maupun folder spam pada email Anda</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-amber-400/15 text-amber-300 border border-amber-300/30">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            <span>Tautan reset password berlaku terbatas demi keamanan akun</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-amber-400/15 text-amber-300 border border-amber-300/30">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            <span>Hubungi admin atau bagian layanan jika email belum terdaftar</span>
                        </li>
                    </ul>
                </div>

                <div class="relative z-10 mt-9 pt-5 border-t border-amber-300/20 flex items-center justify-between text-xs text-emerald-100/75">
                    <span class="font-medium text-amber-300/90">SIKELA v1.0</span>
                    @if (Route::has('landing.home'))
                        <a href="{{ route('landing.home') }}#kontak" class="hover:text-amber-300 transition duration-300 ease-out">
                            Pusat Bantuan →
                        </a>
                    @else
                        <a href="{{ url('/#kontak') }}" class="hover:text-amber-300 transition duration-300 ease-out">
                            Pusat Bantuan →
                        </a>
                    @endif
                </div>
            </aside>

            <!-- Panel Kanan: Form Lupa Password -->
            <section class="lg:col-span-7 p-8 sm:p-10 lg:p-12 flex flex-col justify-center bg-white">
                <div class="w-full max-w-md mx-auto">
                    <div class="mb-7">
                        <div class="inline-flex items-center gap-2">
                            <p class="text-xs font-bold uppercase tracking-wider text-emerald-800">
                                Lupa Password
                            </p>
                        </div>
                        <h2 class="mt-2 text-2xl sm:text-[28px] font-bold tracking-tight text-slate-900">
                            Kirim Tautan Reset
                        </h2>
                        <p class="mt-1.5 text-sm text-slate-500 leading-relaxed">
                            Lupa password? Tidak masalah. Masukkan alamat email Anda dan kami akan mengirimkan tautan reset password.
                        </p>
                    </div>

                    <!-- Status Pengiriman Link Reset -->
                    @if (session('status'))
                        <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-medium text-emerald-800">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ Route::has('password.email') ? route('password.email') : url('/forgot-password') }}" class="space-y-5">
                        @csrf

                        <!-- Input Email Berikon -->
                        <div class="sikela-group">
                            <label for="email" class="sikela-label block text-sm font-semibold text-slate-700 mb-1.5">
                                Email
                            </label>
                            <div class="relative">
                                <span class="sikela-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                    </svg>
                                </span>
                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    placeholder="nama@sekolah.sch.id"
                                    class="sikela-input w-full rounded-xl border border-slate-300 bg-white pl-10 pr-4 py-2.5 sm:py-3 text-sm text-slate-900 placeholder:text-slate-400 @error('email') !border-rose-500 @enderror"
                                >
                            </div>
                            @error('email')
                                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Aksi Kembali ke Login & Kirim Link -->
                        <div class="pt-1 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                            <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="text-center sm:text-left text-xs sm:text-sm font-semibold text-slate-600 hover:text-emerald-800 transition duration-300 ease-out">
                                ← Kembali ke halaman masuk
                            </a>

                            <button
                                type="submit"
                                class="w-full sm:w-auto rounded-xl bg-gradient-to-r from-emerald-800 via-emerald-700 to-emerald-800 border border-amber-400/35 px-5 py-3 text-sm font-semibold text-white shadow-md shadow-emerald-950/15 hover:from-emerald-900 hover:to-emerald-800 hover:border-amber-300/60 active:translate-y-px focus:outline-none transition duration-300 ease-out cursor-pointer"
                            >
                                Kirim Tautan Reset
                            </button>
                        </div>
                    </form>
                </div>
            </section>

        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full max-w-6xl mx-auto px-5 sm:px-8 pb-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
        <span>© {{ date('Y') }} SIKELA — Sistem Keuangan & Layanan Pendukung</span>
        <a href="{{ Route::has('landing.home') ? route('landing.home') : url('/') }}" class="font-medium text-emerald-800 hover:text-amber-700 transition duration-300 ease-out">
            Kembali ke Beranda
        </a>
    </footer>
</body>
</html>