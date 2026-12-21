@extends('layouts.admin.admin')

@section('title', 'Persetujuan Anggaran - SIKELA')
@section('page_title', 'Persetujuan Anggaran')
@section('page_subtitle', 'Tinjau dan proses pengajuan anggaran dari Bendahara.')

@section('content')
@php
    $statusStyles = [
        'pending' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'disetujui' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'ditolak' => 'bg-rose-50 text-rose-700 ring-rose-200',
    ];
    $statusLabels = [
        'pending' => 'Menunggu',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
    ];
    $totalCount = $counts['total'] ?? $anggarans->total();
    $pendingCount = $counts['pending'] ?? 0;
    $disetujuiCount = $counts['disetujui'] ?? 0;
    $ditolakCount = $counts['ditolak'] ?? 0;
    $rejectUrlTemplate = route('admin.anggaran.tolak', ['id' => '__ID__']);
@endphp

<div class="space-y-4 pb-4">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div class="min-w-0 flex-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
                <span>/</span><span>Monitoring Keuangan</span><span>/</span><span class="text-light-primary">Persetujuan Anggaran</span>
            </nav>
            <h2 class="mt-1 font-headline text-[20px] font-semibold leading-7 tracking-tight text-light-on-surface">Persetujuan Anggaran</h2>
            <p class="mt-1 font-body text-[12px] text-light-outline">Tinjau dan proses pengajuan anggaran dari Bendahara.</p>
        </div>
        <div class="inline-flex w-fit shrink-0 items-center gap-2 rounded-lg bg-amber-50 px-3 py-2 font-label text-[11px] text-amber-800 ring-1 ring-amber-200">
            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
            <span data-admin-anggaran-pending-count>{{ number_format($pendingCount) }}</span> menunggu
        </div>
    </div>

    <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
            <p class="font-label text-[12px] text-light-outline">Total Pengajuan</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums" data-admin-anggaran-metric="total">{{ number_format($totalCount) }}</p>
            <p class="mt-1.5 font-body text-[12px] text-light-outline">Seluruh pengajuan anggaran yang masuk.</p>
        </article>
        <article class="rounded-lg border border-amber-200/70 bg-amber-50/40 p-4 shadow-sm shadow-amber-100/40">
            <p class="font-label text-[12px] text-amber-800/80">Menunggu</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-amber-950 tabular-nums" data-admin-anggaran-metric="pending">{{ number_format($pendingCount) }}</p>
            <p class="mt-1.5 font-body text-[12px] text-amber-800/70">Perlu keputusan admin.</p>
        </article>
        <article class="rounded-lg border border-emerald-200/70 bg-emerald-50/40 p-4 shadow-sm shadow-emerald-100/40">
            <p class="font-label text-[12px] text-emerald-800/80">Disetujui</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-emerald-950 tabular-nums" data-admin-anggaran-metric="disetujui">{{ number_format($disetujuiCount) }}</p>
            <p class="mt-1.5 font-body text-[12px] text-emerald-800/70">Pengajuan yang telah disetujui.</p>
        </article>
        <article class="rounded-lg border border-rose-200/70 bg-rose-50/40 p-4 shadow-sm shadow-rose-100/40">
            <p class="font-label text-[12px] text-rose-800/80">Ditolak</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-rose-950 tabular-nums" data-admin-anggaran-metric="ditolak">{{ number_format($ditolakCount) }}</p>
            <p class="mt-1.5 font-body text-[12px] text-rose-800/70">Pengajuan yang perlu perbaikan/ditolak.</p>
        </article>
    </section>

    <section class="rounded-lg border border-light-outline-variant bg-white shadow-sm shadow-slate-200/40">
        <div class="border-b border-light-outline-variant px-4 py-3">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Daftar Pengajuan</h3>
                    <p class="mt-0.5 font-body text-[12px] text-light-outline">Ringkasan pengajuan tampil ringkas; buka detail untuk rincian lengkap.</p>
                </div>
            </div>

            <form id="anggaran-filter-form" method="GET" action="{{ route('admin.anggaran.index') }}" class="mt-4 grid grid-cols-1 gap-2 sm:grid-cols-2 xl:grid-cols-12">
                <input type="hidden" name="per_page" id="anggaran-filter-per-page" value="{{ $filters['per_page'] ?? 10 }}">
                <div class="xl:col-span-6">
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </span>
                        <input type="text" name="q" id="anggaran-filter-q" value="{{ $filters['q'] ?? '' }}" data-anggaran-search="1" placeholder="Cari kode, judul, rincian, atau pemohon..." autocomplete="off" class="h-10 w-full rounded-lg border border-slate-300 bg-white py-0 pl-9 pr-3 font-body text-[12px] leading-normal text-slate-700 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                    </div>
                </div>
                <div class="xl:col-span-3">
                    <select name="status" id="anggaran-filter-status" data-anggaran-filter="1" class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 py-0 font-body text-[12px] leading-normal text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        <option value="semua" @selected(($filters['status'] ?? 'semua') === 'semua')>Semua Status</option>
                        <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>Menunggu</option>
                        <option value="disetujui" @selected(($filters['status'] ?? '') === 'disetujui')>Disetujui</option>
                        <option value="ditolak" @selected(($filters['status'] ?? '') === 'ditolak')>Ditolak</option>
                    </select>
                </div>
                <div class="xl:col-span-3">
                    <a href="{{ route('admin.anggaran.index') }}" data-anggaran-reset="1" class="inline-flex h-10 w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-3 font-label text-[12px] leading-none text-slate-700 shadow-sm transition hover:bg-slate-50">Reset Filter</a>
                </div>
            </form>
        </div>

        <div data-admin-anggaran-list>
            <div class="flex items-center justify-between gap-3 border-b border-light-outline-variant bg-slate-50/40 px-4 py-2.5">
                <p class="font-body text-[12px] text-light-outline">
                    Menampilkan <span class="font-label text-light-on-surface">{{ $anggarans->firstItem() ?? 0 }}-{{ $anggarans->lastItem() ?? 0 }}</span> dari <span class="font-label text-light-on-surface" data-admin-anggaran-total-count>{{ number_format($anggarans->total()) }}</span> data
                </p>
                <p class="hidden font-body text-[11px] text-light-outline sm:block">Data diperbarui otomatis.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[980px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-light-outline-variant bg-slate-50/80 font-label text-[11px] uppercase tracking-[0.06em] text-light-outline">
                            <th class="w-[12%] px-4 py-3">Kode</th>
                            <th class="w-[30%] px-4 py-3">Pengajuan</th>
                            <th class="w-[14%] px-4 py-3">Pemohon</th>
                            <th class="w-[14%] px-4 py-3 text-right">Nominal</th>
                            <th class="w-[12%] px-4 py-3">Status</th>
                            <th class="w-[18%] px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant font-body text-[12px]">
                        @forelse($anggarans as $item)
                            @php
                                $status = $item->status_pengajuan;
                                $statusLabel = $statusLabels[$status] ?? ucfirst((string) $status);
                                $statusClass = $statusStyles[$status] ?? 'bg-slate-100 text-slate-600 ring-slate-200';
                            @endphp
                            <tr class="align-top transition hover:bg-slate-50/70">
                                <td class="whitespace-nowrap px-4 py-3">
                                    <span class="font-mono text-[12px] text-slate-700">{{ $item->kode_pengajuan }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="min-w-[14rem] max-w-[26rem]">
                                        <p class="font-label text-[12px] font-semibold leading-5 text-light-on-surface break-words">{{ $item->judul_pengajuan }}</p>
                                        <p class="mt-1 break-words font-body text-[12px] leading-5 text-light-outline" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">{{ $item->rincian_pengajuan }}</p>
                                        @if($item->catatan_pengajuan)
                                            <p class="mt-1.5 truncate font-body text-[11px] leading-4 text-rose-700">
                                                <span class="font-label font-semibold">Catatan:</span> {{ $item->catatan_pengajuan }}
                                            </p>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <p class="max-w-[12rem] truncate font-body text-[12px] text-light-on-surface" title="{{ $item->bendahara?->name ?? '-' }}">{{ $item->bendahara?->name ?? '-' }}</p>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-right font-label text-[12px] font-semibold tabular-nums text-light-on-surface">
                                    Rp {{ number_format((float) $item->nominal_pengajuan, 0, ',', '.') }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <span class="inline-flex whitespace-nowrap rounded-full px-2.5 py-1 font-label text-[11px] ring-1 {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-1.5 whitespace-nowrap">
                                        <button type="button"
                                            class="admin-action"
                                            title="Lihat detail pengajuan"
                                            aria-label="Lihat detail pengajuan {{ $item->kode_pengajuan }}"
                                            data-anggaran-detail
                                            data-kode="{{ e($item->kode_pengajuan) }}"
                                            data-judul="{{ e($item->judul_pengajuan) }}"
                                            data-rincian="{{ e($item->rincian_pengajuan) }}"
                                            data-pemohon="{{ e($item->bendahara?->name ?? '-') }}"
                                            data-nominal="Rp {{ number_format((float) $item->nominal_pengajuan, 0, ',', '.') }}"
                                            data-status="{{ e($statusLabel) }}"
                                            data-status-class="{{ e($statusClass) }}"
                                            data-catatan="{{ e($item->catatan_pengajuan ?? '') }}">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        </button>

                                        @if($status === 'pending')
                                            <form action="{{ route('admin.anggaran.setujui', $item->id) }}" method="POST" class="m-0 inline-flex">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-emerald-700 px-3 font-label text-[11px] font-semibold text-white shadow-sm shadow-emerald-900/10 transition hover:bg-emerald-800">
                                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">check</span>
                                                    <span>Setujui</span>
                                                </button>
                                            </form>
                                            <button type="button"
                                                class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg border border-rose-200 bg-white px-3 font-label text-[11px] font-semibold text-rose-700 shadow-sm transition hover:bg-rose-50"
                                                data-anggaran-reject
                                                data-action="{{ route('admin.anggaran.tolak', $item->id) }}"
                                                data-kode="{{ e($item->kode_pengajuan) }}"
                                                data-judul="{{ e($item->judul_pengajuan) }}">
                                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">close</span>
                                                <span>Tolak</span>
                                            </button>
                                        @else
                                            <span class="inline-flex h-9 items-center px-1 font-body text-[11px] text-light-outline">Diproses</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-12 text-center">
                                    <div class="mx-auto flex max-w-sm flex-col items-center">
                                        <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400 ring-1 ring-slate-200">
                                            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">account_balance_wallet</span>
                                        </span>
                                        <p class="mt-3 font-label text-[13px] font-semibold text-slate-800">Belum ada pengajuan anggaran</p>
                                        <p class="mt-1 font-body text-[12px] leading-5 text-slate-500">Pengajuan dari Bendahara akan muncul di sini, atau coba ubah filter pencarian.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @php
                $currentPage = $anggarans->currentPage();
                $lastPage = $anggarans->lastPage();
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
                        Menampilkan {{ $anggarans->firstItem() ?? 0 }}-{{ $anggarans->lastItem() ?? 0 }} dari {{ $anggarans->total() }} data.
                    </p>
                    <form method="GET" action="{{ route('admin.anggaran.index') }}" class="m-0">
                        <input type="hidden" name="q" value="{{ $filters['q'] ?? '' }}">
                        <input type="hidden" name="status" value="{{ $filters['status'] ?? 'semua' }}">
                        <label class="inline-flex items-center gap-2 font-body text-[12px] text-light-outline">
                            <span>Tampilkan</span>
                            <span class="relative inline-flex shrink-0 items-center">
                                <select name="per_page" data-anggaran-filter="1" class="min-w-[4.25rem] appearance-none rounded-lg border border-slate-300 bg-white py-1.5 pl-2.5 pr-8 font-body text-[12px] leading-5 text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                                    @foreach([10, 15, 25, 50] as $option)
                                        <option value="{{ $option }}" @selected(($filters['per_page'] ?? 10) == $option)>{{ $option }}</option>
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
                <nav class="flex flex-wrap items-center gap-2" aria-label="Paginasi pengajuan anggaran">
                    @if ($anggarans->onFirstPage())
                        <span class="{{ $paginationButton }} cursor-not-allowed border-slate-200 bg-slate-100 text-slate-400">Sebelumnya</span>
                    @else
                        <a href="{{ $anggarans->previousPageUrl() }}" class="{{ $paginationButton }} border-slate-300 bg-white text-slate-700 hover:bg-slate-50">Sebelumnya</a>
                    @endif

                    <div class="flex flex-wrap items-center gap-1.5">
                        @foreach ($pageItems as $page)
                            @if ($page === '...')
                                <span class="inline-flex min-w-9 items-center justify-center px-1 font-body text-[12px] text-slate-400">...</span>
                            @elseif ($page === $currentPage)
                                <span class="inline-flex min-h-9 min-w-9 items-center justify-center rounded-lg border border-emerald-700 bg-emerald-700 px-2.5 font-label text-[12px] font-semibold text-white shadow-sm">{{ $page }}</span>
                            @else
                                <a href="{{ $anggarans->url($page) }}" class="inline-flex min-h-9 min-w-9 items-center justify-center rounded-lg border border-slate-300 bg-white px-2.5 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">{{ $page }}</a>
                            @endif
                        @endforeach
                    </div>

                    @if ($anggarans->hasMorePages())
                        <a href="{{ $anggarans->nextPageUrl() }}" class="{{ $paginationButton }} border-slate-300 bg-white text-slate-700 hover:bg-slate-50">Berikutnya</a>
                    @else
                        <span class="{{ $paginationButton }} cursor-not-allowed border-slate-200 bg-slate-100 text-slate-400">Berikutnya</span>
                    @endif
                </nav>
            </div>
        </div>
    </section>

    <p data-admin-anggaran-refresh-status role="status" aria-live="polite" class="text-right font-body text-[11px] text-slate-400">Daftar diperbarui otomatis setiap 15 detik.</p>
</div>

{{-- Modal Detail Pengajuan --}}
<div id="anggaran-detail-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4" aria-hidden="true">
    <div class="w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-xl" role="dialog" aria-modal="true" aria-labelledby="anggaran-detail-title">
        <div class="flex items-start justify-between gap-3 border-b border-light-outline-variant pb-3">
            <div class="min-w-0">
                <p class="font-label text-[11px] uppercase tracking-[0.06em] text-light-outline">Detail Pengajuan</p>
                <h3 id="anggaran-detail-title" class="mt-1 font-headline text-[18px] font-semibold leading-6 text-light-on-surface">-</h3>
                <p id="anggaran-detail-kode" class="mt-1 font-mono text-[12px] text-slate-500">-</p>
            </div>
            <button type="button" id="anggaran-detail-close" class="rounded-lg p-1.5 text-light-outline transition hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup detail">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="rounded-lg border border-light-outline-variant bg-slate-50/70 p-3">
                <p class="font-label text-[11px] uppercase tracking-[0.04em] text-light-outline">Pemohon</p>
                <p id="anggaran-detail-pemohon" class="mt-1 font-body text-[12px] text-light-on-surface">-</p>
            </div>
            <div class="rounded-lg border border-light-outline-variant bg-slate-50/70 p-3">
                <p class="font-label text-[11px] uppercase tracking-[0.04em] text-light-outline">Nominal</p>
                <p id="anggaran-detail-nominal" class="mt-1 font-label text-[14px] font-semibold tabular-nums text-light-on-surface">-</p>
            </div>
        </div>

        <div class="mt-3">
            <p class="font-label text-[11px] uppercase tracking-[0.04em] text-light-outline">Status</p>
            <div class="mt-1.5">
                <span id="anggaran-detail-status" class="inline-flex whitespace-nowrap rounded-full px-2.5 py-1 font-label text-[11px] ring-1 bg-slate-100 text-slate-600 ring-slate-200">-</span>
            </div>
        </div>

        <div class="mt-4">
            <p class="font-label text-[11px] uppercase tracking-[0.04em] text-light-outline">Rincian Pengajuan</p>
            <div class="mt-1.5 rounded-lg border border-light-outline-variant bg-white p-3">
                <p id="anggaran-detail-rincian" class="whitespace-pre-line break-words font-body text-[12px] leading-6 text-slate-700">-</p>
            </div>
        </div>

        <div id="anggaran-detail-catatan-wrap" class="mt-4 hidden">
            <p class="font-label text-[11px] uppercase tracking-[0.04em] text-light-outline">Catatan Admin</p>
            <div class="mt-1.5 rounded-lg border border-rose-100 bg-rose-50/70 p-3">
                <p id="anggaran-detail-catatan" class="whitespace-pre-line break-words font-body text-[12px] leading-6 text-rose-700">-</p>
            </div>
        </div>

        <div class="mt-5 flex justify-end border-t border-light-outline-variant pt-4">
            <button type="button" id="anggaran-detail-ok" class="inline-flex h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">Tutup</button>
        </div>
    </div>
</div>

{{-- Modal Tolak Pengajuan --}}
<div id="anggaran-reject-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4" aria-hidden="true">
    <div class="w-full max-w-lg rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-xl" role="dialog" aria-modal="true" aria-labelledby="anggaran-reject-title">
        <div class="flex items-start justify-between gap-3 border-b border-light-outline-variant pb-3">
            <div class="min-w-0">
                <p class="font-label text-[11px] uppercase tracking-[0.06em] text-rose-700">Tolak Pengajuan</p>
                <h3 id="anggaran-reject-title" class="mt-1 font-headline text-[18px] font-semibold leading-6 text-light-on-surface">Konfirmasi Penolakan</h3>
                <p id="anggaran-reject-meta" class="mt-1 font-body text-[12px] text-light-outline">-</p>
            </div>
            <button type="button" id="anggaran-reject-close" class="rounded-lg p-1.5 text-light-outline transition hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup modal tolak">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <form id="anggaran-reject-form" method="POST" action="#" class="mt-4 space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label for="anggaran-reject-note" class="mb-1.5 block font-label text-[12px] text-light-on-surface">Catatan penolakan <span class="font-body font-normal text-light-outline">(opsional)</span></label>
                <textarea id="anggaran-reject-note" name="catatan_pengajuan" rows="4" maxlength="2000" placeholder="Contoh: Rincian anggaran perlu dilengkapi..." class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 font-body text-[12px] leading-5 text-slate-700 placeholder:text-slate-400 focus:border-rose-400 focus:outline-none focus:ring-2 focus:ring-rose-500/10"></textarea>
                <p class="mt-1.5 font-body text-[11px] text-light-outline">Catatan akan dikirim ke Bendahara bersama status penolakan.</p>
            </div>
            <div class="flex items-center justify-end gap-2 border-t border-light-outline-variant pt-4">
                <button type="button" id="anggaran-reject-cancel" class="inline-flex h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">Batal</button>
                <button type="submit" class="inline-flex h-10 items-center justify-center gap-1.5 rounded-lg bg-rose-600 px-4 font-label text-[12px] font-semibold text-white shadow-sm transition hover:bg-rose-700">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">close</span>
                    Tolak Pengajuan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        var rejectUrlTemplate = @json($rejectUrlTemplate);

        function qs(id) { return document.getElementById(id); }

        function openModal(modal) {
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('overflow-hidden');
        }

        function closeModal(modal) {
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            modal.setAttribute('aria-hidden', 'true');
            if (!document.querySelector('#anggaran-detail-modal.flex, #anggaran-reject-modal.flex')) {
                document.body.classList.remove('overflow-hidden');
            }
        }

        function anyModalOpen() {
            return !!document.querySelector('#anggaran-detail-modal.flex, #anggaran-reject-modal.flex');
        }

        // Detail modal
        var detailModal = qs('anggaran-detail-modal');
        var detailClose = qs('anggaran-detail-close');
        var detailOk = qs('anggaran-detail-ok');

        function openDetail(btn) {
            qs('anggaran-detail-title').textContent = btn.getAttribute('data-judul') || '-';
            qs('anggaran-detail-kode').textContent = btn.getAttribute('data-kode') || '-';
            qs('anggaran-detail-pemohon').textContent = btn.getAttribute('data-pemohon') || '-';
            qs('anggaran-detail-nominal').textContent = btn.getAttribute('data-nominal') || '-';
            qs('anggaran-detail-rincian').textContent = btn.getAttribute('data-rincian') || '-';

            var statusEl = qs('anggaran-detail-status');
            statusEl.textContent = btn.getAttribute('data-status') || '-';
            statusEl.className = 'inline-flex whitespace-nowrap rounded-full px-2.5 py-1 font-label text-[11px] ring-1 ' + (btn.getAttribute('data-status-class') || 'bg-slate-100 text-slate-600 ring-slate-200');

            var catatan = btn.getAttribute('data-catatan') || '';
            var catatanWrap = qs('anggaran-detail-catatan-wrap');
            var catatanEl = qs('anggaran-detail-catatan');
            if (catatan.trim() !== '') {
                catatanEl.textContent = catatan;
                catatanWrap.classList.remove('hidden');
            } else {
                catatanEl.textContent = '';
                catatanWrap.classList.add('hidden');
            }
            openModal(detailModal);
        }

        [detailClose, detailOk].forEach(function (el) {
            if (el) el.addEventListener('click', function () { closeModal(detailModal); });
        });
        if (detailModal) {
            detailModal.addEventListener('click', function (e) {
                if (e.target === detailModal) closeModal(detailModal);
            });
        }

        // Reject modal
        var rejectModal = qs('anggaran-reject-modal');
        var rejectForm = qs('anggaran-reject-form');
        var rejectClose = qs('anggaran-reject-close');
        var rejectCancel = qs('anggaran-reject-cancel');
        var rejectMeta = qs('anggaran-reject-meta');
        var rejectNote = qs('anggaran-reject-note');

        function openReject(btn) {
            var action = btn.getAttribute('data-action') || '#';
            var kode = btn.getAttribute('data-kode') || '-';
            var judul = btn.getAttribute('data-judul') || '-';
            rejectForm.setAttribute('action', action);
            rejectMeta.textContent = kode + ' — ' + judul;
            rejectNote.value = '';
            openModal(rejectModal);
            setTimeout(function () { rejectNote.focus(); }, 50);
        }

        [rejectClose, rejectCancel].forEach(function (el) {
            if (el) el.addEventListener('click', function () { closeModal(rejectModal); });
        });
        if (rejectModal) {
            rejectModal.addEventListener('click', function (e) {
                if (e.target === rejectModal) closeModal(rejectModal);
            });
        }

        document.addEventListener('click', function (e) {
            var detailBtn = e.target.closest('[data-anggaran-detail]');
            if (detailBtn) {
                e.preventDefault();
                openDetail(detailBtn);
                return;
            }
            var rejectBtn = e.target.closest('[data-anggaran-reject]');
            if (rejectBtn) {
                e.preventDefault();
                openReject(rejectBtn);
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key !== 'Escape') return;
            if (rejectModal && rejectModal.classList.contains('flex')) { closeModal(rejectModal); return; }
            if (detailModal && detailModal.classList.contains('flex')) { closeModal(detailModal); }
        });

        // AJAX filter/search/pagination (real-time tanpa reload)
        var isRefreshing = false;
        var searchTimer = null;

        function buildAnggaranUrl(pageUrl) {
            var url = pageUrl ? new URL(pageUrl, window.location.origin) : new URL(window.location.href);
            var q = (qs('anggaran-filter-q') ? qs('anggaran-filter-q').value : '').trim();
            var statusVal = qs('anggaran-filter-status') ? qs('anggaran-filter-status').value : 'semua';
            var perPageVal = qs('anggaran-filter-per-page') ? qs('anggaran-filter-per-page').value : '10';
            // if a per-page select inside list was just used, prefer it
            var perPageInList = document.querySelector('[data-admin-anggaran-list] select[name="per_page"]');
            if (perPageInList && perPageInList.value) perPageVal = perPageInList.value;

            url.searchParams.set('q', q);
            url.searchParams.set('status', statusVal || 'semua');
            url.searchParams.set('per_page', perPageVal || '10');
            if (!pageUrl) url.searchParams.delete('page');
            if (!q) url.searchParams.delete('q');
            if (!statusVal || statusVal === 'semua') {
                // keep explicit? remove to keep URL clean
                url.searchParams.set('status', statusVal || 'semua');
            }
            return url.toString();
        }

        function syncFilterInputsFromDoc(doc) {
            var freshQ = doc.querySelector('#anggaran-filter-q');
            var freshStatus = doc.querySelector('#anggaran-filter-status');
            var freshPerPage = doc.querySelector('#anggaran-filter-per-page');
            // Don't overwrite the active search input value while user is typing
            if (freshStatus && qs('anggaran-filter-status') && document.activeElement !== qs('anggaran-filter-status')) {
                qs('anggaran-filter-status').value = freshStatus.value;
            }
            if (freshPerPage && qs('anggaran-filter-per-page')) {
                qs('anggaran-filter-per-page').value = freshPerPage.value;
            }
        }

        async function loadAnggaran(url, options) {
            var opts = options || {};
            if (isRefreshing || anyModalOpen()) return;
            var currentList = document.querySelector('[data-admin-anggaran-list]');
            var status = document.querySelector('[data-admin-anggaran-refresh-status]');
            if (!currentList || !status) return;
            if (currentList.contains(document.activeElement)) return;

            isRefreshing = true;
            status.textContent = opts.silent ? status.textContent : 'Memuat data...';
            try {
                var response = await fetch(url, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
                    cache: 'no-store',
                });
                if (!response.ok) throw new Error('Gagal mengambil daftar pengajuan anggaran.');

                var html = await response.text();
                var doc = new DOMParser().parseFromString(html, 'text/html');
                var refreshedList = doc.querySelector('[data-admin-anggaran-list]');
                if (!refreshedList || !refreshedList.querySelector('[data-admin-anggaran-total-count]')) {
                    throw new Error('Data pengajuan anggaran tidak ditemukan pada respons.');
                }
                if (anyModalOpen() || currentList.contains(document.activeElement)) return;

                currentList.replaceWith(refreshedList);
                syncFilterInputsFromDoc(doc);

                ['total', 'pending', 'disetujui', 'ditolak'].forEach(function (key) {
                    var fresh = doc.querySelector('[data-admin-anggaran-metric="' + key + '"]');
                    var current = document.querySelector('[data-admin-anggaran-metric="' + key + '"]');
                    if (fresh && current) current.textContent = fresh.textContent;
                });

                var freshPendingBadges = doc.querySelectorAll('[data-admin-anggaran-pending-count]');
                var currentPendingBadges = document.querySelectorAll('[data-admin-anggaran-pending-count]');
                if (freshPendingBadges.length && currentPendingBadges.length) {
                    currentPendingBadges.forEach(function (el, idx) {
                        var src = freshPendingBadges[idx] || freshPendingBadges[0];
                        if (src) el.textContent = src.textContent;
                    });
                }

                if (opts.pushState !== false) {
                    window.history.replaceState({}, '', url);
                }
                status.textContent = opts.silent
                    ? 'Daftar diperbarui ' + new Date().toLocaleTimeString('id-ID') + '.'
                    : 'Data diperbarui ' + new Date().toLocaleTimeString('id-ID') + '.';
            } catch (error) {
                status.textContent = 'Data belum dapat diperbarui. Coba muat ulang halaman.';
                console.error('Pembaruan daftar anggaran gagal:', error);
            } finally {
                isRefreshing = false;
            }
        }

        function submitAnggaranFilters(pushState) {
            var url = buildAnggaranUrl();
            // keep hidden per_page in sync
            var perPageInList = document.querySelector('[data-admin-anggaran-list] select[name="per_page"]');
            var hiddenPerPage = qs('anggaran-filter-per-page');
            if (perPageInList && hiddenPerPage) hiddenPerPage.value = perPageInList.value;
            // rebuild with synced value
            url = buildAnggaranUrl();
            loadAnggaran(url, { pushState: pushState !== false, silent: false });
        }

        var filterForm = qs('anggaran-filter-form');
        if (filterForm) {
            filterForm.addEventListener('submit', function (e) {
                e.preventDefault();
                submitAnggaranFilters(true);
            });
        }

        document.addEventListener('input', function (e) {
            var el = e.target;
            if (!el || !el.matches('[data-anggaran-search]')) return;
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function () {
                submitAnggaranFilters(true);
            }, 350);
        });

        document.addEventListener('change', function (e) {
            var el = e.target;
            if (!el) return;
            if (el.matches('[data-anggaran-filter]')) {
                // if per-page changed inside list, sync hidden
                if (el.name === 'per_page') {
                    var hidden = qs('anggaran-filter-per-page');
                    if (hidden) hidden.value = el.value;
                }
                submitAnggaranFilters(true);
            }
        });

        document.addEventListener('click', function (e) {
            var resetLink = e.target.closest('[data-anggaran-reset]');
            if (resetLink) {
                e.preventDefault();
                if (qs('anggaran-filter-q')) qs('anggaran-filter-q').value = '';
                if (qs('anggaran-filter-status')) qs('anggaran-filter-status').value = 'semua';
                if (qs('anggaran-filter-per-page')) qs('anggaran-filter-per-page').value = '10';
                loadAnggaran(resetLink.getAttribute('href') || buildAnggaranUrl(), { pushState: true, silent: false });
                return;
            }

            var pageLink = e.target.closest('[data-admin-anggaran-list] a[href]');
            if (pageLink) {
                var href = pageLink.getAttribute('href') || '';
                if (href.indexOf('page=') !== -1 || href.indexOf('anggaran') !== -1) {
                    e.preventDefault();
                    loadAnggaran(href, { pushState: true, silent: false });
                }
            }
        });

        // Auto refresh (preserves current URL/filters)
        async function refreshAnggaran() {
            if (document.hidden || anyModalOpen()) return;
            var currentList = document.querySelector('[data-admin-anggaran-list]');
            if (!currentList || currentList.contains(document.activeElement)) return;
            // don't auto-refresh while typing in search
            var searchInput = qs('anggaran-filter-q');
            if (searchInput && document.activeElement === searchInput) return;
            await loadAnggaran(window.location.href, { pushState: false, silent: true });
        }

        window.setInterval(refreshAnggaran, 15000);
        document.addEventListener('visibilitychange', function () {
            if (!document.hidden) refreshAnggaran();
        });
    })();
</script>
@endsection
