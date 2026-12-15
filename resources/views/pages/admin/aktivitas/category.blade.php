@extends('layouts.admin.admin')

@section('title', $page['title'] . ' - SIKELA')
@section('page_title', $page['title'])
@section('page_subtitle', $page['subtitle'])

@section('content')
@php
    $activeFilters = collect([
        ($filters['q'] ?? '') !== '' ? 'Pencarian' : null,
        ($filters['action'] ?? '') !== '' ? 'Aksi' : null,
        !empty($filters['start_date']) ? 'Dari tanggal' : null,
        !empty($filters['end_date']) ? 'Sampai tanggal' : null,
    ])->filter()->count();
@endphp
<div class="space-y-4 pb-4">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="flex items-start gap-4">
            <div class="mt-1 hidden h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100 sm:flex">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
                    <span>/</span>
                    <span>Log Aktivitas</span>
                    <span>/</span>
                    <span class="text-light-primary">{{ $page['breadcrumb'] }}</span>
                </nav>
                <h2 class="mt-1 font-headline text-[20px] font-semibold leading-7 tracking-tight text-light-on-surface">{{ $page['title'] }}</h2>
                <p class="mt-1 font-body text-[12px] text-light-outline">{{ $page['subtitle'] }}</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route($page['export_excel_route'], request()->query()) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg class="h-4 w-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 12L12 16.5m0 0L16.5 12M12 16.5V3"/></svg>
                <span>Export Excel</span>
            </a>
            <a href="{{ route($page['export_pdf_route'], request()->query()) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                <span>Export PDF</span>
            </a>
        </div>
    </div>

    <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-5" aria-label="Ringkasan aktivitas kategori">
        @php
            $statMeta = [
                'total'  => ['label' => 'Total Aktivitas', 'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z', 'valueClass' => 'text-light-on-surface', 'iconWrap' => 'bg-slate-50 text-slate-600 ring-1 ring-slate-200', 'card' => 'border-light-outline-variant bg-white'],
                'today'  => ['label' => 'Hari Ini',        'icon' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5', 'valueClass' => 'text-emerald-950', 'iconWrap' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100', 'card' => 'border-emerald-200/70 bg-emerald-50/30'],
                'create' => ['label' => 'Ditambahkan',     'icon' => 'M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z', 'valueClass' => 'text-light-on-surface', 'iconWrap' => 'bg-sky-50 text-sky-700 ring-1 ring-sky-100', 'card' => 'border-light-outline-variant bg-white'],
                'update' => ['label' => 'Diperbarui',      'icon' => 'M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125', 'valueClass' => 'text-light-on-surface', 'iconWrap' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-100', 'card' => 'border-light-outline-variant bg-white'],
                'delete' => ['label' => 'Dihapus',         'icon' => 'M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0', 'valueClass' => 'text-light-on-surface', 'iconWrap' => 'bg-rose-50 text-rose-700 ring-1 ring-rose-100', 'card' => 'border-light-outline-variant bg-white'],
            ];
        @endphp
        @foreach($statMeta as $key => $meta)
            <article class="rounded-lg border {{ $meta['card'] }} p-4 shadow-sm shadow-slate-200/40">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-label text-[12px] text-light-outline">{{ $meta['label'] }}</p>
                        <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight {{ $meta['valueClass'] }} tabular-nums">{{ number_format($stats[$key] ?? 0) }}</p>
                    </div>
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $meta['iconWrap'] }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $meta['icon'] }}"/>
                        </svg>
                    </div>
                </div>
            </article>
        @endforeach
    </section>

    <section class="rounded-lg border border-light-outline-variant bg-white shadow-sm shadow-slate-200/40">
        <div class="border-b border-light-outline-variant px-4 py-3">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Filter Aktivitas</h3>
                    <p class="mt-0.5 font-body text-[12px] text-light-outline">Saring riwayat berdasarkan kata kunci, jenis aksi, dan rentang waktu.</p>
                </div>
                <div class="flex items-center gap-2">
                    @if($activeFilters > 0)
                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 font-label text-[11px] font-medium text-emerald-700 ring-1 ring-emerald-200">{{ $activeFilters }} filter aktif</span>
                    @endif
                    <a href="{{ route($page['index_route']) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 transition hover:bg-slate-50">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182M2.985 19.644l3.181-3.182"/></svg>
                        <span>Reset</span>
                    </a>
                </div>
            </div>
            <form method="GET" class="mt-4 grid grid-cols-1 gap-3 md:grid-cols-12">
                <div class="md:col-span-4">
                    <label for="filter-q" class="block font-label text-[11px] text-slate-500">Pencarian</label>
                    <div class="relative mt-1">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </span>
                        <input id="filter-q" name="q" value="{{ $filters['q'] ?? request('q') }}" placeholder="Cari pengguna atau deskripsi..." class="w-full rounded-lg border border-slate-300 py-2 pl-9 pr-3 font-body text-[12px] text-slate-700 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label for="filter-action" class="block font-label text-[11px] text-slate-500">Jenis Aksi</label>
                    <select id="filter-action" name="action" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        <option value="">Semua aksi</option>
                        @foreach(\App\Models\ActivityLog::ACTION_LABELS as $key => $label)
                            <option value="{{ $key }}" @selected(($filters['action'] ?? request('action')) == $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label for="filter-start" class="block font-label text-[11px] text-slate-500">Dari Tanggal</label>
                    <input id="filter-start" type="date" name="start_date" value="{{ isset($filters['start_date']) && $filters['start_date'] ? $filters['start_date']->format('Y-m-d') : request('start_date') }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                </div>
                <div class="md:col-span-2">
                    <label for="filter-end" class="block font-label text-[11px] text-slate-500">Sampai Tanggal</label>
                    <input id="filter-end" type="date" name="end_date" value="{{ isset($filters['end_date']) && $filters['end_date'] ? $filters['end_date']->format('Y-m-d') : request('end_date') }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                </div>
                <div class="md:col-span-2 flex items-end">
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-emerald-700 px-3 py-2 font-label text-[12px] font-medium text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <span>Terapkan</span>
                    </button>
                </div>
            </form>
        </div>
    </section>

    @include('pages.admin.aktivitas.partials.table')
</div>
@endsection
