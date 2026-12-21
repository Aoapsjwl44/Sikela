@extends('layouts.admin.admin')

@section('title', 'Riwayat Transaksi - SIKELA')

@section('content')
<div class="space-y-4 pb-4">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div class="min-w-0 flex-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
                <span>/</span><span>Monitoring Keuangan</span><span>/</span><span class="text-light-primary">Riwayat Transaksi</span>
            </nav>
            <h2 class="mt-1 font-headline text-[20px] font-semibold leading-7 tracking-tight text-light-on-surface">Riwayat Transaksi</h2>
            <p class="mt-1 font-body text-[12px] text-light-outline">Pantau transaksi pembayaran SPP berdasarkan kata kunci.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 md:flex-nowrap lg:shrink-0">
            @php
                $selectedTaTransaksi = $normalized['tahun_ajaran_id'] ?? '';
                $selectedPeriode = $normalized['periode'] ?? request('periode', 'semua');
            @endphp
            <a href="{{ route('admin.transaksi.export.excel', array_filter(['q' => request('q'), 'tahun_ajaran_id' => $selectedTaTransaksi, 'periode' => $selectedPeriode], fn($v)=>$v!==null && $v!=='')) }}" class="inline-flex h-10 items-center gap-2 whitespace-nowrap rounded-lg border border-slate-300 bg-white px-3 font-label text-[12px] text-slate-700 shadow-sm hover:bg-slate-50">
                <svg class="h-4 w-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 12L12 16.5m0 0L16.5 12M12 16.5V3"/></svg>
                <span>Export Excel</span>
            </a>
            <a href="{{ route('admin.transaksi.export.pdf', array_filter(['q' => request('q'), 'tahun_ajaran_id' => $selectedTaTransaksi, 'periode' => $selectedPeriode], fn($v)=>$v!==null && $v!=='')) }}" class="inline-flex h-10 items-center gap-2 whitespace-nowrap rounded-lg border border-slate-300 bg-white px-3 font-label text-[12px] text-slate-700 shadow-sm hover:bg-slate-50">
                <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                <span>Export PDF</span>
            </a>
        </div>
    </div>

    <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-lg border border-emerald-200/70 bg-emerald-50/40 p-4 shadow-sm shadow-emerald-100/40">
            <p class="font-label text-[12px] text-emerald-800/80">Pembayaran Masuk (Lunas)</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-emerald-950 tabular-nums">Rp {{ number_format($summary['total_masuk'], 0, ',', '.') }}</p>
            <p class="mt-1.5 font-body text-[12px] text-emerald-800/70">
                @if($summary['delta_pct'] === null)
                    Perbandingan periode sebelumnya belum tersedia.
                @else
                    {{ $summary['delta'] >= 0 ? 'Naik' : 'Turun' }} {{ abs($summary['delta_pct']) }}% vs periode sebelumnya.
                @endif
            </p>
        </article>
        <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
            <p class="font-label text-[12px] text-light-outline">Menunggu Verifikasi</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">Rp {{ number_format($summary['total_menunggu'], 0, ',', '.') }}</p>
            <p class="mt-1.5 font-body text-[12px] text-light-outline">Nominal transaksi berstatus menunggu verifikasi.</p>
        </article>
        <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
            <p class="font-label text-[12px] text-light-outline">Jumlah Transaksi</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">{{ number_format($summary['jumlah_transaksi']) }}</p>
            <p class="mt-1.5 font-body text-[12px] text-light-outline">{{ number_format($summary['jumlah_lunas']) }} transaksi lunas pada periode ini.</p>
        </article>
        <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
            <p class="font-label text-[12px] text-light-outline">Periode Aktif</p>
            <p class="mt-3 font-label text-title-md tracking-tight text-light-on-surface">
                {{ $summary['start'] && $summary['end'] ? $summary['start']->format('d M Y') . ' - ' . $summary['end']->format('d M Y') : 'Semua tanggal' }}
            </p>
            <p class="mt-1.5 font-body text-[12px] text-light-outline">{{ ($summary['periode'] ?? 'bulan_ini') === 'semua' ? 'Semua transaksi ditampilkan (tanpa batas bulan).' : 'Periode berjalan untuk KPI, grafik, tabel, dan export.' }}</p>
        </article>
    </section>

    <section class="grid grid-cols-1 gap-4 xl:grid-cols-12">
        <div class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40 xl:col-span-8">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Tren Nominal Transaksi</h3>
                    <p class="mt-0.5 font-body text-[12px] text-light-outline">Nominal transaksi lunas dan menunggu verifikasi.</p>
                </div>
                <div class="flex items-center gap-4 font-label text-[11px] text-light-outline">
                    <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>Lunas</span>
                    <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>Menunggu</span>
                </div>
            </div>
            <div class="mt-4 h-72">
                <canvas id="transaksiTrendChart"></canvas>
            </div>
        </div>

        <div class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40 xl:col-span-4">
            <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Komposisi Status</h3>
            <p class="mt-0.5 font-body text-[12px] text-light-outline">Distribusi jumlah dan nominal transaksi.</p>
            <div class="mt-4 space-y-3">
                @php $totalNominalBreakdown = max(1, (float) collect($breakdown ?? [])->sum('total')); @endphp
                @forelse(($breakdown ?? []) as $row)
                    @php
                        $rowTotal = (float) ($row['total'] ?? 0);
                        $pct = $totalNominalBreakdown > 0 ? (($rowTotal / $totalNominalBreakdown) * 100) : 0;
                        $color = match($row['status']) {
                            'lunas' => 'bg-emerald-600',
                            'menunggu_verifikasi' => 'bg-amber-400',
                            'ditolak' => 'bg-rose-500',
                            default => 'bg-slate-400',
                        };
                        $label = match($row['status']) {
                            'lunas' => 'Lunas',
                            'menunggu_verifikasi' => 'Menunggu Verifikasi',
                            'ditolak' => 'Ditolak',
                            default => ucfirst(str_replace('_',' ', $row['status'])),
                        };
                    @endphp
                    <div>
                        <div class="flex items-center justify-between gap-3 font-body text-[12px]">
                            <span class="text-slate-700">{{ $label }} <span class="text-slate-400">({{ $row['jumlah'] }})</span></span>
                            <span class="font-mono text-[12px] tabular-nums text-slate-700">Rp {{ number_format($row['total'], 0, ',', '.') }}</span>
                        </div>
                        <div class="mt-1.5 h-2 rounded-full bg-slate-100">
                            <div class="h-2 rounded-full {{ $color }}" style="width: {{ max(3, $pct) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="py-8 text-center font-body text-[12px] text-slate-500">Belum ada data status pada periode ini.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="rounded-lg border border-light-outline-variant bg-white shadow-sm shadow-slate-200/40">
        <div class="border-b border-light-outline-variant px-4 py-3">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Daftar Transaksi</h3>
                    <p class="mt-0.5 font-body text-[12px] text-light-outline">Klik detail untuk melihat informasi transaksi lengkap.</p>
                </div>
            </div>

            <form method="GET" action="{{ route('admin.transaksi.index') }}" class="mt-4 flex flex-col gap-2 sm:flex-row sm:items-center">
                <input type="hidden" name="periode" value="{{ $selectedPeriode ?? $normalized['periode'] ?? 'bulan_ini' }}">
                <input type="hidden" name="per_page" value="{{ $perPage }}">
                <div class="flex-1">
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></span>
                        <input type="text" name="q" value="{{ $normalized['q'] }}" data-live-search="1" autocomplete="off" placeholder="Cari kode / nama siswa / NIS..." class="h-10 w-full rounded-lg border border-slate-300 bg-white py-0 pl-9 pr-3 font-body text-[12px] leading-normal text-slate-700 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                    </div>
                </div>
                <div class="sm:w-52">
                    <select name="tahun_ajaran_id" onchange="this.form.submit()" aria-label="Filter Tahun Ajaran" class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 py-0 font-body text-[12px] leading-normal text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        <option value="" @selected(empty($selectedTaTransaksi))>Semua Tahun Ajaran</option>
                        @foreach($tahunAjarans as $ta)
                            <option value="{{ $ta->id }}" @selected((string)$selectedTaTransaksi === (string)$ta->id)>{{ $ta->tahun }}{{ $ta->is_active ? ' (Aktif)' : '' }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1040px] border-collapse text-left">
                <thead>
                    <tr class="border-b border-light-outline-variant bg-slate-50/80 font-label text-[11px] uppercase tracking-[0.06em] text-light-outline">
                        <th class="px-3 py-2.5">Tanggal</th>
                        <th class="px-3 py-2.5">Kode</th>
                        <th class="px-3 py-2.5">Siswa</th>
                        <th class="px-3 py-2.5">Tahun Ajaran</th>
                        <th class="px-3 py-2.5 text-right">Nominal</th>
                        <th class="px-3 py-2.5">Metode</th>
                        <th class="px-3 py-2.5">Status</th>
                        <th class="px-3 py-2.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant font-body text-[12px]">
                    @forelse($transaksis as $t)
                        @php
                            $status = $t->status ?? 'lunas';
                            $statusLabel = match($status) {
                                'lunas' => 'Lunas',
                                'menunggu_verifikasi' => 'Menunggu Verifikasi',
                                'ditolak' => 'Ditolak',
                                default => ucfirst(str_replace('_',' ',$status)),
                            };
                            $statusClass = match($status) {
                                'lunas' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                                'menunggu_verifikasi' => 'bg-amber-50 text-amber-700 ring-amber-200',
                                'ditolak' => 'bg-rose-50 text-rose-700 ring-rose-200',
                                default => 'bg-slate-100 text-slate-600 ring-slate-200',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 whitespace-nowrap text-light-outline">{{ optional($t->tanggal_bayar)->format('d M Y, H:i') ?? '-' }}</td>
                            <td class="px-4 py-3 font-mono text-[12px] text-slate-700">{{ $t->kode_transaksi ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <p class="font-medium text-light-on-surface">{{ $t->siswa->nama_lengkap ?? '-' }}</p>
                                <p class="mt-0.5 text-xs text-light-outline">
                                    {{ $t->siswa->NIS ?? '-' }}
                                    &middot; {{ $t->siswa->kelas->nama_kelas ?? '-' }}
                                    @if($t->siswa?->kelas?->jurusan?->kode_jurusan)
                                        &middot; {{ $t->siswa->kelas->jurusan->kode_jurusan }}
                                    @endif
                                </p>
                            </td>
                            <td class="px-4 py-3 text-light-on-surface">{{ $t->tahunAjaran->tahun ?? '-' }}</td>
                            <td class="px-4 py-3 text-right font-mono text-[12px] tabular-nums text-light-on-surface">Rp {{ number_format((float) $t->nominal_bayar, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 capitalize text-light-outline">{{ $t->metode_pembayaran ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-1 font-label text-[11px] ring-1 {{ $statusClass }}">{{ $statusLabel }}</span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end">
                                    <button type="button" onclick="showTransaksiDetail({{ $t->id }})" title="Lihat detail transaksi" aria-label="Lihat detail transaksi {{ $t->kode_transaksi ?? '' }}" class="admin-action">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center">
                                <p class="font-label text-[13px] text-light-on-surface">Tidak ada transaksi ditemukan</p>
                                <p class="mt-1 font-body text-[12px] text-light-outline">Coba ubah kata kunci pencarian.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @php
            $currentPage = $transaksis->currentPage();
            $lastPage = $transaksis->lastPage();
            $pageItems = $lastPage <= 5
                ? range(1, $lastPage)
                : ($currentPage <= 3
                    ? [1, 2, 3, 4, '...', $lastPage]
                    : ($currentPage >= $lastPage - 2
                        ? [1, '...', $lastPage - 3, $lastPage - 2, $lastPage - 1, $lastPage]
                        : [1, '...', $currentPage - 1, $currentPage, $currentPage + 1, '...', $lastPage]));
            $paginationButton = 'inline-flex min-h-9 items-center justify-center rounded-lg border px-3 font-label text-[12px] shadow-sm transition';
        @endphp
        <div class="flex flex-col gap-3 border-t border-light-outline-variant px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-3">
                <p class="font-body text-[12px] text-light-outline">
                    Menampilkan {{ $transaksis->firstItem() ?? 0 }}-{{ $transaksis->lastItem() ?? 0 }} dari {{ $transaksis->total() }} data.
                </p>
                <form method="GET" action="{{ route('admin.transaksi.index') }}" class="m-0">
                    <input type="hidden" name="q" value="{{ request('q') }}">
                    <input type="hidden" name="tahun_ajaran_id" value="{{ $selectedTaTransaksi }}">
                    <input type="hidden" name="periode" value="{{ $selectedPeriode }}">
                    <label class="inline-flex items-center gap-2 font-body text-[12px] text-light-outline">
                        <span>Tampilkan</span>
                        <span class="relative inline-flex shrink-0 items-center">
                            <select name="per_page" onchange="this.form.submit()" class="min-w-[4.25rem] appearance-none rounded-lg border border-slate-300 bg-white py-1.5 pl-2.5 pr-8 font-body text-[12px] leading-5 text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                                @foreach($perPageOptions as $option)
                                    <option value="{{ $option }}" @selected($perPage === $option)>{{ $option }}</option>
                                @endforeach
                            </select>
                            <svg class="pointer-events-none absolute right-2 h-3.5 w-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                        <span>data</span>
                    </label>
                </form>
            </div>
            <nav class="flex flex-wrap items-center gap-2" aria-label="Paginasi riwayat transaksi">
                @if($transaksis->onFirstPage())
                    <span class="{{ $paginationButton }} pointer-events-none border-slate-200 bg-slate-100 text-slate-400" aria-disabled="true">Sebelumnya</span>
                @else
                    <a href="{{ $transaksis->previousPageUrl() }}" class="{{ $paginationButton }} border-slate-300 bg-white text-slate-700 hover:bg-slate-50">Sebelumnya</a>
                @endif

                @foreach($pageItems as $pageItem)
                    @if($pageItem === '...')
                        <span class="px-1 font-body text-[12px] text-slate-400" aria-hidden="true">...</span>
                    @elseif($pageItem === $currentPage)
                        <span class="{{ $paginationButton }} border-emerald-700 bg-emerald-700 text-white shadow-sm" aria-current="page">{{ $pageItem }}</span>
                    @else
                        <a href="{{ $transaksis->url($pageItem) }}" class="{{ $paginationButton }} border-slate-300 bg-white text-slate-700 hover:bg-slate-50">{{ $pageItem }}</a>
                    @endif
                @endforeach

                @if($transaksis->hasMorePages())
                    <a href="{{ $transaksis->nextPageUrl() }}" class="{{ $paginationButton }} border-slate-300 bg-white text-slate-700 hover:bg-slate-50">Berikutnya</a>
                @else
                    <span class="{{ $paginationButton }} pointer-events-none border-slate-200 bg-slate-100 text-slate-400" aria-disabled="true">Berikutnya</span>
                @endif
            </nav>
        </div>
    </section>
</div>

<div id="modal-detail-transaksi" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 p-4 backdrop-blur-[2px]">
    <div class="w-full max-w-2xl rounded-lg border border-slate-200 bg-white p-4 shadow-xl shadow-slate-900/10">
        <div class="flex items-start justify-between gap-4 border-b border-slate-200 pb-4">
            <div>
                <p class="font-label text-[11px] uppercase tracking-[0.08em] text-emerald-700">Detail Transaksi</p>
                <h3 id="dt-kode" class="mt-1 font-headline text-[16px] font-semibold text-light-on-surface">-</h3>
                <p id="dt-tanggal" class="mt-1 font-body text-[12px] text-light-outline">-</p>
            </div>
            <button type="button" onclick="closeTransaksiDetail()" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="rounded-xl bg-slate-50 p-4 ring-1 ring-slate-200"><p class="text-xs uppercase tracking-wide text-slate-500">Siswa</p><p id="dt-siswa" class="mt-1 font-medium text-slate-800">-</p><p id="dt-nis" class="mt-0.5 text-sm text-slate-500">-</p></div>
            <div class="rounded-xl bg-slate-50 p-4 ring-1 ring-slate-200"><p class="text-xs uppercase tracking-wide text-slate-500">Nominal</p><p id="dt-nominal" class="mt-1 font-mono text-lg font-semibold tabular-nums text-slate-800">-</p><p id="dt-status" class="mt-0.5 text-sm text-slate-500">-</p></div>
            <div><p class="text-xs uppercase tracking-wide text-slate-500">Kelas</p><p id="dt-kelas" class="mt-1 text-sm text-slate-800">-</p></div>
            <div><p class="text-xs uppercase tracking-wide text-slate-500">Tahun Ajaran</p><p id="dt-bulan" class="mt-1 text-sm text-slate-800">-</p></div>
            <div><p class="text-xs uppercase tracking-wide text-slate-500">Metode Pembayaran</p><p id="dt-metode" class="mt-1 text-sm text-slate-800">-</p></div>
            <div><p class="text-xs uppercase tracking-wide text-slate-500">Petugas</p><p id="dt-petugas" class="mt-1 text-sm text-slate-800">-</p></div>
            <div class="sm:col-span-2"><p class="text-xs uppercase tracking-wide text-slate-500">Catatan</p><p id="dt-catatan" class="mt-1 text-sm text-slate-800">-</p></div>
        </div>
        <div class="mt-5 flex justify-end border-t border-slate-200 pt-4">
            <button type="button" onclick="closeTransaksiDetail()" class="rounded-lg bg-emerald-700 px-3 py-2 font-label text-[12px] text-white hover:bg-emerald-800">Tutup</button>
        </div>
    </div>
</div>
@endsection

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const labels = @json($trend['labels'] ?? []);
    const lunas = @json($trend['masuk'] ?? []);
    const menunggu = @json($trend['menunggu'] ?? []);
    const fmt = (v) => 'Rp' + Number(v || 0).toLocaleString('id-ID');
    const ctx = document.getElementById('transaksiTrendChart');
    if (!ctx || !window.Chart) return;

    new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [
                {
                    label: 'Lunas',
                    data: lunas,
                    borderColor: '#059669',
                    backgroundColor: 'rgba(5, 150, 105, 0.10)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 2.5,
                    pointHoverRadius: 4,
                    pointBackgroundColor: '#059669'
                },
                {
                    label: 'Menunggu verifikasi',
                    data: menunggu,
                    borderColor: '#F59E0B',
                    backgroundColor: 'rgba(245, 158, 11, 0.08)',
                    borderWidth: 2,
                    borderDash: [5, 5],
                    fill: false,
                    tension: 0.35,
                    pointRadius: 2.5,
                    pointHoverRadius: 4,
                    pointBackgroundColor: '#F59E0B'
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
                        label: (context) => context.dataset.label + ': ' + fmt(context.parsed.y)
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#E2E8F0' },
                    ticks: {
                        maxTicksLimit: 6,
                        callback: (val) => 'Rp' + Number(val).toLocaleString('id-ID')
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: {
                        maxTicksLimit: 10,
                        maxRotation: 0,
                        autoSkip: true
                    }
                }
            }
        }
    });
});
</script>