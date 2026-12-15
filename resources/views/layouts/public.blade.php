<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($settings['site_name'] ?? 'SIKELA') . ' - Sekolah')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'DM Sans', ui-sans-serif, system-ui, sans-serif; }
        .font-display { font-family: 'DM Sans', ui-sans-serif, system-ui, sans-serif; letter-spacing: -0.02em; }
    </style>
</head>
<body class="min-h-screen bg-[#fbfcfa] text-slate-800 antialiased">
    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('landing.home') }}" class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-700 text-white shadow-sm shadow-emerald-200">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="font-display text-lg font-bold leading-none text-slate-900">{{ $settings['site_name'] ?? 'SIKELA' }}</p>
                    <p class="mt-1 text-xs text-slate-500">Sistem Informasi Sekolah</p>
                </div>
            </a>

            <nav class="hidden items-center gap-7 md:flex">
                <a href="{{ route('landing.home') }}" class="text-sm font-medium {{ request()->routeIs('landing.home') ? 'text-emerald-700' : 'text-slate-600 hover:text-slate-900' }}">Beranda</a>
                <a href="{{ route('landing.home') }}#fitur" class="text-sm font-medium text-slate-600 hover:text-slate-900">Fitur</a>
                <a href="{{ route('landing.home') }}#pengumuman" class="text-sm font-medium text-slate-600 hover:text-slate-900">Pengumuman</a>
                <a href="{{ route('contact') }}" class="text-sm font-medium {{ request()->routeIs('contact') ? 'text-emerald-700' : 'text-slate-600 hover:text-slate-900' }}">Kontak</a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ url('/admin/dashboard') }}" class="inline-flex items-center rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="hidden items-center rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800 sm:inline-flex">Daftar</a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-700 text-white">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="font-display text-lg font-bold text-slate-900">{{ $settings['site_name'] ?? 'SIKELA' }}</p>
                        <p class="text-sm text-slate-500">{{ $settings['site_tagline'] ?? 'Sistem Informasi Sekolah' }}</p>
                    </div>
                </div>
                <p class="mt-4 max-w-md text-sm leading-6 text-slate-600">{{ $settings['footer_note'] ?? '' }}</p>
            </div>
            <div class="lg:col-span-3">
                <p class="text-sm font-semibold text-slate-900">Navigasi</p>
                <ul class="mt-3 space-y-2 text-sm text-slate-600">
                    <li><a href="{{ route('landing.home') }}" class="hover:text-emerald-700">Beranda</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-emerald-700">Kontak</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-emerald-700">Masuk</a></li>
                </ul>
            </div>
            <div class="lg:col-span-4">
                <p class="text-sm font-semibold text-slate-900">Kontak</p>
                <ul class="mt-3 space-y-2 text-sm text-slate-600">
                    <li>{{ $settings['contact_address'] ?? '-' }}</li>
                    <li>{{ $settings['contact_email'] ?? '-' }}</li>
                    <li>{{ $settings['contact_phone'] ?? '-' }}</li>
                    <li>{{ $settings['contact_hours'] ?? '-' }}</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-slate-200 px-4 py-5 text-center text-sm text-slate-500">
            &copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'SIKELA' }}. Semua hak cipta dilindungi.
        </div>
    </footer>
</body>
</html>
