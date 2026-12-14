@extends('layouts.admin.admin')

@section('title', 'Laporan Data Siswa - SIKELA')

@section('content')
<main class="flex-1 space-y-6 px-4 py-6 pb-24 sm:px-6 lg:px-8">
  <div class="flex flex-wrap items-start justify-between gap-4">
    <div>
      <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-label-sm text-light-outline">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
        <span>/</span><span>Laporan</span><span>/</span><span class="text-light-primary">Laporan Data Siswa</span>
      </nav>
      <h2 class="mt-1 font-headline text-headline-md tracking-tight text-light-on-surface">Laporan Data Siswa</h2>
      <p class="mt-1 font-body text-body-sm text-light-outline">Laporan data siswa berdasarkan tahun ajaran, kelas, status, dan pencarian.</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
      <a href="{{ route('admin.laporan.siswa.export', request()->query()) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 font-label text-label-md text-slate-700 hover:bg-slate-50">Export CSV</a>
      <a href="{{ route('admin.laporan.siswa', array_merge(request()->query(), ['print' => 1])) }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg bg-emerald-700 px-4 py-2.5 font-label text-label-md text-white hover:bg-emerald-800">Cetak</a>
    </div>
  </div>

  <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <article class="rounded-xl border border-slate-200 bg-white p-5"><p class="font-label text-label-md text-slate-500">Total Siswa (Filter)</p><p class="mt-3 font-headline text-headline-lg tracking-tight text-slate-900 tabular-nums">{{ number_format($summary['total']) }}</p><p class="mt-2 font-body text-body-sm text-slate-500">Sesuai filter aktif.</p></article>
    <article class="rounded-xl border border-emerald-200/70 bg-emerald-50/40 p-5"><p class="font-label text-label-md text-emerald-800/80">Aktif</p><p class="mt-3 font-headline text-headline-lg tracking-tight text-emerald-950 tabular-nums">{{ number_format($summary['aktif']) }}</p><p class="mt-2 font-body text-body-sm text-emerald-800/70">Siswa berstatus aktif.</p></article>
    <article class="rounded-xl border border-slate-200 bg-white p-5"><p class="font-label text-label-md text-slate-500">Nonaktif / Pindah</p><p class="mt-3 font-headline text-headline-lg tracking-tight text-slate-900 tabular-nums">{{ number_format($summary['nonaktif'] + $summary['pindah']) }}</p><p class="mt-2 font-body text-body-sm text-slate-500">Nonaktif {{ $summary['nonaktif'] }}, pindah {{ $summary['pindah'] }}.</p></article>
    <article class="rounded-xl border border-slate-200 bg-white p-5"><p class="font-label text-label-md text-slate-500">Lulus</p><p class="mt-3 font-headline text-headline-lg tracking-tight text-slate-900 tabular-nums">{{ number_format($summary['lulus']) }}</p><p class="mt-2 font-body text-body-sm text-slate-500">Siswa berstatus lulus.</p></article>
  </section>

  <section class="rounded-xl border border-slate-200 bg-white shadow-sm shadow-slate-200/40">
    <div class="border-b border-slate-200 px-5 py-4">
      <form method="GET" action="{{ route('admin.laporan.siswa') }}" class="grid grid-cols-1 gap-3 md:grid-cols-12">
        <div class="md:col-span-3"><label class="block font-label text-label-sm text-slate-500">Tahun Ajaran</label><select name="tahun_ajaran_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm"><option value="">Semua</option>@foreach($tahunAjarans as $ta)<option value="{{ $ta->id }}" {{ (string)($filters['tahun_ajaran_id'] ?? '')===(string)$ta->id?'selected':'' }}>{{ $ta->tahun }}</option>@endforeach</select></div>
        <div class="md:col-span-3"><label class="block font-label text-label-sm text-slate-500">Kelas</label><select name="kelas_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm"><option value="">Semua kelas</option>@foreach($kelasList as $k)<option value="{{ $k->id }}" {{ (string)($filters['kelas_id'] ?? '')===(string)$k->id?'selected':'' }}>{{ $k->nama_kelas }} ({{ $k->tingkat_kelas }})</option>@endforeach</select></div>
        <div class="md:col-span-2"><label class="block font-label text-label-sm text-slate-500">Status</label><select name="status" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm"><option value="">Semua</option>@foreach(['Aktif','Nonaktif','Lulus','Pindah'] as $st)<option value="{{ $st }}" {{ ($filters['status'] ?? '')===$st?'selected':'' }}>{{ $st }}</option>@endforeach</select></div>
        <div class="md:col-span-2"><label class="block font-label text-label-sm text-slate-500">Urutkan</label><select name="sort" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm"><option value="nama_asc" {{ ($filters['sort'] ?? '')==='nama_asc'?'selected':'' }}>Nama A-Z</option><option value="nama_desc" {{ ($filters['sort'] ?? '')==='nama_desc'?'selected':'' }}>Nama Z-A</option><option value="terbaru" {{ ($filters['sort'] ?? '')==='terbaru'?'selected':'' }}>Terbaru</option><option value="terlama" {{ ($filters['sort'] ?? '')==='terlama'?'selected':'' }}>Terlama</option></select></div>
        <div class="md:col-span-2"><label class="block font-label text-label-sm text-slate-500">Cari</label><input type="text" name="q" value="{{ $filters['q'] ?? '' }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm" placeholder="Nama/NIS/NISN"></div>
        <div class="md:col-span-12 flex items-end gap-2"><button type="submit" class="rounded-lg bg-slate-900 px-4 py-2.5 font-label text-label-md text-white hover:bg-slate-800">Terapkan</button><a href="{{ route('admin.laporan.siswa') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 font-label text-label-md text-slate-700 hover:bg-slate-50">Reset</a></div>
      </form>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full min-w-[1100px] border-collapse text-left">
        <thead><tr class="border-b border-slate-200 bg-slate-50/80 font-label text-label-sm uppercase tracking-[0.06em] text-slate-500"><th class="px-5 py-3.5">Siswa</th><th class="px-5 py-3.5">NIS / NISN</th><th class="px-5 py-3.5">Kelas</th><th class="px-5 py-3.5">Tahun Ajaran</th><th class="px-5 py-3.5">Status</th><th class="px-5 py-3.5">Wali / Kontak</th></tr></thead>
        <tbody class="divide-y divide-slate-200 font-body text-body-sm">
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
              <td class="px-5 py-4"><p class="font-medium text-slate-900">{{ $s->nama_lengkap }}</p><p class="mt-0.5 text-xs text-slate-500">{{ $s->jenis_kelamin }} · Masuk {{ $s->tahun_masuk ?? '-' }}</p></td>
              <td class="px-5 py-4 text-slate-700"><p>{{ $s->NIS ?? '-' }}</p><p class="mt-0.5 text-xs text-slate-500">{{ $s->NISN ?? '-' }}</p></td>
              <td class="px-5 py-4 text-slate-700">{{ $s->kelas->nama_kelas ?? '-' }}<div class="text-xs text-slate-500">{{ $s->tingkat->nama_tingkat ?? '-' }}</div></td>
              <td class="px-5 py-4 text-slate-700">{{ $s->tahunAjaran->tahun ?? '-' }}</td>
              <td class="px-5 py-4"><span class="inline-flex rounded-full px-2.5 py-1 font-label text-label-sm ring-1 {{ $statusClass }}">{{ $s->status }}</span></td>
              <td class="px-5 py-4 text-slate-700"><p>{{ $s->nama_wali ?? '-' }}</p><p class="mt-0.5 text-xs text-slate-500">{{ $s->no_hp_wali ?? '-' }}</p></td>
            </tr>
          @empty
            <tr><td colspan="6" class="px-5 py-14 text-center"><p class="font-label text-label-lg text-slate-800">Tidak ada data siswa</p><p class="mt-1 font-body text-body-sm text-slate-500">Ubah filter atau kata kunci pencarian.</p></td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="border-t border-slate-200 px-5 py-4">{{ $rows->links() }}</div>
  </section>

  @if(count($summary['perKelas']) > 0)
  <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/40">
    <h3 class="font-headline text-title-lg text-slate-900">Rekap per Kelas (hasil filter)</h3>
    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
      @foreach($summary['perKelas'] as $k)
        <div class="rounded-lg border border-slate-200 bg-slate-50/60 px-4 py-3">
          <p class="font-medium text-slate-800">{{ $k['kelas'] }}</p>
          <p class="mt-1 text-sm text-slate-500"><span class="font-semibold tabular-nums text-slate-900">{{ $k['jumlah'] }}</span> siswa</p>
        </div>
      @endforeach
    </div>
  </section>
  @endif
</main>
@endsection
