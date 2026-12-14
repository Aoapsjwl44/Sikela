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

        if (\Illuminate\Support\Facades\Route::has('siswa.dashboard-siswa')) {
            return route('siswa/dashboard-siswa');
        }

        return url('/');
    };

    $homeHref = $resolveMenuHref('siswa.dashboard-siswa', 'siswa.dashboard-siswa');
@endphp

{{-- Sidebar Utama Siswa (Emerald Finance Theme) --}}
<aside
    class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col bg-gradient-to-b from-emerald-950 via-emerald-900 to-teal-950 text-white shadow-2xl transition-transform duration-300 ease-in-out -translate-x-full peer-checked:translate-x-0 lg:relative lg:inset-auto lg:translate-x-0 lg:h-screen lg:w-72 lg:shrink-0">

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
                    <span
                        class="rounded-md bg-emerald-400/20 px-1.5 py-0.5 text-[10px] font-bold tracking-wider text-emerald-200 ring-1 ring-emerald-400/30">SISWA</span>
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

    {{-- Ringkasan Status Akun Siswa --}}
    <div class="mx-4 mt-4 rounded-xl border border-emerald-700/60 bg-emerald-900/55 px-3.5 py-3">
        <div class="flex items-center justify-between gap-2">
            <div class="min-w-0">
                <p class="truncate text-xs font-bold text-white">
                    {{ auth()->user()->name ?? 'Nama Siswa' }}
                </p>
                <p class="truncate text-[11px] text-emerald-200/75">
                    NIS: {{ auth()->user()->nis ?? '202600123' }} &bull; {{ auth()->user()->kelas ?? 'XII RPL 1' }}
                </p>
            </div>
            <span
                class="inline-flex shrink-0 items-center gap-1 rounded-full bg-emerald-500/20 px-2 py-0.5 text-[10px] font-semibold text-emerald-300 ring-1 ring-emerald-400/30">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                Aktif
            </span>
        </div>
    </div>

    {{-- Navigasi Utama Siswa --}}
    <nav class="sidebar-scrollbar flex-1 space-y-5 overflow-y-auto px-4 py-5" aria-label="Menu Utama Siswa">
        @php
            $menuGroups = [
                'Utama & Tagihan' => [
                    [
                        'label' => 'Dashboard',
                        'route' => 'dashboard-siswa',
                        'fallback_url' => 'dashboard-siswa',
                        'active' => request()->routeIs('dashboard-siswa') || request()->is('dashboard-siswa'),
                        'badge' => null,
                        'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
                    ],
                    [
                        'label' => 'Tagihan Saya',
                        'route' => 'siswa.tagihan.index',
                        'fallback_url' => 'siswa/tagihan/index',
                        'active' => request()->routeIs('siswa.tagihan.index') || request()->is('siswa/tagihan/index'),
                        'badge' => '2 Aktif',
                        'icon' => 'M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z',
                    ],
                ],
                'Pembayaran & Bukti' => [
                    [
                        'label' => 'Bayar Tagihan',
                        'route' => 'siswa.tagihan.bayar',
                        'fallback_url' => 'siswa/tagihan/bayar',
                        'active' => request()->routeIs('siswa.tagihan.bayar') || request()->is('siswa/tagihan/bayar*'),
                        'badge' => 'Bayar',
                        'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z',
                    ],
                    [
                        'label' => 'Riwayat & Kuitansi',
                        'route' => 'siswa.pembayaran.index',
                        'fallback_url' => 'siswa/pembayaran/index',
                        'active' => request()->routeIs('siswa.pembayaran.index') || request()->is('siswa/pembayaran/index'),
                        'badge' => null, // Bebas mun arek dironcé kénéh ku 'PDF' atawa dikosongkeun
                        'icon' => 'M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z',
                    ],
                ],
                'Layanan & Akun' => [
                    [
                        'label' => 'Pusat bantuan & Kontak',
                        'route' => 'siswa.kontak.index',
                        'fallback_url' => 'siswa/kontak',
                        'active' => request()->routeIs('siswa.kontak.*') || request()->is('siswa/kontak*'),
                        'badge' => null,
                        'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
                    ],
                    [
                        'label' => 'Pengumuman',
                        'route' => 'siswa.pengumuman.index',
                        'fallback_url' => 'siswa/pengumuman',
                        'active' => request()->routeIs('siswa.pengumuman.*') || request()->is('siswa/pengumuman*'),
                        'badge' => null,
                        'icon' => 'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z',
                    ],
                    [
                        'label' => 'Profil Siswa',
                        'route' => 'siswa.profil.index',
                        'fallback_url' => 'siswa/profil',
                        'active' => request()->routeIs('siswa.profil.*') || request()->is('siswa/profil*'),
                        'badge' => null,
                        'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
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
                        $menuHref = $resolveMenuHref($menu['route'] ?? null, $menu['fallback_url'] ?? 'dashboard-siswa');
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

                        @if ($menu['badge'])
                            <span
                                class="ml-2 shrink-0 rounded-full px-2 py-0.5 text-[10px] font-bold {{ $menu['active'] ? 'bg-emerald-100 text-emerald-800' : 'bg-emerald-800/90 text-emerald-200 ring-1 ring-emerald-700/70' }}">
                                {{ $menu['badge'] }}
                            </span>
                        @endif
                    </a>
                @endforeach
            </div>
        @endforeach
    </nav>

    {{-- Footer Bantuan & Informasi Siswa --}}
    <div class="border-t border-emerald-800/70 p-4">
        <a href="{{ $resolveMenuHref('siswa.kontak.index', 'siswa/kontak') }}"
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
                <p class="truncate text-xs font-bold text-white">Pusat Bantuan Siswa</p>
                <p class="mt-0.5 text-[11px] leading-snug text-emerald-200/80">
                    Butuh bantuan tagihan atau layanan? Klik ke layanan TU.
                </p>
            </div>
        </a>
    </div>
</aside>