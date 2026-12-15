@extends('layouts.admin.admin')

@section('title', 'Laporan Data Siswa - SIKELA')
@section('page_title', 'Laporan Data Siswa')
@section('page_subtitle', 'Laporan data siswa berdasarkan tahun ajaran, kelas, status, dan pencarian.')

@section('content')
<div class="space-y-4 pb-4">
  <div class="flex flex-wrap items-start justify-between gap-4">
    <div class="flex items-start gap-4">
      <div class="mt-1 hidden h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100 sm:flex">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0z"/></svg>
      </div>
      <div>
        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">
          <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
          <span>/</span><span>Laporan</span><span>/</span><span class="text-light-primary">Laporan Data Siswa</span>
        </nav>
        <h2 class="mt-1 font-headline text-[20px] font-semibold leading-7 tracking-tight text-light-on-surface">Laporan Data Siswa</h2>
        <p class="mt-1 font-body text-[12px] text-light-outline">Laporan data siswa berdasarkan tahun ajaran, kelas, status, dan pencarian.</p>
      </div>
    </div>
    <div class="flex flex-wrap items-center gap-2">
      <a href="{{ route('admin.laporan.siswa.export.excel', request()->query()) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
        <svg class="h-4 w-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 12L12 16.5m0 0L16.5 12M12 16.5V3"/></svg>
        <span>Export Excel</span>
      </a>
      <a href="{{ route('admin.laporan.siswa.export.pdf', request()->query()) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
        <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
        <span>Export PDF</span>
      </a>
      <a href="{{ route('admin.laporan.siswa', array_merge(request()->query(), ['print' => 1])) }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg bg-emerald-700 px-3 py-2 font-label text-[12px] text-white shadow-sm transition hover:bg-emerald-800">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659"/></svg>
        <span>Cetak</span>
      </a>
    </div>
  </div>

  <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
    <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40"><p class="font-label text-[12px] text-light-outline">Total Siswa (Filter)</p><p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">{{ number_format($summary['total']) }}</p><p class="mt-1.5 font-body text-[12px] text-light-outline">Sesuai filter aktif.</p></article>
    <article class="rounded-lg border border-emerald-200/70 bg-emerald-50/40 p-4 shadow-sm shadow-emerald-100/40"><p class="font-label text-[12px] text-emerald-800/80">Aktif</p><p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-emerald-950 tabular-nums">{{ number_format($summary['aktif']) }}</p><p class="mt-1.5 font-body text-[12px] text-emerald-800/70">Siswa berstatus aktif.</p></article>
    <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40"><p class="font-label text-[12px] text-light-outline">Nonaktif / Pindah</p><p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">{{ number_format($summary['nonaktif'] + $summary['pindah']) }}</p><p class="mt-1.5 font-body text-[12px] text-light-outline">Nonaktif {{ $summary['nonaktif'] }}, pindah {{ $summary['pindah'] }}.</p></article>
    <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40"><p class="font-label text-[12px] text-light-outline">Lulus</p><p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">{{ number_format($summary['lulus']) }}</p><p class="mt-1.5 font-body text-[12px] text-light-outline">Siswa berstatus lulus.</p></article>
  </section>

  <section class="rounded-lg border border-light-outline-variant bg-white shadow-sm shadow-slate-200/40">
    <div class="border-b border-light-outline-variant px-4 py-3">
      <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
          <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Data Laporan Siswa</h3>
          <p class="mt-0.5 font-body text-[12px] text-light-outline">Gunakan filter untuk menyesuaikan data siswa yang ditampilkan dan diekspor.</p>
        </div>
      </div>
      <form method="GET" action="{{ route('admin.laporan.siswa') }}" class="mt-4 grid grid-cols-1 gap-3 md:grid-cols-12">
        <div class="md:col-span-3"><label class="block font-label text-[11px] text-slate-500">Tahun Ajaran</label><select name="tahun_ajaran_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15"><option value="">Semua</option>@foreach($tahunAjarans as $ta)<option value="{{ $ta->id }}" {{ (string)($filters['tahun_ajaran_id'] ?? '')===(string)$ta->id?'selected':'' }}>{{ $ta->tahun }}</option>@endforeach</select></div>
        <div class="md:col-span-3"><label class="block font-label text-[11px] text-slate-500">Kelas</label><select name="kelas_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15"><option value="">Semua kelas</option>@foreach($kelasList as $k)<option value="{{ $k->id }}" {{ (string)($filters['kelas_id'] ?? '')===(string)$k->id?'selected':'' }}>{{ $k->nama_kelas }} ({{ $k->tingkat_kelas }})</option>@endforeach</select></div>
        <div class="md:col-span-2"><label class="block font-label text-[11px] text-slate-500">Status</label><select name="status" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15"><option value="">Semua</option>@foreach(['Aktif','Nonaktif','Lulus','Pindah'] as $st)<option value="{{ $st }}" {{ ($filters['status'] ?? '')===$st?'selected':'' }}>{{ $st }}</option>@endforeach</select></div>
        <div class="md:col-span-2"><label class="block font-label text-[11px] text-slate-500">Urutkan</label><select name="sort" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15"><option value="nama_asc" {{ ($filters['sort'] ?? '')==='nama_asc'?'selected':'' }}>Nama A-Z</option><option value="nama_desc" {{ ($filters['sort'] ?? '')==='nama_desc'?'selected':'' }}>Nama Z-A</option><option value="terbaru" {{ ($filters['sort'] ?? '')==='terbaru'?'selected':'' }}>Terbaru</option><option value="terlama" {{ ($filters['sort'] ?? '')==='terlama'?'selected':'' }}>Terlama</option></select></div>
        <div class="md:col-span-2"><label class="block font-label text-[11px] text-slate-500">Cari</label><input type="text" name="q" value="{{ $filters['q'] ?? '' }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15" placeholder="Nama/NIS/NISN"></div>
        <div class="md:col-span-12 flex items-end gap-2">
          <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-slate-900 px-3 py-2 font-label text-[12px] text-white hover:bg-slate-800">Terapkan</button>
          <a href="{{ route('admin.laporan.siswa') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 hover:bg-slate-50">Reset</a>
        </div>
      </form>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full min-w-[1100px] border-collapse text-left">
        <thead><tr class="border-b border-light-outline-variant bg-slate-50/80 font-label text-[11px] uppercase tracking-[0.06em] text-light-outline"><th class="px-3 py-2.5">Siswa</th><th class="px-3 py-2.5">NIS / NISN</th><th class="px-3 py-2.5">Kelas</th><th class="px-3 py-2.5">Tahun Ajaran</th><th class="px-3 py-2.5">Status</th><th class="px-3 py-2.5">Wali / Kontak</th></tr></thead>
        <tbody class="divide-y divide-light-outline-variant font-body text-[12px]">
          @forelse($rows as $s)
            @php
              $statusClass = match($s->status) {
                'Aktif' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                'Lulus' => 'bg-sky-50 text-sky-700 ring-sky-200',
                'Pindah' => 'bg-amber-50 text-amber-700 ring-amber-200',
                default => 'bg-slate-100 text-slate-600 ring-slate-200',
              };
            @endphp
            <tr class="hover:bg-slate-50/70">
              <td class="px-4 py-3"><p class="font-medium text-slate-900">{{ $s->nama_lengkap }}</p><p class="mt-0.5 text-xs text-slate-500">{{ $s->jenis_kelamin }} ? Masuk {{ $s->tahun_masuk ?? '-' }}</p></td>
              <td class="px-4 py-3 text-slate-700"><p>{{ $s->NIS ?? '-' }}</p><p class="mt-0.5 text-xs text-slate-500">{{ $s->NISN ?? '-' }}</p></td>
              <td class="px-4 py-3 text-slate-700">{{ $s->kelas->nama_kelas ?? '-' }}<div class="text-xs text-slate-500">{{ $s->tingkat->nama_tingkat ?? '-' }}</div></td>
              <td class="px-4 py-3 text-slate-700">{{ $s->tahunAjaran->tahun ?? '-' }}</td>
              <td class="px-4 py-3"><span class="inline-flex rounded-full px-2.5 py-1 font-label text-[11px] ring-1 {{ $statusClass }}">{{ $s->status }}</span></td>
              <td class="px-4 py-3 text-slate-700"><p>{{ $s->nama_wali ?? '-' }}</p><p class="mt-0.5 text-xs text-slate-500">{{ $s->no_hp_wali ?? '-' }}</p></td>
            </tr>
          @empty
            <tr><td colspan="6" class="px-4 py-10 text-center"><p class="font-label text-[13px] text-slate-800">Tidak ada data siswa</p><p class="mt-1 font-body text-[12px] text-slate-500">Ubah filter atau kata kunci pencarian.</p></td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="border-t border-light-outline-variant px-4 py-3">{{ $rows->links() }}</div>
  </section>

  @if(count($summary['perKelas']) > 0)
  <section class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
    <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Rekap per Kelas (hasil filter)</h3>
    <p class="mt-0.5 font-body text-[12px] text-light-outline">Jumlah siswa per kelas berdasarkan filter yang diterapkan.</p>
    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
      @foreach($summary['perKelas'] as $k)
        <div class="rounded-lg border border-light-outline-variant bg-slate-50/60 px-4 py-3">
          <p class="font-medium text-slate-800">{{ $k['kelas'] }}</p>
          <p class="mt-1 text-sm text-slate-500"><span class="font-semibold tabular-nums text-slate-900">{{ $k['jumlah'] }}</span> siswa</p>
        </div>
      @endforeach
    </div>
  </section>
  @endif
</div>
@endsection
