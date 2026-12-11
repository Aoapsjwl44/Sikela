{{-- Checkbox pengendali drawer mobile murni CSS --}}
<input type="checkbox" id="sidebar-toggle" class="peer hidden" />

{{-- Backdrop gelap saat sidebar mobile terbuka --}}
<label for="sidebar-toggle"
    class="fixed inset-0 z-40 hidden bg-slate-900/50 backdrop-blur-xs transition-opacity peer-checked:block lg:hidden"
    aria-hidden="true"></label>

@php
    $resolveMenuHref = function (?string $routeName, string $fallbackPath): string {
        if ($routeName && \Illuminate\Support\Facades\Route::has($routeName)) {
            return route($routeName);
        }

        $cleanPath = ltrim($fallbackPath, '/');
        if ($cleanPath !== '') {
            return url($cleanPath);
        }

        if (\Illuminate\Support\Facades\Route::has('bendahara.dashboard')) {
            return route('bendahara.dashboard');
        }

        if (\Illuminate\Support\Facades\Route::has('dashboard')) {
            return route('dashboard');
        }

        return url('/');
    };

    $homeHref = $resolveMenuHref('bendahara.dashboard', 'bendahara/dashboard');
    $logoutRoute = \Illuminate\Support\Facades\Route::has('logout')
        ? route('logout')
        : (\Illuminate\Support\Facades\Route::has('bendahara.logout') ? route('bendahara.logout') : url('logout'));
@endphp

{{-- Sidebar Utama Bendahara (Emerald Finance Theme) --}}
<aside
    class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-gradient-to-b from-emerald-950 via-emerald-900 to-teal-950 text-white shadow-2xl transition-transform duration-300 ease-in-out peer-checked:translate-x-0 lg:static lg:translate-x-0 lg:shadow-none">

    {{-- Brand Header di dalam Sidebar --}}
    <div class="flex items-center justify-between border-b border-emerald-800/70 px-6 py-5">
        <a href="{{ $homeHref }}" class="flex items-center gap-3.5">
            <div
                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-500/20 ring-1 ring-emerald-400/40">
                <svg class="h-6 w-6 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="min-w-0">
                <div class="flex items-center gap-2">
                    <span class="text-lg font-extrabold tracking-tight text-white">SIKELA</span>
                </div>
                <p class="truncate text-xs text-emerald-200/80">Portal Keuangan &amp; Layanan</p>
            </div>
        </a>

        {{-- Tombol Tutup Mobile --}}
        <label for="sidebar-toggle"
            class="cursor-pointer rounded-lg p-1.5 text-emerald-200 hover:bg-emerald-800/70 hover:text-white lg:hidden"
            title="Tutup Menu">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </label>
    </div>

    {{-- Ringkasan Status Akun Bendahara --}}
    <div class="mx-4 mt-4 rounded-xl border border-emerald-700/60 bg-emerald-900/55 px-3.5 py-3">
        <div class="flex items-center justify-between gap-2">
            <div class="min-w-0">
                <p class="truncate text-xs font-bold text-white">
                    Siti Aminah, S.E.
                </p>
                <p class="truncate text-[11px] text-emerald-200/75">
                    Bendahara Utama &bull; Mode Pemeriksa
                </p>
            </div>
            <span
                class="inline-flex shrink-0 items-center gap-1 rounded-full bg-emerald-500/20 px-2 py-0.5 text-[10px] font-semibold text-emerald-300 ring-1 ring-emerald-400/30">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                Aktif
            </span>
        </div>
    </div>

    {{-- Navigasi Utama Bendahara --}}
    <nav class="flex-1 space-y-5 overflow-y-auto px-4 py-5" aria-label="Menu Utama Bendahara">
        @php
            $menuGroups = [
                'Utama & Tagihan' => [
                    [
                        'label' => 'Dashboard',
                        'route' => 'bendahara.dashboard',
                        'fallback_url' => 'bendahara/dashboard',
                        'active' => request()->routeIs('bendahara.dashboard') || request()->is('bendahara/dashboard'),
                        'badge' => null,
                        'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
                    ],
                    [
                        'label' => 'Master Tagihan',
                        'route' => 'bendahara.tagihan.jenis',
                        'fallback_url' => 'bendahara/tagihan/jenis',
                        'active' => request()->routeIs('bendahara.tagihan.jenis') || request()->is('bendahara/tagihan/jenis*'),
                        'badge' => null,
                        'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
                    ],
                    [
                        'label' => 'Distribusi Tagihan',
                        'route' => 'bendahara.tagihan.distribusi',
                        'fallback_url' => 'bendahara/tagihan/distribusi',
                        'active' => request()->routeIs('bendahara.tagihan.distribusi') || request()->is('bendahara/tagihan/distribusi*'),
                        'badge' => null,
                        'icon' => 'M12 19l9 2-9-18-9 18 9-2zm0 0v-8',
                    ],
                ],
                'Arus Kas & Keuangan' => [
                    [
                        'label' => 'Pemasukan',
                        'route' => 'bendahara.transaksi.pemasukan',
                        'fallback_url' => 'bendahara/pemasukan',
                        'active' => request()->routeIs('bendahara.transaksi.pemasukan') || request()->is('bendahara/pemasukan*'),
                        'badge' => null,
                        'icon' => 'M19 14l-7 7m0 0l-7-7m7 7V3',
                    ],
                    [
                        'label' => 'Pengeluaran',
                        'route' => 'bendahara.transaksi.pengeluaran',
                        'fallback_url' => 'bendahara/pengeluaran',
                        'active' => request()->routeIs('bendahara.transaksi.pengeluaran') || request()->is('bendahara/pengeluaran*'),
                        'badge' => null,
                        'icon' => 'M5 10l7-7m0 0l7 7m-7-7v18',
                    ],
                    [
                        'label' => 'Tunggakan',
                        'route' => 'bendahara.tunggakan.index',
                        'fallback_url' => 'bendahara/tunggakan',
                        'active' => request()->routeIs('bendahara.tunggakan.*') || request()->is('bendahara/tunggakan*'),
                        'badge' => null,
                        'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z',
                    ],
                ],
                'Anggaran & Laporan' => [
                    [
                        'label' => 'Anggaran',
                        'route' => 'bendahara.anggaran.index',
                        'fallback_url' => 'bendahara/anggaran',
                        'active' => request()->routeIs('bendahara.anggaran.*') || request()->is('bendahara/anggaran*'),
                        'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
                    ],
                    [
                        'label' => 'Laporan',
                        'route' => 'bendahara.laporan.index',
                        'fallback_url' => 'bendahara/laporan',
                        'active' => request()->routeIs('bendahara.laporan*') || request()->is('bendahara/laporan*'),
                        'badge' => null,
                        'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                    ],
                ],
            ];
        @endphp

        @foreach ($menuGroups as $groupTitle => $menus)
            <div class="space-y-1">
                <p class="px-3 pb-1.5 text-[11px] font-bold tracking-wider text-emerald-300/70 uppercase">
                    {{ $groupTitle }}
                </p>

                @foreach ($menus as $menu)
                    @php
                        $menuHref = $resolveMenuHref($menu['route'] ?? null, $menu['fallback_url'] ?? 'bendahara/dashboard');
                    @endphp
                    <a href="{{ $menuHref }}"
                        class="group flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-medium transition-all {{ $menu['active'] ? 'bg-white font-semibold text-emerald-950 shadow-md shadow-emerald-950/30' : 'text-emerald-100/90 hover:bg-emerald-800/60 hover:text-white' }}">
                        <span class="flex min-w-0 items-center gap-3">
                            <svg class="h-5 w-5 shrink-0 {{ $menu['active'] ? 'text-emerald-600' : 'text-emerald-300 group-hover:text-white' }}"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $menu['icon'] }}" />
                            </svg>
                            <span class="truncate">{{ $menu['label'] }}</span>
                        </span>

                       
                    </a>
                @endforeach
            </div>
        @endforeach

    </nav>

    {{-- Footer Bantuan & Informasi Keuangan --}}
    <div class="border-t border-emerald-800/70 p-4">
        <a href="{{ $resolveMenuHref('bendahara.dashboard', 'bendahara/dashboard') }}"
            class="flex items-center gap-3 rounded-2xl bg-emerald-900/70 p-3 ring-1 ring-emerald-700/60 transition hover:bg-emerald-900 hover:ring-emerald-500/60">
            <svg class="h-11 w-11 shrink-0" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="32" cy="32" r="30" fill="#065F46" />
                <circle cx="32" cy="24" r="10" fill="#FDE68A" />
                <path d="M22 22C22 16 27 13 32 13C37 13 42 16 42 22" fill="#1E293B" />
                <circle cx="28.5" cy="24" r="1.4" fill="#0F172A" />
                <circle cx="35.5" cy="24" r="1.4" fill="#0F172A" />
                <path d="M29 28C30.5 29.5 33.5 29.5 35 28" stroke="#0F172A" stroke-width="1.6" stroke-linecap="round" />
                <path d="M16 52C16 42 23 37 32 37C41 37 48 42 48 52" fill="#10B981" />
                <rect x="26" y="42" width="12" height="9" rx="2" fill="#ECFDF5" />
                <path d="M29 46.5H35" stroke="#059669" stroke-width="1.8" stroke-linecap="round" />
            </svg>
            <div class="min-w-0">
                <p class="truncate text-xs font-bold text-white">Sistem Keuangan Aman</p>
                <p class="mt-0.5 text-[11px] leading-snug text-emerald-200/80">
                    Audit trail aktif untuk setiap transaksi.
                </p>
            </div>
        </a>
    </div>
</aside>