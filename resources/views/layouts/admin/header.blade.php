<!-- Header Halaman Dashboard SIKELA -->
      <header class="sticky top-0 z-30 border-b border-light-outline-variant bg-light-surface-container-lowest/95 px-4 py-3.5 backdrop-blur-xs sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4">

          <!-- Area Kiri: Trigger Sidebar Mobile + Sapaan Dinamis + Judul & Deskripsi -->
          <div class="flex items-center gap-3.5 min-w-0">
            <label for="sidebar-toggle" class="inline-flex cursor-pointer items-center justify-center rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-2.5 text-light-on-surface transition-colors duration-state-change hover:bg-success-surface hover:text-light-primary lg:hidden" title="Buka Menu Navigasi" aria-label="Buka Menu Navigasi">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
            </label>

            <div class="min-w-0">
              <p id="dynamic-greeting" class="font-label text-label-md text-light-primary">
                Selamat Pagi, Administrator
              </p>
              <h1 class="font-headline text-headline-md text-light-on-surface">
                Dashboard
              </h1>
              <p class="font-body text-body-sm text-light-outline truncate">
                Ringkasan kondisi keuangan dan layanan pendukung sekolah.
              </p>
            </div>
          </div>

          <!-- Area Kanan: Filter Periode, Informasi Tanggal, Notifikasi & Profil -->
          <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">

            <!-- Filter Periode Fungsional -->
            <div class="flex items-center gap-2">
              <label for="period-filter" class="sr-only">Filter Periode</label>
              <select id="period-filter" class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest py-2 pl-3 pr-8 font-label text-label-md text-light-on-surface transition-colors focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                <option value="today">Hari ini</option>
                <option value="7d">7 hari terakhir</option>
                <option value="month" selected>Bulan ini</option>
                <option value="year">Tahun ini</option>
                <option value="custom">Rentang tanggal</option>
              </select>

              <div id="custom-date-range" class="hidden items-center gap-1.5">
                <input type="date" id="range-start" value="{{ date('Y-m-01') }}" aria-label="Tanggal mulai" class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1.5 font-mono text-mono-sm text-light-on-surface focus:border-light-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
                <span class="font-body text-body-sm text-light-outline">–</span>
                <input type="date" id="range-end" value="{{ date('Y-m-d') }}" aria-label="Tanggal akhir" class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1.5 font-mono text-mono-sm text-light-on-surface focus:border-light-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
              </div>
            </div>

            <!-- Informasi Tanggal -->
            <div class="hidden items-center gap-2 rounded-md border border-light-outline-variant bg-light-surface-container-low px-3 py-2 font-label text-label-md text-light-on-surface-variant sm:flex">
              <span class="material-symbols-outlined text-[16px] text-light-primary" aria-hidden="true">calendar_today</span>
              <span id="header-date-display" class="tabular-nums">{{ \Carbon\Carbon::now()->translatedFormat('D, d M Y') }}</span>
            </div>

            <!-- Tombol Notifikasi Header -->
            <details class="group relative">
              <summary class="flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-md border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface-variant transition-colors hover:border-light-primary/40 hover:bg-success-surface/60 hover:text-light-primary group-open:border-light-primary group-open:bg-success-surface group-open:text-light-primary" title="Notifikasi Sistem" aria-label="Notifikasi Sistem">
                <span class="relative inline-flex">
                  <span class="material-symbols-outlined text-[20px]" aria-hidden="true">notifications</span>
                  <span class="absolute -top-1.5 -right-1.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-light-error px-1 font-label text-label-sm text-light-on-error ring-2 ring-light-surface-container-lowest tabular-nums">
                    3
                  </span>
                </span>
              </summary>

              <div class="absolute right-0 z-50 mt-2 w-[calc(100vw-2rem)] max-w-sm origin-top-right rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-4 shadow-lg sm:w-96">
                <div class="flex items-center justify-between border-b border-light-outline-variant pb-3">
                  <div>
                    <h3 class="font-label text-label-lg text-light-on-surface">Notifikasi SIKELA</h3>
                    <p class="font-body text-body-sm text-light-outline">Peringatan keuangan &amp; layanan terbaru</p>
                  </div>
                  <span class="rounded-full bg-warning-surface px-2.5 py-0.5 font-label text-label-sm text-on-warning-surface tabular-nums">
                    3 Baru
                  </span>
                </div>

                <div class="mt-3 space-y-2.5">
                  <a href="#" class="block rounded-md border border-light-outline-variant bg-light-surface-container-low/50 p-3 transition hover:border-light-primary/40">
                    <div class="flex items-center justify-between gap-2">
                      <span class="font-label text-label-md text-light-on-surface">4 Pembayaran Menunggu Verifikasi</span>
                      <span class="font-mono text-mono-sm text-light-outline">10m</span>
                    </div>
                    <p class="mt-0.5 font-body text-body-sm text-light-outline">Transfer VA &amp; bukti bayar siswa perlu ditinjau.</p>
                  </a>
                  <a href="#" class="block rounded-md border border-light-outline-variant bg-light-surface-container-low/50 p-3 transition hover:border-light-primary/40">
                    <div class="flex items-center justify-between gap-2">
                      <span class="font-label text-label-md text-light-on-surface">6 Pertanyaan Chatbot Belum Terjawab</span>
                      <span class="font-mono text-mono-sm text-light-outline">45m</span>
                    </div>
                    <p class="mt-0.5 font-body text-body-sm text-light-outline">Perlu pembaruan basis pengetahuan &amp; FAQ.</p>
                  </a>
                  <a href="#" class="block rounded-md border border-light-outline-variant bg-light-surface-container-low/50 p-3 transition hover:border-light-primary/40">
                    <div class="flex items-center justify-between gap-2">
                      <span class="font-label text-label-md text-light-on-surface">3 Notifikasi Gagal Terkirim</span>
                      <span class="font-mono text-mono-sm text-light-outline">1j</span>
                    </div>
                    <p class="mt-0.5 font-body text-body-sm text-light-outline">Nomor WhatsApp wali murid tidak aktif.</p>
                  </a>
                </div>

                <div class="mt-3 border-t border-light-outline-variant pt-2.5 text-center">
                  <a href="#" class="font-label text-label-md text-light-primary hover:underline">
                    Lihat Semua Notifikasi →
                  </a>
                </div>
              </div>
            </details>

            <!-- Profil Admin -->
            <details class="group relative">
              <summary class="flex cursor-pointer list-none items-center gap-2.5 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-1.5 pr-3 transition-colors hover:border-light-primary/40 hover:bg-success-surface/40">
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-emerald-700 to-teal-900 font-label text-label-md font-bold text-white">
                  {{ Auth::user()->initials ?? 'AS' }}
                </div>
                <div class="hidden text-left sm:block">
                  <p class="font-label text-label-md text-light-on-surface">{{ Auth::user()->name ?? 'Administrator' }}</p>
                  <p class="font-body text-body-sm text-light-outline leading-none">Admin SIKELA</p>
                </div>
                <span class="material-symbols-outlined text-[18px] text-light-outline transition-transform duration-200 group-open:rotate-180 hidden sm:inline-block" aria-hidden="true">expand_more</span>
              </summary>

              <div class="absolute right-0 z-50 mt-2 w-56 origin-top-right rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-2 shadow-lg">
                <div class="rounded-md bg-light-surface-container-low p-2.5">
                  <p class="font-label text-label-md text-light-on-surface">Administrator Sistem</p>
                  <p class="truncate font-body text-body-sm text-light-outline">{{ Auth::user()->email ?? 'admin@sikela.sch.id' }}</p>
                </div>
                <div class="my-1.5 space-y-0.5">
                  <a href="#" class="block rounded px-2.5 py-1.5 font-body text-body-sm text-light-on-surface-variant hover:bg-success-surface hover:text-light-primary">Profil &amp; Akun</a>
                  <a href="#" class="block rounded px-2.5 py-1.5 font-body text-body-sm text-light-on-surface-variant hover:bg-success-surface hover:text-light-primary">Keamanan Sistem</a>
                </div>
                <div class="border-t border-light-outline-variant pt-1">
                  <!-- Form Logout Laravel -->
                  <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full whitespace-nowrap rounded px-2.5 py-1.5 text-left font-label text-label-md text-light-error hover:bg-light-error-container/40">Keluar</button>
                  </form>
                </div>
              </div>
            </details>
          </div>
        </div>
      </header>

      <div id="header-toast" class="pointer-events-none fixed right-4 bottom-4 z-50 hidden rounded-lg border border-light-primary/20 bg-emerald-950 px-4 py-2.5 font-label text-label-md text-white shadow-lg"></div>

      <script>
        (function () {
          const h = new Date().getHours();
          const greet = h < 11 ? 'Selamat Pagi' : h < 15 ? 'Selamat Siang' : h < 18 ? 'Selamat Sore' : 'Selamat Malam';
          const el = document.getElementById('dynamic-greeting');
          if (el) el.textContent = greet + ', Administrator';

          const periodSel = document.getElementById('period-filter');
          const customRange = document.getElementById('custom-date-range');
          if (periodSel && customRange) {
            periodSel.addEventListener('change', () => {
              customRange.classList.toggle('hidden', periodSel.value !== 'custom');
              customRange.classList.toggle('flex', periodSel.value === 'custom');
            });
          }
        })();

        function showToast(msg) {
          const toast = document.getElementById('header-toast');
          if (!toast) return;
          toast.textContent = msg;
          toast.classList.remove('hidden');
          clearTimeout(window.__hdrToastTimer);
          window.__hdrToastTimer = setTimeout(() => toast.classList.add('hidden'), 2600);
        }
      </script>