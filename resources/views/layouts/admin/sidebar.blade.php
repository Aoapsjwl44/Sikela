<!-- Sidebar Utama Admin (Emerald Finance Theme) -->
<aside class="flex h-screen w-full sm:w-72 shrink-0 flex-col bg-gradient-to-b from-emerald-950 via-emerald-900 to-teal-950 text-white sticky top-0">
    <!-- Brand Header di dalam Sidebar -->
    <div class="flex items-center justify-between border-b border-emerald-800/70 px-6 py-5 shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="flex min-w-0 items-center gap-3.5">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-500/20 ring-1 ring-emerald-400/40">
                <svg class="h-6 w-6 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="min-w-0">
                <div class="flex items-center gap-2">
                    <span class="text-lg font-extrabold tracking-tight text-white">SIKELA</span>
                    <span class="rounded-md bg-emerald-400/20 px-1.5 py-0.5 text-[10px] font-bold tracking-wider text-emerald-200 ring-1 ring-emerald-400/30">v2.0</span>
                </div>
                <p class="truncate text-xs text-emerald-200/80">Sistem Keuangan &amp; Layanan</p>
            </div>
        </a>
    </div>

    <!-- Navigasi Utama Admin -->
    <nav class="flex-1 space-y-5 overflow-y-auto px-4 py-5 [&::-webkit-scrollbar]:w-1.5 [&::-webkit-scrollbar-track]:bg-transparent [&::-webkit-scrollbar-thumb]:bg-emerald-700/50 [&::-webkit-scrollbar-thumb]:rounded-full hover:[&::-webkit-scrollbar-thumb]:bg-emerald-600" aria-label="Navigasi utama" style="scrollbar-width: thin; scrollbar-color: rgba(4, 120, 87, 0.5) transparent;">

        <!-- BERANDA -->
        <div class="space-y-1">
            <p class="px-3 pb-1 text-[11px] font-bold tracking-wider text-emerald-200/90 uppercase">
                Beranda
            </p>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-direct-link group flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-semibold transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-white text-emerald-950 shadow-md shadow-emerald-950/30' : 'text-emerald-100/90 hover:bg-emerald-800/60 hover:text-white' }}">
                <span class="flex items-center gap-3 truncate">
                    <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-emerald-600' : 'text-emerald-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span class="truncate">Dashboard</span>
                </span>
            </a>
        </div>

        <!-- DATA DAN PENGGUNA -->
        <div class="space-y-1">
            <p class="px-3 pb-1 text-[11px] font-bold tracking-wider text-emerald-200/90 uppercase">
                Data dan Pengguna
            </p>

            <!-- Data Master -->
            <div>
                @php
                    $isMasterActive = request()->routeIs('admin.siswa.*') || request()->routeIs('admin.guru.*') || request()->routeIs('admin.kelas.*');
                @endphp
                <button type="button" aria-expanded="{{ $isMasterActive ? 'true' : 'false' }}" data-sidebar-menu="menu-master" class="sidebar-menu-toggle group flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-left text-sm font-medium text-emerald-100/90 transition-all hover:bg-emerald-800/60 hover:text-white">
                    <span class="flex items-center gap-3 truncate">
                        <svg class="h-5 w-5 shrink-0 text-emerald-300 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path>
                        </svg>
                        <span class="truncate">Data Master</span>
                    </span>
                    <svg class="sidebar-chevron h-4 w-4 shrink-0 text-emerald-300/80 transition-transform duration-200 {{ $isMasterActive ? 'rotate-180' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="menu-master" class="sidebar-submenu mt-1 space-y-0.5 border-l border-emerald-700/60 ml-6 pl-3 {{ $isMasterActive ? '' : 'hidden' }}">
                    <a href="{{ route('admin.siswa.index') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium transition {{ request()->routeIs('admin.siswa.*') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Data Siswa</a>
                    <a href="{{ route('admin.guru.index') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium transition {{ request()->routeIs('admin.guru.*') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Data Guru</a>
                    <a href="{{ route('admin.kelas.index') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium transition {{ request()->routeIs('admin.kelas.*') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Data Kelas</a>
                </div>
            </div>

            <!-- Manajemen Pengguna (Disesuaikan: Role/Hak Akses & Persetujuan Akun Dihilangkan, Aktivitas Pengguna Ditambahkan) -->
            <div>
                @php
                    $isUsersActive = request()->routeIs('admin.users.*') || request()->routeIs('admin.pengguna.*');
                @endphp
                <button type="button" aria-expanded="{{ $isUsersActive ? 'true' : 'false' }}" data-sidebar-menu="menu-users" class="sidebar-menu-toggle group flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-left text-sm font-medium text-emerald-100/90 transition-all hover:bg-emerald-800/60 hover:text-white">
                    <span class="flex items-center gap-3 truncate">
                        <svg class="h-5 w-5 shrink-0 text-emerald-300 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span class="truncate">Manajemen Pengguna</span>
                    </span>
                    <svg class="sidebar-chevron h-4 w-4 shrink-0 text-emerald-300/80 transition-transform duration-200 {{ $isUsersActive ? 'rotate-180' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="menu-users" class="sidebar-submenu mt-1 space-y-0.5 border-l border-emerald-700/60 ml-6 pl-3 {{ $isUsersActive ? '' : 'hidden' }}">
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Data Pengguna</a>
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Aktivitas Pengguna</a>
                </div>
            </div>
        </div>

        <!-- KEUANGAN -->
        <div class="space-y-1">
            <p class="px-3 pb-1 text-[11px] font-bold tracking-wider text-emerald-200/90 uppercase">
                Keuangan
            </p>

            <!-- Manajemen Keuangan (Disesuaikan untuk Admin) -->
            <div>
                @php
                    $isFinanceActive = request()->routeIs('admin.keuangan.*') || request()->routeIs('admin.finance.*');
                @endphp
                <button type="button" aria-expanded="{{ $isFinanceActive ? 'true' : 'false' }}" data-sidebar-menu="menu-finance" class="sidebar-menu-toggle group flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-left text-sm font-medium text-emerald-100/90 transition-all hover:bg-emerald-800/60 hover:text-white">
                    <span class="flex items-center gap-3 truncate">
                        <svg class="h-5 w-5 shrink-0 text-emerald-300 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="truncate">Manajemen Keuangan</span>
                    </span>
                    <svg class="sidebar-chevron h-4 w-4 shrink-0 text-emerald-300/80 transition-transform duration-200 {{ $isFinanceActive ? 'rotate-180' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="menu-finance" class="sidebar-submenu mt-1 space-y-0.5 border-l border-emerald-700/60 ml-6 pl-3 {{ $isFinanceActive ? '' : 'hidden' }}">
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Data Tunggakan</a>
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Riwayat Transaksi</a>
                </div>
            </div>
        </div>

        <!-- LAYANAN -->
        <div class="space-y-1">
            <p class="px-3 pb-1 text-[11px] font-bold tracking-wider text-emerald-200/90 uppercase">
                Layanan
            </p>

            <!-- Layanan Chatbot -->
            <div>
                @php
                    $isChatbotActive = request()->routeIs('admin.chatbot_umum.*') || request()->routeIs('admin.chatbot.*') || request()->routeIs('admin.chatbot_ringkas.*');
                @endphp
                <button type="button" aria-expanded="{{ $isChatbotActive ? 'true' : 'false' }}" data-sidebar-menu="menu-chatbot" class="sidebar-menu-toggle group flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-left text-sm font-medium text-emerald-100/90 transition-all hover:bg-emerald-800/60 hover:text-white">
                    <span class="flex items-center gap-3 truncate">
                        <svg class="h-5 w-5 shrink-0 text-emerald-300 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                        </svg>
                        <span class="truncate">Layanan Chatbot</span>
                    </span>
                    <svg class="sidebar-chevron h-4 w-4 shrink-0 text-emerald-300/80 transition-transform duration-200 {{ $isChatbotActive ? 'rotate-180' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="menu-chatbot" class="sidebar-submenu mt-1 space-y-0.5 border-l border-emerald-700/60 ml-6 pl-3 {{ $isChatbotActive ? '' : 'hidden' }}">
                    <a href="{{ route('admin.chatbot_umum.index') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium transition {{ request()->routeIs('admin.chatbot_umum.*') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Chatbot Informasi Umum</a>
                    <a href="{{ route('admin.chatbot_ringkas.index') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium transition {{ request()->routeIs('admin.chatbot_ringkas.*') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Chatbot Ringkas</a>
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Chatbot Keuangan Siswa</a>
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Manajemen FAQ</a>
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Kategori &amp; Variasi Pertanyaan</a>
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Basis Pengetahuan</a>
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Pertanyaan Belum Terjawab</a>
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Riwayat Percakapan</a>
                    <a href="{{ route('admin.chatbot_ringkas.index') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium transition {{ request()->routeIs('admin.chatbot_ringkas.*') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Statistik Chatbot</a>
                </div>
            </div>

            <!-- Manajemen Notifikasi -->
            <div>
                @php
                    $isNotifActive = request()->routeIs('admin.notifications.*') || request()->routeIs('admin.notifikasi.*');
                @endphp
                <button type="button" aria-expanded="{{ $isNotifActive ? 'true' : 'false' }}" data-sidebar-menu="menu-notifications" class="sidebar-menu-toggle group flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-left text-sm font-medium text-emerald-100/90 transition-all hover:bg-emerald-800/60 hover:text-white">
                    <span class="flex items-center gap-3 truncate">
                        <svg class="h-5 w-5 shrink-0 text-emerald-300 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <span class="truncate">Manajemen Notifikasi</span>
                    </span>
                    <svg class="sidebar-chevron h-4 w-4 shrink-0 text-emerald-300/80 transition-transform duration-200 {{ $isNotifActive ? 'rotate-180' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="menu-notifications" class="sidebar-submenu mt-1 space-y-0.5 border-l border-emerald-700/60 ml-6 pl-3 {{ $isNotifActive ? '' : 'hidden' }}">
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Notifikasi</a>
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Pengaturan Notifikasi Otomatis</a>
                </div>
            </div>
        </div>

        <!-- SISTEM DAN ADMINISTRASI -->
        <div class="space-y-1">
            <p class="px-3 pb-1 text-[11px] font-bold tracking-wider text-emerald-300/70 uppercase">
                Sistem dan Administrasi
            </p>

            <!-- Laporan -->
            <div>
                @php
                    $isReportsActive = request()->routeIs('admin.reports.*') || request()->routeIs('admin.laporan.*');
                @endphp
                <button type="button" aria-expanded="{{ $isReportsActive ? 'true' : 'false' }}" data-sidebar-menu="menu-reports" class="sidebar-menu-toggle group flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-left text-sm font-medium text-emerald-100/90 transition-all hover:bg-emerald-800/60 hover:text-white">
                    <span class="flex items-center gap-3 truncate">
                        <svg class="h-5 w-5 shrink-0 text-emerald-300 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span class="truncate">Laporan</span>
                    </span>
                    <svg class="sidebar-chevron h-4 w-4 shrink-0 text-emerald-300/80 transition-transform duration-200 {{ $isReportsActive ? 'rotate-180' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="menu-reports" class="sidebar-submenu mt-1 space-y-0.5 border-l border-emerald-700/60 ml-6 pl-3 {{ $isReportsActive ? '' : 'hidden' }}">
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Laporan Keuangan</a>
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Laporan Tunggakan</a>
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Laporan Data Siswa</a>
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Laporan Data Guru</a>
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Laporan Chatbot</a>
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Laporan Notifikasi</a>
                </div>
            </div>

            <!-- Log Aktivitas -->
            <div>
                @php
                    $isLogsActive = request()->routeIs('admin.logs.*') || request()->routeIs('admin.aktivitas.*');
                @endphp
                <button type="button" aria-expanded="{{ $isLogsActive ? 'true' : 'false' }}" data-sidebar-menu="menu-logs" class="sidebar-menu-toggle group flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-left text-sm font-medium text-emerald-100/90 transition-all hover:bg-emerald-800/60 hover:text-white">
                    <span class="flex items-center gap-3 truncate">
                        <svg class="h-5 w-5 shrink-0 text-emerald-300 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="truncate">Log Aktivitas</span>
                    </span>
                    <svg class="sidebar-chevron h-4 w-4 shrink-0 text-emerald-300/80 transition-transform duration-200 {{ $isLogsActive ? 'rotate-180' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="menu-logs" class="sidebar-submenu mt-1 space-y-0.5 border-l border-emerald-700/60 ml-6 pl-3 {{ $isLogsActive ? '' : 'hidden' }}">
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Semua Aktivitas</a>
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Aktivitas Pengguna</a>
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Aktivitas Keuangan</a>
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Aktivitas Data Master</a>
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Aktivitas Chatbot</a>
                </div>
            </div>

            <!-- Pengaturan Sistem -->
            <div>
                @php
                    $isSettingsActive = request()->routeIs('admin.settings.*') || request()->routeIs('admin.pengaturan.*');
                @endphp
                <button type="button" aria-expanded="{{ $isSettingsActive ? 'true' : 'false' }}" data-sidebar-menu="menu-settings" class="sidebar-menu-toggle group flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-left text-sm font-medium text-emerald-100/90 transition-all hover:bg-emerald-800/60 hover:text-white">
                    <span class="flex items-center gap-3 truncate">
                        <svg class="h-5 w-5 shrink-0 text-emerald-300 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        </svg>
                        <span class="truncate">Pengaturan Sistem</span>
                    </span>
                    <svg class="sidebar-chevron h-4 w-4 shrink-0 text-emerald-300/80 transition-transform duration-200 {{ $isSettingsActive ? 'rotate-180' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="menu-settings" class="sidebar-submenu mt-1 space-y-0.5 border-l border-emerald-700/60 ml-6 pl-3 {{ $isSettingsActive ? '' : 'hidden' }}">
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Identitas Sekolah</a>
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Profil Aplikasi</a>
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Pengaturan Keuangan</a>
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Pengaturan Chatbot</a>
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Keamanan Sistem</a>
                    <a href="#" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-xs font-medium text-emerald-200/85 transition hover:bg-emerald-800/50 hover:text-white">Backup dan Pemulihan Data</a>
                </div>
            </div>
        </div>
    </nav>
</aside>