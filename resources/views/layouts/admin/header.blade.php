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
        $unreadNotificationCount = $authUser->unreadNotifications()->count();
        $notifications = $authUser->unreadNotifications()
          ->latest()
          ->limit(5)
          ->get();
      @endphp

      <!-- Notifikasi -->
      <details id="admin-notifications" class="group relative" data-poll-url="{{ route('admin.anggaran.notifications') }}">
        <summary class="relative flex h-9 w-9 cursor-pointer list-none items-center justify-center rounded-md border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface-variant transition-colors hover:bg-success-surface hover:text-light-primary" aria-label="Buka notifikasi">
          <span class="material-symbols-outlined text-[19px]" aria-hidden="true">notifications</span>
          <span data-notification-count class="{{ $unreadNotificationCount > 0 ? '' : 'hidden' }} absolute -right-1 -top-1 min-w-4 rounded-full bg-rose-600 px-1 text-center font-label text-[9px] leading-4 text-white">{{ $unreadNotificationCount }}</span>
        </summary>
        <div class="absolute right-0 z-50 mt-2 w-[min(22rem,calc(100vw-2rem))] overflow-hidden rounded-lg border border-light-outline-variant bg-white shadow-lg">
          <div class="flex items-center justify-between gap-3 border-b border-light-outline-variant px-3 py-2.5">
            <div>
              <p class="font-label text-[13px] font-semibold text-light-on-surface">Notifikasi</p>
              <p class="font-body text-[10px] text-light-outline">Belum dibaca</p>
            </div>
            <form data-mark-all-form action="{{ route('admin.notifications.read-all') }}" method="POST" class="{{ $unreadNotificationCount > 0 ? '' : 'hidden' }}">
              @csrf
              <button type="submit" class="rounded-md px-2 py-1 font-label text-[10px] font-medium text-emerald-700 transition hover:bg-emerald-50 hover:text-emerald-800">Tandai semua dibaca</button>
            </form>
          </div>
          <div data-notification-list class="max-h-72 overflow-y-auto divide-y divide-slate-100">
            @forelse($notifications as $notification)
              <a href="{{ route('admin.notifications.open', $notification->id) }}" class="block px-3 py-2.5 transition hover:bg-emerald-50">
                <p class="font-label text-[11px] font-semibold text-slate-800">{{ data_get($notification->data, 'judul', data_get($notification->data, 'title', 'Notifikasi')) }}</p>
                <p class="mt-0.5 line-clamp-2 font-body text-[11px] leading-4 text-slate-600">{{ data_get($notification->data, 'pesan', data_get($notification->data, 'message', data_get($notification->data, 'body', ''))) }}</p>
                <div class="mt-1 flex items-center justify-between gap-2">
                  <p class="font-body text-[10px] text-slate-400">{{ $notification->created_at?->diffForHumans() }}</p>
                  <span class="font-label text-[10px] font-medium text-emerald-700">Lihat detail</span>
                </div>
              </a>
            @empty
              <p data-notification-empty class="px-3 py-5 text-center font-body text-[11px] text-slate-400">Tidak ada notifikasi baru.</p>
            @endforelse
          </div>
          <p data-notification-status role="status" class="px-3 py-1 font-body text-[10px] text-slate-400">Pembaruan otomatis setiap 15 detik.</p>
        </div>
      </details>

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

<script>
  (function () {
    const root = document.getElementById('admin-notifications');
    if (!root) return;

    const countElement = root.querySelector('[data-notification-count]');
    const list = root.querySelector('[data-notification-list]');
    const status = root.querySelector('[data-notification-status]');
    const markAllForm = root.querySelector('[data-mark-all-form]');
    let isRefreshing = false;

    async function refreshNotifications() {
      if (isRefreshing || document.hidden) return;
      isRefreshing = true;

      try {
        const response = await fetch(root.dataset.pollUrl, {
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
          cache: 'no-store',
        });
        if (!response.ok) throw new Error('Gagal mengambil notifikasi.');

        const result = await response.json();
        countElement.textContent = result.count;
        countElement.classList.toggle('hidden', result.count < 1);
        markAllForm.classList.toggle('hidden', result.count < 1);
        list.replaceChildren();

        if (result.items.length === 0) {
          const empty = document.createElement('p');
          empty.className = 'px-3 py-5 text-center font-body text-[11px] text-slate-400';
          empty.textContent = 'Tidak ada notifikasi baru.';
          list.appendChild(empty);
        } else {
          result.items.forEach(function (item) {
            const link = document.createElement('a');
            link.href = item.url;
            link.className = 'block px-3 py-2.5 transition hover:bg-emerald-50';

            const title = document.createElement('p');
            title.className = 'font-label text-[11px] font-semibold text-slate-800';
            title.textContent = item.judul;
            const message = document.createElement('p');
            message.className = 'mt-0.5 line-clamp-2 font-body text-[11px] leading-4 text-slate-600';
            message.textContent = item.pesan;
            const details = document.createElement('div');
            details.className = 'mt-1 flex items-center justify-between gap-2';
            const time = document.createElement('p');
            time.className = 'font-body text-[10px] text-slate-400';
            time.textContent = item.waktu || '';
            const action = document.createElement('span');
            action.className = 'font-label text-[10px] font-medium text-emerald-700';
            action.textContent = 'Lihat detail';

            details.append(time, action);
            link.append(title, message, details);
            list.appendChild(link);
          });
        }

        status.textContent = 'Diperbarui ' + new Date().toLocaleTimeString('id-ID') + '.';
      } catch (error) {
        status.textContent = 'Notifikasi belum dapat diperbarui.';
        console.error('Pembaruan notifikasi gagal:', error);
      } finally {
        isRefreshing = false;
      }
    }

    window.setInterval(refreshNotifications, 15000);
  })();
</script>
