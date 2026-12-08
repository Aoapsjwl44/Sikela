@extends('layouts.admin.admin')

@section('title', 'Dashboard Admin — SIKELA v2.0')

@section('content')
<div class="space-y-6 pb-24">

    <!-- Toast Banner Feedback (Hidden by default) -->
    <div id="toast-banner" class="hidden items-center justify-between rounded-lg bg-light-inverse-surface p-4 text-light-inverse-on-surface shadow-lg transition-all">
      <span id="toast-message" class="font-body text-body-md">Aksi berhasil dilakukan.</span>
      <button type="button" onclick="document.getElementById('toast-banner').classList.add('hidden')" class="font-label text-label-sm text-light-primary hover:underline">Tutup</button>
    </div>

    <!-- Header & Filter Periode -->
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-light-outline-variant pb-4">
      <div>
        <h1 id="dynamic-greeting" class="font-headline text-headline-lg text-light-on-surface">Selamat Pagi, Administrator</h1>
        <p class="font-body text-body-sm text-light-outline">Berikut adalah ringkasan operasional dan keuangan SIKELA saat ini.</p>
      </div>
      <div class="flex flex-wrap items-center gap-3">
        <select id="period-filter" class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-label text-label-md text-light-on-surface focus:border-light-primary focus:outline-none">
          <option value="today">Hari Ini</option>
          <option value="7d">7 Hari Terakhir</option>
          <option value="month" selected>Bulan Ini</option>
          <option value="year">Tahun Ajaran Ini</option>
          <option value="custom">Rentang Kustom</option>
        </select>
        <div id="custom-date-range" class="hidden items-center gap-2">
          <input type="date" class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1 text-xs">
          <span class="text-xs text-light-outline">s/d</span>
          <input type="date" class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1 text-xs">
        </div>
      </div>
    </div>

    <!-- 0. Ringkasan Sistem & Data Master (3 Kartu) -->
    <section aria-label="Ringkasan Sistem dan Data Master">
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 transition-colors hover:border-light-primary/40">
          <div class="flex items-start justify-between gap-2">
            <div class="min-w-0">
              <p class="font-label text-label-md text-light-outline">Total Siswa Aktif</p>
              <p class="mt-2 font-headline text-headline-md text-light-on-surface tabular-nums">842</p>
            </div>
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">school</span>
            </div>
          </div>
          <p class="mt-3 font-body text-body-sm text-light-outline">Tersebar di 24 rombongan belajar</p>
        </article>
        <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 transition-colors hover:border-light-primary/40">
          <div class="flex items-start justify-between gap-2">
            <div class="min-w-0">
              <p class="font-label text-label-md text-light-outline">Total Guru</p>
              <p class="mt-2 font-headline text-headline-md text-light-on-surface tabular-nums">64</p>
            </div>
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">badge</span>
            </div>
          </div>
          <p class="mt-3 font-body text-body-sm text-light-outline">Data master tenaga pendidik aktif</p>
        </article>
        <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 transition-colors hover:border-light-primary/40">
          <div class="flex items-start justify-between gap-2">
            <div class="min-w-0">
              <p class="font-label text-label-md text-light-outline">Total Pengguna Sistem</p>
              <p class="mt-2 font-headline text-headline-md text-light-on-surface tabular-nums">896</p>
            </div>
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">manage_accounts</span>
            </div>
          </div>
          <p class="mt-3 font-body text-body-sm text-light-outline">Admin, Bendahara, Petugas &amp; Siswa</p>
        </article>
      </div>
    </section>

    <!-- 1. Ringkasan Statistik Keuangan Utama (4 Kartu) -->
    <section aria-label="Ringkasan Statistik Keuangan Utama">
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <!-- Kartu 1: Total Tagihan -->
        <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 transition-colors hover:border-light-primary/40">
          <div class="flex items-start justify-between gap-2">
            <div class="min-w-0">
              <p class="font-label text-label-md text-light-outline">Total Tagihan</p>
              <p id="kpi-tagihan" class="mt-2 font-headline text-[21px] xl:text-[22px] font-bold leading-tight text-light-on-surface tabular-nums">Rp125.000.000</p>
            </div>
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">receipt_long</span>
            </div>
          </div>
          <p id="kpi-tagihan-sub" class="mt-3 font-body text-body-sm text-light-outline text-balance">1.200 tagihan periode ini</p>
        </article>

        <!-- Kartu 2: Total Pembayaran -->
        <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 transition-colors hover:border-light-primary/40">
          <div class="flex items-start justify-between gap-2">
            <div class="min-w-0">
              <p class="font-label text-label-md text-light-outline">Total Pembayaran</p>
              <p id="kpi-pembayaran" class="mt-2 font-headline text-[21px] xl:text-[22px] font-bold leading-tight text-light-on-surface tabular-nums">Rp98.500.000</p>
            </div>
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">payments</span>
            </div>
          </div>
          <p id="kpi-pembayaran-sub" class="mt-3 font-body text-body-sm text-light-primary font-medium text-balance">78,8% realisasi penerimaan</p>
        </article>

        <!-- Kartu 3: Total Tunggakan -->
        <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 transition-colors hover:border-light-primary/40">
          <div class="flex items-start justify-between gap-2">
            <div class="min-w-0">
              <p class="font-label text-label-md text-light-outline">Total Tunggakan</p>
              <p id="kpi-tunggakan" class="mt-2 font-headline text-[21px] xl:text-[22px] font-bold leading-tight text-light-on-surface tabular-nums">Rp26.500.000</p>
            </div>
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">account_balance_wallet</span>
            </div>
          </div>
          <p id="kpi-tunggakan-sub" class="mt-3 font-body text-body-sm text-light-outline text-balance">21,2% belum lunas</p>
        </article>

        <!-- Kartu 4: Pembayaran Hari Ini -->
        <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 transition-colors hover:border-light-primary/40">
          <div class="flex items-start justify-between gap-2">
            <div class="min-w-0">
              <p class="font-label text-label-md text-light-outline">Pembayaran Hari Ini</p>
              <p id="kpi-hari-ini" class="mt-2 font-headline text-[21px] xl:text-[22px] font-bold leading-tight text-light-on-surface tabular-nums">Rp3.250.000</p>
            </div>
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">today</span>
            </div>
          </div>
          <p id="kpi-hari-ini-sub" class="mt-3 font-body text-body-sm text-light-outline text-balance">12 transaksi masuk hari ini</p>
        </article>

      </div>
    </section>

    <!-- 2. Grafik Keuangan: Pemasukan & Tagihan (65%) + Status Pembayaran (35%) -->
    <section aria-label="Grafik Keuangan" class="grid grid-cols-1 gap-6 xl:grid-cols-12">

      <!-- Kiri: Line Chart Pemasukan dan Tagihan -->
      <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 xl:col-span-8">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-light-outline-variant pb-4">
          <div>
            <h2 class="font-headline text-headline-sm text-light-on-surface">Pemasukan dan Tagihan</h2>
            <p class="font-body text-body-sm text-light-outline">Perbandingan realisasi pemasukan terhadap total tagihan sekolah</p>
          </div>
          <div class="flex flex-wrap items-center gap-4">
            <div class="flex items-center gap-4 font-label text-label-sm text-light-on-surface-variant">
              <span class="inline-flex items-center gap-1.5">
                <span class="h-2.5 w-2.5 rounded-full bg-light-primary"></span>
                Pemasukan
              </span>
              <span class="inline-flex items-center gap-1.5">
                <span class="h-2.5 w-2.5 rounded-full bg-light-outline"></span>
                Tagihan
              </span>
            </div>
            <div class="inline-flex rounded-md border border-light-outline-variant bg-light-surface-container-low p-0.5" role="tablist" aria-label="Rentang Grafik Keuangan">
              <button type="button" data-chart-range="7d" class="chart-range-btn rounded px-3 py-1 font-label text-label-sm text-light-outline transition-colors hover:text-light-on-surface">
                7 Hari
              </button>
              <button type="button" data-chart-range="30d" class="chart-range-btn rounded bg-light-surface-container-lowest px-3 py-1 font-label text-label-sm text-light-primary shadow-2xs transition-colors">
                30 Hari
              </button>
              <button type="button" data-chart-range="12m" class="chart-range-btn rounded px-3 py-1 font-label text-label-sm text-light-outline transition-colors hover:text-light-on-surface">
                12 Bulan
              </button>
            </div>
          </div>
        </div>

        <div class="mt-4 h-72 w-full">
          <canvas id="financeLineChart" aria-label="Grafik Pemasukan dan Tagihan"></canvas>
        </div>
      </div>

      <!-- Kanan: Doughnut Chart Status Pembayaran -->
      <div class="flex flex-col justify-between rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 xl:col-span-4">
        <div class="border-b border-light-outline-variant pb-4">
          <h2 class="font-headline text-headline-sm text-light-on-surface">Status Pembayaran</h2>
          <p class="font-body text-body-sm text-light-outline">Distribusi berdasarkan jumlah tagihan</p>
        </div>

        <div class="relative mx-auto my-4 h-48 w-48">
          <canvas id="statusDoughnutChart" aria-label="Diagram Status Pembayaran"></canvas>
          <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center text-center">
            <span id="doughnut-total" class="font-headline text-headline-md text-light-on-surface tabular-nums">1.200</span>
            <span class="font-body text-body-sm text-light-outline">Total Tagihan</span>
          </div>
        </div>

        <div class="space-y-2.5 border-t border-light-outline-variant pt-4">
          <div class="flex items-center justify-between text-body-sm">
            <div class="flex items-center gap-2">
              <span class="h-2.5 w-2.5 rounded-full bg-light-primary"></span>
              <span class="font-body text-light-on-surface">Lunas</span>
            </div>
            <span id="legend-lunas" class="font-label text-label-md text-light-on-surface tabular-nums">840 tagihan (70,0%)</span>
          </div>
          <div class="flex items-center justify-between text-body-sm">
            <div class="flex items-center gap-2">
              <span class="h-2.5 w-2.5 rounded-full bg-warning"></span>
              <span class="font-body text-light-on-surface">Dibayar Sebagian</span>
            </div>
            <span id="legend-sebagian" class="font-label text-label-md text-light-on-surface tabular-nums">210 tagihan (17,5%)</span>
          </div>
          <div class="flex items-center justify-between text-body-sm">
            <div class="flex items-center gap-2">
              <span class="h-2.5 w-2.5 rounded-full bg-light-error"></span>
              <span class="font-body text-light-on-surface">Belum Lunas</span>
            </div>
            <span id="legend-belum" class="font-label text-label-md text-light-on-surface tabular-nums">150 tagihan (12,5%)</span>
          </div>
        </div>
      </div>

    </section>

    <!-- 3. Ringkasan Status Pembayaran (Memisahkan Jumlah Tagihan & Siswa Unik) -->
    <section aria-label="Ringkasan Pembayaran Siswa" class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
      <div class="flex flex-wrap items-center justify-between gap-3 border-b border-light-outline-variant pb-4">
        <div>
          <h2 class="font-headline text-headline-sm text-light-on-surface">Ringkasan Pembayaran Siswa</h2>
          <p class="font-body text-body-sm text-light-outline">Pemantauan status tagihan vs jumlah siswa unik yang masih memiliki tunggakan</p>
        </div>
        <a href="#" class="font-label text-label-md text-light-primary hover:underline">
          Lihat Data Tunggakan →
        </a>
      </div>

      <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low/40 p-4">
          <div class="flex items-center justify-between gap-2">
            <span class="font-label text-label-md text-light-outline">Tagihan Lunas</span>
            <span class="whitespace-nowrap rounded-full bg-success-surface px-2 py-0.5 font-label text-label-sm text-on-success-surface">Tagihan</span>
          </div>
          <p id="sum-lunas" class="mt-2 font-headline text-headline-md text-light-on-surface tabular-nums">840 Tagihan</p>
          <p class="mt-1 font-body text-body-sm text-light-outline">Telah terverifikasi penuh</p>
        </div>

        <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low/40 p-4">
          <div class="flex items-center justify-between gap-2">
            <span class="font-label text-label-md text-light-outline">Tagihan Belum Lunas</span>
            <span class="whitespace-nowrap rounded-full bg-light-error-container px-2 py-0.5 font-label text-label-sm text-light-on-error-container">Tagihan</span>
          </div>
          <p id="sum-belum" class="mt-2 font-headline text-headline-md text-light-on-surface tabular-nums">150 Tagihan</p>
          <p class="mt-1 font-body text-body-sm text-light-outline">Belum ada pembayaran masuk</p>
        </div>

        <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low/40 p-4">
          <div class="flex items-center justify-between gap-2">
            <span class="font-label text-label-md text-light-outline">Tagihan Dibayar Sebagian</span>
            <span class="whitespace-nowrap rounded-full bg-warning-surface px-2 py-0.5 font-label text-label-sm text-on-warning-surface">Tagihan</span>
          </div>
          <p id="sum-sebagian" class="mt-2 font-headline text-headline-md text-light-on-surface tabular-nums">210 Tagihan</p>
          <p class="mt-1 font-body text-body-sm text-light-outline">Cicilan berjalan aktif</p>
        </div>

        <div class="rounded-md border border-light-primary/30 bg-success-surface/35 p-4">
          <div class="flex items-center justify-between gap-2">
            <span class="font-label text-label-md text-light-primary">Siswa Memiliki Tunggakan</span>
            <span class="whitespace-nowrap rounded-full bg-light-primary px-2 py-0.5 font-label text-label-sm text-light-on-primary">Siswa Unik</span>
          </div>
          <p id="sum-siswa" class="mt-2 font-headline text-headline-md text-light-on-surface tabular-nums">118 Siswa</p>
          <p class="mt-1 font-body text-body-sm text-light-outline">Akun siswa unik dengan saldo tertunggak</p>
        </div>
      </div>
    </section>

    <!-- 4. Tabel Transaksi Terbaru (Maksimal 5 Baris) -->
    <section aria-label="Transaksi Terbaru" class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
      <div class="flex flex-wrap items-center justify-between gap-3 border-b border-light-outline-variant pb-4">
        <div>
          <h2 class="font-headline text-headline-sm text-light-on-surface">Transaksi Terbaru</h2>
          <p class="font-body text-body-sm text-light-outline">5 transaksi pembayaran siswa terkini dari kasir dan Virtual Account</p>
        </div>
        <a href="#" class="font-label text-label-md text-light-primary hover:underline">
          Lihat Semua Transaksi →
        </a>
      </div>

      <div class="mt-4 overflow-x-auto">
        <table class="w-full min-w-[760px] border-collapse text-left">
          <thead>
            <tr class="border-b border-light-outline-variant bg-light-surface-container-low/60 font-label text-label-sm uppercase tracking-wider text-light-outline">
              <th class="px-4 py-3">ID Transaksi</th>
              <th class="px-4 py-3">Nama Siswa</th>
              <th class="px-4 py-3">Jenis Pembayaran</th>
              <th class="px-4 py-3">Tanggal</th>
              <th class="px-4 py-3 text-right">Nominal</th>
              <th class="px-4 py-3">Petugas</th>
              <th class="px-4 py-3">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-outline-variant font-body text-body-md text-light-on-surface">
            <tr class="transition-colors hover:bg-light-surface-container-low/40">
              <td class="px-4 py-3.5 font-mono text-mono-sm text-light-primary">TRX-0001</td>
              <td class="px-4 py-3.5 font-medium">Ahmad Fauzan</td>
              <td class="px-4 py-3.5 text-light-on-surface-variant">SPP Desember</td>
              <td class="px-4 py-3.5 text-light-outline tabular-nums">04 Des 2026</td>
              <td class="px-4 py-3.5 text-right font-mono text-mono-sm font-semibold tabular-nums">Rp450.000</td>
              <td class="px-4 py-3.5 text-light-on-surface-variant">Siti Rahma</td>
              <td class="px-4 py-3.5">
                <span class="inline-flex items-center rounded-full bg-success-surface px-2.5 py-0.5 font-label text-label-sm text-on-success-surface">Lunas</span>
              </td>
            </tr>
            <tr class="transition-colors hover:bg-light-surface-container-low/40">
              <td class="px-4 py-3.5 font-mono text-mono-sm text-light-primary">TRX-0002</td>
              <td class="px-4 py-3.5 font-medium">Siti Nurhaliza</td>
              <td class="px-4 py-3.5 text-light-on-surface-variant">Uang Pangkal</td>
              <td class="px-4 py-3.5 text-light-outline tabular-nums">04 Des 2026</td>
              <td class="px-4 py-3.5 text-right font-mono text-mono-sm font-semibold tabular-nums">Rp1.500.000</td>
              <td class="px-4 py-3.5 text-light-on-surface-variant">Budi Santoso</td>
              <td class="px-4 py-3.5">
                <span class="inline-flex items-center rounded-full bg-warning-surface px-2.5 py-0.5 font-label text-label-sm text-on-warning-surface">Dibayar Sebagian</span>
              </td>
            </tr>
            <tr class="transition-colors hover:bg-light-surface-container-low/40">
              <td class="px-4 py-3.5 font-mono text-mono-sm text-light-primary">TRX-0003</td>
              <td class="px-4 py-3.5 font-medium">Dimas Pratama</td>
              <td class="px-4 py-3.5 text-light-on-surface-variant">Uang Kegiatan</td>
              <td class="px-4 py-3.5 text-light-outline tabular-nums">03 Des 2026</td>
              <td class="px-4 py-3.5 text-right font-mono text-mono-sm font-semibold tabular-nums">Rp300.000</td>
              <td class="px-4 py-3.5 text-light-on-surface-variant">Sistem (VA)</td>
              <td class="px-4 py-3.5">
                <span class="inline-flex items-center rounded-full bg-success-surface px-2.5 py-0.5 font-label text-label-sm text-on-success-surface">Lunas</span>
              </td>
            </tr>
            <tr class="transition-colors hover:bg-light-surface-container-low/40">
              <td class="px-4 py-3.5 font-mono text-mono-sm text-light-primary">TRX-0004</td>
              <td class="px-4 py-3.5 font-medium">Nabila Putri</td>
              <td class="px-4 py-3.5 text-light-on-surface-variant">SPP Desember</td>
              <td class="px-4 py-3.5 text-light-outline tabular-nums">03 Des 2026</td>
              <td class="px-4 py-3.5 text-right font-mono text-mono-sm font-semibold tabular-nums">Rp450.000</td>
              <td class="px-4 py-3.5 text-light-on-surface-variant">Siti Rahma</td>
              <td class="px-4 py-3.5">
                <span class="inline-flex items-center rounded-full bg-light-error-container px-2.5 py-0.5 font-label text-label-sm text-light-on-error-container">Menunggu Verifikasi</span>
              </td>
            </tr>
            <tr class="transition-colors hover:bg-light-surface-container-low/40">
              <td class="px-4 py-3.5 font-mono text-mono-sm text-light-primary">TRX-0005</td>
              <td class="px-4 py-3.5 font-medium">Rafi Hidayat</td>
              <td class="px-4 py-3.5 text-light-on-surface-variant">Seragam &amp; Buku</td>
              <td class="px-4 py-3.5 text-light-outline tabular-nums">02 Des 2026</td>
              <td class="px-4 py-3.5 text-right font-mono text-mono-sm font-semibold tabular-nums">Rp550.000</td>
              <td class="px-4 py-3.5 text-light-on-surface-variant">Budi Santoso</td>
              <td class="px-4 py-3.5">
                <span class="inline-flex items-center rounded-full bg-success-surface px-2.5 py-0.5 font-label text-label-sm text-on-success-surface">Lunas</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

    <!-- 5. Perlu Perhatian (4 Item Aksi) -->
    <section aria-label="Perlu Perhatian" class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
      <div class="border-b border-light-outline-variant pb-4">
        <h2 class="font-headline text-headline-sm text-light-on-surface">Perlu Perhatian</h2>
        <p class="font-body text-body-sm text-light-outline">Daftar hal prioritas yang memerlukan tindak lanjut administrator atau bendahara</p>
      </div>

      <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
        <div class="flex items-start justify-between gap-3 rounded-md border border-light-outline-variant bg-light-surface-container-low/40 p-4">
          <div class="flex items-start gap-3">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-warning-surface text-on-warning-surface">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">fact_check</span>
            </span>
            <div>
              <p class="font-label text-label-lg text-light-on-surface">4 Pembayaran Menunggu Verifikasi</p>
              <p class="mt-0.5 font-body text-body-sm text-light-outline">Bukti transfer manual perlu validasi kasir.</p>
            </div>
          </div>
          <a href="#" onclick="showToast('Mengarahkan ke halaman verifikasi pembayaran...')" class="shrink-0 font-label text-label-md text-light-primary hover:underline">Tinjau →</a>
        </div>

        <div class="flex items-start justify-between gap-3 rounded-md border border-light-outline-variant bg-light-surface-container-low/40 p-4">
          <div class="flex items-start gap-3">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-warning-surface text-on-warning-surface">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">event_upcoming</span>
            </span>
            <div>
              <p class="font-label text-label-lg text-light-on-surface">28 Tagihan Mendekati Tenggat</p>
              <p class="mt-0.5 font-body text-body-sm text-light-outline">Jatuh tempo dalam 5 hari ke depan.</p>
            </div>
          </div>
          <a href="#" onclick="showToast('Mengarahkan ke daftar tagihan mendekati tenggat...')" class="shrink-0 font-label text-label-md text-light-primary hover:underline">Lihat →</a>
        </div>

        <div class="flex items-start justify-between gap-3 rounded-md border border-light-outline-variant bg-light-surface-container-low/40 p-4">
          <div class="flex items-start gap-3">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">help_center</span>
            </span>
            <div>
              <p class="font-label text-label-lg text-light-on-surface">6 Pertanyaan Chatbot Belum Terjawab</p>
              <p class="mt-0.5 font-body text-body-sm text-light-outline">Topik baru di luar basis pengetahuan FAQ.</p>
            </div>
          </div>
          <a href="#" onclick="showToast('Mengarahkan ke modul FAQ chatbot...')" class="shrink-0 font-label text-label-md text-light-primary hover:underline">Perbarui →</a>
        </div>

        <div class="flex items-start justify-between gap-3 rounded-md border border-light-outline-variant bg-light-surface-container-low/40 p-4">
          <div class="flex items-start gap-3">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-light-error-container text-light-on-error-container">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">sms_failed</span>
            </span>
            <div>
              <p class="font-label text-label-lg text-light-on-surface">3 Notifikasi Gagal Dikirim</p>
              <p class="mt-0.5 font-body text-body-sm text-light-outline">Nomor WhatsApp wali murid perlu diperbarui.</p>
            </div>
          </div>
          <a href="#" onclick="showToast('Mengarahkan ke log notifikasi gagal...')" class="shrink-0 font-label text-label-md text-light-primary hover:underline">Periksa →</a>
        </div>
      </div>
    </section>

    <!-- 6. Aktivitas Chatbot (2 Panel Terpisah) -->
    <section aria-label="Aktivitas Chatbot" class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
      <div class="flex flex-wrap items-center justify-between gap-3 border-b border-light-outline-variant pb-4">
        <div>
          <h2 class="font-headline text-headline-sm text-light-on-surface">Aktivitas Chatbot</h2>
          <p class="font-body text-body-sm text-light-outline">Pemantauan layanan informasi umum dan cek keuangan otomatis</p>
        </div>
        <a href="#" class="font-label text-label-md text-light-primary hover:underline">
          Lihat Statistik Chatbot →
        </a>
      </div>

      <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-2">
        <!-- Panel 1: Chatbot Informasi Umum -->
        <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
          <div class="flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5">
              <span class="flex h-9 w-9 items-center justify-center rounded-md bg-success-surface text-light-primary">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">smart_toy</span>
              </span>
              <div>
                <h3 class="font-label text-label-lg text-light-on-surface">Chatbot Informasi Umum</h3>
                <p class="font-body text-body-sm text-light-outline">FAQ sekolah, jadwal &amp; prosedur administrasi</p>
              </div>
            </div>
            <span class="rounded-full bg-success-surface px-2.5 py-0.5 font-label text-label-sm text-on-success-surface">Aktif</span>
          </div>

          <div class="mt-4 grid grid-cols-3 gap-3 border-t border-light-outline-variant pt-4">
            <div>
              <p class="font-body text-body-sm text-light-outline">Total Pertanyaan</p>
              <p class="mt-1 font-headline text-headline-sm text-light-on-surface tabular-nums">412</p>
            </div>
            <div>
              <p class="font-body text-body-sm text-light-outline">Terjawab Otomatis</p>
              <p class="mt-1 font-headline text-headline-sm text-light-primary tabular-nums">398</p>
            </div>
            <div>
              <p class="font-body text-body-sm text-light-outline">Belum Terjawab</p>
              <p class="mt-1 font-headline text-headline-sm text-light-on-surface tabular-nums">6</p>
            </div>
          </div>
          <p class="mt-3 font-body text-body-sm text-light-outline">
            Topik terpopuler: <span class="font-medium text-light-on-surface">Jadwal SPP, PPDB, Pengajuan Beasiswa</span>
          </p>
        </div>

        <!-- Panel 2: Chatbot Keuangan Siswa -->
        <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
          <div class="flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5">
              <span class="flex h-9 w-9 items-center justify-center rounded-md bg-success-surface text-light-primary">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">account_balance</span>
              </span>
              <div>
                <h3 class="font-label text-label-lg text-light-on-surface">Chatbot Keuangan Siswa</h3>
                <p class="font-body text-body-sm text-light-outline">Statistik agregat layanan cek tagihan wali murid</p>
              </div>
            </div>
            <span class="rounded-full bg-success-surface px-2.5 py-0.5 font-label text-label-sm text-on-success-surface">Aktif</span>
          </div>

          <div class="mt-4 grid grid-cols-3 gap-3 border-t border-light-outline-variant pt-4">
            <div>
              <p class="font-body text-body-sm text-light-outline">Cek Tagihan</p>
              <p class="mt-1 font-headline text-headline-sm text-light-on-surface tabular-nums">285</p>
            </div>
            <div>
              <p class="font-body text-body-sm text-light-outline">Status Pembayaran</p>
              <p class="mt-1 font-headline text-headline-sm text-light-primary tabular-nums">194</p>
            </div>
            <div>
              <p class="font-body text-body-sm text-light-outline">Rincian Tunggakan</p>
              <p class="mt-1 font-headline text-headline-sm text-light-on-surface tabular-nums">91</p>
            </div>
          </div>
          <p class="mt-3 font-body text-body-sm text-light-outline">
            Menampilkan statistik agregat layanan tanpa menampilkan data pribadi siswa.
          </p>
        </div>
      </div>
    </section>

    <!-- 7 & 8. Aktivitas Notifikasi & Aktivitas Sistem -->
    <section aria-label="Aktivitas Notifikasi dan Sistem" class="grid grid-cols-1 gap-6 xl:grid-cols-12">

      <!-- Aktivitas Notifikasi (Ringkasan 4 Metrik) -->
      <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 xl:col-span-5">
        <div class="flex items-center justify-between gap-2 border-b border-light-outline-variant pb-4">
          <div>
            <h2 class="font-headline text-headline-sm text-light-on-surface">Aktivitas Notifikasi</h2>
            <p class="font-body text-body-sm text-light-outline">Ringkasan pengiriman pengingat tagihan &amp; kwitansi</p>
          </div>
          <a href="#" class="shrink-0 font-label text-label-md text-light-primary hover:underline">
            Lihat Semua →
          </a>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-3.5">
          <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low/40 p-3.5">
            <p class="font-body text-body-sm text-light-outline">Total Terkirim</p>
            <p class="mt-1 font-headline text-headline-md text-light-on-surface tabular-nums">1.240</p>
          </div>
          <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low/40 p-3.5">
            <p class="font-body text-body-sm text-light-outline">Notifikasi Gagal</p>
            <p class="mt-1 font-headline text-headline-md text-light-error tabular-nums">3</p>
          </div>
          <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low/40 p-3.5">
            <p class="font-body text-body-sm text-light-outline">Notifikasi Otomatis</p>
            <p class="mt-1 font-headline text-headline-md text-light-primary tabular-nums">980</p>
          </div>
          <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low/40 p-3.5">
            <p class="font-body text-body-sm text-light-outline">Pengiriman Terakhir</p>
            <p class="mt-1 font-label text-label-lg text-light-on-surface tabular-nums">04 Des, 09:42</p>
          </div>
        </div>
      </div>

      <!-- Aktivitas Sistem (5 Item Bersih) -->
      <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 xl:col-span-7">
        <div class="flex items-center justify-between gap-2 border-b border-light-outline-variant pb-4">
          <div>
            <h2 class="font-headline text-headline-sm text-light-on-surface">Aktivitas Sistem</h2>
            <p class="font-body text-body-sm text-light-outline">Catatan aktivitas terbaru pengelola dan proses otomatis</p>
          </div>
          <a href="#" class="shrink-0 font-label text-label-md text-light-primary hover:underline">
            Lihat Log Aktivitas →
          </a>
        </div>

        <ul class="mt-3 divide-y divide-light-outline-variant">
          <li class="flex items-center justify-between gap-3 py-3">
            <div class="min-w-0">
              <p class="font-body text-body-md text-light-on-surface">
                <span class="font-semibold">Bendahara</span> memverifikasi pembayaran <span class="font-mono text-mono-sm text-light-primary">TRX-0001</span> (Ahmad Fauzan)
              </p>
            </div>
            <span class="shrink-0 font-mono text-mono-sm text-light-outline">5m lalu</span>
          </li>
          <li class="flex items-center justify-between gap-3 py-3">
            <div class="min-w-0">
              <p class="font-body text-body-md text-light-on-surface">
                <span class="font-semibold">Admin</span> menambahkan entri FAQ baru untuk topik SPP Semester Genap
              </p>
            </div>
            <span class="shrink-0 font-mono text-mono-sm text-light-outline">22m lalu</span>
          </li>
          <li class="flex items-center justify-between gap-3 py-3">
            <div class="min-w-0">
              <p class="font-body text-body-md text-light-on-surface">
                <span class="font-semibold">Petugas Keuangan</span> mencatat cicilan Uang Pangkal <span class="font-mono text-mono-sm text-light-primary">TRX-0002</span>
              </p>
            </div>
            <span class="shrink-0 font-mono text-mono-sm text-light-outline">1j lalu</span>
          </li>
          <li class="flex items-center justify-between gap-3 py-3">
            <div class="min-w-0">
              <p class="font-body text-body-md text-light-on-surface">
                <span class="font-semibold">Admin</span> memperbarui jadwal pengingat tunggakan WhatsApp otomatis
              </p>
            </div>
            <span class="shrink-0 font-mono text-mono-sm text-light-outline">3j lalu</span>
          </li>
          <li class="flex items-center justify-between gap-3 py-3">
            <div class="min-w-0">
              <p class="font-body text-body-md text-light-on-surface">
                <span class="font-semibold">Sistem</span> menyelesaikan sinkronisasi 38 transaksi Virtual Account Bank
              </p>
            </div>
            <span class="shrink-0 font-mono text-mono-sm text-light-outline">04 Des, 06:00</span>
          </li>
        </ul>
      </div>
    </section>
</div>
@endsection

@push('styles')
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@endpush

@push('scripts')
<script>
  document.addEventListener("DOMContentLoaded", function() {
    // 1. Sapaan Dinamis Berdasarkan Waktu
    (function updateDynamicGreeting() {
      const el = document.getElementById('dynamic-greeting');
      if (!el) return;
      const hour = new Date().getHours();
      let greet = 'Selamat Pagi';
      if (hour >= 11 && hour < 15) greet = 'Selamat Siang';
      else if (hour >= 15 && hour < 18) greet = 'Selamat Sore';
      else if (hour >= 18 || hour < 4) greet = 'Selamat Malam';
      el.textContent = greet + ', Administrator';
    })();

    // 2. Toast Feedback Helper
    let toastTimer = null;
    window.showToast = function(message) {
      const banner = document.getElementById('toast-banner');
      const msgEl = document.getElementById('toast-message');
      if (!banner || !msgEl) return;
      msgEl.textContent = message;
      banner.classList.remove('hidden');
      banner.classList.add('flex');
      clearTimeout(toastTimer);
      toastTimer = setTimeout(() => {
        banner.classList.add('hidden');
        banner.classList.remove('flex');
      }, 3200);
    };

    // 3. Chart.js — Grafik Pemasukan & Tagihan + Status Pembayaran
    const lineDatasets = {
      '7d': {
        labels: ['28 Nov', '29 Nov', '30 Nov', '01 Des', '02 Des', '03 Des', '04 Des'],
        pemasukan: [2800000, 1950000, 3100000, 4200000, 3650000, 2900000, 3250000],
        tagihan:   [3500000, 2400000, 3800000, 5100000, 4300000, 3400000, 3900000]
      },
      '30d': {
        labels: ['Mg 1', 'Mg 2', 'Mg 3', 'Mg 4'],
        pemasukan: [21500000, 26800000, 24200000, 26000000],
        tagihan:   [28000000, 32000000, 31500000, 33500000]
      },
      '12m': {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        pemasukan: [88000000, 92000000, 95000000, 91000000, 97000000, 89000000, 118000000, 104000000, 99000000, 102000000, 96500000, 98500000],
        tagihan:   [110000000, 112000000, 115000000, 114000000, 118000000, 110000000, 138000000, 125000000, 122000000, 124000000, 121000000, 125000000]
      }
    };

    const formatRupiah = (val) => 'Rp' + Number(val).toLocaleString('id-ID');

    let financeChart = null;
    let statusChart = null;

    if (window.Chart) {
      const lineCtx = document.getElementById('financeLineChart');
      if (lineCtx) {
        financeChart = new Chart(lineCtx, {
          type: 'line',
          data: {
            labels: lineDatasets['30d'].labels,
            datasets: [
              {
                label: 'Pemasukan',
                data: lineDatasets['30d'].pemasukan,
                borderColor: '#23845D',
                backgroundColor: 'rgba(35, 132, 93, 0.12)',
                borderWidth: 2.5,
                fill: true,
                tension: 0.35,
                pointRadius: 4,
                pointBackgroundColor: '#23845D'
              },
              {
                label: 'Tagihan',
                data: lineDatasets['30d'].tagihan,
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
              tooltip: {
                callbacks: {
                  label: (ctx) => ctx.dataset.label + ': ' + formatRupiah(ctx.parsed.y)
                }
              }
            },
            scales: {
              y: {
                beginAtZero: true,
                grid: { color: '#E2E8F0' },
                ticks: {
                  font: { family: 'Instrument Sans', size: 11 },
                  callback: (val) => 'Rp' + (val / 1000000).toLocaleString('id-ID') + ' Jt'
                }
              },
              x: {
                grid: { display: false },
                ticks: { font: { family: 'Instrument Sans', size: 11 } }
              }
            }
          }
        });
      }

      const doughnutCtx = document.getElementById('statusDoughnutChart');
      if (doughnutCtx) {
        statusChart = new Chart(doughnutCtx, {
          type: 'doughnut',
          data: {
            labels: ['Lunas', 'Dibayar Sebagian', 'Belum Lunas'],
            datasets: [{
              data: [840, 210, 150],
              backgroundColor: ['#23845D', '#D97706', '#DC2626'],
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
              tooltip: {
                callbacks: {
                  label: (ctx) => ctx.label + ': ' + ctx.parsed.toLocaleString('id-ID') + ' tagihan'
                }
              }
            }
          });
      }
    }

    // Tab rentang grafik (7 Hari / 30 Hari / 12 Bulan)
    document.querySelectorAll('.chart-range-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        const range = btn.getAttribute('data-chart-range');
        document.querySelectorAll('.chart-range-btn').forEach((b) => {
          b.classList.remove('bg-light-surface-container-lowest', 'text-light-primary', 'shadow-2xs');
          b.classList.add('text-light-outline');
        });
        btn.classList.add('bg-light-surface-container-lowest', 'text-light-primary', 'shadow-2xs');
        btn.classList.remove('text-light-outline');

        if (financeChart && lineDatasets[range]) {
          financeChart.data.labels = lineDatasets[range].labels;
          financeChart.data.datasets[0].data = lineDatasets[range].pemasukan;
          financeChart.data.datasets[1].data = lineDatasets[range].tagihan;
          financeChart.update();
        }
      });
    });

    // 4. Filter Periode Fungsional (Header)
    const periodStats = {
      today: {
        tagihan: 'Rp4.800.000', tagihanSub: '32 tagihan hari ini',
        pembayaran: 'Rp3.250.000', pembayaranSub: '67,7% realisasi hari ini',
        tunggakan: 'Rp1.550.000', tunggakanSub: '32,3% belum lunas',
        hariIni: 'Rp3.250.000', hariIniSub: '12 transaksi masuk hari ini',
        counts: [21, 6, 5], siswa: '11 Siswa'
      },
      '7d': {
        tagihan: 'Rp31.200.000', tagihanSub: '295 tagihan 7 hari terakhir',
        pembayaran: 'Rp24.600.000', pembayaranSub: '78,8% realisasi 7 hari',
        tunggakan: 'Rp6.600.000', tunggakanSub: '21,2% belum lunas',
        hariIni: 'Rp3.250.000', hariIniSub: '12 transaksi masuk hari ini',
        counts: [210, 52, 33], siswa: '42 Siswa'
      },
      month: {
        tagihan: 'Rp125.000.000', tagihanSub: '1.200 tagihan periode ini',
        pembayaran: 'Rp98.500.000', pembayaranSub: '78,8% realisasi penerimaan',
        tunggakan: 'Rp26.500.000', tunggakanSub: '21,2% belum lunas',
        hariIni: 'Rp3.250.000', hariIniSub: '12 transaksi masuk hari ini',
        counts: [840, 210, 150], siswa: '118 Siswa'
      },
      year: {
        tagihan: 'Rp1.420.000.000', tagihanSub: '13.840 tagihan tahun ajaran',
        pembayaran: 'Rp1.318.000.000', pembayaranSub: '92,8% realisasi tahunan',
        tunggakan: 'Rp102.000.000', tunggakanSub: '7,2% belum lunas',
        hariIni: 'Rp3.250.000', hariIniSub: '12 transaksi masuk hari ini',
        counts: [12150, 1080, 610], siswa: '164 Siswa'
      },
      custom: {
        tagihan: 'Rp18.900.000', tagihanSub: '185 tagihan rentang dipilih',
        pembayaran: 'Rp14.750.000', pembayaranSub: '78,0% realisasi rentang',
        tunggakan: 'Rp4.150.000', tunggakanSub: '22,0% belum lunas',
        hariIni: 'Rp3.250.000', hariIniSub: '12 transaksi masuk hari ini',
        counts: [132, 31, 22], siswa: '29 Siswa'
      }
    };

    const periodSelect = document.getElementById('period-filter');
    const customRangeEl = document.getElementById('custom-date-range');
    if (periodSelect) {
      periodSelect.addEventListener('change', () => {
        const key = periodSelect.value;
        if (customRangeEl) {
          customRangeEl.classList.toggle('hidden', key !== 'custom');
          customRangeEl.classList.toggle('flex', key === 'custom');
        }
        const d = periodStats[key] || periodStats.month;
        document.getElementById('kpi-tagihan').textContent = d.tagihan;
        document.getElementById('kpi-tagihan-sub').textContent = d.tagihanSub;
        document.getElementById('kpi-pembayaran').textContent = d.pembayaran;
        document.getElementById('kpi-pembayaran-sub').textContent = d.pembayaranSub;
        document.getElementById('kpi-tunggakan').textContent = d.tunggakan;
        document.getElementById('kpi-tunggakan-sub').textContent = d.tunggakanSub;
        document.getElementById('kpi-hari-ini').textContent = d.hariIni;
        document.getElementById('kpi-hari-ini-sub').textContent = d.hariIniSub;

        const [lunas, sebagian, belum] = d.counts;
        const total = lunas + sebagian + belum;
        const pct = (n) => ((n / total) * 100).toFixed(1).replace('.', ',') + '%';
        document.getElementById('doughnut-total').textContent = total.toLocaleString('id-ID');
        document.getElementById('legend-lunas').textContent = lunas.toLocaleString('id-ID') + ' tagihan (' + pct(lunas) + ')';
        document.getElementById('legend-sebagian').textContent = sebagian.toLocaleString('id-ID') + ' tagihan (' + pct(sebagian) + ')';
        document.getElementById('legend-belum').textContent = belum.toLocaleString('id-ID') + ' tagihan (' + pct(belum) + ')';

        document.getElementById('sum-lunas').textContent = lunas.toLocaleString('id-ID') + ' Tagihan';
        document.getElementById('sum-sebagian').textContent = sebagian.toLocaleString('id-ID') + ' Tagihan';
        document.getElementById('sum-belum').textContent = belum.toLocaleString('id-ID') + ' Tagihan';
        document.getElementById('sum-siswa').textContent = d.siswa;

        if (statusChart) {
          statusChart.data.datasets[0].data = d.counts;
          statusChart.update();
        }
      });
    }

    // 5. Sidebar Accordion Toggle & Active Submenu
    document.querySelectorAll('.sidebar-menu-toggle').forEach((btn) => {
      btn.addEventListener('click', () => {
        const targetId = btn.getAttribute('data-sidebar-menu');
        const submenu = document.getElementById(targetId);
        const chevron = btn.querySelector('.sidebar-chevron');
        const isOpen = btn.getAttribute('aria-expanded') === 'true';
        btn.setAttribute('aria-expanded', String(!isOpen));
        if (submenu) submenu.classList.toggle('hidden', isOpen);
        if (chevron) chevron.classList.toggle('rotate-180', !isOpen);
      });
    });

    document.querySelectorAll('.sidebar-sublink').forEach((link) => {
      link.addEventListener('click', () => {
        document.querySelectorAll('.sidebar-sublink').forEach((el) => {
          el.classList.remove('bg-emerald-800/80', 'text-white', 'font-semibold');
          el.classList.add('text-emerald-200/85');
        });
        link.classList.add('bg-emerald-800/80', 'text-white', 'font-semibold');
        link.classList.remove('text-emerald-200/85');
      });
    });
  });
</script>
@endpush