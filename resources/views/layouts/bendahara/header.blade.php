<header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 sticky top-0 z-10 shadow-sm">
    <!-- Judul Halaman Dinamis -->
    <div class="flex min-w-0 items-center gap-3">
        <label for="sidebar-toggle"
            class="cursor-pointer rounded-lg p-2 text-slate-600 hover:bg-emerald-50 hover:text-emerald-800 lg:hidden"
            aria-label="Buka menu sidebar">
            <i class="fas fa-bars text-lg"></i>
        </label>
        <div class="min-w-0">
            <h2 class="truncate text-lg font-bold text-emerald-950">@yield('title', 'Dashboard Keuangan')</h2>
            <p class="text-xs text-slate-500">Tahun Ajaran 2026/2027 • Semester Ganjil</p>
        </div>
    </div>

    <!-- Kanan: Notifikasi & Aksi Cepat -->
    <div class="flex items-center gap-4">
        <!-- Badge Kewenangan -->
        <span class="hidden md:inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">
            <i class="fas fa-shield-alt mr-1.5 text-amber-600"></i> Mode Pemeriksa & Pencatat
        </span>
        <!-- Notifikasi Pembayaran Baru -->
        <div class="relative">
            <button class="p-2 text-slate-600 hover:text-emerald-800 hover:bg-emerald-50 rounded-full transition relative">
                <i class="fas fa-bell text-lg"></i>
                <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-amber-500 rounded-full ring-2 ring-white"></span>
            </button>
        </div>

        <!-- Aksi Cepat / Profil & Logout -->
         @php
            $bendaharaName = trim(Auth::user()->name ?? 'Siti Aminah, S.E.');
            $bendaharaName = $bendaharaName !== '' ? $bendaharaName : 'Siti Aminah, S.E.';
            $avatarInitial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($bendaharaName, 0, 1));
            
            // Menentukan rute logout yang aman dan valid
            $logoutRoute = \Illuminate\Support\Facades\Route::has('logout')
                ? route('logout')
                : (\Illuminate\Support\Facades\Route::has('bendahara.logout') ? route('bendahara.logout') : url('logout'));
        @endphp
        <div class="relative pl-4 border-l border-stone-200" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
            <button
                type="button"
                aria-label="Buka menu profil"
                aria-controls="bendahara-profile-menu"
                :aria-expanded="open"
                @click="open = !open"
                class="flex items-center gap-3 rounded-xl p-1.5 hover:bg-emerald-50 transition-colors cursor-pointer"
            >
                <span class="text-right hidden sm:block">
                    <span class="text-xs font-bold text-stone-800 leading-none block">{{ $bendaharaName }}</span>
                    <span class="text-[11px] font-semibold text-emerald-700 mt-1 block">Bendahara Utama</span>
                </span>
                <span class="w-10 h-10 rounded-full bg-emerald-950 text-amber-400 font-bold text-xs flex items-center justify-center border border-amber-400/40 shadow-xs">
                    {{ $avatarInitial }}
                </span>
            </button>

            <div
                id="bendahara-profile-menu"
                x-cloak
                x-show="open"
                x-transition.origin.top.right
                style="display: none;"
                class="absolute right-0 top-full z-50 mt-2 w-52 overflow-hidden rounded-xl border border-stone-200 bg-white py-1 shadow-lg"
            >
                <form method="POST" action="{{ $logoutRoute }}">
                    @csrf
                    <button type="submit" class="block w-full px-4 py-2.5 text-left text-sm font-medium text-rose-600 hover:bg-rose-50 cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>