@extends('layouts.admin.admin')

@section('title', 'Riwayat Transaksi - SIKELA')

@section('content')
<main class="flex-1 space-y-5 px-4 py-4 pb-16 sm:px-5 lg:px-6">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
                <span>/</span><span>Monitoring Keuangan</span><span>/</span><span class="text-light-primary">Riwayat Transaksi</span>
            </nav>
            <h2 class="mt-1 font-headline text-[20px] font-semibold leading-7 tracking-tight text-light-on-surface">Riwayat Transaksi</h2>
            <p class="mt-1 font-body text-[12px] text-light-outline">Pantau transaksi pembayaran SPP berdasarkan periode, status, metode, dan kata kunci.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.transaksi.export.excel', request()->query()) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm hover:bg-slate-50">
                <svg class="h-4 w-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 12L12 16.5m0 0L16.5 12M12 16.5V3"/></svg>
                <span>Export Excel</span>
            </a>
            <a href="{{ route('admin.transaksi.export.pdf', request()->query()) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm hover:bg-slate-50">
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
            <p class="mt-3 font-label text-title-md tracking-tight text-light-on-surface">{{ $summary['start']->format('d M Y') }} - {{ $summary['end']->format('d M Y') }}</p>
            <p class="mt-1.5 font-body text-[12px] text-light-outline">Filter berlaku untuk KPI, grafik, tabel, dan export.</p>
        </article>
    </section>

    <section class="grid grid-cols-1 gap-4 xl:grid-cols-12">
        <div class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40 xl:col-span-8">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Tren Nominal Transaksi</h3>
                    <p class="mt-0.5 font-body text-[12px] text-light-outline">Perbandingan nominal lunas dan menunggu verifikasi.</p>
                </div>
                <div class="flex items-center gap-4 font-label text-[11px] text-light-outline">
                    <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-sm bg-emerald-600"></span>Lunas</span>
                    <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-sm bg-amber-400"></span>Menunggu</span>
                </div>
            </div>
            @php
                $maxVal = max(1, max(array_merge($trend['masuk'], $trend['menunggu'], [0])));
                $barCount = max(1, count($trend['labels']));
            @endphp
            <div class="mt-5 overflow-x-auto">
                <div class="min-w-[640px]">
                    <div class="flex h-56 items-end gap-2 border-b border-slate-200 pb-2">
                        @forelse($trend['labels'] as $i => $label)
                            @php $m = $trend['masuk'][$i] ?? 0; $w = $trend['menunggu'][$i] ?? 0; @endphp
                            <div class="flex flex-1 flex-col items-center gap-1">
                                <div class="flex h-48 w-full items-end justify-center gap-1">
                                    <div class="w-full max-w-[18px] rounded-t-sm bg-emerald-600/85" style="height: {{ max(2, ($m / $maxVal) * 100) }}%" title="Lunas: Rp {{ number_format($m,0,',','.') }}"></div>
                                    <div class="w-full max-w-[18px] rounded-t-sm bg-amber-400/90" style="height: {{ max(2, ($w / $maxVal) * 100) }}%" title="Menunggu: Rp {{ number_format($w,0,',','.') }}"></div>
                                </div>
                                <span class="text-[10px] leading-tight text-slate-500 {{ $barCount > 12 ? '[writing-mode:vertical-rl] rotate-180 mt-1' : '' }}">{{ $label }}</span>
                            </div>
                        @empty
                            <div class="flex h-full w-full items-center justify-center text-sm text-slate-500">Tidak ada data pada periode ini.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40 xl:col-span-4">
            <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Komposisi Status</h3>
            <p class="mt-0.5 font-body text-[12px] text-light-outline">Distribusi jumlah dan nominal transaksi.</p>
            <div class="mt-4 space-y-3">
                @php $totalNominalBreakdown = max(1, collect($breakdown)->sum('total')); @endphp
                @forelse($breakdown as $row)
                    @php
                        $pct = ($row['total'] / $totalNominalBreakdown) * 100;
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

            <form method="GET" action="{{ route('admin.transaksi.index') }}" class="mt-4 grid grid-cols-1 gap-3 md:grid-cols-12">
                <div class="md:col-span-3">
                    <label class="block font-label text-[11px] text-light-outline">Periode</label>
                    <select name="periode" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        <option value="hari_ini" {{ $normalized['periode']==='hari_ini' ? 'selected' : '' }}>Hari ini</option>
                        <option value="minggu_ini" {{ $normalized['periode']==='minggu_ini' ? 'selected' : '' }}>Minggu ini</option>
                        <option value="bulan_ini" {{ $normalized['periode']==='bulan_ini' ? 'selected' : '' }}>Bulan ini</option>
                        <option value="bulan_lalu" {{ $normalized['periode']==='bulan_lalu' ? 'selected' : '' }}>Bulan lalu</option>
                        <option value="custom" {{ $normalized['periode']==='custom' ? 'selected' : '' }}>Rentang kustom</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block font-label text-[11px] text-light-outline">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ request('start_date', $normalized['start']->format('Y-m-d')) }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                </div>
                <div class="md:col-span-2">
                    <label class="block font-label text-[11px] text-light-outline">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ request('end_date', $normalized['end']->format('Y-m-d')) }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                </div>
                <div class="md:col-span-2">
                    <label class="block font-label text-[11px] text-light-outline">Status</label>
                    <select name="status" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        <option value="">Semua status</option>
                        <option value="lunas" {{ $normalized['status']==='lunas' ? 'selected' : '' }}>Lunas</option>
                        <option value="menunggu_verifikasi" {{ $normalized['status']==='menunggu_verifikasi' ? 'selected' : '' }}>Menunggu verifikasi</option>
                        <option value="ditolak" {{ $normalized['status']==='ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                <div class="md:col-span-3">
                    <label class="block font-label text-[11px] text-light-outline">Metode</label>
                    <select name="metode_pembayaran" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        <option value="">Semua metode</option>
                        <option value="tunai" {{ $normalized['metode']==='tunai' ? 'selected' : '' }}>Tunai</option>
                        <option value="transfer" {{ $normalized['metode']==='transfer' ? 'selected' : '' }}>Transfer</option>
                    </select>
                </div>
                <div class="md:col-span-4">
                    <label class="block font-label text-[11px] text-light-outline">Cari (kode / nama / NIS / bulan)</label>
                    <input type="text" name="q" value="{{ $normalized['q'] }}" placeholder="Contoh: TRX-..., nama siswa, NIS" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                </div>
                <div class="md:col-span-3">
                    <label class="block font-label text-[11px] text-light-outline">Urutkan</label>
                    <select name="sort" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        <option value="terbaru" {{ $normalized['sort']==='terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="terlama" {{ $normalized['sort']==='terlama' ? 'selected' : '' }}>Terlama</option>
                        <option value="nominal_desc" {{ $normalized['sort']==='nominal_desc' ? 'selected' : '' }}>Nominal terbesar</option>
                        <option value="nominal_asc" {{ $normalized['sort']==='nominal_asc' ? 'selected' : '' }}>Nominal terkecil</option>
                    </select>
                </div>
                <div class="md:col-span-5 flex items-end gap-2">
                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-3 py-2 font-label text-[12px] text-white hover:bg-slate-800">Terapkan Filter</button>
                    <a href="{{ route('admin.transaksi.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 hover:bg-slate-50">Reset</a>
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
                        <th class="px-3 py-2.5">Bulan / TA</th>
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
                                <p class="mt-0.5 text-xs text-light-outline">{{ $t->siswa->NIS ?? '-' }} · {{ $t->siswa->kelas->nama_kelas ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-3 text-light-on-surface">
                                <p class="capitalize">{{ $t->bulan_saat_bayar ?? '-' }}</p>
                                <p class="mt-0.5 text-xs text-light-outline">{{ $t->tahunAjaran->tahun ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-3 text-right font-mono text-[12px] tabular-nums text-light-on-surface">Rp {{ number_format((float) $t->nominal_bayar, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 capitalize text-light-outline">{{ $t->metode_pembayaran ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-1 font-label text-[11px] ring-1 {{ $statusClass }}">{{ $statusLabel }}</span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <button type="button" onclick="showTransaksiDetail({{ $t->id }})" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 font-label text-[11px] text-slate-700 hover:bg-slate-50">
                                    Detail
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center">
                                <p class="font-label text-[13px] text-light-on-surface">Tidak ada transaksi ditemukan</p>
                                <p class="mt-1 font-body text-[12px] text-light-outline">Coba ubah periode atau filter pencarian.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-light-outline-variant px-4 py-3">
            {{ $transaksis->links() }}
        </div>
    </section>
</main>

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
            <div><p class="text-xs uppercase tracking-wide text-slate-500">Bulan / Tahun Ajaran</p><p id="dt-bulan" class="mt-1 text-sm text-slate-800">-</p></div>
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

@push('scripts')
<script>
function showTransaksiDetail(id) {
    fetch(`{{ url('admin/transaksi') }}/${id}`, { headers: { 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(d => {
            document.getElementById('dt-kode').textContent = d.kode_transaksi || '-';
            document.getElementById('dt-tanggal').textContent = d.tanggal_bayar || '-';
            document.getElementById('dt-siswa').textContent = d.siswa || '-';
            document.getElementById('dt-nis').textContent = `NIS: ${d.nis || '-'}`;
            document.getElementById('dt-nominal').textContent = d.nominal_bayar_fmt || '-';
            document.getElementById('dt-status').textContent = `Status: ${d.status || '-'}`;
            document.getElementById('dt-kelas').textContent = d.kelas || '-';
            document.getElementById('dt-bulan').textContent = `${d.bulan_saat_bayar || '-'} / ${d.tahun_ajaran || '-'}`;
            document.getElementById('dt-metode').textContent = d.metode_pembayaran || '-';
            document.getElementById('dt-petugas').textContent = d.petugas || '-';
            document.getElementById('dt-catatan').textContent = d.catatan || '-';
            const m = document.getElementById('modal-detail-transaksi');
            m.classList.remove('hidden'); m.classList.add('flex');
        })
        .catch(() => alert('Gagal memuat detail transaksi.'));
}
function closeTransaksiDetail() {
    const m = document.getElementById('modal-detail-transaksi');
    m.classList.add('hidden'); m.classList.remove('flex');
}
</script>
@endpush
