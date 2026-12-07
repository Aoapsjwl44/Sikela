<header class="h-16 bg-white/80 backdrop-blur-md border-b border-stone-200/80 px-6 md:px-8 flex items-center justify-between sticky top-0 z-10 shadow-2xs">
    <!-- Judul Halaman -->
    <div class="flex items-center gap-3">
        <label
            for="sidebar-toggle"
            class="cursor-pointer rounded-lg p-2 text-stone-500 transition-colors hover:bg-emerald-50 hover:text-emerald-800 lg:hidden"
            aria-label="Buka menu navigasi"
            title="Buka menu navigasi"
        >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </label>
        <span class="w-1.5 h-5 bg-emerald-700 rounded-full"></span>
        <h2 class="font-bold text-stone-800 text-base tracking-tight">
            @yield('page-title', 'Dashboard Siswa')
        </h2>
    </div>

    <!-- Kanan Header: Notifikasi & Profil Singkat -->
    <div class="flex items-center gap-4">
        <!-- Notifikasi -->
        <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
            <button
                type="button"
                aria-label="Buka notifikasi"
                aria-controls="notifications-panel"
                :aria-expanded="open"
                @click="open = !open"
                class="relative p-2.5 text-stone-500 hover:text-emerald-800 hover:bg-emerald-50 rounded-xl transition-all"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-5-5.917V4a1 1 0 10-2 0v1.083A6.002 6.002 0 006 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <span class="absolute -top-1 -right-1 z-10 min-w-4 h-4 px-1 bg-amber-500 text-white text-[10px] font-bold leading-4 text-center rounded-full ring-2 ring-white">2</span>
            </button>

            <div
                id="notifications-panel"
                x-cloak
                x-show="open"
                x-transition.origin.top.right
                style="display: none;"
                class="absolute right-0 top-full z-50 mt-3 w-80 max-w-[calc(100vw-2rem)] overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-xl"
            >
                <div class="flex items-center justify-between border-b border-stone-100 px-4 py-3">
                    <h3 class="font-bold text-sm text-stone-800">Notifikasi</h3>
                    <span class="rounded-full bg-amber-50 px-2 py-1 text-[10px] font-semibold text-amber-700">2 baru</span>
                </div>
                <div class="divide-y divide-stone-100">
                    <a href="{{ route('siswa.tagihan.index') }}" @click="open = false" class="flex gap-3 p-4 hover:bg-emerald-50/60 transition-colors">
                        <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-amber-500"></span>
                        <span>
                            <span class="block text-sm font-semibold text-stone-800">Tagihan SPP Desember</span>
                            <span class="mt-1 block text-xs leading-relaxed text-stone-500">Batas pembayaran 10 Desember 2026. Cek rincian tagihanmu.</span>
                        </span>
                    </a>
                    <a href="{{ route('siswa.layanan.status') }}" @click="open = false" class="flex gap-3 p-4 hover:bg-emerald-50/60 transition-colors">
                        <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-emerald-600"></span>
                        <span>
                            <span class="block text-sm font-semibold text-stone-800">Pengajuan layanan TU</span>
                            <span class="mt-1 block text-xs leading-relaxed text-stone-500">Lihat perkembangan pengajuan layanan administrasimu.</span>
                        </span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Profil Pengguna -->
        @php
            $studentName = trim(Auth::user()->name ?? 'Budi Santoso');
            $studentName = $studentName !== '' ? $studentName : 'Budi Santoso';
            $avatarInitial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($studentName, 0, 1));
        @endphp
        <div class="relative pl-4 border-l border-stone-200" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
            <button
                type="button"
                aria-label="Buka menu profil"
                aria-controls="student-profile-menu"
                :aria-expanded="open"
                @click="open = !open"
                class="flex items-center gap-3 rounded-xl p-1.5 hover:bg-emerald-50 transition-colors"
            >
                <span class="text-right hidden sm:block">
                    <span class="text-xs font-bold text-stone-800 leading-none block">{{ $studentName }}</span>
                    <span class="text-[11px] font-semibold text-emerald-700 mt-1 block">{{ Auth::user()->kelas ?? 'XI RPL 1' }}</span>
                </span>
                <span class="w-10 h-10 rounded-full bg-emerald-950 text-amber-400 font-bold text-xs flex items-center justify-center border border-amber-400/40 shadow-xs">
                    {{ $avatarInitial }}
                </span>
            </button>

            <div
                id="student-profile-menu"
                x-cloak
                x-show="open"
                x-transition.origin.top.right
                style="display: none;"
                class="absolute right-0 top-full z-50 mt-2 w-52 overflow-hidden rounded-xl border border-stone-200 bg-white py-1 shadow-lg"
            >
                <a href="{{ route('siswa.profil.index') }}" @click="open = false" class="block px-4 py-2.5 text-sm font-medium text-stone-700 hover:bg-emerald-50 hover:text-emerald-800">
                    Profil Saya
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full px-4 py-2.5 text-left text-sm font-medium text-rose-600 hover:bg-rose-50">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>