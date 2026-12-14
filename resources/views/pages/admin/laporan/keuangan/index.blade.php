@extends('layouts.admin.admin')

@section('title', 'Laporan Keuangan - SIKELA')

@section('content')
<main class="flex-1 space-y-6 px-4 py-6 pb-24 sm:px-6 lg:px-8">
  <div class="flex flex-wrap items-start justify-between gap-4">
    <div>
      <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-label-sm text-light-outline">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
        <span>/</span><span>Laporan</span><span>/</span><span class="text-light-primary">Laporan Keuangan</span>
      </nav>
      <h2 class="mt-1 font-headline text-headline-md tracking-tight text-light-on-surface">Laporan Keuangan</h2>
      <p class="mt-1 font-body text-body-sm text-light-outline">Rekap transaksi pembayaran SPP berdasarkan periode dan filter aktif.</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
      <a href="{{ route('admin.laporan.keuangan.export', request()->query()) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 font-label text-label-md text-slate-700 hover:bg-slate-50">Export CSV</a>
      <a href="{{ route('admin.laporan.keuangan', array_merge(request()->query(), ['print' => 1])) }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg bg-emerald-700 px-4 py-2.5 font-label text-label-md text-white hover:bg-emerald-800">Cetak</a>
    </div>
  </div>

  <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <article class="rounded-xl border border-emerald-200/70 bg-emerald-50/40 p-5"><p class="font-label text-label-md text-emerald-800/80">Total Nominal (Filter)</p><p class="mt-3 font-headline text-headline-lg tracking-tight text-emerald-950 tabular-nums">Rp {{ number_format($summary['total'], 0, ',', '.') }}</p><p class="mt-2 font-body text-body-sm text-emerald-800/70">Periode {{ $summary['start']->format('d M Y') }} - {{ $summary['end']->format('d M Y') }}</p></article>
    <article class="rounded-xl border border-slate-200 bg-white p-5"><p class="font-label text-label-md text-slate-500">Nominal Lunas</p><p class="mt-3 font-headline text-headline-lg tracking-tight text-slate-900 tabular-nums">Rp {{ number_format($summary['lunas'], 0, ',', '.') }}</p><p class="mt-2 font-body text-body-sm text-slate-500">Pembayaran berstatus lunas.</p></article>
    <article class="rounded-xl border border-slate-200 bg-white p-5"><p class="font-label text-label-md text-slate-500">Menunggu Verifikasi</p><p class="mt-3 font-headline text-headline-lg tracking-tight text-slate-900 tabular-nums">Rp {{ number_format($summary['menunggu'], 0, ',', '.') }}</p><p class="mt-2 font-body text-body-sm text-slate-500">Nominal belum final.</p></article>
    <article class="rounded-xl border border-slate-200 bg-white p-5"><p class="font-label text-label-md text-slate-500">Jumlah Transaksi</p><p class="mt-3 font-headline text-headline-lg tracking-tight text-slate-900 tabular-nums">{{ number_format($summary['count']) }}</p><p class="mt-2 font-body text-body-sm text-slate-500">{{ number_format($summary['siswa_count']) }} siswa tercatat.</p></article>
  </section>

  <section class="rounded-xl border border-slate-200 bg-white shadow-sm shadow-slate-200/40">
    <div class="border-b border-slate-200 px-5 py-4">
      <form method="GET" action="{{ route('admin.laporan.keuangan') }}" class="grid grid-cols-1 gap-3 md:grid-cols-12">
        <div class="md:col-span-2"><label class="block font-label text-label-sm text-slate-500">Periode</label><select name="periode" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm"><option value="hari_ini" {{ $normalized['periode']==='hari_ini'?'selected':'' }}>Hari ini</option><option value="bulan_ini" {{ $normalized['periode']==='bulan_ini'?'selected':'' }}>Bulan ini</option><option value="bulan_lalu" {{ $normalized['periode']==='bulan_lalu'?'selected':'' }}>Bulan lalu</option><option value="tahun_ini" {{ $normalized['periode']==='tahun_ini'?'selected':'' }}>Tahun ini</option><option value="custom" {{ $normalized['periode']==='custom'?'selected':'' }}>Kustom</option></select></div>
        <div class="md:col-span-2"><label class="block font-label text-label-sm text-slate-500">Dari</label><input type="date" name="start_date" value="{{ request('start_date', $normalized['start']->format('Y-m-d')) }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm"></div>
        <div class="md:col-span-2"><label class="block font-label text-label-sm text-slate-500">Sampai</label><input type="date" name="end_date" value="{{ request('end_date', $normalized['end']->format('Y-m-d')) }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm"></div>
        <div class="md:col-span-2"><label class="block font-label text-label-sm text-slate-500">Status</label><select name="status" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm"><option value="">Semua</option><option value="lunas" {{ $normalized['status']==='lunas'?'selected':'' }}>Lunas</option><option value="menunggu_verifikasi" {{ $normalized['status']==='menunggu_verifikasi'?'selected':'' }}>Menunggu verifikasi</option><option value="ditolak" {{ $normalized['status']==='ditolak'?'selected':'' }}>Ditolak</option></select></div>
        <div class="md:col-span-2"><label class="block font-label text-label-sm text-slate-500">Metode</label><select name="metode_pembayaran" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm"><option value="">Semua</option><option value="tunai" {{ $normalized['metode_pembayaran']==='tunai'?'selected':'' }}>Tunai</option><option value="transfer" {{ $normalized['metode_pembayaran']==='transfer'?'selected':'' }}>Transfer</option></select></div>
        <div class="md:col-span-2"><label class="block font-label text-label-sm text-slate-500">Urutkan</label><select name="sort" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm"><option value="terbaru" {{ $normalized['sort']==='terbaru'?'selected':'' }}>Terbaru</option><option value="terlama" {{ $normalized['sort']==='terlama'?'selected':'' }}>Terlama</option><option value="nominal_desc" {{ $normalized['sort']==='nominal_desc'?'selected':'' }}>Nominal terbesar</option><option value="nominal_asc" {{ $normalized['sort']==='nominal_asc'?'selected':'' }}>Nominal terkecil</option></select></div>
        <div class="md:col-span-4"><label class="block font-label text-label-sm text-slate-500">Cari (nama/NIS/kode/bulan)</label><input type="text" name="q" value="{{ $normalized['q'] }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm" placeholder="Cari..."></div>
        <div class="md:col-span-3"><label class="block font-label text-label-sm text-slate-500">Tahun Ajaran</label><select name="tahun_ajaran_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm"><option value="">Semua</option>@foreach($tahunAjarans as $ta)<option value="{{ $ta->id }}" {{ (string)$normalized['tahun_ajaran_id']===(string)$ta->id?'selected':'' }}>{{ $ta->tahun }}</option>@endforeach</select></div>
        <div class="md:col-span-5 flex items-end gap-2"><button type="submit" class="rounded-lg bg-slate-900 px-4 py-2.5 font-label text-label-md text-white hover:bg-slate-800">Terapkan</button><a href="{{ route('admin.laporan.keuangan') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 font-label text-label-md text-slate-700 hover:bg-slate-50">Reset</a></div>
      </form>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full min-w-[1050px] border-collapse text-left">
        <thead><tr class="border-b border-slate-200 bg-slate-50/80 font-label text-label-sm uppercase tracking-[0.06em] text-slate-500"><th class="px-5 py-3.5">Tanggal</th><th class="px-5 py-3.5">Kode</th><th class="px-5 py-3.5">Siswa</th><th class="px-5 py-3.5">Bulan/TA</th><th class="px-5 py-3.5">Metode</th><th class="px-5 py-3.5">Status</th><th class="px-5 py-3.5 text-right">Nominal</th></tr></thead>
        <tbody class="divide-y divide-slate-200 font-body text-body-sm">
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
              <td class="px-5 py-4 whitespace-nowrap text-slate-500">{{ optional($t->tanggal_bayar)->format('d M Y, H:i') ?? '-' }}</td>
              <td class="px-5 py-4 font-mono text-mono-sm text-slate-700">{{ $t->kode_transaksi ?? '-' }}</td>
              <td class="px-5 py-4"><p class="font-medium text-slate-900">{{ $t->siswa->nama_lengkap ?? '-' }}</p><p class="mt-0.5 text-xs text-slate-500">{{ $t->siswa->NIS ?? '-' }} · {{ $t->siswa->kelas->nama_kelas ?? '-' }}</p></td>
              <td class="px-5 py-4 text-slate-700 capitalize">{{ $t->bulan_saat_bayar ?? '-' }}<div class="text-xs text-slate-500 normal-case">{{ $t->tahunAjaran->tahun ?? '-' }}</div></td>
              <td class="px-5 py-4 capitalize text-slate-600">{{ $t->metode_pembayaran ?? '-' }}</td>
              <td class="px-5 py-4"><span class="inline-flex rounded-full px-2.5 py-1 font-label text-label-sm ring-1 {{ $statusClass }}">{{ ucfirst(str_replace('_',' ',$status)) }}</span></td>
              <td class="px-5 py-4 text-right font-mono text-mono-sm tabular-nums text-slate-900">Rp {{ number_format((float)$t->nominal_bayar,0,',','.') }}</td>
            </tr>
          @empty
            <tr><td colspan="7" class="px-5 py-14 text-center"><p class="font-label text-label-lg text-slate-800">Tidak ada data</p><p class="mt-1 font-body text-body-sm text-slate-500">Ubah filter atau periode laporan.</p></td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="border-t border-slate-200 px-5 py-4">{{ $rows->links() }}</div>
  </section>

  @if($summary['by_method']->count() > 0)
  <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/40">
    <h3 class="font-headline text-title-lg text-slate-900">Ringkasan per Metode Pembayaran</h3>
    <div class="mt-4 overflow-x-auto">
      <table class="w-full min-w-[420px] border-collapse text-left">
        <thead><tr class="border-b border-slate-200 font-label text-label-sm uppercase tracking-[0.06em] text-slate-500"><th class="px-3 py-3">Metode</th><th class="px-3 py-3 text-right">Jumlah</th><th class="px-3 py-3 text-right">Total Nominal</th></tr></thead>
        <tbody class="divide-y divide-slate-200 font-body text-body-sm">
          @foreach($summary['by_method'] as $m)
            <tr><td class="px-3 py-3 capitalize text-slate-800">{{ $m->metode }}</td><td class="px-3 py-3 text-right tabular-nums text-slate-600">{{ $m->jumlah }}</td><td class="px-3 py-3 text-right font-mono tabular-nums text-slate-900">Rp {{ number_format((float)$m->total,0,',','.') }}</td></tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>
  @endif
</main>
@endsection
