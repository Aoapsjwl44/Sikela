<section data-activity-table class="rounded-lg border border-light-outline-variant bg-white shadow-sm shadow-slate-200/40 overflow-hidden">
    <div class="border-b border-light-outline-variant px-4 py-3">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Daftar Aktivitas</h3>
                <p data-activity-range class="mt-0.5 font-body text-[12px] text-light-outline">
                    @if($activities->total() > 0)
                        Menampilkan {{ $activities->firstItem() }}-{{ $activities->lastItem() }} dari {{ number_format($activities->total()) }} aktivitas.
                    @else
                        Belum ada data untuk ditampilkan.
                    @endif
                </p>
            </div>
            <div data-activity-total class="rounded-lg bg-slate-50 px-3 py-2 font-label text-[11px] text-light-outline ring-1 ring-slate-200">
                {{ number_format($activities->total()) }} data
            </div>
        </div>
        <p data-activity-refresh-status role="status" aria-live="polite" class="mt-2 font-body text-[11px] text-slate-400">Pembaruan otomatis setiap 15 detik.</p>

        <form method="GET" action="{{ url()->current() }}" class="mt-4 flex flex-col gap-2 sm:flex-row sm:items-center">
            <input type="hidden" name="per_page" value="{{ $perPage }}">
            <div class="relative min-w-0 flex-1">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
                <input id="filter-q" name="q" value="{{ $filters['q'] ?? request('q') }}" data-live-search="1" autocomplete="off" placeholder="Cari pengguna atau deskripsi..." class="h-10 w-full rounded-lg border border-slate-300 bg-white py-0 pl-9 pr-3 font-body text-[12px] leading-normal text-slate-700 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
            </div>
            @if(($filters['q'] ?? request('q')) !== '')
                <a href="{{ url()->current() }}" class="inline-flex h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 font-label text-[12px] leading-none text-slate-700 hover:bg-slate-50">Reset</a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[980px] border-collapse text-left">
            <thead>
                <tr class="border-b border-light-outline-variant bg-slate-50/80 font-label text-[11px] uppercase tracking-[0.06em] text-light-outline">
                    <th class="px-3 py-2.5 w-14">No</th>
                    <th class="px-3 py-2.5">Pengguna</th>
                    <th class="px-3 py-2.5">Aktivitas</th>
                    <th class="px-3 py-2.5">Kategori</th>
                    <th class="px-3 py-2.5">Objek</th>
                    <th class="px-3 py-2.5">Waktu</th>
                    <th class="px-3 py-2.5 text-right w-20">Detail</th>
                </tr>
            </thead>
            <tbody data-activity-rows class="divide-y divide-light-outline-variant font-body text-[12px]">
                @forelse($activities as $index => $activity)
                    @php
                        $categoryClasses = [
                            \App\Models\ActivityLog::CATEGORY_PENGGUNA => 'bg-sky-50 text-sky-700 ring-sky-200',
                            \App\Models\ActivityLog::CATEGORY_KEUANGAN => 'bg-amber-50 text-amber-700 ring-amber-200',
                            \App\Models\ActivityLog::CATEGORY_DATA_MASTER => 'bg-violet-50 text-violet-700 ring-violet-200',
                            \App\Models\ActivityLog::CATEGORY_CHATBOT => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                        ];
                        $actionClasses = [
                            \App\Models\ActivityLog::ACTION_CREATE => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                            \App\Models\ActivityLog::ACTION_UPDATE => 'bg-amber-50 text-amber-700 ring-amber-200',
                            \App\Models\ActivityLog::ACTION_DELETE => 'bg-rose-50 text-rose-700 ring-rose-200',
                        ];
                    @endphp
                    <tr class="align-top transition hover:bg-slate-50/70">
                        <td class="px-4 py-3 text-slate-500 tabular-nums">{{ $activities->firstItem() + $index }}</td>
                        <td class="px-4 py-3">
                            <p class="font-medium text-slate-900">{{ $activity->user?->name ?? 'Sistem' }}</p>
                            <p class="mt-0.5 text-[11px] text-slate-500">{{ $activity->user?->email ?? '-' }}</p>
                        </td>
                        <td class="max-w-[26rem] px-4 py-3">
                            <p class="leading-5 text-slate-800">{{ $activity->description }}</p>
                            <span class="mt-1.5 inline-flex rounded-full px-2 py-0.5 font-label text-[10px] font-medium ring-1 {{ $actionClasses[$activity->action] ?? 'bg-slate-100 text-slate-600 ring-slate-200' }}">
                                {{ $activity->actionLabel() }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex rounded-full px-2.5 py-1 font-label text-[10px] font-medium ring-1 {{ $categoryClasses[$activity->category] ?? 'bg-slate-100 text-slate-700 ring-slate-200' }}">
                                {{ $activity->categoryLabel() }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-slate-600">
                            <span class="font-medium text-slate-700">{{ $activity->subject_type ? class_basename($activity->subject_type) : '-' }}</span>
                            @if($activity->subject_id)
                                <span class="text-slate-400">#{{ $activity->subject_id }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-slate-600">
                            <p class="font-medium text-slate-700">{{ $activity->created_at?->format('d M Y') ?? '-' }}</p>
                            <p class="mt-0.5 text-[11px] text-slate-500">{{ $activity->created_at?->format('H:i:s') ?? '-' }} WIB</p>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <button
                                type="button"
                                class="activity-detail-btn admin-action"
                                title="Lihat detail"
                                aria-label="Lihat detail aktivitas"
                                data-detail-url="{{ route('admin.aktivitas.detail', $activity) }}"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 18 18.75 12 18.75 2.25 12 2.25 12z"/>
                                    <circle cx="12" cy="12" r="2.25"/>
                                </svg>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center">
                            <div class="mx-auto flex max-w-sm flex-col items-center">
                                <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400 ring-1 ring-slate-200">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </span>
                                <p class="mt-3 font-label text-[13px] font-semibold text-slate-800">Belum ada aktivitas</p>
                                <p class="mt-1 font-body text-[12px] leading-5 text-slate-500">Tidak ada riwayat aktivitas untuk kategori atau kata kunci ini. Coba ubah kata kunci pencarian atau lakukan aktivitas pada modul terkait.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div data-activity-pagination>
        @include('pages.admin.partials.pagination', ['paginator' => $activities, 'perPage' => $perPage, 'perPageOptions' => $perPageOptions])
    </div>
</section>

<div id="activityDetailModal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-950/40 p-4 backdrop-blur-[1px]" aria-hidden="true">
    <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-xl bg-white shadow-2xl ring-1 ring-slate-200">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <div class="flex items-center gap-3">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
                </span>
                <div>
                    <p class="font-headline text-[16px] font-semibold text-slate-900">Detail Aktivitas</p>
                    <p class="font-body text-[12px] text-slate-500">Informasi audit aktivitas pengguna pada sistem.</p>
                </div>
            </div>
            <button type="button" id="activityDetailClose" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div id="activityDetailContent" class="space-y-4 p-5 font-body text-[12px] text-slate-700"></div>
    </div>
</div>

<script>
(function () {
    const modal = document.getElementById('activityDetailModal');
    const content = document.getElementById('activityDetailContent');
    const closeBtn = document.getElementById('activityDetailClose');
    if (!modal || !content) return;

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        modal.setAttribute('aria-hidden', 'true');
    }

    async function openModal(url) {
        content.innerHTML = '<div class="flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-4 py-4 text-slate-500"><svg class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg><span>Memuat detail aktivitas...</span></div>';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.setAttribute('aria-hidden', 'false');

        try {
            const response = await fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            if (!response.ok) throw new Error('Gagal memuat detail aktivitas.');
            const data = await response.json();
            const metadata = data.metadata ? escapeHtml(JSON.stringify(data.metadata, null, 2)) : '';
            const subjectType = data.subject_type ? String(data.subject_type).split('\\').pop() : '';
            const subject = subjectType ? escapeHtml(subjectType) + (data.subject_id ? ' #' + escapeHtml(data.subject_id) : '') : '-';

            content.innerHTML = `
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div class="rounded-lg border border-slate-200 bg-slate-50/70 p-3"><p class="font-label text-[10px] font-medium uppercase tracking-[0.06em] text-slate-500">Pengguna</p><p class="mt-1.5 font-medium text-slate-900">${escapeHtml(data.user)}</p></div>
                    <div class="rounded-lg border border-slate-200 bg-slate-50/70 p-3"><p class="font-label text-[10px] font-medium uppercase tracking-[0.06em] text-slate-500">Waktu</p><p class="mt-1.5 font-medium text-slate-900">${escapeHtml(data.created_at)}</p></div>
                    <div class="rounded-lg border border-slate-200 bg-slate-50/70 p-3"><p class="font-label text-[10px] font-medium uppercase tracking-[0.06em] text-slate-500">Kategori</p><p class="mt-1.5 font-medium text-slate-900">${escapeHtml(data.category)}</p></div>
                    <div class="rounded-lg border border-slate-200 bg-slate-50/70 p-3"><p class="font-label text-[10px] font-medium uppercase tracking-[0.06em] text-slate-500">Jenis Aktivitas</p><p class="mt-1.5 font-medium text-slate-900">${escapeHtml(data.action)}</p></div>
                </div>
                <div class="rounded-lg border border-slate-200 p-4"><p class="font-label text-[10px] font-medium uppercase tracking-[0.06em] text-slate-500">Deskripsi</p><p class="mt-2 leading-5 text-slate-800">${escapeHtml(data.description)}</p></div>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div class="rounded-lg border border-slate-200 p-3"><p class="font-label text-[10px] font-medium uppercase tracking-[0.06em] text-slate-500">Objek</p><p class="mt-1.5 text-slate-800">${subject}</p></div>
                    <div class="rounded-lg border border-slate-200 p-3"><p class="font-label text-[10px] font-medium uppercase tracking-[0.06em] text-slate-500">Alamat IP</p><p class="mt-1.5 text-slate-800">${escapeHtml(data.ip_address || '-')}</p></div>
                </div>
                ${metadata ? `<div class="rounded-lg border border-slate-200 p-4"><p class="font-label text-[10px] font-medium uppercase tracking-[0.06em] text-slate-500">Metadata</p><pre class="mt-2 overflow-x-auto whitespace-pre-wrap rounded-lg bg-slate-50 p-3 font-mono text-[10px] leading-5 text-slate-700 ring-1 ring-slate-200">${metadata}</pre></div>` : ''}`;
        } catch (error) {
            content.innerHTML = `<div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-rose-700">${escapeHtml(error.message || 'Terjadi kesalahan saat memuat detail.')}</div>`;
        }
    }

    document.addEventListener('click', function (event) {
        const button = event.target.closest('.activity-detail-btn');
        if (button) {
            openModal(button.dataset.detailUrl);
            return;
        }
        if (event.target === modal) closeModal();
    });

    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeModal();
    });
})();
</script>

<script>
(function () {
    const table = document.querySelector('[data-activity-table]');
    const status = document.querySelector('[data-activity-refresh-status]');
    if (!table || !status) return;

    let isRefreshing = false;

    async function refreshActivityTable() {
        const activeElement = document.activeElement;
        const modal = document.getElementById('activityDetailModal');
        if (isRefreshing || document.hidden || (activeElement && activeElement.matches('[data-live-search]')) || (modal && !modal.classList.contains('hidden'))) {
            return;
        }

        isRefreshing = true;
        try {
            const response = await fetch(window.location.href, {
                cache: 'no-store',
                headers: {
                    'Accept': 'text/html',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (!response.ok) throw new Error('Server menolak pembaruan log aktivitas.');

            const html = await response.text();
            const refreshedDocument = new DOMParser().parseFromString(html, 'text/html');
            const refreshedTable = refreshedDocument.querySelector('[data-activity-table]');
            const refreshedRows = refreshedTable && refreshedTable.querySelector('[data-activity-rows]');
            const refreshedPagination = refreshedTable && refreshedTable.querySelector('[data-activity-pagination]');
            const currentRows = table.querySelector('[data-activity-rows]');
            const currentPagination = table.querySelector('[data-activity-pagination]');
            if (!refreshedRows || !refreshedPagination || !currentRows || !currentPagination) {
                throw new Error('Struktur tabel log aktivitas tidak ditemukan pada respons.');
            }

            currentRows.replaceWith(refreshedRows);
            currentPagination.replaceWith(refreshedPagination);

            const refreshedRange = refreshedTable.querySelector('[data-activity-range]');
            const currentRange = table.querySelector('[data-activity-range]');
            const refreshedTotal = refreshedTable.querySelector('[data-activity-total]');
            const currentTotal = table.querySelector('[data-activity-total]');
            if (refreshedRange && currentRange) currentRange.textContent = refreshedRange.textContent;
            if (refreshedTotal && currentTotal) currentTotal.textContent = refreshedTotal.textContent;

            const refreshedStats = refreshedDocument.querySelector('[data-activity-stats]');
            const currentStats = document.querySelector('[data-activity-stats]');
            if (refreshedStats && currentStats) currentStats.replaceWith(refreshedStats);

            status.textContent = `Diperbarui ${new Date().toLocaleTimeString('id-ID')}.`;
            status.classList.remove('text-rose-600');
            status.classList.add('text-slate-400');
        } catch (error) {
            status.textContent = 'Pembaruan otomatis gagal; muat ulang halaman untuk mencoba kembali.';
            status.classList.remove('text-slate-400');
            status.classList.add('text-rose-600');
            console.error('Gagal memperbarui tabel Log Aktivitas ADMIN.', error);
        } finally {
            isRefreshing = false;
        }
    }

    window.setInterval(refreshActivityTable, 15000);
    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) refreshActivityTable();
    });
})();
</script>

