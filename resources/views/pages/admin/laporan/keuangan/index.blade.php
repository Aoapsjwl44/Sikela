@extends('layouts.admin.admin')

@section('title', 'Laporan Pemasukan - SIKELA')
@section('page_title', 'Laporan Pemasukan')
@section('page_subtitle', 'Rekap pemasukan dari data kas bendahara.')

@section('content')
<div class="space-y-4 pb-4">
  <div class="flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between">
    <div class="flex min-w-0 flex-1 items-start gap-4">
      <div class="mt-1 hidden h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100 sm:flex">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15a2.25 2.25 0 012.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/></svg>
      </div>
      <div>
        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">
          <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
          <span>/</span><span>Laporan</span><span>/</span><span class="text-light-primary">Laporan Pemasukan</span>
        </nav>
        <h2 class="mt-1 font-headline text-[20px] font-semibold leading-7 tracking-tight text-light-on-surface">Laporan Pemasukan</h2>
        <p class="mt-1 font-body text-[12px] text-light-outline">Rekap pemasukan yang diambil langsung dari data kas bendahara.</p>
      </div>
    </div>
    <div class="flex flex-wrap items-center gap-2 lg:flex-nowrap lg:shrink-0">
      @php
        $taQuery = array_filter([
          'q' => $normalized['q'] ?? request('q'),
          'tahun_ajaran_id' => $normalized['tahun_ajaran_id'] ?? request('tahun_ajaran_id'),
          'periode' => $normalized['periode'] ?? request('periode'),
        ], fn($v)=>$v!==null && $v!=='');
      @endphp
      <a href="{{ route('admin.laporan.keuangan.export.excel', $taQuery) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
        <svg class="h-4 w-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 12L12 16.5m0 0L16.5 12M12 16.5V3"/></svg>
        <span>Export Excel</span>
      </a>
      <a href="{{ route('admin.laporan.keuangan.export.pdf', $taQuery) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
        <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
        <span>Export PDF</span>
      </a>
      <a href="{{ route('admin.laporan.keuangan', array_filter(array_merge($taQuery, ['print' => 1]), fn($v)=>$v!==null && $v!=='')) }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg bg-emerald-700 px-3 py-2 font-label text-[12px] text-white shadow-sm transition hover:bg-emerald-800">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659"/></svg>
        <span>Cetak</span>
      </a>
    </div>
  </div>

  <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
    <article class="rounded-lg border border-emerald-200/70 bg-emerald-50/40 p-4 shadow-sm shadow-emerald-100/40"><p class="font-label text-[12px] text-emerald-800/80">Total Pemasukan</p><p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-emerald-950 tabular-nums">Rp {{ number_format($summary['total'], 0, ',', '.') }}</p><p class="mt-1.5 font-body text-[12px] text-emerald-800/70">Periode {{ $summary['start'] ? $summary['start']->format('d M Y') . ' - ' . $summary['end']->format('d M Y') : 'Semua tanggal' }}</p></article>
    <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40"><p class="font-label text-[12px] text-light-outline">Jumlah Transaksi</p><p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">{{ number_format($summary['count']) }}</p><p class="mt-1.5 font-body text-[12px] text-light-outline">Data pemasukan pada filter aktif.</p></article>
    <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40"><p class="font-label text-[12px] text-light-outline">Rata-rata Nominal</p><p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">Rp {{ number_format($summary['avg'], 0, ',', '.') }}</p><p class="mt-1.5 font-body text-[12px] text-light-outline">Rata-rata per transaksi pemasukan.</p></article>
    <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40"><p class="font-label text-[12px] text-light-outline">Sumber Data</p><p class="mt-3 font-label text-[13px] font-semibold text-light-on-surface">Kas Bendahara</p><p class="mt-1.5 font-body text-[12px] text-light-outline">Diambil dari tabel kas (pemasukan).</p></article>
  </section>

  <section class="rounded-lg border border-light-outline-variant bg-white shadow-sm shadow-slate-200/40" id="laporan-pemasukan-section">
    <div class="border-b border-light-outline-variant px-4 py-3">
      <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
          <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Data Laporan Pemasukan</h3>
          <p class="mt-0.5 font-body text-[12px] text-light-outline">Cari berdasarkan kode transaksi atau keterangan.</p>
        </div>
      </div>
      <form method="GET" action="{{ route('admin.laporan.keuangan') }}" class="mt-4 grid grid-cols-1 gap-2 sm:grid-cols-2 xl:grid-cols-12">
        <input type="hidden" name="per_page" value="{{ $perPage }}">
        <div class="xl:col-span-5">
          <div class="relative">
            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></span>
            <input type="text" name="q" value="{{ $normalized['q'] ?? '' }}" data-laporan-search="1" autocomplete="off" class="h-10 w-full rounded-lg border border-slate-300 bg-white py-0 pl-9 pr-3 font-body text-[12px] leading-normal text-slate-700 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15" placeholder="Cari kode transaksi atau keterangan...">
          </div>
        </div>
        <div class="xl:col-span-3">
          <select name="tahun_ajaran_id" class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 py-0 font-body text-[12px] leading-normal text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
            <option value="" @selected(empty($normalized['tahun_ajaran_id']))>Semua Tahun Ajaran</option>
            @foreach($tahunAjarans as $ta)
              <option value="{{ $ta->id }}" @selected((string)($normalized['tahun_ajaran_id'] ?? '') === (string)$ta->id)>{{ $ta->tahun }}{{ $ta->is_active ? ' (Aktif)' : '' }}</option>
            @endforeach
          </select>
        </div>
        <div class="xl:col-span-2">
          <select name="periode" class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 py-0 font-body text-[12px] leading-normal text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
            <option value="semua" @selected(($normalized['periode'] ?? 'semua') === 'semua')>Semua Periode</option>
            <option value="hari_ini" @selected(($normalized['periode'] ?? '') === 'hari_ini')>Hari Ini</option>
            <option value="bulan_ini" @selected(($normalized['periode'] ?? '') === 'bulan_ini')>Bulan Ini</option>
            <option value="tahun_ini" @selected(($normalized['periode'] ?? '') === 'tahun_ini')>Tahun Ini</option>
          </select>
        </div>
        <div class="xl:col-span-2">
          <a href="{{ route('admin.laporan.keuangan') }}" class="inline-flex h-10 w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-3 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">Reset Filter</a>
        </div>
      </form>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full min-w-[860px] border-collapse text-left">
        <thead>
          <tr class="border-b border-light-outline-variant bg-slate-50/80 font-label text-[11px] uppercase tracking-[0.06em] text-light-outline">
            <th class="px-4 py-3 w-14">No</th>
            <th class="px-4 py-3">Kode Transaksi</th>
            <th class="px-4 py-3">Tanggal</th>
            <th class="px-4 py-3">Keterangan</th>
            <th class="px-4 py-3 text-right">Nominal</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant font-body text-[12px]">
          @forelse($rows as $row)
            <tr class="hover:bg-slate-50/70">
              <td class="px-4 py-3 tabular-nums text-light-outline">{{ $rows->firstItem() + $loop->index }}</td>
              <td class="px-4 py-3 whitespace-nowrap font-mono text-[12px] text-slate-700">{{ $row->kode_transaksi ?? '-' }}</td>
              <td class="px-4 py-3 whitespace-nowrap text-light-outline">{{ $row->tanggal_transaksi ? \Carbon\Carbon::parse($row->tanggal_transaksi)->format('d M Y') : '-' }}</td>
              <td class="px-4 py-3 text-light-on-surface">{{ $row->keterangan ?? '-' }}</td>
              <td class="px-4 py-3 whitespace-nowrap text-right font-label text-[12px] font-semibold tabular-nums text-emerald-700">Rp {{ number_format((float) $row->nominal, 0, ',', '.') }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="px-4 py-10 text-center">
                <p class="font-label text-[13px] text-light-on-surface">Belum ada data pemasukan</p>
                <p class="mt-1 font-body text-[12px] text-light-outline">Data pemasukan dari kas bendahara akan tampil di sini.</p>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @include('pages.admin.partials.pagination', ['paginator' => $rows, 'perPage' => $perPage, 'perPageOptions' => $perPageOptions])
  </section>

  <section class="rounded-lg border border-light-outline-variant bg-white shadow-sm shadow-slate-200/40">
    <div class="flex flex-wrap items-start justify-between gap-3 border-b border-light-outline-variant px-4 py-3">
      <div>
        <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Pemasukan & Pengeluaran Umum</h3>
        <p class="mt-0.5 font-body text-[12px] text-light-outline">Data kas umum yang dicatat Bendahara.</p>
      </div>
      <div class="flex gap-2">
        <span class="rounded-lg bg-emerald-50 px-3 py-2 font-label text-[11px] text-emerald-700">Pemasukan Rp {{ number_format($kasUmumSummary['pemasukan'] ?? 0, 0, ',', '.') }}</span>
        <span class="rounded-lg bg-rose-50 px-3 py-2 font-label text-[11px] text-rose-700">Pengeluaran Rp {{ number_format($kasUmumSummary['pengeluaran'] ?? 0, 0, ',', '.') }}</span>
      </div>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full min-w-[900px] border-collapse text-left">
        <thead>
          <tr class="border-b border-light-outline-variant bg-slate-50/80 font-label text-[11px] uppercase tracking-[0.06em] text-light-outline">
            <th class="px-3 py-2.5">Kode</th>
            <th class="px-3 py-2.5">Jenis</th>
            <th class="px-3 py-2.5">Tanggal</th>
            <th class="px-3 py-2.5">Keterangan</th>
            <th class="px-3 py-2.5 text-right">Nominal</th>
            <th class="px-3 py-2.5">Dicatat Oleh</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant font-body text-[12px]">
          @forelse($kasUmumRows as $kas)
            <tr class="hover:bg-slate-50/70">
              <td class="px-4 py-3 font-mono text-[12px] text-slate-700">{{ $kas->kode_transaksi ?: ($kas->kode_transaki ?? '-') }}</td>
              <td class="px-4 py-3">
                <span class="inline-flex rounded-full px-2.5 py-1 font-label text-[11px] ring-1 {{ $kas->tipe_transaksi === 'pengeluaran' ? 'bg-rose-50 text-rose-700 ring-rose-200' : 'bg-emerald-50 text-emerald-700 ring-emerald-200' }}">
                  {{ $kas->tipe_transaksi === 'pengeluaran' ? 'Pengeluaran' : 'Pemasukan Umum' }}
                </span>
              </td>
              <td class="px-4 py-3 whitespace-nowrap text-slate-600">{{ optional($kas->tanggal_transaksi)->format('d M Y') ?? '-' }}</td>
              <td class="max-w-[420px] px-4 py-3 text-slate-600">{{ $kas->keterangan ?: '-' }}</td>
              <td class="px-4 py-3 text-right font-mono text-[12px] tabular-nums {{ $kas->tipe_transaksi === 'pengeluaran' ? 'text-rose-700' : 'text-emerald-700' }}">Rp {{ number_format((float) $kas->nominal, 0, ',', '.') }}</td>
              <td class="px-4 py-3 text-slate-600">{{ $kas->bendahara->name ?? '-' }}</td>
            </tr>
          @empty
            <tr><td colspan="6" class="px-4 py-10 text-center"><p class="font-label text-[13px] text-slate-800">Belum ada pemasukan/pengeluaran umum</p><p class="mt-1 font-body text-[12px] text-slate-500">Ubah filter atau jalankan seeder kas umum.</p></td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  @if($summary['by_method']->count() > 0)
  <section class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
    <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Ringkasan per Metode Pembayaran</h3>
    <p class="mt-0.5 font-body text-[12px] text-light-outline">Distribusi nominal transaksi berdasarkan metode pembayaran.</p>
    <div class="mt-4 overflow-x-auto">
      <table class="w-full min-w-[420px] border-collapse text-left">
        <thead><tr class="border-b border-light-outline-variant bg-slate-50/80 font-label text-[11px] uppercase tracking-[0.06em] text-light-outline"><th class="px-3 py-2.5">Metode</th><th class="px-3 py-2.5 text-right">Jumlah</th><th class="px-3 py-2.5 text-right">Total Nominal</th></tr></thead>
        <tbody class="divide-y divide-light-outline-variant font-body text-[12px]">
          @foreach($summary['by_method'] as $m)
            <tr class="hover:bg-slate-50/70"><td class="px-3 py-3  text-slate-800">{{ $m->metode }}</td><td class="px-3 py-3 text-right tabular-nums text-slate-600">{{ $m->jumlah }}</td><td class="px-3 py-3 text-right font-mono tabular-nums text-slate-900">Rp {{ number_format((float)$m->total,0,',','.') }}</td></tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>
  @endif
</div>
<script>
(function(){
  var form=document.querySelector('#laporan-pemasukan-section form[method="GET"]');
  var section=document.getElementById('laporan-pemasukan-section');
  if(!form||!section) return;
  var timer=null, loading=false;
  function buildUrl(){
    var url=new URL(form.action || window.location.href, window.location.origin);
    var fd=new FormData(form);
    url.search='';
    fd.forEach(function(v,k){ if(v!==null && String(v).trim()!=='') url.searchParams.set(k,v); });
    return url.toString();
  }
  async function load(url, push){
    if(loading) return; loading=true;
    try{
      var res=await fetch(url,{headers:{'X-Requested-With':'XMLHttpRequest','Accept':'text/html'}});
      var html=await res.text();
      var doc=new DOMParser().parseFromString(html,'text/html');
      var fresh=doc.getElementById('laporan-pemasukan-section');
      if(fresh){ section.replaceWith(fresh); if(push!==false) history.replaceState({},'',url); boot(); return; }
      if(push!==false) window.location.href=url;
    }catch(e){ console.error(e); }
    finally{ loading=false; }
  }
  function boot(){
    form=document.querySelector('#laporan-pemasukan-section form[method="GET"]');
    section=document.getElementById('laporan-pemasukan-section');
    if(!form||!section) return;
    form.addEventListener('submit', function(e){ e.preventDefault(); load(buildUrl(), true); });
    var search=form.querySelector('[data-laporan-search]');
    if(search){
      search.addEventListener('input', function(){ clearTimeout(timer); timer=setTimeout(function(){ load(buildUrl(), true); }, 350); });
      search.addEventListener('keydown', function(e){ if(e.key==='Enter'){ e.preventDefault(); clearTimeout(timer); load(buildUrl(), true);} });
    }
    form.querySelectorAll('select').forEach(function(sel){ sel.addEventListener('change', function(){ load(buildUrl(), true); }); });
    section.querySelectorAll('a[href]').forEach(function(a){
      a.addEventListener('click', function(e){
        var href=a.getAttribute('href')||'';
        if(href.indexOf('page=')!==-1 || href.indexOf('per_page=')!==-1){ e.preventDefault(); load(href, true); }
      });
    });
  }
  boot();
})();
</script>
@endsection