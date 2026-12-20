<!-- Header Halaman Admin SIKELA -->
<header class="sticky top-0 z-30 border-b border-light-outline-variant bg-light-surface-container-lowest/95 px-4 py-2 backdrop-blur-sm sm:px-5 lg:px-6">
  <div class="flex flex-wrap items-center justify-between gap-2.5">

    <!-- Kiri: Toggle Mobile + Konteks Halaman -->
    <div class="flex min-w-0 items-center gap-2.5">
      <label for="sidebar-toggle" class="inline-flex cursor-pointer items-center justify-center rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-1.5 text-light-on-surface transition-colors duration-150 hover:bg-success-surface hover:text-light-primary lg:hidden" title="Buka Menu Navigasi" aria-label="Buka Menu Navigasi">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">menu</span>
      </label>

      <div class="min-w-0">
        <p id="dynamic-greeting" class="font-label text-[11px] leading-4 text-light-primary">Selamat Datang</p>
        <h1 class="truncate font-headline text-[20px] font-semibold leading-7 text-light-on-surface">
          @yield('page_title', 'Dashboard')
        </h1>
        <p class="truncate font-body text-[12px] leading-4 text-light-outline">
          @yield('page_subtitle', 'Sistem Keuangan & Layanan Sekolah')
        </p>
      </div>
    </div>

    <!-- Kanan: Tahun Ajaran Aktif + Tanggal + Profil -->
    <div class="flex flex-wrap items-center gap-2">
      @php
        $globalTaAktif = \App\Models\TahunAjaran::query()->where('is_active', true)->first();
      @endphp
      @if($globalTaAktif)
        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 font-label text-[11px] text-emerald-700 ring-1 ring-emerald-200">
          <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
          Tahun Ajaran: {{ $globalTaAktif->tahun }} (Aktif)
        </span>
      @endif

      <div class="hidden items-center gap-1.5 rounded-md border border-light-outline-variant bg-light-surface-container-low px-2.5 py-1.5 font-label text-[11px] text-light-on-surface-variant md:flex">
        <span class="material-symbols-outlined text-[14px] text-light-primary" aria-hidden="true">calendar_today</span>
        <span class="tabular-nums">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d M Y') }}</span>
      </div>

      @php
        $authUser = Auth::user();
        $displayName = $authUser->name ?? 'Administrator';
        $displayRole = $authUser->role ?? 'admin';
        $initials = collect(explode(' ', trim($displayName)))->filter()->take(2)->map(fn($p) => mb_strtoupper(mb_substr($p,0,1)))->implode('');
        $initials = $initials !== '' ? $initials : 'AD';
      @endphp

      <!-- Profil -->
      <details class="group relative">
        <summary class="flex cursor-pointer list-none items-center gap-2 rounded-md border border-light-outline-variant bg-light-surface-container-lowest px-1.5 py-1 pr-2.5 transition-colors hover:border-light-primary/40 hover:bg-success-surface/40">
          <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-emerald-700 to-teal-900 font-label text-[11px] font-bold text-white">
            {{ $initials }}
          </div>
          <div class="hidden text-left sm:block">
            <p class="max-w-[150px] truncate font-label text-[12px] font-medium leading-4 text-light-on-surface">{{ $displayName }}</p>
            <p class="font-body text-[10px] leading-3 text-light-outline capitalize">{{ $displayRole }}</p>
          </div>
          <span class="material-symbols-outlined hidden text-[16px] text-light-outline transition-transform duration-200 group-open:rotate-180 sm:inline-block" aria-hidden="true">expand_more</span>
        </summary>

        <div class="absolute right-0 z-50 mt-2 w-56 origin-top-right rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-1.5 shadow-lg">
          <div class="rounded-md bg-light-surface-container-low px-2.5 py-2">
            <p class="truncate font-label text-[12px] font-medium text-light-on-surface">{{ $displayName }}</p>
            <p class="truncate font-body text-[11px] text-light-outline">{{ $authUser->email ?? '-' }}</p>
          </div>
          <div class="mt-1">
            <a href="{{ route('profile.edit') }}" class="block rounded px-2.5 py-1.5 font-body text-[12px] text-light-on-surface-variant hover:bg-success-surface hover:text-light-primary">Profil &amp; Akun</a>
          </div>
          <div class="mt-1 border-t border-light-outline-variant pt-1">
            <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button type="submit" class="w-full whitespace-nowrap rounded px-2.5 py-1.5 text-left font-label text-[12px] text-light-error hover:bg-light-error-container/40">Keluar</button>
            </form>
          </div>
        </div>
      </details>
    </div>
  </div>
</header>

<script>
  (function () {
    const h = new Date().getHours();
    const greet = h < 11 ? 'Selamat Pagi' : h < 15 ? 'Selamat Siang' : h < 18 ? 'Selamat Sore' : 'Selamat Malam';
    const el = document.getElementById('dynamic-greeting');
    if (el) {
      const name = @json(Auth::user()->name ?? 'Administrator');
      el.textContent = greet + ', ' + name;
    }
  })();
</script>
