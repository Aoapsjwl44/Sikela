
<header class="bg-white border-b border-gray-200 px-5 md:px-8 py-4
               flex items-center justify-between">
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    
    <div>
        <h2 class="text-lg font-bold text-gray-800">
            @yield('page-title', 'Dashboard')
        </h2>

        <p class="text-xs text-gray-500 mt-1">
            Sistem Keuangan dan Layanan Pendukung Sekolah
        </p>
    </div>

    <div class="flex items-center gap-4">

        {{-- Notifikasi --}}
        
            <summary class="flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700">
            <span class="relative">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
            <span
            class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-rose-600 text-[10px] font-bold text-white">2</span>
            </span>
            </summary>
    

        {{-- Profil --}}
        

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
        <a href="{{ route('profile.edit') }}" @click="open = false" class="block px-4 py-2.5 text-sm font-medium text-stone-700 hover:bg-emerald-50 hover:text-emerald-800">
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
