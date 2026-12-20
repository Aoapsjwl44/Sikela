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

        if (\Illuminate\Support\Facades\Route::has('petugas-keuangan.dashboard')) {
            return route('petugas-keuangan.dashboard');
        }

        if (\Illuminate\Support\Facades\Route::has('dashboard')) {
            return route('dashboard');
        }

        return url('/');
    };

    $homeHref = $resolveMenuHref(
        'petugas-keuangan.dashboard',
        'petugas-keuangan/dashboard'
    );

    $logoutRoute = \Illuminate\Support\Facades\Route::has('logout')
        ? route('logout')
        : (
            \Illuminate\Support\Facades\Route::has('petugas-keuangan.logout')
                ? route('petugas-keuangan.logout')
                : url('logout')
        );
@endphp

{{-- Sidebar Utama (Emerald Finance Theme - Lebar Disamakan dengan Bendahara) --}}
<aside
    class="fixed inset-y-0 left-0 z-50 flex h-screen w-full sm:w-[232px] lg:w-[232px] shrink-0 -translate-x-full flex-col bg-gradient-to-b from-emerald-950 via-emerald-900 to-teal-950 text-white shadow-2xl transition-transform duration-300 ease-in-out peer-checked:translate-x-0 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 lg:shadow-none">

    {{-- Brand Header di dalam Sidebar --}}
    <div class="flex shrink-0 items-center justify-between border-b border-emerald-800/70 px-3.5 py-3">
        <a href="{{ $homeHref }}" class="flex min-w-0 items-center gap-2.5">
            <div
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-500/20 ring-1 ring-emerald-400/40">
                <svg class="h-[18px] w-[18px] text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

            <div class="min-w-0">
                <div class="flex items-center gap-1.5">
                    <span class="text-[15px] font-extrabold tracking-tight text-white">SIKELA</span>
                </div>
                <p class="truncate text-[11px] leading-4 text-emerald-200/80">Portal Keuangan & Layanan</p>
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

    {{-- Ringkasan Status Akun --}}
    <div class="mx-3 mt-3 shrink-0 rounded-xl border border-emerald-700/60 bg-emerald-900/55 px-3 py-2.5">
        <div class="flex items-center justify-between gap-2">
            <div class="min-w-0">
                <p class="truncate text-xs font-bold text-white">
                    {{ auth()->user()->name ?? 'Nama Petugas' }}
                </p>
                <p class="truncate text-[11px] text-emerald-200/75">
                    {{ auth()->user()->jabatan ?? 'Petugas Keuangan' }}
                </p>
            </div>
            <span
                class="inline-flex shrink-0 items-center gap-1 rounded-full bg-emerald-500/20 px-2 py-0.5 text-[10px] font-semibold text-emerald-300 ring-1 ring-emerald-400/30">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                Aktif
            </span>
        </div>
    </div>

    {{-- Navigasi Utama (Scrollbar Tipis & Halus) --}}
    <nav class="min-h-0 flex-1 space-y-4 overflow-y-auto px-3 py-4 [scrollbar-color:rgba(110,231,183,0.25)_transparent] [scrollbar-width:thin] [&::-webkit-scrollbar]:w-1.5 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-thumb]:bg-emerald-400/25 hover:[&::-webkit-scrollbar-thumb]:bg-emerald-400/45 [&::-webkit-scrollbar-track]:bg-transparent"
        aria-label="Menu Utama">
        @php
            $menuGroups = [
                'Menu Utama' => [
                    [
                        'label' => 'Dashboard',
                        'route' => 'petugas-keuangan.dashboard',
                        'fallback_url' => 'petugas-keuangan/dashboard',
                        'active' => request()->routeIs('petugas-keuangan.dashboard') || request()->is('petugas-keuangan/dashboard'),
                        'badge' => null,
                        'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
                    ],
                ],

                'Transaksi SPP' => [
                    [
                        'label' => 'Input Pembayaran',
                        'route' => 'petugas-keuangan.pembayaran.create',
                        'fallback_url' => 'petugas-keuangan/pembayaran/create',
                        'active' => request()->routeIs('petugas-keuangan.pembayaran.create') || request()->is('petugas-keuangan/pembayaran/create'),
                        'badge' => null,
                        'icon' => 'M12 5v14m-7-7h14',
                    ],
                    [
                        'label' => 'Riwayat Pembayaran',
                        'route' => 'petugas-keuangan.pembayaran.index',
                        'fallback_url' => 'petugas-keuangan/pembayaran',
                        'active' => request()->routeIs('petugas-keuangan.pembayaran.index') || request()->is('petugas-keuangan/pembayaran'),
                        'badge' => null,
                        'icon' => 'M3 5h18v14H3z M3 10h18 M7 15h4 M16 14l2 2 3-4',
                    ],
                    [
                        'label' => 'Tagihan Siswa',
                        'route' => 'petugas-keuangan.tagihan-siswa.index',
                        'fallback_url' => 'petugas-keuangan/tagihan-siswa',
                        'active' => request()->routeIs('petugas-keuangan.tagihan-siswa.*') || request()->is('petugas-keuangan/tagihan-siswa*'),
                        'badge' => null,
                        'icon' => 'M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01',
                    ],
                ],

                'Rekapitulasi SPP' => [
                    [
                        'label' => 'Rekapitulasi',
                        'route' => 'petugas-keuangan.rekapitulasi',
                        'fallback_url' => 'petugas-keuangan/rekapitulasi',
                        'active' => request()->routeIs('petugas-keuangan.rekapitulasi') || request()->is('petugas-keuangan/rekapitulasi'),
                        'badge' => null,
                        'icon' => 'M8 7V3m8 4V3M4 11h16 M5 5h14v16H5z',
                    ],
                ],

                'Tunggakan' => [
                    [
                        'label' => 'Daftar Tunggakan',
                        'route' => 'petugas-keuangan.tunggakan.index',
                        'fallback_url' => 'petugas-keuangan/tunggakan',
                        'active' => request()->routeIs('petugas-keuangan.tunggakan.*') || request()->is('petugas-keuangan/tunggakan*'),
                        'badge' => null,
                        'icon' => 'M12 8v4m0 4h.01 M10 3h4l8 15H2z',
                    ],
                ],

                'Dokumen' => [
                    [
                        'label' => 'Kuitansi Pembayaran',
                        'route' => 'petugas-keuangan.kuitansi.index',
                        'fallback_url' => 'petugas-keuangan/kuitansi',
                        'active' => request()->routeIs('petugas-keuangan.kuitansi.*') || request()->is('petugas-keuangan/kuitansi*'),
                        'badge' => 'PDF',
                        'icon' => 'M21 11.5a8.5 8.5 0 01-12.5 7.5L3 21l2-5.5A8.5 8.5 0 1121 11.5z M8 10h8 M8 14h5',
                    ],
                ],

                'Lainnya' => [
                    [
                        'label' => 'Profil Saya',
                        'route' => 'petugas-keuangan.profil.index',
                        'fallback_url' => 'petugas-keuangan/profil',
                        'active' => request()->routeIs('petugas-keuangan.profil.*') || request()->is('petugas-keuangan/profil*'),
                        'badge' => null,
                        'icon' => 'M12 12a4 4 0 100-8 4 4 0 000 8z M4 21a8 8 0 0116 0',
                    ],
                ],
            ];
        @endphp

        @foreach ($menuGroups as $groupTitle => $menus)
            <div class="space-y-1">
                <p class="px-2.5 pb-1 text-[10px] font-bold tracking-wider text-emerald-300/70 uppercase">
                    {{ $groupTitle }}
                </p>

                @foreach ($menus as $menu)
                    @php
                        $menuHref = $resolveMenuHref(
                            $menu['route'] ?? null,
                            $menu['fallback_url'] ?? 'petugas-keuangan/dashboard'
                        );
                    @endphp

                    <a href="{{ $menuHref }}"
                        class="group flex items-center justify-between rounded-xl px-3 py-2 text-xs font-medium transition-all {{ $menu['active'] ? 'bg-white font-semibold text-emerald-950 shadow-md shadow-emerald-950/30' : 'text-emerald-100/90 hover:bg-emerald-800/60 hover:text-white' }}">
                        <span class="flex min-w-0 items-center gap-2.5">
                            <svg class="h-4 w-4 shrink-0 {{ $menu['active'] ? 'text-emerald-600' : 'text-emerald-300 group-hover:text-white' }}"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $menu['icon'] }}" />
                            </svg>
                            <span class="truncate">{{ $menu['label'] }}</span>
                        </span>

                        @if ($menu['badge'])
                            <span
                                class="ml-1.5 shrink-0 rounded-full px-1.5 py-0.5 text-[9px] font-bold {{ $menu['active'] ? 'bg-emerald-100 text-emerald-800' : 'bg-emerald-800/90 text-emerald-200 ring-1 ring-emerald-700/70' }}">
                                {{ $menu['badge'] }}
                            </span>
                        @endif
                    </a>
                @endforeach
            </div>
        @endforeach
    </nav>

    {{-- Footer Bantuan & Informasi Petugas Keuangan --}}
    <div class="shrink-0 border-t border-emerald-800/70 p-2.5">
        <a href="{{ $resolveMenuHref('petugas-keuangan.layanan.index', 'petugas-keuangan/layanan') }}"
            class="flex items-center gap-2.5 rounded-xl bg-emerald-900/70 p-2.5 ring-1 ring-emerald-700/60 transition hover:bg-emerald-900 hover:ring-emerald-500/60">
            <svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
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
                <p class="truncate text-xs font-bold text-white">Pusat Bantuan Petugas</p>
                <p class="truncate text-[10px] leading-tight text-emerald-200/80">
                    Butuh bantuan?
                </p>
            </div>
        </a>
    </div>
</aside>