@extends('layouts.admin.admin')

@section('title', 'Dashboard Admin â€” SIKELA')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan operasional dan keuangan sekolah berdasarkan data aktual.')

@section('content')
@php
  $fmtRp = fn($n) => 'Rp' . number_format((float) $n, 0, ',', '.');
  $pct = function ($part, $total) {
      if ((float) $total <= 0) return 0;
      return round(((float) $part / (float) $total) * 100, 1);
  };
  $pctLunas = $pct($countLunas, $totalTagihanCount);
  $pctBelum = $pct($countBelum, $totalTagihanCount);
  $pctSebagian = $pct($countSebagian, $totalTagihanCount);
@endphp

<div class="space-y-4 pb-4">
  <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-end">
    @if(!empty($tahunAjaranAktif))
      <span class="inline-flex items-center gap-1.5 self-start rounded-full bg-emerald-50 px-3 py-1 font-label text-[11px] text-emerald-700 ring-1 ring-emerald-200">
        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
        Tahun Ajaran: {{ $tahunAjaranAktif->tahun }}{{ $tahunAjaranAktif->is_active ? ' (Aktif)' : '' }}
      </span>
    @endif
    <form method="GET" action="{{ route('admin.dashboard') }}" class="w-full sm:w-56">
      <label class="sr-only" for="dashboard-tahun-ajaran">Pilih Tahun Ajaran</label>
      <select id="dashboard-tahun-ajaran" name="tahun_ajaran_id" onchange="this.form.submit()" class="w-full rounded-lg border border-slate-300 bg-white py-2 pl-3 pr-8 font-body text-[12px] text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
        @foreach(($tahunAjarans ?? collect()) as $ta)
          <option value="{{ $ta->id }}" @selected((string) ($selectedTahunAjaranId ?? '') === (string) $ta->id)>{{ $ta->tahun }}{{ $ta->is_active ? ' (Aktif)' : '' }}</option>
        @endforeach
      </select>
    </form>
  </div>

  <!-- Ringkasan Data Master -->
  <section aria-label="Ringkasan Data Master">
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
      <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm">
        <div class="flex items-start justify-between gap-3">
          <div>
            <p class="font-label text-[12px] text-light-outline">Siswa Aktif</p>
            <p class="mt-1.5 font-headline text-[24px] leading-7 tabular-nums text-light-on-surface">{{ number_format($siswaAktif, 0, ',', '.') }}</p>
            <p class="mt-1.5 font-body text-[12px] leading-4 text-light-outline">Dari {{ number_format($totalSiswa, 0, ',', '.') }} total siswa tercatat.</p>
          </div>
          <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100">
            <span class="material-symbols-outlined text-[20px]">school</span>
          </div>
        </div>
      </article>

      <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm">
        <div class="flex items-start justify-between gap-3">
          <div>
            <p class="font-label text-[12px] text-light-outline">Total Guru</p>
            <p class="mt-1.5 font-headline text-[24px] leading-7 tabular-nums text-light-on-surface">{{ number_format($totalGuru, 0, ',', '.') }}</p>
            <p class="mt-1.5 font-body text-[12px] leading-4 text-light-outline">Data master tenaga pendidik.</p>
          </div>
          <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100">
            <span class="material-symbols-outlined text-[20px]">badge</span>
          </div>
        </div>
      </article>

      <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm">
        <div class="flex items-start justify-between gap-3">
          <div>
            <p class="font-label text-[12px] text-light-outline">Pengguna Sistem</p>
            <p class="mt-1.5 font-headline text-[24px] leading-7 tabular-nums text-light-on-surface">{{ number_format($totalUser, 0, ',', '.') }}</p>
            <p class="mt-1.5 font-body text-[12px] leading-4 text-light-outline">Akun terdaftar di sistem.</p>
          </div>
          <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100">
            <span class="material-symbols-outlined text-[20px]">manage_accounts</span>
          </div>
        </div>
      </article>

      <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm">
        <div class="flex items-start justify-between gap-3">
          <div>
            <p class="font-label text-[12px] text-light-outline">Siswa Menunggak</p>
            <p class="mt-1.5 font-headline text-[24px] leading-7 tabular-nums text-light-on-surface">{{ number_format($siswaMenunggakCount, 0, ',', '.') }}</p>
            <p class="mt-1.5 font-body text-[12px] leading-4 text-light-outline">Siswa unik dengan tunggakan/menunggu verifikasi.</p>
          </div>
          <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-700 ring-1 ring-amber-100">
            <span class="material-symbols-outlined text-[20px]">warning</span>
          </div>
        </div>
      </article>
    </div>
  </section>

  <!-- KPI Keuangan -->
  <section aria-label="Ringkasan Keuangan">
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
      <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm">
        <p class="font-label text-[12px] text-light-outline">Total Nominal Transaksi</p>
        <p class="mt-1.5 font-headline text-[24px] font-bold leading-7 tabular-nums text-light-on-surface">{{ $fmtRp($totalTagihanNominal) }}</p>
        <p class="mt-2 font-body text-[12px] leading-4 text-light-outline">{{ number_format($totalTagihanCount, 0, ',', '.') }} transaksi tercatat.</p>
      </article>

      <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm">
        <p class="font-label text-[12px] text-light-outline">Pembayaran Lunas</p>
        <p class="mt-1.5 font-headline text-[24px] font-bold leading-7 tabular-nums text-emerald-700">{{ $fmtRp($totalPembayaranNominal) }}</p>
        <p class="mt-2 font-body text-[12px] leading-4 text-light-outline">{{ $persenRealisasi }}% dari total nominal transaksi.</p>
      </article>

      <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm">
        <p class="font-label text-[12px] text-light-outline">Nominal Belum Tuntas</p>
        <p class="mt-1.5 font-headline text-[24px] font-bold leading-7 tabular-nums text-amber-700">{{ $fmtRp($totalTunggakanNominal) }}</p>
        <p class="mt-2 font-body text-[12px] leading-4 text-light-outline">Termasuk status belum, menunggu verifikasi, dan ditolak.</p>
      </article>

      <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm">
        <p class="font-label text-[12px] text-light-outline">Pembayaran Hari Ini</p>
        <p class="mt-1.5 font-headline text-[24px] font-bold leading-7 tabular-nums text-light-on-surface">{{ $fmtRp($pembayaranHariIni) }}</p>
        <p class="mt-2 font-body text-[12px] leading-4 text-light-outline">{{ number_format($transaksiHariIniCount, 0, ',', '.') }} transaksi pada {{ \Carbon\Carbon::today()->locale('id')->translatedFormat('d M Y') }}.</p>
      </article>
    </div>
  </section>

  <!-- Grafik + Status -->
  <section class="grid grid-cols-1 gap-4 xl:grid-cols-12" aria-label="Grafik dan status pembayaran">
    <div class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm xl:col-span-8">
      <div class="flex flex-wrap items-start justify-between gap-3 border-b border-light-outline-variant pb-4">
        <div>
          <h2 class="font-headline text-[16px] font-semibold text-light-on-surface">Tren Transaksi 6 Bulan Terakhir</h2>
          <p class="font-body text-[12px] text-light-outline">Perbandingan nominal transaksi masuk dan transaksi berstatus lunas.</p>
        </div>
        <div class="flex items-center gap-4 font-label text-[11px] text-light-on-surface-variant">
          <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-emerald-600"></span>Pembayaran lunas</span>
          <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-slate-400"></span>Total transaksi</span>
        </div>
      </div>
      <div class="mt-3 h-60 w-full">
        <canvas id="financeLineChart" aria-label="Grafik transaksi 6 bulan terakhir"></canvas>
      </div>
      @if($totalTagihanCount === 0)
        <p class="mt-2 font-body text-[12px] leading-4 text-light-outline">Belum ada data transaksi untuk ditampilkan pada grafik.</p>
      @endif
    </div>

    <div class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm xl:col-span-4">
      <div class="border-b border-light-outline-variant pb-4">
        <h2 class="font-headline text-[16px] font-semibold text-light-on-surface">Status Transaksi</h2>
        <p class="font-body text-[12px] text-light-outline">Distribusi status berdasarkan jumlah transaksi.</p>
      </div>

      <div class="relative mx-auto my-3 h-44 w-44">
        <canvas id="statusDoughnutChart" aria-label="Diagram status transaksi"></canvas>
        <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center text-center">
          <span class="font-headline text-[22px] leading-7 tabular-nums text-light-on-surface">{{ number_format($totalTagihanCount, 0, ',', '.') }}</span>
          <span class="font-body text-[12px] text-light-outline">Total</span>
        </div>
      </div>

      <div class="space-y-2 border-t border-light-outline-variant pt-3 font-body text-[12px]">
        <div class="flex items-center justify-between">
          <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-emerald-600"></span>Lunas</span>
          <span class="font-label text-[12px] tabular-nums text-light-on-surface">{{ number_format($countLunas,0,',','.') }} ({{ $pctLunas }}%)</span>
        </div>
        <div class="flex items-center justify-between">
          <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>Sebagian</span>
          <span class="font-label text-[12px] tabular-nums text-light-on-surface">{{ number_format($countSebagian,0,',','.') }} ({{ $pctSebagian }}%)</span>
        </div>
        <div class="flex items-center justify-between">
          <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span>Belum tuntas</span>
          <span class="font-label text-[12px] tabular-nums text-light-on-surface">{{ number_format($countBelum,0,',','.') }} ({{ $pctBelum }}%)</span>
        </div>
      </div>
    </div>
  </section>

  <!-- Perlu perhatian + ringkasan chatbot -->
  <section class="grid grid-cols-1 gap-4 xl:grid-cols-12">
    <div class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm xl:col-span-7">
      <div class="border-b border-light-outline-variant pb-4">
        <h2 class="font-headline text-[16px] font-semibold text-light-on-surface">Perlu Perhatian</h2>
        <p class="font-body text-[12px] text-light-outline">Item yang membutuhkan tindak lanjut berdasarkan data aktual.</p>
      </div>

      <div class="mt-4 space-y-3">
        <div class="flex items-start justify-between gap-3 rounded-lg border border-light-outline-variant bg-light-surface-container-low/40 p-3">
          <div class="flex items-start gap-3">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-amber-50 text-amber-700 ring-1 ring-amber-100">
              <span class="material-symbols-outlined text-[18px]">fact_check</span>
            </span>
            <div>
              <p class="font-label text-[13px] font-medium text-light-on-surface">Pembayaran menunggu verifikasi</p>
              <p class="mt-0.5 font-body text-[12px] leading-4 text-light-outline">Transaksi dengan status menunggu verifikasi perlu ditinjau petugas.</p>
            </div>
          </div>
          <div class="text-right">
            <p class="font-headline text-[22px] leading-7 tabular-nums text-light-on-surface">{{ number_format($menungguVerifikasiCount,0,',','.') }}</p>
            <a href="{{ route('admin.transaksi.index', array_filter(['tahun_ajaran_id' => $selectedTahunAjaranId ?? null], fn($v)=>$v)) }}" class="font-label text-[11px] text-light-primary hover:underline">Lihat transaksi</a>
          </div>
        </div>

        <div class="flex items-start justify-between gap-3 rounded-lg border border-light-outline-variant bg-light-surface-container-low/40 p-3">
          <div class="flex items-start gap-3">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-rose-50 text-rose-700 ring-1 ring-rose-100">
              <span class="material-symbols-outlined text-[18px]">account_balance_wallet</span>
            </span>
            <div>
              <p class="font-label text-[13px] font-medium text-light-on-surface">Siswa dengan tunggakan / belum tuntas</p>
              <p class="mt-0.5 font-body text-[12px] leading-4 text-light-outline">Siswa unik yang masih memiliki transaksi belum tuntas.</p>
            </div>
          </div>
          <div class="text-right">
            <p class="font-headline text-[22px] leading-7 tabular-nums text-light-on-surface">{{ number_format($siswaMenunggakCount,0,',','.') }}</p>
            <a href="{{ route('admin.tunggakan.index', array_filter(['tahun_ajaran_id' => $selectedTahunAjaranId ?? null], fn($v)=>$v)) }}" class="font-label text-[11px] text-light-primary hover:underline">Lihat tunggakan</a>
          </div>
        </div>
      </div>
    </div>

    <div class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm xl:col-span-5">
      <div class="flex items-start justify-between gap-3 border-b border-light-outline-variant pb-4">
        <div>
          <h2 class="font-headline text-[16px] font-semibold text-light-on-surface">Ringkasan Chatbot</h2>
          <p class="font-body text-[12px] text-light-outline">Statistik agregat dari log chatbot (data aktual).</p>
        </div>
      </div>
      <div class="mt-3 grid grid-cols-3 gap-2.5">
        <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-low/30 p-2.5">
          <p class="font-body text-[12px] text-light-outline">Total Log</p>
          <p class="mt-1 font-headline text-[22px] leading-7 tabular-nums text-light-on-surface">{{ number_format($chatbotStats['total'],0,',','.') }}</p>
        </div>
        <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-low/30 p-2.5">
          <p class="font-body text-[12px] text-light-outline">Terjawab</p>
          <p class="mt-1 font-headline text-[22px] leading-7 tabular-nums text-emerald-700">{{ number_format($chatbotStats['terjawab'],0,',','.') }}</p>
        </div>
        <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-low/30 p-2.5">
          <p class="font-body text-[12px] text-light-outline">Belum Terjawab</p>
          <p class="mt-1 font-headline text-[22px] leading-7 tabular-nums text-amber-700">{{ number_format($chatbotStats['tidak_terjawab'],0,',','.') }}</p>
        </div>
      </div>
      <p class="mt-4 font-body text-[12px] text-light-outline">Statistik ditampilkan secara agregat untuk menjaga privasi percakapan pengguna.</p>
    </div>
  </section>

  <!-- Transaksi Terbaru -->
  <section aria-label="Transaksi Terbaru" class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-light-outline-variant pb-4">
      <div>
        <h2 class="font-headline text-[16px] font-semibold text-light-on-surface">Transaksi Terbaru</h2>
        <p class="font-body text-[12px] text-light-outline">Daftar transaksi terakhir yang tercatat di sistem.</p>
      </div>
      <a href="{{ route('admin.transaksi.index', array_filter(['tahun_ajaran_id' => $selectedTahunAjaranId ?? null], fn($v)=>$v)) }}" class="font-label text-[12px] text-light-primary hover:underline">Lihat semua transaksi</a>
    </div>

    <div class="mt-4 overflow-x-auto">
      <table class="w-full min-w-[760px] border-collapse text-left">
        <thead>
          <tr class="border-b border-light-outline-variant bg-light-surface-container-low/60 font-label text-[11px] uppercase tracking-wider text-light-outline">
            <th class="px-3 py-2.5">Kode</th>
            <th class="px-3 py-2.5">Siswa</th>
            <th class="px-3 py-2.5">Tanggal</th>
            <th class="px-3 py-2.5 text-right">Nominal</th>
            <th class="px-3 py-2.5">Metode</th>
            <th class="px-3 py-2.5">Status</th>
            <th class="px-3 py-2.5 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant font-body text-[13px] text-light-on-surface">
          @forelse($transaksiTerbaru as $trx)
            @php
              $status = $trx->status ?? '-';
              $badge = match($status) {
                'lunas' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200',
                'sebagian' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-200',
                'menunggu_verifikasi' => 'bg-sky-50 text-sky-700 ring-1 ring-sky-200',
                'ditolak' => 'bg-rose-50 text-rose-700 ring-1 ring-rose-200',
                'belum' => 'bg-slate-100 text-slate-700 ring-1 ring-slate-200',
                default => 'bg-slate-100 text-slate-700 ring-1 ring-slate-200',
              };
              $statusLabel = match($status) {
                'menunggu_verifikasi' => 'Menunggu Verifikasi',
                'belum' => 'Belum Lunas',
                default => ucfirst(str_replace('_', ' ', $status)),
              };
            @endphp
            <tr class="transition-colors hover:bg-light-surface-container-low/40">
              <td class="px-3 py-2.5 font-mono text-[12px] text-light-primary">{{ $trx->kode_transaksi ?? ('#' . $trx->id) }}</td>
              <td class="px-3 py-2.5">
                <div class="font-medium text-light-on-surface">{{ $trx->siswa->nama_lengkap ?? '-' }}</div>
                <div class="font-body text-[12px] text-light-outline">{{ $trx->siswa->NIS ?? $trx->siswa->nis ?? '-' }}</div>
              </td>
              <td class="px-3 py-2.5 text-light-outline tabular-nums">
                {{ $trx->tanggal_bayar ? \Carbon\Carbon::parse($trx->tanggal_bayar)->locale('id')->translatedFormat('d M Y, H:i') : '-' }}
              </td>
              <td class="px-3 py-2.5 text-right font-mono text-[12px] font-semibold tabular-nums">{{ $fmtRp($trx->nominal_bayar) }}</td>
              <td class="px-3 py-2.5 text-light-on-surface-variant">{{ $trx->metode_pembayaran ?: '-' }}</td>
              <td class="px-3 py-2.5">
                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 font-label text-[11px] {{ $badge }}">{{ $statusLabel }}</span>
              </td>
              <td class="px-3 py-2.5 text-right">
                <a href="{{ route('admin.transaksi.show', $trx) }}" class="inline-flex items-center gap-1 rounded-md border border-light-outline-variant px-2.5 py-1.5 font-label text-[11px] text-light-on-surface hover:border-light-primary/40 hover:text-light-primary">Detail</a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="px-4 py-10 text-center">
                <p class="font-label text-[13px] font-medium text-light-on-surface">Belum ada transaksi</p>
                <p class="mt-1 font-body text-[12px] text-light-outline">Transaksi yang dicatat akan muncul di sini.</p>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</div>
@endsection

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@endpush

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const labels = @json($chartLabels);
    const pemasukan = @json($chartPemasukan);
    const tagihan = @json($chartTagihan);
    const statusData = @json([$countLunas, $countSebagian, $countBelum]);
    const fmt = (v) => 'Rp' + Number(v || 0).toLocaleString('id-ID');

    const lineCtx = document.getElementById('financeLineChart');
    if (lineCtx && window.Chart) {
      new Chart(lineCtx, {
        type: 'line',
        data: {
          labels,
          datasets: [
            {
              label: 'Pembayaran lunas',
              data: pemasukan,
              borderColor: '#059669',
              backgroundColor: 'rgba(5, 150, 105, 0.10)',
              borderWidth: 2.5,
              fill: true,
              tension: 0.35,
              pointRadius: 3,
              pointBackgroundColor: '#059669'
            },
            {
              label: 'Total transaksi',
              data: tagihan,
              borderColor: '#94A3B8',
              backgroundColor: 'transparent',
              borderWidth: 2,
              borderDash: [5, 5],
              tension: 0.35,
              pointRadius: 3,
              pointBackgroundColor: '#94A3B8'
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          interaction: { mode: 'index', intersect: false },
          plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: (ctx) => ctx.dataset.label + ': ' + fmt(ctx.parsed.y) } }
          },
          scales: {
            y: {
              beginAtZero: true,
              grid: { color: '#E2E8F0' },
              ticks: {
                callback: (val) => 'Rp' + Number(val).toLocaleString('id-ID')
              }
            },
            x: { grid: { display: false } }
          }
        }
      });
    }

    const doughnutCtx = document.getElementById('statusDoughnutChart');
    if (doughnutCtx && window.Chart) {
      new Chart(doughnutCtx, {
        type: 'doughnut',
        data: {
          labels: ['Lunas', 'Sebagian', 'Belum tuntas'],
          datasets: [{
            data: statusData,
            backgroundColor: ['#059669', '#F59E0B', '#F43F5E'],
            borderWidth: 0,
            hoverOffset: 4
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: '72%',
          plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: (ctx) => ctx.label + ': ' + Number(ctx.parsed).toLocaleString('id-ID') + ' transaksi' } }
          }
        }
      });
    }
  });
</script>
@endpush

