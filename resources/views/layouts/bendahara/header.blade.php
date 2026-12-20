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
        @php
            $userNotifications = Auth::user()->unreadNotifications()
                ->where('data->kategori', 'pengajuan_anggaran');
            $unreadAnggaranCount = $userNotifications->count();
            $anggaranNotifications = Auth::user()->unreadNotifications()
                ->where('data->kategori', 'pengajuan_anggaran')
                ->latest()
                ->limit(5)
                ->get();
        @endphp
        <div id="bendahara-anggaran-notifications" class="relative" data-poll-url="{{ route('bendahara.anggaran.notifications') }}">
            <details class="group relative">
                <summary class="relative flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-800" aria-label="Buka notifikasi pengajuan anggaran">
                    <i class="fas fa-bell"></i>
                    <span data-notification-count class="{{ $unreadAnggaranCount > 0 ? '' : 'hidden' }} absolute -right-1 -top-1 min-w-4 rounded-full bg-rose-600 px-1 text-center text-[9px] font-bold leading-4 text-white">{{ $unreadAnggaranCount }}</span>
                </summary>
                <div class="absolute right-0 z-50 mt-2 w-[min(22rem,calc(100vw-2rem))] overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg">
                    <div class="flex items-center justify-between border-b border-slate-100 px-3 py-2">
                        <p class="text-xs font-bold text-slate-800">Status Pengajuan Anggaran</p>
                        <span class="text-[10px] text-slate-400">Belum dibaca</span>
                    </div>
                    <div data-notification-list class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                        @forelse($anggaranNotifications as $notification)
                            <a href="{{ route('bendahara.anggaran.index', ['notification' => $notification->id]) }}" class="block px-3 py-2.5 transition hover:bg-emerald-50">
                                <p class="text-[11px] font-semibold text-slate-800">{{ data_get($notification->data, 'judul', 'Status pengajuan anggaran') }}</p>
                                <p class="mt-0.5 text-[11px] leading-4 text-slate-600">{{ data_get($notification->data, 'pesan', '') }}</p>
                                <p class="mt-1 text-[10px] text-slate-400">{{ $notification->created_at?->diffForHumans() }}</p>
                            </a>
                        @empty
                            <p class="px-3 py-5 text-center text-[11px] text-slate-400">Belum ada pembaruan status.</p>
                        @endforelse
                    </div>
                    <p data-notification-status role="status" class="px-3 py-1 text-[10px] text-slate-400">Pembaruan otomatis setiap 15 detik.</p>
                    <a href="{{ route('bendahara.anggaran.index') }}" class="block border-t border-slate-100 px-3 py-2 text-center text-[11px] font-semibold text-emerald-700 hover:bg-emerald-50">Buka pengajuan anggaran</a>
                </div>
            </details>
        </div>

        <!-- Badge Kewenangan -->
        <span class="hidden md:inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">
            <i class="fas fa-shield-alt mr-1.5 text-amber-600"></i> Mode Pemeriksa & Pencatat
        </span>
        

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

<script>
    (function () {
        const root = document.getElementById('bendahara-anggaran-notifications');
        if (!root) return;

        const countElement = root.querySelector('[data-notification-count]');
        const list = root.querySelector('[data-notification-list]');
        const status = root.querySelector('[data-notification-status]');
        let isRefreshing = false;

        async function refreshNotifications() {
            if (isRefreshing || document.hidden) return;
            isRefreshing = true;

            try {
                const response = await fetch(root.dataset.pollUrl, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    cache: 'no-store',
                });
                if (!response.ok) throw new Error('Gagal mengambil notifikasi anggaran.');

                const result = await response.json();
                countElement.textContent = result.count;
                countElement.classList.toggle('hidden', result.count < 1);
                list.replaceChildren();

                if (result.items.length === 0) {
                    const empty = document.createElement('p');
                    empty.className = 'px-3 py-5 text-center text-[11px] text-slate-400';
                    empty.textContent = 'Belum ada pembaruan status.';
                    list.appendChild(empty);
                } else {
                    result.items.forEach(function (item) {
                        const link = document.createElement('a');
                        link.href = item.url;
                        link.className = 'block px-3 py-2.5 transition hover:bg-emerald-50';

                        const title = document.createElement('p');
                        title.className = 'text-[11px] font-semibold text-slate-800';
                        title.textContent = item.judul;
                        const message = document.createElement('p');
                        message.className = 'mt-0.5 text-[11px] leading-4 text-slate-600';
                        message.textContent = item.pesan;
                        const time = document.createElement('p');
                        time.className = 'mt-1 text-[10px] text-slate-400';
                        time.textContent = item.waktu || '';

                        link.append(title, message, time);
                        list.appendChild(link);
                    });
                }

                status.textContent = 'Diperbarui ' + new Date().toLocaleTimeString('id-ID') + '.';
            } catch (error) {
                status.textContent = 'Notifikasi belum dapat diperbarui.';
                console.error('Pembaruan notifikasi anggaran gagal:', error);
            } finally {
                isRefreshing = false;
            }
        }

        window.setInterval(refreshNotifications, 15000);
    })();
</script>