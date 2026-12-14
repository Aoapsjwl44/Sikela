@extends('layouts.admin.admin')

@section('title', 'Laporan Tunggakan - SIKELA')

@section('content')
<main class="flex-1 space-y-6 px-4 py-6 pb-24 sm:px-6 lg:px-8">
  <div class="flex flex-wrap items-start justify-between gap-4">
    <div>
      <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-label-sm text-light-outline">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
        <span>/</span><span>Laporan</span><span>/</span><span class="text-light-primary">Laporan Tunggakan</span>
      </nav>
      <h2 class="mt-1 font-headline text-headline-md tracking-tight text-light-on-surface">Laporan Tunggakan</h2>
      <p class="mt-1 font-body text-body-sm text-light-outline">Indikasi tunggakan SPP siswa aktif berdasarkan transaksi yang tercatat.</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
      <a href="{{ route('admin.laporan.tunggakan.export', request()->query()) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 font-label text-label-md text-slate-700 hover:bg-slate-50">Export CSV</a>
      <a href="{{ route('admin.laporan.tunggakan', array_merge(request()->query(), ['print' => 1])) }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg bg-emerald-700 px-4 py-2.5 font-label text-label-md text-white hover:bg-emerald-800">Cetak</a>
    </div>
  </div>

  <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
    <article class="rounded-xl border border-amber-200/70 bg-amber-50/50 p-5"><p class="font-label text-label-md text-amber-800/80">Estimasi Total Tunggakan</p><p class="mt-3 font-headline text-headline-lg tracking-tight text-amber-950 tabular-nums">Rp {{ number_format($summary['total_nominal'],0,',','.') }}</p><p class="mt-2 font-body text-body-sm text-amber-800/70">Acuan nominal SPP per tingkat.</p></article>
    <article class="rounded-xl border border-slate-200 bg-white p-5"><p class="font-label text-label-md text-slate-500">Jumlah Item Tunggakan</p><p class="mt-3 font-headline text-headline-lg tracking-tight text-slate-900 tabular-nums">{{ number_format($summary['jumlah_tunggakan']) }}</p><p class="mt-2 font-body text-body-sm text-slate-500">Siswa × bulan belum tercatat lunas/verifikasi.</p></article>
    <article class="rounded-xl border border-slate-200 bg-white p-5"><p class="font-label text-label-md text-slate-500">Siswa Menunggak</p><p class="mt-3 font-headline text-headline-lg tracking-tight text-slate-900 tabular-nums">{{ number_format($summary['jumlah_siswa_menunggak']) }}</p><p class="mt-2 font-body text-body-sm text-slate-500">Siswa aktif dengan minimal 1 tunggakan.</p></article>
  </section>

  <section class="rounded-xl border border-slate-200 bg-white shadow-sm shadow-slate-200/40">
    <div class="border-b border-slate-200 px-5 py-4">
      <form method="GET" action="{{ route('admin.laporan.tunggakan') }}" class="grid grid-cols-1 gap-3 md:grid-cols-12">
        <div class="md:col-span-3"><label class="block font-label text-label-sm text-slate-500">Tahun Ajaran</label><select name="tahun_ajaran_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm"><option value="">Semua</option>@foreach($tahunAjarans as $ta)<option value="{{ $ta->id }}" {{ (string)($filters['tahun_ajaran_id'] ?? '')===(string)$ta->id?'selected':'' }}>{{ $ta->tahun }}</option>@endforeach</select></div>
        <div class="md:col-span-3"><label class="block font-label text-label-sm text-slate-500">Kelas</label><select name="kelas_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm"><option value="">Semua kelas</option>@foreach($kelasList as $k)<option value="{{ $k->id }}" {{ (string)($filters['kelas_id'] ?? '')===(string)$k->id?'selected':'' }}>{{ $k->nama_kelas }} ({{ $k->tingkat_kelas }})</option>@endforeach</select></div>
        <div class="md:col-span-2"><label class="block font-label text-label-sm text-slate-500">Bulan</label><select name="bulan_saat_bayar" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm"><option value="">Semua bulan</option>@foreach($bulanList as $b)<option value="{{ $b }}" {{ ($filters['bulan_saat_bayar'] ?? '')===$b?'selected':'' }}>{{ ucfirst($b) }}</option>@endforeach</select></div>
        <div class="md:col-span-2"><label class="block font-label text-label-sm text-slate-500">Cari Siswa</label><input type="text" name="q" value="{{ $filters['q'] ?? '' }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm" placeholder="Nama/NIS"></div>
        <div class="md:col-span-2 flex items-end gap-2"><button type="submit" class="inline-flex w-full items-center justify-center rounded-lg bg-slate-900 px-3 py-2.5 font-label text-label-sm text-white hover:bg-slate-800">Filter</button></div>
      </form>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full min-w-[920px] border-collapse text-left">
        <thead><tr class="border-b border-slate-200 bg-slate-50/80 font-label text-label-sm uppercase tracking-[0.06em] text-slate-500"><th class="px-5 py-3.5">Siswa</th><th class="px-5 py-3.5">Kelas</th><th class="px-5 py-3.5">Bulan</th><th class="px-5 py-3.5">Tahun Ajaran</th><th class="px-5 py-3.5 text-right">Nominal Acuan</th><th class="px-5 py-3.5">Status</th></tr></thead>
        <tbody class="divide-y divide-slate-200 font-body text-body-sm">
          @forelse($items as $r)
            <tr class="hover:bg-slate-50/70">
              <td class="px-5 py-4"><p class="font-medium text-slate-900">{{ $r['nama'] }}</p><p class="mt-0.5 text-xs text-slate-500">NIS {{ $r['nis'] ?? '-' }}</p></td>
              <td class="px-5 py-4 text-slate-700">{{ $r['kelas'] }}</td>
              <td class="px-5 py-4 capitalize text-slate-700">{{ $r['bulan'] }}</td>
              <td class="px-5 py-4 text-slate-600">{{ $r['tahun_ajaran'] }}</td>
              <td class="px-5 py-4 text-right font-mono tabular-nums text-slate-900">Rp {{ number_format((float)$r['nominal'],0,',','.') }}</td>
              <td class="px-5 py-4"><span class="inline-flex rounded-full bg-amber-50 px-2.5 py-1 font-label text-label-sm text-amber-700 ring-1 ring-amber-200">{{ $r['status'] }}</span></td>
            </tr>
          @empty
            <tr><td colspan="6" class="px-5 py-14 text-center"><p class="font-label text-label-lg text-slate-800">Tidak ada indikasi tunggakan</p><p class="mt-1 font-body text-body-sm text-slate-500">Tidak ada data untuk filter ini.</p></td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 px-5 py-4">
      <p class="font-body text-body-sm text-slate-500">Menampilkan {{ $items->count() }} dari {{ $total }} data (halaman {{ $page }} / {{ $lastPage }}).</p>
      <div class="flex items-center gap-2">
        @php
          $q = request()->query();
        @endphp
        <a href="{{ route('admin.laporan.tunggakan', array_merge($q, ['page' => max(1, $page-1)])) }}" class="rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-label-sm text-slate-700 hover:bg-slate-50 {{ $page <= 1 ? 'pointer-events-none opacity-50' : '' }}">Sebelumnya</a>
        <a href="{{ route('admin.laporan.tunggakan', array_merge($q, ['page' => min($lastPage, $page+1)])) }}" class="rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-label-sm text-slate-700 hover:bg-slate-50 {{ $page >= $lastPage ? 'pointer-events-none opacity-50' : '' }}">Berikutnya</a>
      </div>
    </div>
  </section>

  @if(count($perKelas) > 0)
  <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/40">
    <h3 class="font-headline text-title-lg text-slate-900">Rekap per Kelas</h3>
    <div class="mt-4 overflow-x-auto">
      <table class="w-full min-w-[420px] border-collapse text-left">
        <thead><tr class="border-b border-slate-200 font-label text-label-sm uppercase tracking-[0.06em] text-slate-500"><th class="px-3 py-3">Kelas</th><th class="px-3 py-3 text-right">Item Tunggakan</th><th class="px-3 py-3 text-right">Total Nominal</th></tr></thead>
        <tbody class="divide-y divide-slate-200 font-body text-body-sm">
          @foreach($perKelas as $k)
            <tr><td class="px-3 py-3 text-slate-800">{{ $k['kelas'] }}</td><td class="px-3 py-3 text-right tabular-nums text-slate-600">{{ $k['jumlah'] }}</td><td class="px-3 py-3 text-right font-mono tabular-nums text-slate-900">Rp {{ number_format((float)$k['total'],0,',','.') }}</td></tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>
  @endif
</main>
@endsection
