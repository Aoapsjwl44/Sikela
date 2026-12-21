@extends('layouts.admin.admin')

@section('title', 'Tagihan - SIKELA')
@section('page_title', 'Tagihan')
@section('page_subtitle', 'Pantau data jenis tagihan dari bendahara.')

@section('content')
<div class="space-y-4 pb-4">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div class="min-w-0 flex-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
                <span>/</span><span>Monitoring Keuangan</span><span>/</span><span class="text-light-primary">Tagihan</span>
            </nav>
            <h2 class="mt-1 font-headline text-[20px] font-semibold leading-7 tracking-tight text-light-on-surface">Tagihan</h2>
            <p class="mt-1 font-body text-[12px] text-light-outline">Pantau data jenis tagihan dari bendahara. Admin hanya melihat data (tanpa edit/hapus).</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 lg:shrink-0">
            @php $taQuery = array_filter(['tahun_ajaran_id' => $selectedTahunAjaranId ?? null, 'jurusan_id' => $selectedJurusanId ?? null, 'q' => $filters['q'] ?? null, 'status' => ($filters['status'] ?? 'semua') !== 'semua' ? $filters['status'] : null], fn($v) => $v !== null && $v !== ''); @endphp
            <a href="{{ route('admin.jenis-pembayaran.export.excel', $taQuery) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg class="h-4 w-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 12L12 16.5m0 0L16.5 12M12 16.5V3"/></svg>
                <span>Export Excel</span>
            </a>
            <a href="{{ route('admin.jenis-pembayaran.export.pdf', $taQuery) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                <span>Export PDF</span>
            </a>
        </div>
    </div>

    <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
            <p class="font-label text-[12px] text-light-outline">Jenis Tagihan Aktif</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums" id="tagihan-stat-aktif">{{ $jenisTagihanAktif->count() }}</p>
            <p class="mt-1.5 font-body text-[12px] text-light-outline">Sumber: tabel jenis tagihan.</p>
        </article>
        <article class="rounded-lg border border-emerald-200/70 bg-emerald-50/40 p-4 shadow-sm shadow-emerald-100/40">
            <p class="font-label text-[12px] text-emerald-800/80">Total Jenis Tagihan</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-emerald-950 tabular-nums" id="tagihan-stat-total">{{ $tagihans->total() }}</p>
            <p class="mt-1.5 font-body text-[12px] text-emerald-800/70">Sesuai filter tahun ajaran/jurusan.</p>
        </article>
        <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
            <p class="font-label text-[12px] text-light-outline">Konteks Tahun Ajaran</p>
            <p class="mt-2 font-headline text-[18px] font-semibold leading-7 tracking-tight text-light-on-surface">{{ $activeTahunAjaran?->tahun ?? '-' }}</p>
            <p class="mt-1.5 font-body text-[12px] text-light-outline">Data tagihan diselaraskan dengan TA terpilih.</p>
        </article>
    </section>

    <section class="rounded-lg border border-light-outline-variant bg-white shadow-sm shadow-slate-200/40" id="tagihan-section">
        <div class="border-b border-light-outline-variant px-4 py-3">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Daftar Tagihan (Jenis Tagihan)</h3>
                    <p class="mt-0.5 font-body text-[12px] text-light-outline">Data dibaca langsung dari tabel jenis tagihan. Jika bendahara menambah data baru, daftar ini ikut terbarui.</p>
                </div>
                <div class="rounded-lg bg-slate-50 px-3 py-2 font-label text-[11px] text-light-outline ring-1 ring-slate-200" id="tagihan-total-badge">{{ number_format($tagihans->total()) }} data</div>
            </div>

            <form id="tagihan-filter-form" method="GET" action="{{ route('admin.jenis-pembayaran.index') }}" class="mt-4 grid grid-cols-1 gap-2 sm:grid-cols-2 xl:grid-cols-12">
                <input type="hidden" name="per_page" id="tagihan-filter-per-page" value="{{ $filters['per_page'] ?? 10 }}">
                <div class="xl:col-span-4">
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></span>
                        <input type="text" name="q" id="tagihan-filter-q" value="{{ $filters['q'] ?? '' }}" data-tagihan-search="1" placeholder="Cari nama tagihan, target, atau periode..." autocomplete="off" class="h-10 w-full rounded-lg border border-slate-300 bg-white py-0 pl-9 pr-3 font-body text-[12px] leading-normal text-slate-700 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                    </div>
                </div>
                <div class="xl:col-span-2">
                    <select name="tahun_ajaran_id" data-tagihan-filter="1" class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 py-0 font-body text-[12px] leading-normal text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        @foreach(($tahunAjarans ?? collect()) as $ta)
                            <option value="{{ $ta->id }}" @selected((string) ($selectedTahunAjaranId ?? '') === (string) $ta->id)>{{ $ta->tahun }}{{ $ta->is_active ? ' (Aktif)' : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="xl:col-span-2">
                    <select name="jurusan_id" data-tagihan-filter="1" class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 py-0 font-body text-[12px] leading-normal text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        <option value="">Semua Jurusan</option>
                        @foreach(($jurusans ?? collect()) as $jurusan)
                            <option value="{{ $jurusan->id }}" @selected((string) ($selectedJurusanId ?? '') === (string) $jurusan->id)>{{ $jurusan->kode_jurusan }}{{ $jurusan->nama_jurusan ? ' - '.$jurusan->nama_jurusan : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="xl:col-span-2">
                    <select name="status" data-tagihan-filter="1" class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 py-0 font-body text-[12px] leading-normal text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        <option value="semua" @selected(($filters['status'] ?? 'semua') === 'semua')>Semua Status</option>
                        <option value="aktif" @selected(($filters['status'] ?? '') === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected(($filters['status'] ?? '') === 'nonaktif')>Nonaktif</option>
                    </select>
                </div>
                <div class="xl:col-span-2">
                    <a href="{{ route('admin.jenis-pembayaran.index') }}" data-tagihan-reset="1" class="inline-flex h-10 w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-3 font-label text-[12px] leading-none text-slate-700 shadow-sm transition hover:bg-slate-50">Reset Filter</a>
                </div>
            </form>
        </div>

        <div id="tagihan-list">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[920px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-light-outline-variant bg-slate-50/80 font-label text-[11px] uppercase tracking-[0.06em] text-light-outline">
                            <th class="px-4 py-3">Jenis Tagihan</th>
                            <th class="px-4 py-3">Periode</th>
                            <th class="px-4 py-3">Target Sasaran</th>
                            <th class="px-4 py-3">Masa Berlaku</th>
                            <th class="px-4 py-3 text-right">Nominal Acuan</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant font-body text-[12px]">
                        @forelse($tagihans as $j)
                        @php
                            $periodeLabel = match($j->periode) {
                                'bulanan' => 'Bulanan',
                                'tahunan' => 'Tahunan',
                                'sekali_bayar' => 'Sekali bayar',
                                'berulang' => 'Berulang',
                                default => ucfirst((string) $j->periode),
                            };
                            $mulai = $j->tanggal_mulai ? \Carbon\Carbon::parse($j->tanggal_mulai)->format('d M Y') : '-';
                            $batas = $j->batas_waktu ? \Carbon\Carbon::parse($j->batas_waktu)->format('d M Y') : '-';
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3">
                                <p class="font-medium text-light-on-surface">{{ $j->nama_tagihan }}</p>
                                <p class="mt-0.5 text-[11px] text-light-outline line-clamp-1">{{ $j->deskripsi ?: '—' }}</p>
                            </td>
                            <td class="px-4 py-3 text-light-outline whitespace-nowrap">{{ $periodeLabel }}</td>
                            <td class="px-4 py-3 text-light-outline">{{ $j->target_sasaran ?: 'Semua Kelas' }}</td>
                            <td class="px-4 py-3 text-light-outline whitespace-nowrap">{{ $mulai }} s/d {{ $batas }}</td>
                            <td class="px-4 py-3 text-right font-mono text-[12px] tabular-nums text-light-on-surface whitespace-nowrap">Rp {{ number_format((float) $j->nominal, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                @if($j->is_aktif)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 font-label text-[11px] text-emerald-700 ring-1 ring-emerald-200"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Aktif</span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 font-label text-[11px] text-slate-600 ring-1 ring-slate-200"><span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>Nonaktif</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center">
                                <p class="font-label text-[13px] text-light-on-surface">Belum ada data tagihan.</p>
                                <p class="mt-1 font-body text-[12px] text-light-outline">Data jenis tagihan dari bendahara akan tampil di sini.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @include('pages.admin.partials.pagination', ['paginator' => $tagihans, 'perPage' => $filters['per_page'] ?? 10, 'perPageOptions' => [10, 15, 25, 50]])
        </div>
    </section>

    <section class="rounded-lg border border-light-outline-variant bg-white shadow-sm shadow-slate-200/40">
        <div class="border-b border-light-outline-variant px-4 py-3">
            <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Ringkasan Tarif SPP per Tingkat & Jurusan</h3>
            <p class="mt-0.5 font-body text-[12px] text-light-outline">Konteks pendukung sesuai tahun ajaran/jurusan (read-only). Data tagihan utama di atas bersumber dari tabel jenis tagihan.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[860px] border-collapse text-left">
                <thead>
                    <tr class="border-b border-light-outline-variant bg-slate-50/80 font-label text-[11px] uppercase tracking-[0.06em] text-light-outline">
                        <th class="px-4 py-3">Tingkat</th>
                        <th class="px-4 py-3">Jurusan</th>
                        <th class="px-4 py-3">Rombel</th>
                        <th class="px-4 py-3 text-right">Nominal SPP (Tahunan)</th>
                        <th class="px-4 py-3 text-right">Siswa Aktif</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant font-body text-[12px]">
                    @forelse($tarifRows as $r)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-4 py-3"><span class="inline-flex rounded-md bg-slate-100 px-2.5 py-1 font-label text-[11px] text-slate-700 ring-1 ring-slate-200">{{ $r->tingkat_kelas }}</span></td>
                        <td class="px-4 py-3">
                            <p class="font-medium text-light-on-surface">{{ $r->jurusan_kode }}</p>
                            <p class="mt-0.5 text-[11px] text-light-outline">{{ $r->jurusan_nama }}</p>
                        </td>
                        <td class="px-4 py-3 text-light-outline">{{ implode(', ', $r->rombel_list ?? []) ?: '-' }}</td>
                        <td class="px-4 py-3 text-right font-mono text-[12px] tabular-nums text-light-on-surface whitespace-nowrap">Rp {{ number_format((float) ($r->nominal ?? 0), 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right tabular-nums text-light-outline">{{ (int) ($r->siswa_aktif_count ?? 0) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center font-body text-[12px] text-light-outline">Belum ada data tarif untuk konteks ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
(function () {
    var isLoading = false;
    var searchTimer = null;
    function qs(id){ return document.getElementById(id); }
    function formEl(){ return qs('tagihan-filter-form'); }
    function buildUrl(pageUrl) {
        var url = pageUrl ? new URL(pageUrl, window.location.origin) : new URL("{{ route('admin.jenis-pembayaran.index') }}", window.location.origin);
        var f = formEl(); if (!f) return url.toString();
        var fd = new FormData(f);
        url.search = '';
        fd.forEach(function(v,k){ if (v !== null && String(v).trim() !== '') url.searchParams.set(k, v); });
        var perPageInList = document.querySelector('#tagihan-list select[name="per_page"]');
        if (perPageInList && perPageInList.value) url.searchParams.set('per_page', perPageInList.value);
        if (!pageUrl) url.searchParams.delete('page');
        return url.toString();
    }
    async function load(url, pushState) {
        if (isLoading) return;
        var list = qs('tagihan-list');
        var section = qs('tagihan-section');
        if (!list || !section) return;
        // jangan ganggu saat user mengetik di search? kita izinkan reload setelah debounce
        isLoading = true;
        try {
            var res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' }, cache: 'no-store' });
            if (!res.ok) throw new Error('Gagal memuat data tagihan.');
            var html = await res.text();
            var doc = new DOMParser().parseFromString(html, 'text/html');
            var freshList = doc.getElementById('tagihan-list');
            var freshBadge = doc.getElementById('tagihan-total-badge');
            var freshStatTotal = doc.getElementById('tagihan-stat-total');
            var freshStatAktif = doc.getElementById('tagihan-stat-aktif');
            if (freshList) list.replaceWith(freshList);
            if (freshBadge && qs('tagihan-total-badge')) qs('tagihan-total-badge').textContent = freshBadge.textContent;
            if (freshStatTotal && qs('tagihan-stat-total')) qs('tagihan-stat-total').textContent = freshStatTotal.textContent;
            if (freshStatAktif && qs('tagihan-stat-aktif')) qs('tagihan-stat-aktif').textContent = freshStatAktif.textContent;
            // sync per_page hidden
            var perPageInList = document.querySelector('#tagihan-list select[name="per_page"]');
            var hidden = qs('tagihan-filter-per-page');
            if (perPageInList && hidden) hidden.value = perPageInList.value;
            if (pushState !== false) window.history.replaceState({}, '', url);
        } catch (e) {
            console.error(e);
        } finally {
            isLoading = false;
        }
    }
    function submitFilters() { load(buildUrl(), true); }

    document.addEventListener('submit', function(e){
        var f = e.target;
        if (f && f.id === 'tagihan-filter-form') { e.preventDefault(); submitFilters(); return; }
        if (f && f.closest && f.closest('#tagihan-list') && f.querySelector('select[name="per_page"]')) {
            e.preventDefault();
            var sel = f.querySelector('select[name="per_page"]');
            var hidden = qs('tagihan-filter-per-page');
            if (hidden && sel) hidden.value = sel.value;
            submitFilters();
        }
    }, true);

    document.addEventListener('input', function(e){
        if (!e.target || !e.target.matches('[data-tagihan-search]')) return;
        clearTimeout(searchTimer);
        searchTimer = setTimeout(submitFilters, 300);
    });
    document.addEventListener('change', function(e){
        var el = e.target;
        if (!el) return;
        if (el.matches('[data-tagihan-filter]')) { submitFilters(); return; }
        if (el.matches('#tagihan-list select[name="per_page"]')) {
            var hidden = qs('tagihan-filter-per-page');
            if (hidden) hidden.value = el.value;
            submitFilters();
        }
    });
    document.addEventListener('click', function(e){
        var reset = e.target.closest('[data-tagihan-reset]');
        if (reset) {
            e.preventDefault();
            var q = qs('tagihan-filter-q'); if (q) q.value = '';
            var f = formEl();
            if (f) {
                var s = f.querySelector('select[name="status"]'); if (s) s.value = 'semua';
                var j = f.querySelector('select[name="jurusan_id"]'); if (j) j.value = '';
            }
            var hidden = qs('tagihan-filter-per-page'); if (hidden) hidden.value = '10';
            load(reset.getAttribute('href'), true);
            return;
        }
        var pageLink = e.target.closest('#tagihan-list a[href]');
        if (pageLink) {
            var href = pageLink.getAttribute('href') || '';
            if (href.indexOf('page=') !== -1 || href.indexOf('per_page=') !== -1) {
                e.preventDefault();
                load(href, true);
            }
        }
    });

    // Polling real-time: ambil data terbaru dari tabel jenis_tagihan (tanpa refresh penuh)
    async function refreshTagihan() {
        if (isLoading || document.hidden) return;
        var active = document.activeElement;
        if (active && (active.matches && (active.matches('[data-tagihan-search]') || active.tagName === 'SELECT' || active.tagName === 'INPUT' || active.tagName === 'TEXTAREA'))) {
            // jangan ganggu interaksi user; skip jika sedang fokus di form filter
            var f = formEl();
            if (f && f.contains(active)) return;
        }
        await load(window.location.href, false);
    }
    window.setInterval(refreshTagihan, 15000);
    document.addEventListener('visibilitychange', function(){ if (!document.hidden) refreshTagihan(); });
})();
</script>
@endsection