@extends('layouts.admin.admin')

@section('title', 'Laporan Keuangan - SIKELA')
@section('page_title', 'Laporan Keuangan')
@section('page_subtitle', 'Rekap transaksi pembayaran SPP berdasarkan periode dan filter aktif.')

@section('content')
<div class="space-y-4 pb-4">
  <div class="flex flex-wrap items-start justify-between gap-4">
    <div class="flex items-start gap-4">
      <div class="mt-1 hidden h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100 sm:flex">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15a2.25 2.25 0 012.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/></svg>
      </div>
      <div>
        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">
          <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
          <span>/</span><span>Laporan</span><span>/</span><span class="text-light-primary">Laporan Keuangan</span>
        </nav>
        <h2 class="mt-1 font-headline text-[20px] font-semibold leading-7 tracking-tight text-light-on-surface">Laporan Keuangan</h2>
        <p class="mt-1 font-body text-[12px] text-light-outline">Rekap transaksi pembayaran SPP berdasarkan periode dan filter aktif.</p>
      </div>
    </div>
    <div class="flex flex-wrap items-center gap-2">
      <a href="{{ route('admin.laporan.keuangan.export.excel', request()->query()) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
        <svg class="h-4 w-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 12L12 16.5m0 0L16.5 12M12 16.5V3"/></svg>
        <span>Export Excel</span>
      </a>
      <a href="{{ route('admin.laporan.keuangan.export.pdf', request()->query()) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
        <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
        <span>Export PDF</span>
      </a>
      <a href="{{ route('admin.laporan.keuangan', array_merge(request()->query(), ['print' => 1])) }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg bg-emerald-700 px-3 py-2 font-label text-[12px] text-white shadow-sm transition hover:bg-emerald-800">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659"/></svg>
        <span>Cetak</span>
      </a>
    </div>
  </div>

  <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
    <article class="rounded-lg border border-emerald-200/70 bg-emerald-50/40 p-4 shadow-sm shadow-emerald-100/40"><p class="font-label text-[12px] text-emerald-800/80">Total Nominal (Filter)</p><p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-emerald-950 tabular-nums">Rp {{ number_format($summary['total'], 0, ',', '.') }}</p><p class="mt-1.5 font-body text-[12px] text-emerald-800/70">Periode {{ $summary['start']->format('d M Y') }} - {{ $summary['end']->format('d M Y') }}</p></article>
    <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40"><p class="font-label text-[12px] text-light-outline">Nominal Lunas</p><p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">Rp {{ number_format($summary['lunas'], 0, ',', '.') }}</p><p class="mt-1.5 font-body text-[12px] text-light-outline">Pembayaran berstatus lunas.</p></article>
    <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40"><p class="font-label text-[12px] text-light-outline">Menunggu Verifikasi</p><p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">Rp {{ number_format($summary['menunggu'], 0, ',', '.') }}</p><p class="mt-1.5 font-body text-[12px] text-light-outline">Nominal belum final.</p></article>
    <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40"><p class="font-label text-[12px] text-light-outline">Jumlah Transaksi</p><p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">{{ number_format($summary['count']) }}</p><p class="mt-1.5 font-body text-[12px] text-light-outline">{{ number_format($summary['siswa_count']) }} siswa tercatat.</p></article>
  </section>

  <section class="rounded-lg border border-light-outline-variant bg-white shadow-sm shadow-slate-200/40">
    <div class="border-b border-light-outline-variant px-4 py-3">
      <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
          <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Data Laporan Keuangan</h3>
          <p class="mt-0.5 font-body text-[12px] text-light-outline">Gunakan filter untuk menyesuaikan periode dan status transaksi.</p>
        </div>
      </div>
      <form method="GET" action="{{ route('admin.laporan.keuangan') }}" class="mt-4 grid grid-cols-1 gap-3 md:grid-cols-12">
        <div class="md:col-span-2"><label class="block font-label text-[11px] text-slate-500">Periode</label><select name="periode" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15"><option value="hari_ini" {{ $normalized['periode']==='hari_ini'?'selected':'' }}>Hari ini</option><option value="bulan_ini" {{ $normalized['periode']==='bulan_ini'?'selected':'' }}>Bulan ini</option><option value="bulan_lalu" {{ $normalized['periode']==='bulan_lalu'?'selected':'' }}>Bulan lalu</option><option value="tahun_ini" {{ $normalized['periode']==='tahun_ini'?'selected':'' }}>Tahun ini</option><option value="custom" {{ $normalized['periode']==='custom'?'selected':'' }}>Kustom</option></select></div>
        <div class="md:col-span-2"><label class="block font-label text-[11px] text-slate-500">Dari</label><input type="date" name="start_date" value="{{ request('start_date', $normalized['start']->format('Y-m-d')) }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15"></div>
        <div class="md:col-span-2"><label class="block font-label text-[11px] text-slate-500">Sampai</label><input type="date" name="end_date" value="{{ request('end_date', $normalized['end']->format('Y-m-d')) }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15"></div>
        <div class="md:col-span-2"><label class="block font-label text-[11px] text-slate-500">Status</label><select name="status" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15"><option value="">Semua</option><option value="lunas" {{ $normalized['status']==='lunas'?'selected':'' }}>Lunas</option><option value="menunggu_verifikasi" {{ $normalized['status']==='menunggu_verifikasi'?'selected':'' }}>Menunggu verifikasi</option><option value="ditolak" {{ $normalized['status']==='ditolak'?'selected':'' }}>Ditolak</option></select></div>
        <div class="md:col-span-2"><label class="block font-label text-[11px] text-slate-500">Metode</label><select name="metode_pembayaran" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15"><option value="">Semua</option><option value="tunai" {{ $normalized['metode_pembayaran']==='tunai'?'selected':'' }}>Tunai</option><option value="transfer" {{ $normalized['metode_pembayaran']==='transfer'?'selected':'' }}>Transfer</option></select></div>
        <div class="md:col-span-2"><label class="block font-label text-[11px] text-slate-500">Urutkan</label><select name="sort" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15"><option value="terbaru" {{ $normalized['sort']==='terbaru'?'selected':'' }}>Terbaru</option><option value="terlama" {{ $normalized['sort']==='terlama'?'selected':'' }}>Terlama</option><option value="nominal_desc" {{ $normalized['sort']==='nominal_desc'?'selected':'' }}>Nominal terbesar</option><option value="nominal_asc" {{ $normalized['sort']==='nominal_asc'?'selected':'' }}>Nominal terkecil</option></select></div>
        <div class="md:col-span-4"><label class="block font-label text-[11px] text-slate-500">Cari (nama/NIS/kode/bulan)</label><input type="text" name="q" value="{{ $normalized['q'] }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15" placeholder="Cari transaksi..."></div>
        <div class="md:col-span-3"><label class="block font-label text-[11px] text-slate-500">Tahun Ajaran</label><select name="tahun_ajaran_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15"><option value="">Semua</option>@foreach($tahunAjarans as $ta)<option value="{{ $ta->id }}" {{ (string)$normalized['tahun_ajaran_id']===(string)$ta->id?'selected':'' }}>{{ $ta->tahun }}</option>@endforeach</select></div>
        <div class="md:col-span-5 flex items-end gap-2">
          <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-slate-900 px-3 py-2 font-label text-[12px] text-white hover:bg-slate-800">Terapkan</button>
          <a href="{{ route('admin.laporan.keuangan') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 hover:bg-slate-50">Reset</a>
        </div>
      </form>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full min-w-[1050px] border-collapse text-left">
        <thead><tr class="border-b border-light-outline-variant bg-slate-50/80 font-label text-[11px] uppercase tracking-[0.06em] text-light-outline"><th class="px-3 py-2.5">Tanggal</th><th class="px-3 py-2.5">Kode</th><th class="px-3 py-2.5">Siswa</th><th class="px-3 py-2.5">Bulan/TA</th><th class="px-3 py-2.5">Metode</th><th class="px-3 py-2.5">Status</th><th class="px-3 py-2.5 text-right">Nominal</th></tr></thead>
        <tbody class="divide-y divide-light-outline-variant font-body text-[12px]">
          @forelse($rows as $t)
            @php
              $status = $t->status ?? 'lunas';
              $statusClass = match($status) {
                'lunas' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                'menunggu_verifikasi' => 'bg-amber-50 text-amber-700 ring-amber-200',
                'ditolak' => 'bg-rose-50 text-rose-700 ring-rose-200',
                default => 'bg-slate-100 text-slate-600 ring-slate-200',
              };
            @endphp
            <tr class="hover:bg-slate-50/70">
              <td class="px-4 py-3 whitespace-nowrap text-slate-500">{{ optional($t->tanggal_bayar)->format('d M Y, H:i') ?? '-' }}</td>
              <td class="px-4 py-3 font-mono text-[12px] text-slate-700">{{ $t->kode_transaksi ?? '-' }}</td>
              <td class="px-4 py-3"><p class="font-medium text-slate-900">{{ $t->siswa->nama_lengkap ?? '-' }}</p><p class="mt-0.5 text-xs text-slate-500">{{ $t->siswa->NIS ?? '-' }} ? {{ $t->siswa->kelas->nama_kelas ?? '-' }}</p></td>
              <td class="px-4 py-3 text-slate-700 capitalize">{{ $t->bulan_saat_bayar ?? '-' }}<div class="text-xs text-slate-500 normal-case">{{ $t->tahunAjaran->tahun ?? '-' }}</div></td>
              <td class="px-4 py-3 capitalize text-slate-600">{{ $t->metode_pembayaran ?? '-' }}</td>
              <td class="px-4 py-3"><span class="inline-flex rounded-full px-2.5 py-1 font-label text-[11px] ring-1 {{ $statusClass }}">{{ ucfirst(str_replace('_',' ',$status)) }}</span></td>
              <td class="px-4 py-3 text-right font-mono text-[12px] tabular-nums text-slate-900">Rp {{ number_format((float)$t->nominal_bayar,0,',','.') }}</td>
            </tr>
          @empty
            <tr><td colspan="7" class="px-4 py-10 text-center"><p class="font-label text-[13px] text-slate-800">Tidak ada data</p><p class="mt-1 font-body text-[12px] text-slate-500">Ubah filter atau periode laporan.</p></td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="border-t border-light-outline-variant px-4 py-3">{{ $rows->links() }}</div>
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
            <tr class="hover:bg-slate-50/70"><td class="px-3 py-3 capitalize text-slate-800">{{ $m->metode }}</td><td class="px-3 py-3 text-right tabular-nums text-slate-600">{{ $m->jumlah }}</td><td class="px-3 py-3 text-right font-mono tabular-nums text-slate-900">Rp {{ number_format((float)$m->total,0,',','.') }}</td></tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>
  @endif
</div>
@endsection
