<!-- Sidebar Utama Admin (Emerald Finance Theme) -->
<aside class="flex h-screen w-full sm:w-[232px] shrink-0 flex-col bg-gradient-to-b from-emerald-950 via-emerald-900 to-teal-950 text-white sticky top-0">
    <!-- Brand Header di dalam Sidebar -->
    <div class="flex items-center justify-between border-b border-emerald-800/70 px-3.5 py-3 shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="flex min-w-0 items-center gap-2.5">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-500/20 ring-1 ring-emerald-400/40">
                <svg class="h-[18px] w-[18px] text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="min-w-0">
                <div class="flex items-center gap-1.5">
                    <span class="text-[15px] font-extrabold tracking-tight text-white">SIKELA</span>
                    <span class="rounded bg-emerald-400/20 px-1.5 py-0.5 text-[10px] font-bold tracking-wider text-emerald-200 ring-1 ring-emerald-400/30">v2.0</span>
                </div>
                <p class="truncate text-[11px] leading-4 text-emerald-200/80">Sistem Keuangan &amp; Layanan</p>
            </div>
        </a>
    </div>

    <!-- Navigasi Utama Admin -->
    <nav class="flex-1 space-y-3 overflow-y-auto px-2.5 py-3 [&::-webkit-scrollbar]:w-1.5 [&::-webkit-scrollbar-track]:bg-transparent [&::-webkit-scrollbar-thumb]:bg-emerald-700/50 [&::-webkit-scrollbar-thumb]:rounded-full hover:[&::-webkit-scrollbar-thumb]:bg-emerald-600" aria-label="Navigasi utama" style="scrollbar-width: thin; scrollbar-color: rgba(4, 120, 87, 0.5) transparent;">

        <!-- BERANDA -->
        <div class="space-y-1">
            <p class="px-2.5 pb-1 text-[11px] font-bold tracking-wider text-emerald-200/90 uppercase">
                Beranda
            </p>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-direct-link group flex items-center justify-between rounded-lg px-3 py-2 text-[13px] font-semibold transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-white text-emerald-950 shadow-md shadow-emerald-950/30' : 'text-emerald-100/90 hover:bg-emerald-800/60 hover:text-white' }}">
                <span class="flex items-center gap-3 truncate">
                    <svg class="h-[18px] w-[18px] shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-emerald-600' : 'text-emerald-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span class="truncate">Dashboard</span>
                </span>
            </a>
        </div>

        <!-- DATA DAN PENGGUNA -->
        <div class="space-y-1">
            <p class="px-2.5 pb-1 text-[11px] font-bold tracking-wider text-emerald-200/90 uppercase">
                Data dan Pengguna
            </p>

            <!-- Data Master -->
            <div>
                @php
                    $isMasterActive = request()->routeIs('admin.tahun-ajaran.*') || request()->routeIs('admin.tingkat-kelas.*') || request()->routeIs('admin.kelas.*') || request()->routeIs('admin.siswa.*') || request()->routeIs('admin.guru.*');
                @endphp
                <button type="button" aria-expanded="{{ $isMasterActive ? 'true' : 'false' }}" data-sidebar-menu="menu-master" class="sidebar-menu-toggle group flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-[13px] font-medium text-emerald-100/90 transition-all hover:bg-emerald-800/60 hover:text-white">
                    <span class="flex items-center gap-3 truncate">
                        <svg class="h-[18px] w-[18px] shrink-0 text-emerald-300 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path>
                        </svg>
                        <span class="truncate">Data Master</span>
                    </span>
                    <svg class="sidebar-chevron h-3.5 w-3.5 shrink-0 text-emerald-300/80 transition-transform duration-200 {{ $isMasterActive ? 'rotate-180' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="menu-master" class="sidebar-submenu mt-1 space-y-0.5 border-l border-emerald-700/60 ml-5 pl-2.5 {{ $isMasterActive ? '' : 'hidden' }}">
                    <a href="{{ route('admin.tahun-ajaran.index') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-[12px] font-medium transition {{ request()->routeIs('admin.tahun-ajaran.*') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Tahun Ajaran</a>
                    <a href="{{ route('admin.tingkat-kelas.index') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-[12px] font-medium transition {{ request()->routeIs('admin.tingkat-kelas.*') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Tingkat Kelas</a>
                    <a href="{{ route('admin.kelas.index') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-[12px] font-medium transition {{ request()->routeIs('admin.kelas.*') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Data Kelas</a>
                    <a href="{{ route('admin.siswa.index') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-[12px] font-medium transition {{ request()->routeIs('admin.siswa.*') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Data Siswa</a>
                    <a href="{{ route('admin.guru.index') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-[12px] font-medium transition {{ request()->routeIs('admin.guru.*') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Data Guru</a>
                </div>
            </div>

            <!-- Manajemen Pengguna -->
            <div>
                <a href="{{ route('admin.pengguna.index') }}" class="sidebar-direct-link group flex items-center justify-between rounded-lg px-3 py-2 text-[13px] font-medium transition-all {{ request()->routeIs('admin.pengguna.*') ? 'bg-white text-emerald-950 shadow-md shadow-emerald-950/30 font-semibold' : 'text-emerald-100/90 hover:bg-emerald-800/60 hover:text-white' }}">
                    <span class="flex items-center gap-3 truncate">
                        <svg class="h-[18px] w-[18px] shrink-0 {{ request()->routeIs('admin.pengguna.*') ? 'text-emerald-600' : 'text-emerald-300 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span class="truncate">Manajemen Pengguna</span>
                    </span>
                </a>
            </div>
        </div>

        <!-- KEUANGAN -->
        <div class="space-y-1">
            <p class="px-2.5 pb-1 text-[11px] font-bold tracking-wider text-emerald-200/90 uppercase">
                Keuangan
            </p>

            <!-- Monitoring Keuangan -->
            <div>
                @php
                    $isFinanceActive = request()->routeIs('admin.keuangan.*') || request()->routeIs('admin.jenis-pembayaran.*') || request()->routeIs('admin.tunggakan.*') || request()->routeIs('admin.transaksi.*');
                @endphp
                <button type="button" aria-expanded="{{ $isFinanceActive ? 'true' : 'false' }}" data-sidebar-menu="menu-finance" class="sidebar-menu-toggle group flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-[13px] font-medium text-emerald-100/90 transition-all hover:bg-emerald-800/60 hover:text-white">
                    <span class="flex items-center gap-3 truncate">
                        <svg class="h-[18px] w-[18px] shrink-0 text-emerald-300 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="truncate">Monitoring Keuangan</span>
                    </span>
                    <svg class="sidebar-chevron h-3.5 w-3.5 shrink-0 text-emerald-300/80 transition-transform duration-200 {{ $isFinanceActive ? 'rotate-180' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="menu-finance" class="sidebar-submenu mt-1 space-y-0.5 border-l border-emerald-700/60 ml-5 pl-2.5 {{ $isFinanceActive ? '' : 'hidden' }}">
                    <a href="{{ route('admin.jenis-pembayaran.index') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-[12px] font-medium transition {{ request()->routeIs('admin.jenis-pembayaran.*') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Jenis Pembayaran &amp; Tarif</a>
                    <a href="{{ route('admin.tunggakan.index') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-[12px] font-medium transition {{ request()->routeIs('admin.tunggakan.*') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Data Tunggakan</a>
                    <a href="{{ route('admin.transaksi.index') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-[12px] font-medium transition {{ request()->routeIs('admin.transaksi.*') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Riwayat Transaksi</a>
                </div>
            </div>
        </div>

        <!-- LAYANAN -->
        <div class="space-y-1">
            <p class="px-2.5 pb-1 text-[11px] font-bold tracking-wider text-emerald-200/90 uppercase">
                Layanan
            </p>

            <!-- Pengumuman -->
            <div>
                <a href="{{ route('admin.pengumuman.index') }}" class="sidebar-direct-link group flex items-center justify-between rounded-lg px-3 py-2 text-[13px] font-medium transition-all {{ request()->routeIs('admin.pengumuman.*') ? 'bg-white text-emerald-950 shadow-md shadow-emerald-950/30 font-semibold' : 'text-emerald-100/90 hover:bg-emerald-800/60 hover:text-white' }}">
                    <span class="flex items-center gap-3 truncate">
                        <svg class="h-[18px] w-[18px] shrink-0 {{ request()->routeIs('admin.pengumuman.*') ? 'text-emerald-600' : 'text-emerald-300 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                        </svg>
                        <span class="truncate">Pengumuman</span>
                    </span>
                </a>
            </div>

            <!-- Landing Page & Kontak -->
            <div>
                @php
                    $isLandingActive = request()->routeIs('admin.landing-page.*') || request()->routeIs('admin.kontak-wa.*');
                @endphp
                <button type="button" aria-expanded="{{ $isLandingActive ? 'true' : 'false' }}" data-sidebar-menu="menu-landing" class="sidebar-menu-toggle group flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-[13px] font-medium text-emerald-100/90 transition-all hover:bg-emerald-800/60 hover:text-white">
                    <span class="flex items-center gap-3 truncate">
                        <svg class="h-[18px] w-[18px] shrink-0 text-emerald-300 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                        </svg>
                        <span class="truncate">Landing Page &amp; Kontak</span>
                    </span>
                    <svg class="sidebar-chevron h-3.5 w-3.5 shrink-0 text-emerald-300/80 transition-transform duration-200 {{ $isLandingActive ? 'rotate-180' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="menu-landing" class="sidebar-submenu mt-1 space-y-0.5 border-l border-emerald-700/60 ml-5 pl-2.5 {{ $isLandingActive ? '' : 'hidden' }}">
                    <a href="{{ route('admin.landing-page.index') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-[12px] font-medium transition {{ request()->routeIs('admin.landing-page.*') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Konten Landing Page</a>
                    <a href="{{ route('admin.kontak-wa.index') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-[12px] font-medium transition {{ request()->routeIs('admin.kontak-wa.*') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Kontak & Pesan Masuk</a>
                </div>
            </div>

            <!-- Layanan Chatbot -->
            <div>
                @php
                    $isChatbotActive = request()->routeIs('admin.chatbot.umum*') || request()->routeIs('admin.chatbot.keuangan*') || request()->routeIs('admin.chatbot_umum.*');
                @endphp
                <button type="button" aria-expanded="{{ $isChatbotActive ? 'true' : 'false' }}" data-sidebar-menu="menu-chatbot" class="sidebar-menu-toggle group flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-[13px] font-medium text-emerald-100/90 transition-all hover:bg-emerald-800/60 hover:text-white">
                    <span class="flex items-center gap-3 truncate">
                        <svg class="h-[18px] w-[18px] shrink-0 text-emerald-300 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                        </svg>
                        <span class="truncate">Layanan Chatbot</span>
                    </span>
                    <svg class="sidebar-chevron h-3.5 w-3.5 shrink-0 text-emerald-300/80 transition-transform duration-200 {{ $isChatbotActive ? 'rotate-180' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="menu-chatbot" class="sidebar-submenu mt-1 space-y-0.5 border-l border-emerald-700/60 ml-5 pl-2.5 {{ $isChatbotActive ? '' : 'hidden' }}">
                    <a href="{{ route('admin.chatbot.umum') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-[12px] font-medium transition {{ request()->routeIs('admin.chatbot.umum*') || request()->routeIs('admin.chatbot_umum.*') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Pengaturan Chatbot Umum</a>
                    <a href="{{ route('admin.chatbot.keuangan') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-[12px] font-medium transition {{ request()->routeIs('admin.chatbot.keuangan*') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Pengaturan Chatbot Keuangan</a>
                </div>
            </div>
        </div>

        <!-- SISTEM DAN ADMINISTRASI -->
        <div class="space-y-1">
            <p class="px-2.5 pb-1 text-[11px] font-bold tracking-wider text-emerald-300/70 uppercase">
                Sistem dan Administrasi
            </p>

            <!-- Laporan -->
            <div>
                @php
                    $isReportsActive = request()->routeIs('admin.reports.*') || request()->routeIs('admin.laporan.*');
                @endphp
                <button type="button" aria-expanded="{{ $isReportsActive ? 'true' : 'false' }}" data-sidebar-menu="menu-reports" class="sidebar-menu-toggle group flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-[13px] font-medium text-emerald-100/90 transition-all hover:bg-emerald-800/60 hover:text-white">
                    <span class="flex items-center gap-3 truncate">
                        <svg class="h-[18px] w-[18px] shrink-0 text-emerald-300 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span class="truncate">Laporan</span>
                    </span>
                    <svg class="sidebar-chevron h-3.5 w-3.5 shrink-0 text-emerald-300/80 transition-transform duration-200 {{ $isReportsActive ? 'rotate-180' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="menu-reports" class="sidebar-submenu mt-1 space-y-0.5 border-l border-emerald-700/60 ml-5 pl-2.5 {{ $isReportsActive ? '' : 'hidden' }}">
                    <a href="{{ route('admin.laporan.keuangan') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-[12px] font-medium transition {{ request()->routeIs('admin.laporan.keuangan') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Laporan Keuangan</a>
                    <a href="{{ route('admin.laporan.tunggakan') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-[12px] font-medium transition {{ request()->routeIs('admin.laporan.tunggakan') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Laporan Tunggakan</a>
                    <a href="{{ route('admin.laporan.siswa') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-[12px] font-medium transition {{ request()->routeIs('admin.laporan.siswa') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Laporan Data Siswa</a>
                </div>
            </div>

            <!-- Log Aktivitas (Audit Log) -->
            <div>
                @php
                    $isLogsActive = request()->routeIs('admin.logs.*') || request()->routeIs('admin.aktivitas.*');
                @endphp
                <button type="button" aria-expanded="{{ $isLogsActive ? 'true' : 'false' }}" data-sidebar-menu="menu-logs" class="sidebar-menu-toggle group flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-[13px] font-medium text-emerald-100/90 transition-all hover:bg-emerald-800/60 hover:text-white">
                    <span class="flex items-center gap-3 truncate">
                        <svg class="h-[18px] w-[18px] shrink-0 text-emerald-300 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="truncate">Log Aktivitas</span>
                    </span>
                    <svg class="sidebar-chevron h-3.5 w-3.5 shrink-0 text-emerald-300/80 transition-transform duration-200 {{ $isLogsActive ? 'rotate-180' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="menu-logs" class="sidebar-submenu mt-1 space-y-0.5 border-l border-emerald-700/60 ml-5 pl-2.5 {{ $isLogsActive ? '' : 'hidden' }}">
                    <a href="{{ route('admin.aktivitas.pengguna') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-[12px] font-medium transition {{ request()->routeIs('admin.aktivitas.pengguna') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Aktivitas Pengguna</a>
                    <a href="{{ route('admin.aktivitas.keuangan') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-[12px] font-medium transition {{ request()->routeIs('admin.aktivitas.keuangan') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Aktivitas Keuangan</a>
                    <a href="{{ route('admin.aktivitas.master') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-[12px] font-medium transition {{ request()->routeIs('admin.aktivitas.master') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Aktivitas Data Master</a>
                    <a href="{{ route('admin.aktivitas.chatbot') }}" class="sidebar-sublink block rounded-lg px-2.5 py-1.5 text-[12px] font-medium transition {{ request()->routeIs('admin.aktivitas.chatbot') ? 'bg-emerald-800/80 text-white font-semibold' : 'text-emerald-200/85 hover:bg-emerald-800/50 hover:text-white' }}">Aktivitas Chatbot</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Logout (bawah sidebar) -->
    <div class="shrink-0 border-t border-emerald-800/70 px-2.5 py-3">
        <p class="px-2.5 pb-1.5 text-[10px] font-bold uppercase tracking-wider text-emerald-300/60">Akun</p>
        <form method="POST" action="{{ route('logout') }}" data-admin-confirm="Keluar dari akun Admin?" data-admin-confirm-title="Konfirmasi Keluar" data-admin-confirm-label="Ya, Keluar">
            @csrf
            <button type="submit" class="group flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-left text-[13px] font-medium text-emerald-100/85 transition-colors duration-200 hover:bg-rose-500/10 hover:text-rose-100" aria-label="Keluar dari akun">
                <svg class="h-[18px] w-[18px] shrink-0 text-emerald-300/80 transition-colors duration-200 group-hover:text-rose-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1" />
                </svg>
                <span class="truncate">Keluar</span>
            </button>
        </form>
    </div>
</aside>
