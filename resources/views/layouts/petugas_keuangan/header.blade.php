@php
    $authUser = Auth::user();
    $displayName = $authUser->name ?? 'Petugas Keuangan';
    $displayRole = 'Petugas Keuangan';
    $initials = collect(explode(' ', trim($displayName)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
    $initials = $initials !== '' ? $initials : 'PK';

    $tingkatPetugas = $authUser && $authUser->tingkat_id
        ? \Illuminate\Support\Facades\DB::table('tingkat_kelas')
            ->where('id', $authUser->tingkat_id)
            ->value('nama_tingkat')
        : null;
@endphp

<header class="sticky top-0 z-30 border-b border-gray-200 bg-white/95 px-4 py-2.5 backdrop-blur-sm sm:px-5 lg:px-6">
    <div class="flex flex-wrap items-center justify-between gap-2.5">

        {{-- Kiri: Toggle mobile + konteks halaman --}}
        <div class="flex min-w-0 items-center gap-2.5">
            <label for="sidebar-toggle"
                   class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-gray-200 bg-white p-2 text-gray-600 transition-colors hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 lg:hidden"
                   title="Buka Menu Navigasi" aria-label="Buka Menu Navigasi">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </label>

            <div class="min-w-0">
                <p id="petugas-keuangan-greeting" class="text-[11px] leading-4 text-emerald-700">Selamat Datang</p>
                <h1 class="truncate text-[20px] font-semibold leading-7 text-gray-900">
                    @yield('page-title', 'Dashboard')
                </h1>
                <p class="truncate text-[12px] leading-4 text-gray-500">
                    Sistem Keuangan &amp; Layanan Sekolah
                </p>
            </div>
        </div>

        {{-- Kanan: tingkat yang dipegang + tanggal + profil --}}
        <div class="flex flex-wrap items-center gap-2">
            @if($tingkatPetugas)
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-medium text-emerald-700 ring-1 ring-emerald-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    Tingkat Dipegang: {{ $tingkatPetugas }}
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-50 px-3 py-1 text-[11px] font-medium text-gray-500 ring-1 ring-gray-200">
                    Tingkat Belum Ditentukan
                </span>
            @endif

            <div class="hidden items-center gap-1.5 rounded-lg border border-gray-200 bg-gray-50 px-2.5 py-1.5 text-[11px] text-gray-600 md:flex">
                <svg class="h-4 w-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="16" rx="2" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 3v4M8 3v4M3 10h18" />
                </svg>
                <span class="tabular-nums">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d M Y') }}</span>
            </div>

            {{-- Profil --}}
            <details class="group relative">
                <summary class="flex cursor-pointer list-none items-center gap-2 rounded-lg border border-gray-200 bg-white px-1.5 py-1 pr-2.5 transition-colors hover:border-emerald-300 hover:bg-emerald-50/40">
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-emerald-700 to-teal-900 text-[11px] font-bold text-white">
                        {{ $initials }}
                    </div>
                    <div class="hidden text-left sm:block">
                        <p class="max-w-[150px] truncate text-[12px] font-medium leading-4 text-gray-800">{{ $displayName }}</p>
                        <p class="text-[10px] leading-3 text-gray-500">{{ $displayRole }}</p>
                    </div>
                    <svg class="hidden h-4 w-4 text-gray-400 transition-transform duration-200 group-open:rotate-180 sm:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </summary>

                <div class="absolute right-0 z-50 mt-2 w-56 origin-top-right rounded-lg border border-gray-200 bg-white p-1.5 shadow-lg">
                    <div class="rounded-md bg-gray-50 px-2.5 py-2">
                        <p class="truncate text-[12px] font-medium text-gray-800">{{ $displayName }}</p>
                        <p class="truncate text-[11px] text-gray-500">{{ $authUser->email ?? '-' }}</p>
                    </div>
                    <div class="mt-1">
                        <a href="{{ route('profile.edit') }}" class="block rounded px-2.5 py-1.5 text-[12px] text-gray-600 hover:bg-emerald-50 hover:text-emerald-800">Profil &amp; Akun</a>
                    </div>
                    <div class="mt-1 border-t border-gray-200 pt-1">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full rounded px-2.5 py-1.5 text-left text-[12px] text-rose-600 hover:bg-rose-50">Keluar</button>
                        </form>
                    </div>
                </div>
            </details>
        </div>
    </div>
</header>

<script>
    (function () {
        const hour = new Date().getHours();
        const greeting = hour < 11 ? 'Selamat Pagi' : hour < 15 ? 'Selamat Siang' : hour < 18 ? 'Selamat Sore' : 'Selamat Malam';
        const element = document.getElementById('petugas-keuangan-greeting');
        if (element) {
            element.textContent = greeting + ', {{ addslashes($displayName) }}';
        }
    })();
</script>
