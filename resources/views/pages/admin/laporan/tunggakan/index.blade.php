@extends('layouts.admin.admin')

@section('title', 'Laporan Tunggakan - SIKELA')
@section('page_title', 'Laporan Tunggakan')
@section('page_subtitle', 'Indikasi tunggakan SPP siswa aktif berdasarkan transaksi yang tercatat.')

@section('content')
<div class="space-y-4 pb-4">
  <div class="flex flex-wrap items-start justify-between gap-4">
    <div class="flex items-start gap-4">
      <div class="mt-1 hidden h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-700 ring-1 ring-amber-100 sm:flex">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      </div>
      <div>
        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">
          <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
          <span>/</span><span>Laporan</span><span>/</span><span class="text-light-primary">Laporan Tunggakan</span>
        </nav>
        <h2 class="mt-1 font-headline text-[20px] font-semibold leading-7 tracking-tight text-light-on-surface">Laporan Tunggakan</h2>
        <p class="mt-1 font-body text-[12px] text-light-outline">Indikasi tunggakan SPP siswa aktif berdasarkan transaksi yang tercatat.</p>
      </div>
    </div>
    <div class="flex flex-wrap items-center gap-2">
      <a href="{{ route('admin.laporan.tunggakan.export.excel', request()->query()) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
        <svg class="h-4 w-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 12L12 16.5m0 0L16.5 12M12 16.5V3"/></svg>
        <span>Export Excel</span>
      </a>
      <a href="{{ route('admin.laporan.tunggakan.export.pdf', request()->query()) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
        <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
        <span>Export PDF</span>
      </a>
      <a href="{{ route('admin.laporan.tunggakan', array_merge(request()->query(), ['print' => 1])) }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg bg-emerald-700 px-3 py-2 font-label text-[12px] text-white shadow-sm transition hover:bg-emerald-800">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659"/></svg>
        <span>Cetak</span>
      </a>
    </div>
  </div>

  <section class="grid grid-cols-1 gap-3 md:grid-cols-3">
    <article class="rounded-lg border border-amber-200/70 bg-amber-50/40 p-4 shadow-sm shadow-amber-100/40"><p class="font-label text-[12px] text-amber-800/80">Estimasi Total Tunggakan</p><p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-amber-950 tabular-nums">Rp {{ number_format($summary['total_nominal'],0,',','.') }}</p><p class="mt-1.5 font-body text-[12px] text-amber-800/70">Acuan nominal SPP per tingkat.</p></article>
    <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40"><p class="font-label text-[12px] text-light-outline">Jumlah Item Tunggakan</p><p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">{{ number_format($summary['jumlah_tunggakan']) }}</p><p class="mt-1.5 font-body text-[12px] text-light-outline">Siswa ? bulan belum tercatat lunas/verifikasi.</p></article>
    <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40"><p class="font-label text-[12px] text-light-outline">Siswa Menunggak</p><p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">{{ number_format($summary['jumlah_siswa_menunggak']) }}</p><p class="mt-1.5 font-body text-[12px] text-light-outline">Siswa aktif dengan minimal 1 tunggakan.</p></article>
  </section>

  <section class="rounded-lg border border-light-outline-variant bg-white shadow-sm shadow-slate-200/40">
    <div class="border-b border-light-outline-variant px-4 py-3">
      <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
          <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Data Laporan Tunggakan</h3>
          <p class="mt-0.5 font-body text-[12px] text-light-outline">Filter berdasarkan tahun ajaran, kelas, bulan, atau nama siswa.</p>
        </div>
      </div>
      <form method="GET" action="{{ route('admin.laporan.tunggakan') }}" class="mt-4 grid grid-cols-1 gap-3 md:grid-cols-12">
        <div class="md:col-span-3"><label class="block font-label text-[11px] text-slate-500">Tahun Ajaran</label><select name="tahun_ajaran_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15"><option value="">Semua</option>@foreach($tahunAjarans as $ta)<option value="{{ $ta->id }}" {{ (string)($filters['tahun_ajaran_id'] ?? '')===(string)$ta->id?'selected':'' }}>{{ $ta->tahun }}</option>@endforeach</select></div>
        <div class="md:col-span-3"><label class="block font-label text-[11px] text-slate-500">Kelas</label><select name="kelas_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15"><option value="">Semua kelas</option>@foreach($kelasList as $k)<option value="{{ $k->id }}" {{ (string)($filters['kelas_id'] ?? '')===(string)$k->id?'selected':'' }}>{{ $k->nama_kelas }} ({{ $k->tingkat_kelas }})</option>@endforeach</select></div>
        <div class="md:col-span-2"><label class="block font-label text-[11px] text-slate-500">Bulan</label><select name="bulan_saat_bayar" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15"><option value="">Semua bulan</option>@foreach($bulanList as $b)<option value="{{ $b }}" {{ ($filters['bulan_saat_bayar'] ?? '')===$b?'selected':'' }}>{{ ucfirst($b) }}</option>@endforeach</select></div>
        <div class="md:col-span-2"><label class="block font-label text-[11px] text-slate-500">Cari Siswa</label><input type="text" name="q" value="{{ $filters['q'] ?? '' }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15" placeholder="Nama/NIS"></div>
        <div class="md:col-span-2 flex items-end gap-2">
          <button type="submit" class="inline-flex w-full items-center justify-center rounded-lg bg-slate-900 px-3 py-2 font-label text-[12px] text-white hover:bg-slate-800">Terapkan</button>
          <a href="{{ route('admin.laporan.tunggakan') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 hover:bg-slate-50">Reset</a>
        </div>
      </form>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full min-w-[920px] border-collapse text-left">
        <thead><tr class="border-b border-light-outline-variant bg-slate-50/80 font-label text-[11px] uppercase tracking-[0.06em] text-light-outline"><th class="px-3 py-2.5">Siswa</th><th class="px-3 py-2.5">Kelas</th><th class="px-3 py-2.5">Bulan</th><th class="px-3 py-2.5">Tahun Ajaran</th><th class="px-3 py-2.5 text-right">Nominal Acuan</th><th class="px-3 py-2.5">Status</th></tr></thead>
        <tbody class="divide-y divide-light-outline-variant font-body text-[12px]">
          @forelse($items as $r)
            <tr class="hover:bg-slate-50/70">
              <td class="px-4 py-3"><p class="font-medium text-slate-900">{{ $r['nama'] }}</p><p class="mt-0.5 text-xs text-slate-500">NIS {{ $r['nis'] ?? '-' }}</p></td>
              <td class="px-4 py-3 text-slate-700">{{ $r['kelas'] }}</td>
              <td class="px-4 py-3 capitalize text-slate-700">{{ $r['bulan'] }}</td>
              <td class="px-4 py-3 text-slate-600">{{ $r['tahun_ajaran'] }}</td>
              <td class="px-4 py-3 text-right font-mono tabular-nums text-slate-900">Rp {{ number_format((float)$r['nominal'],0,',','.') }}</td>
              <td class="px-4 py-3"><span class="inline-flex rounded-full bg-amber-50 px-2.5 py-1 font-label text-[11px] text-amber-700 ring-1 ring-amber-200">{{ $r['status'] }}</span></td>
            </tr>
          @empty
            <tr><td colspan="6" class="px-4 py-10 text-center"><p class="font-label text-[13px] text-slate-800">Tidak ada indikasi tunggakan</p><p class="mt-1 font-body text-[12px] text-slate-500">Tidak ada data untuk filter ini.</p></td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-light-outline-variant px-4 py-3">
      <p class="font-body text-[12px] text-slate-500">Menampilkan {{ $items->count() }} dari {{ $total }} data (halaman {{ $page }} / {{ $lastPage }}).</p>
      <div class="flex items-center gap-2">
        @php $q = request()->query(); @endphp
        <a href="{{ route('admin.laporan.tunggakan', array_merge($q, ['page' => max(1, $page-1)])) }}" class="rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[11px] text-slate-700 hover:bg-slate-50 {{ $page <= 1 ? 'pointer-events-none opacity-50' : '' }}">Sebelumnya</a>
        <a href="{{ route('admin.laporan.tunggakan', array_merge($q, ['page' => min($lastPage, $page+1)])) }}" class="rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[11px] text-slate-700 hover:bg-slate-50 {{ $page >= $lastPage ? 'pointer-events-none opacity-50' : '' }}">Berikutnya</a>
      </div>
    </div>
  </section>

  @if(count($perKelas) > 0)
  <section class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
    <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Rekap per Kelas</h3>
    <p class="mt-0.5 font-body text-[12px] text-light-outline">Ringkasan jumlah item tunggakan dan nominal per kelas.</p>
    <div class="mt-4 overflow-x-auto">
      <table class="w-full min-w-[420px] border-collapse text-left">
        <thead><tr class="border-b border-light-outline-variant bg-slate-50/80 font-label text-[11px] uppercase tracking-[0.06em] text-light-outline"><th class="px-3 py-2.5">Kelas</th><th class="px-3 py-2.5 text-right">Item Tunggakan</th><th class="px-3 py-2.5 text-right">Total Nominal</th></tr></thead>
        <tbody class="divide-y divide-light-outline-variant font-body text-[12px]">
          @foreach($perKelas as $k)
            <tr class="hover:bg-slate-50/70"><td class="px-3 py-3 text-slate-800">{{ $k['kelas'] }}</td><td class="px-3 py-3 text-right tabular-nums text-slate-600">{{ $k['jumlah'] }}</td><td class="px-3 py-3 text-right font-mono tabular-nums text-slate-900">Rp {{ number_format((float)$k['total'],0,',','.') }}</td></tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>
  @endif
</div>
@endsection
