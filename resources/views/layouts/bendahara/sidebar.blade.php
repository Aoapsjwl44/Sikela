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
    class="fixed inset-y-0 left-0 z-50 flex h-screen w-72 shrink-0 -translate-x-full flex-col bg-gradient-to-b from-emerald-950 via-emerald-900 to-teal-950 text-white shadow-2xl transition-transform duration-300 ease-in-out peer-checked:translate-x-0 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 lg:shadow-none">

    {{-- Brand Header di dalam Sidebar --}}
    <div class="flex shrink-0 items-center justify-between border-b border-emerald-800/70 px-6 py-5">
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
    <div class="mx-4 mt-4 shrink-0 rounded-xl border border-emerald-700/60 bg-emerald-900/55 px-3.5 py-3">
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

    {{-- Navigasi Utama Bendahara (Scrollbar Tipis & Halus) --}}
    <nav class="min-h-0 flex-1 space-y-5 overflow-y-auto px-4 py-5 [scrollbar-color:rgba(110,231,183,0.25)_transparent] [scrollbar-width:thin] [&::-webkit-scrollbar]:w-1.5 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-thumb]:bg-emerald-400/25 hover:[&::-webkit-scrollbar-thumb]:bg-emerald-400/45 [&::-webkit-scrollbar-track]:bg-transparent"
        aria-label="Menu Utama Bendahara">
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

    {{-- Footer Menu Keluar --}}
    <div class="shrink-0 border-t border-emerald-800/70 p-4">
        <form method="POST" action="{{ $logoutRoute }}">
            @csrf
            <button type="submit"
                class="group flex w-full items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium text-emerald-100/85 transition-all hover:bg-emerald-800/60 hover:text-white focus:ring-2 focus:ring-emerald-400/40 focus:outline-none">
                <svg class="h-5 w-5 shrink-0 text-emerald-300/80 transition-colors group-hover:text-rose-300"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span class="truncate">Keluar</span>
            </button>
        </form>
    </div>
</aside>