@extends('layouts.admin.admin')

@section('content')
<div class="min-h-[884px] w-full bg-light-surface text-light-on-surface font-body antialiased">
    <main class="flex-1 space-y-6 px-4 py-6 pb-20 sm:px-6 lg:px-8">
        <!-- Breadcrumb & Header Halaman -->
        <div class="flex flex-wrap items-start justify-between gap-4">
          <div>
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-label-sm text-light-outline">
              <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
              <span>/</span><span>Layanan</span><span>/</span><span class="text-light-primary">Dashboard Chatbot</span>
            </nav>
            <h2 class="mt-1 font-headline text-headline-md text-light-on-surface">Dashboard Chatbot</h2>
            <p class="font-body text-body-sm text-light-outline">Pantau aktivitas, performa, dan pengelolaan layanan chatbot SIKELA.</p>
          </div>
          <div class="flex flex-wrap items-center gap-2.5">
            <form method="GET" action="{{ route('admin.chatbot_ringkas.index') }}" id="period-form">
              <select id="dc-period" name="periode" onchange="document.getElementById('period-form').submit()" class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-label text-label-md text-light-on-surface focus:border-light-primary focus:outline-none">
                <option value="today" {{ $periode == 'today' ? 'selected' : '' }}>Hari Ini</option>
                <option value="7d" {{ $periode == '7d' ? 'selected' : '' }}>7 Hari Terakhir</option>
                <option value="30d" {{ $periode == '30d' ? 'selected' : '' }}>30 Hari Terakhir</option>
              </select>
            </form>
            <button type="button" onclick="window.location.reload();" class="inline-flex items-center gap-2 rounded-md bg-light-primary px-4 py-2 font-label text-label-md text-light-on-primary transition-colors hover:bg-emerald-800">
              <span class="material-symbols-outlined text-[18px]">refresh</span>
              <span>Segarkan Data</span>
            </button>
          </div>
        </div>

        <!-- 6 Kartu Ringkasan -->
        <section aria-label="Ringkasan Statistik Chatbot" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
          <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
            <div class="flex items-start justify-between gap-2">
              <div class="min-w-0">
                <p class="font-label text-label-md text-light-outline">Total Percakapan</p>
                <p class="mt-2 font-headline text-headline-lg text-light-on-surface tabular-nums">{{ number_format($metrics['conv'], 0, ',', '.') }}</p>
              </div>
              <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary">
                <span class="material-symbols-outlined text-[18px]">forum</span>
              </div>
            </div>
            <p class="mt-3 font-body text-body-sm text-light-primary font-medium">+14,2% vs periode sebelumnya</p>
          </article>

          <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
            <div class="flex items-start justify-between gap-2">
              <div class="min-w-0">
                <p class="font-label text-label-md text-light-outline">Total Pertanyaan</p>
                <p class="mt-2 font-headline text-headline-lg text-light-on-surface tabular-nums">{{ number_format($metrics['q'], 0, ',', '.') }}</p>
              </div>
              <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary">
                <span class="material-symbols-outlined text-[18px]">chat</span>
              </div>
            </div>
            <p class="mt-3 font-body text-body-sm text-light-outline">Akumulasi pertanyaan chatbot</p>
          </article>

          <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
            <div class="flex items-start justify-between gap-2">
              <div class="min-w-0">
                <p class="font-label text-label-md text-light-outline">Pertanyaan Terjawab</p>
                <p class="mt-2 font-headline text-headline-lg text-light-on-surface tabular-nums">{{ number_format($metrics['ans'], 0, ',', '.') }}</p>
              </div>
              <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary">
                <span class="material-symbols-outlined text-[18px]">check_circle</span>
              </div>
            </div>
            <p class="mt-3 font-body text-body-sm text-light-primary font-medium">Tingkat keberhasilan terjaga</p>
          </article>

          <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
            <div class="flex items-start justify-between gap-2">
              <div class="min-w-0">
                <p class="font-label text-label-md text-light-outline">Pertanyaan Belum Terjawab</p>
                <p class="mt-2 font-headline text-headline-lg text-light-on-surface tabular-nums">{{ number_format($metrics['unans'], 0, ',', '.') }}</p>
              </div>
              <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-warning-surface text-on-warning-surface">
                <span class="material-symbols-outlined text-[18px]">help_outline</span>
              </div>
            </div>
            <p class="mt-3 font-body text-body-sm text-light-outline">Memerlukan tinjauan Admin</p>
          </article>

          <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
            <div class="flex items-start justify-between gap-2">
              <div class="min-w-0">
                <p class="font-label text-label-md text-light-outline">Total FAQ Aktif</p>
                <p class="mt-2 font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $aktifFaqs }}</p>
              </div>
              <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary">
                <span class="material-symbols-outlined text-[18px]">quiz</span>
              </div>
            </div>
            <p class="mt-3 font-body text-body-sm text-light-outline">Siap digunakan untuk jawaban instan</p>
          </article>

          <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
            <div class="flex items-start justify-between gap-2">
              <div class="min-w-0">
                <p class="font-label text-label-md text-light-outline">Total Basis Pengetahuan Aktif</p>
                <p class="mt-2 font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $aktifKb }}</p>
              </div>
              <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary">
                <span class="material-symbols-outlined text-[18px]">menu_book</span>
              </div>
            </div>
            <p class="mt-3 font-body text-body-sm text-light-outline">Dokumen terstruktur di database</p>
          </article>
        </section>

        <!-- Grafik Aktivitas Chatbot -->
        <section class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5" aria-label="Grafik Aktivitas Chatbot">
          <div class="flex flex-wrap items-center justify-between gap-3 border-b border-light-outline-variant pb-4">
            <div>
              <h3 class="font-headline text-headline-sm text-light-on-surface">Grafik Aktivitas Chatbot</h3>
              <p class="font-body text-body-sm text-light-outline">Tren percakapan, pertanyaan masuk, jawaban berhasil, dan pertanyaan belum terjawab.</p>
            </div>
          </div>
          <div class="mt-4 h-72 w-full">
            <canvas id="chatbotActivityChart"></canvas>
          </div>
        </section>

        <!-- Aktivitas Terbaru dari Database chatbot_logs -->
        <section class="grid grid-cols-1 gap-6 lg:grid-cols-2">
          <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 lg:col-span-2">
            <h3 class="border-b border-light-outline-variant pb-3 font-headline text-headline-sm text-light-on-surface">Log Aktivitas Chatbot Terbaru</h3>
            <ul class="mt-4 divide-y divide-light-outline-variant/60">
              @forelse($logs as $l)
                <li class="flex items-start justify-between gap-3 py-3 first:pt-0 last:pb-0">
                  <p class="font-body text-body-sm text-light-on-surface"><strong class="font-label text-label-md">{{ $l['aktor'] }}</strong> — {{ $l['aksi'] }}</p>
                  <span class="shrink-0 font-mono text-mono-sm text-light-outline tabular-nums">{{ $l['waktu'] }}</span>
                </li>
              @empty
                <p class="text-sm text-light-outline py-2">Belum ada aktivitas log tercatat pada sistem.</p>
              @endforelse
            </ul>
          </article>
        </section>
    </main>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
  const metrics = @json($metrics);
  const ctx = document.getElementById('chatbotActivityChart');
  new Chart(ctx, {
    type: 'line',
    data: {
      labels: metrics.labels,
      datasets: [
        { label: 'Percakapan', data: metrics.cData, borderColor: '#006A61', backgroundColor: 'rgba(0,106,97,0.08)', tension: 0.35, borderWidth: 2 },
        { label: 'Pertanyaan', data: metrics.qData, borderColor: '#475569', borderDash: [4, 4], tension: 0.35, borderWidth: 2 },
        { label: 'Terjawab', data: metrics.aData, borderColor: '#006948', backgroundColor: 'rgba(0,105,72,0.1)', fill: true, tension: 0.35, borderWidth: 2.5 },
        { label: 'Belum Terjawab', data: metrics.uData, borderColor: '#BA1A1A', tension: 0.35, borderWidth: 2 }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, font: { family: 'Instrument Sans', size: 12 } } } },
      scales: { y: { beginAtZero: true, grid: { color: '#E2E8F0' } }, x: { grid: { display: false } } }
    }
  });
</script>
@endpush
@endsection