<header class="sticky top-0 z-20 flex h-16 w-full min-w-0 items-center justify-between gap-2 border-b border-stone-200/80 bg-white/80 px-3.5 shadow-2xs backdrop-blur-md sm:px-6 md:px-8">
    <!-- Judul Halaman -->
    <div class="flex min-w-0 items-center gap-2.5 sm:gap-3">
        <label
            for="sidebar-toggle"
            class="shrink-0 cursor-pointer rounded-lg p-2 text-stone-500 transition-colors hover:bg-emerald-50 hover:text-emerald-800 lg:hidden"
            aria-label="Buka menu navigasi"
            title="Buka menu navigasi"
        >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </label>
        <span class="h-5 w-1.5 shrink-0 rounded-full bg-emerald-700"></span>
        <h2 class="truncate text-sm font-bold tracking-tight text-stone-800 sm:text-base">
            @yield('page-title', 'Dashboard Siswa')
        </h2>
    </div>

    <!-- Kanan Header: Notifikasi & Profil Singkat -->
    <div class="flex shrink-0 items-center gap-2 sm:gap-4">
        <!-- Notifikasi -->
        <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
            <button
                type="button"
                aria-label="Buka notifikasi"
                aria-controls="notifications-panel"
                :aria-expanded="open"
                @click="open = !open"
                class="relative rounded-xl p-2 text-stone-500 transition-all hover:bg-emerald-50 hover:text-emerald-800 sm:p-2.5"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-5-5.917V4a1 1 0 10-2 0v1.083A6.002 6.002 0 006 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                @php
                    $unreadNotifications = Auth::user()->unreadNotifications()->latest()->take(5)->get();
                    $unreadNotificationCount = Auth::user()->unreadNotifications()->count();
                @endphp
                @if($unreadNotificationCount > 0)
                    <span class="absolute -right-1 -top-1 z-10 h-4 min-w-4 rounded-full bg-amber-500 px-1 text-center text-[10px] font-bold leading-4 text-white ring-2 ring-white">{{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}</span>
                @endif
            </button>

            <div
                id="notifications-panel"
                x-cloak
                x-show="open"
                x-transition.origin.top.right
                style="display: none;"
                class="fixed left-3 right-3 top-16 z-50 w-auto max-w-sm overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-xl sm:absolute sm:left-auto sm:right-0 sm:top-full sm:mt-3 sm:w-80"
            >
                <div class="flex items-center justify-between border-b border-stone-100 px-4 py-3">
                    <h3 class="text-sm font-bold text-stone-800">Notifikasi</h3>
                    @if($unreadNotificationCount > 0)
                        <span class="rounded-full bg-amber-50 px-2 py-1 text-[10px] font-semibold text-amber-700">{{ $unreadNotificationCount }} baru</span>
                    @endif
                </div>
                <div class="divide-y divide-stone-100">
                    @forelse($unreadNotifications as $notification)
                        <a href="{{ route('siswa.tagihan.index') }}" @click="open = false" class="flex gap-3 p-4 transition-colors hover:bg-emerald-50/60">
                            <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-amber-500"></span>
                            <span>
                                <span class="block text-sm font-semibold text-stone-800">{{ $notification->data['judul'] ?? 'Notifikasi Keuangan' }}</span>
                                <span class="mt-1 block text-xs leading-relaxed text-stone-500">{{ $notification->data['pesan'] ?? '' }}</span>
                            </span>
                        </a>
                    @empty
                        <div class="p-4 text-xs text-stone-500">Belum ada notifikasi baru.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Profil Pengguna -->
        @php
            $authUser = Auth::user();
            $siswa = $authUser?->siswa;

            $studentName = trim($siswa->nama_lengkap ?? $siswa->nama ?? $authUser?->name ?? 'Budi Santoso');
            $studentName = $studentName !== '' ? $studentName : 'Budi Santoso';
            $avatarInitial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($studentName, 0, 1));

            $studentClass = $siswa?->kelas?->nama_kelas
                ?? $siswa?->kelas?->nama
                ?? (is_string($siswa?->kelas ?? null) ? $siswa->kelas : null)
                ?? $authUser?->kelas
                ?? 'XI RPL 1';
        @endphp
        <div class="relative border-l border-stone-200 pl-2.5 sm:pl-4" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
            <button
                type="button"
                aria-label="Buka menu profil"
                aria-controls="student-profile-menu"
                :aria-expanded="open"
                @click="open = !open"
                class="flex items-center gap-2.5 rounded-xl p-1 transition-colors hover:bg-emerald-50 sm:gap-3 sm:p-1.5"
            >
                <span class="hidden text-right sm:block">
                    <span class="block text-xs font-bold leading-none text-stone-800">{{ $studentName }}</span>
                    <span class="mt-1 block text-[11px] font-semibold text-emerald-700">{{ $studentClass }}</span>
                </span>
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-amber-400/40 bg-emerald-950 text-xs font-bold text-amber-400 shadow-xs sm:h-10 sm:w-10">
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