<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — SIKELA</title>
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
        <a href="{{ route('landing.home') }}" class="inline-flex items-center gap-3 group">
            <span class="h-10 w-10 rounded-xl bg-gradient-to-br from-emerald-800 via-emerald-700 to-emerald-900 text-amber-300 border border-amber-400/40 flex items-center justify-center font-bold text-sm tracking-wide shadow-sm group-hover:border-amber-300 transition duration-300 ease-out">
                SK
            </span>
            <div class="leading-tight">
                <span class="block text-base font-bold tracking-tight text-slate-900 group-hover:text-emerald-800 transition duration-300 ease-out">SIKELA</span>
                <span class="block text-xs text-slate-500">Keuangan &amp; Layanan Pendukung</span>
            </div>
        </a>

        <a href="{{ route('landing.home') }}" class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-medium text-slate-600 hover:text-amber-700 transition duration-300 ease-out">
            <span>&larr;</span>
            <span>Beranda</span>
        </a>
    </header>

    <!-- Konten Utama -->
    <main class="w-full max-w-6xl mx-auto px-5 sm:px-8 py-8 sm:py-10 my-auto">
        <div class="w-full max-w-[980px] mx-auto bg-white rounded-[24px] border border-emerald-900/10 shadow-[0_24px_60px_-22px_rgba(6,78,59,0.20)] overflow-hidden grid grid-cols-1 lg:grid-cols-12 min-h-[580px]">

            <!-- Panel Kiri: Hijau Emerald & Aksen Keemasan -->
            <aside class="lg:col-span-6 bg-gradient-to-br from-emerald-950 via-emerald-900 to-[#052e23] text-white p-8 sm:p-10 lg:p-11 flex flex-col justify-between relative overflow-hidden">
                <div class="pointer-events-none absolute -top-24 -right-24 h-64 w-64 rounded-full bg-amber-400/10 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-24 -left-20 h-64 w-64 rounded-full bg-emerald-400/15 blur-3xl"></div>

                <div class="relative z-10">
                    <span class="inline-flex items-center gap-2 rounded-full bg-amber-400/15 border border-amber-300/35 px-4 py-1.5 text-[13px] font-semibold text-amber-300 tracking-wide">
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-300"></span>
                        Portal SIKELA
                    </span>

                    <h1 class="mt-8 max-w-sm text-3xl sm:text-[36px] font-bold tracking-tight leading-[1.18] text-white">
                        Sistem Keuangan &amp; <span class="text-amber-300">Layanan Pendukung</span>
                    </h1>
                    <p class="mt-5 max-w-sm text-sm sm:text-[15px] text-emerald-100/85 leading-7">
                        Masuk menggunakan username dan password akun Anda untuk membuka halaman sesuai peran secara otomatis.
                    </p>

                    <ul class="mt-10 space-y-5 border-t border-amber-300/20 pt-8 text-sm sm:text-[15px] text-emerald-50/95">
                        <li class="flex items-start gap-3.5">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-amber-400/15 text-amber-300 border border-amber-300/30">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            <span class="leading-6">Manajemen kas, tagihan, anggaran, dan laporan keuangan</span>
                        </li>
                        <li class="flex items-start gap-3.5">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-amber-400/15 text-amber-300 border border-amber-300/30">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            <span class="leading-6">Layanan pendukung informasi, pengumuman, dan bantuan</span>
                        </li>
                        <li class="flex items-start gap-3.5">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-amber-400/15 text-amber-300 border border-amber-300/30">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            <span class="leading-6">Hak akses terpisah untuk Admin, Bendahara, Petugas Keuangan &amp; Siswa</span>
                        </li>
                    </ul>
                </div>

                <div class="relative z-10 mt-10 pt-6 border-t border-amber-300/20 flex items-center justify-between text-sm text-emerald-100/75">
                    <span class="font-medium text-amber-300/90">SIKELA v1.0</span>
                    @if (Route::has('landing.home'))
                        <a href="{{ route('landing.home') }}#kontak" class="hover:text-amber-300 transition duration-300 ease-out">
                            Pusat Bantuan &rarr;
                        </a>
                    @endif
                </div>
            </aside>

            <!-- Panel Kanan: Form Login -->
            <section class="lg:col-span-6 p-8 sm:p-10 lg:p-11 flex flex-col justify-center bg-white">
                <div class="w-full max-w-[400px] mx-auto">
                    <div class="mb-9">
                        <div class="inline-flex items-center gap-2">
                            <p class="text-[13px] font-bold uppercase tracking-[0.14em] text-emerald-800">
                                Autentikasi Pengguna
                            </p>
                        </div>
                        <h2 class="mt-3 text-3xl sm:text-[36px] font-bold tracking-tight text-slate-900">
                            Masuk ke Akun
                        </h2>
                        <p class="mt-3 text-[15px] leading-7 text-slate-500">
                            Silakan masukkan username dan password Anda untuk melanjutkan.
                        </p>
                    </div>

                    @if (session('status'))
                        <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-medium text-emerald-800">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-5 rounded-xl bg-amber-50 border border-amber-300/80 px-4 py-3 text-sm font-medium text-amber-950">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-6">
                        @csrf

                        <!-- Input Username Berikon -->
                        <div class="sikela-group">
                            <label for="username" class="sikela-label block text-[15px] font-semibold text-slate-700 mb-2">
                                Username
                            </label>
                            <div class="relative">
                                <span class="sikela-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                    </svg>
                                </span>
                                <input
                                    id="username"
                                    type="text"
                                    name="username"
                                    value="{{ old('username') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="Masukkan username"
                                    class="sikela-input w-full rounded-2xl border border-slate-300 bg-white pl-11 pr-4 py-3.5 text-[15px] text-slate-900 placeholder:text-slate-400 @error('username') !border-rose-500 @enderror"
                                >
                            </div>
                            @error('username')
                                <p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Input Password Berikon + Tombol Lihat/Sembunyi -->
                        <div class="sikela-group">
                            <label for="password" class="sikela-label block text-[15px] font-semibold text-slate-700 mb-2">
                                Password
                            </label>

                            <div class="relative">
                                <span class="sikela-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                    </svg>
                                </span>
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan password"
                                    class="sikela-input w-full rounded-2xl border border-slate-300 bg-white pl-11 pr-12 py-3.5 text-[15px] text-slate-900 placeholder:text-slate-400 @error('password') !border-rose-500 @enderror"
                                >
                                <button
                                    type="button"
                                    id="togglePassword"
                                    aria-label="Tampilkan atau sembunyikan password"
                                    class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 hover:text-emerald-700 transition duration-300 ease-out cursor-pointer"
                                >
                                    <svg id="eyeOpen" class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <svg id="eyeClosed" class="w-[18px] h-[18px] hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror

                            <!-- Ingat Saya & Lupa Password di bawah input password -->
                            <div class="mt-3.5 flex items-center justify-between gap-4">
                                <label for="remember_me" class="inline-flex items-center gap-2.5 text-sm text-slate-600 cursor-pointer select-none">
                                    <input
                                        id="remember_me"
                                        type="checkbox"
                                        name="remember"
                                        class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-500/20 transition duration-300 ease-out cursor-pointer"
                                    >
                                    <span>Ingat saya</span>
                                </label>

                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="text-sm font-semibold text-amber-700 hover:text-amber-800 transition duration-300 ease-out">
                                        Lupa password?
                                    </a>
                                @endif
                            </div>
                        </div>

                        <!-- Tombol Masuk Hijau Emerald dengan Aksen Emas -->
                        <button
                            type="submit"
                            class="w-full rounded-2xl bg-gradient-to-r from-emerald-800 via-emerald-700 to-emerald-800 border border-amber-400/35 px-5 py-3.5 text-[15px] font-semibold text-white shadow-md shadow-emerald-950/15 hover:from-emerald-900 hover:to-emerald-800 hover:border-amber-300/60 active:translate-y-px focus:outline-none transition duration-300 ease-out cursor-pointer"
                        >
                            Masuk
                        </button>
                    </form>
                </div>
            </section>

        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full max-w-6xl mx-auto px-5 sm:px-8 pb-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
        <span>&copy; {{ date('Y') }} SIKELA — Sistem Keuangan &amp; Layanan Pendukung</span>
    </footer>

    <script>
        (function () {
            const btn = document.getElementById('togglePassword');
            const input = document.getElementById('password');
            const eyeOpen = document.getElementById('eyeOpen');
            const eyeClosed = document.getElementById('eyeClosed');

            if (btn && input && eyeOpen && eyeClosed) {
                btn.addEventListener('click', function () {
                    const isPassword = input.type === 'password';
                    input.type = isPassword ? 'text' : 'password';
                    eyeOpen.classList.toggle('hidden', isPassword);
                    eyeClosed.classList.toggle('hidden', !isPassword);
                });
            }
        })();
    </script>
</body>
</html>