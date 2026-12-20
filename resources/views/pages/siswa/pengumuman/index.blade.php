@extends('layouts.siswa.siswa')

@section('page-title', 'Pengumuman')

@section('content')
@php
    $qVal = $q ?? request('q', '');
    $kategoriVal = $kategori ?? request('kategori', '');
    $kategoriList = $kategoriOptions ?? collect();
    $pinnedList = $pinned ?? collect();
    $daftarPengumuman = $pengumuman ?? collect();
    $totalPengumuman = method_exists($daftarPengumuman, 'total')
        ? $daftarPengumuman->total()
        : (is_countable($daftarPengumuman) ? count($daftarPengumuman) : 0);
@endphp

<div class="space-y-6 pb-10">
    {{-- Banner Header ala SIKELA --}}
    <div class="rounded-2xl bg-gradient-to-r from-[#045C3E] via-[#066B48] to-[#087A52] px-6 py-6 text-white shadow-sm">
        <p class="text-[11px] font-semibold uppercase tracking-[0.12em] text-emerald-100/90">
            Informasi Sekolah · Portal Siswa SIKELA
        </p>
        <h1 class="mt-1.5 text-2xl font-bold tracking-tight text-white">
            Pengumuman
        </h1>
        <p class="mt-1 text-sm text-emerald-50/90">
            Informasi resmi untuk siswa. Hanya pengumuman yang relevan dan masih berlaku yang ditampilkan.
        </p>
    </div>

    {{-- Filter & Pencarian --}}
    <section class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs">
        <form method="GET" action="{{ route('siswa.pengumuman.index') }}" class="grid grid-cols-1 gap-3.5 md:grid-cols-12">
            <div class="md:col-span-7">
                <label for="q" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                    Cari pengumuman
                </label>
                <input
                    id="q"
                    type="text"
                    name="q"
                    value="{{ $qVal }}"
                    placeholder="Cari judul atau kata kunci..."
                    class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#045C3E] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#045C3E]/15"
                >
            </div>

            <div class="md:col-span-3">
                <label for="kategori" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                    Kategori
                </label>
                <select
                    id="kategori"
                    name="kategori"
                    class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-800 focus:border-[#045C3E] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#045C3E]/15"
                >
                    <option value="">Semua kategori</option>
                    @foreach($kategoriList as $opt)
                        <option value="{{ $opt }}" {{ (string) $kategoriVal === (string) $opt ? 'selected' : '' }}>{{ $opt }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2 md:col-span-2">
                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center rounded-xl bg-[#045C3E] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#034931] focus:outline-none focus:ring-2 focus:ring-[#045C3E]/30"
                >
                    Cari
                </button>
            </div>
        </form>
    </section>

    {{-- Pengumuman Disematkan --}}
    @if($pinnedList->count() > 0 && $qVal === '' && $kategoriVal === '')
    <section class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                Disematkan
            </h2>
            <span class="text-xs font-medium text-[#045C3E]">{{ $pinnedList->count() }} informasi utama</span>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            @foreach($pinnedList as $item)
                @php
                    $tglPinned = $item->tanggal_terbit ?? $item->created_at;
                    $tglPinnedFmt = $tglPinned ? \Illuminate\Support\Carbon::parse($tglPinned)->translatedFormat('d F Y') : '-';
                    $prioritasPinned = strtolower((string) ($item->prioritas ?? 'normal'));
                @endphp
                <a
                    href="{{ route('siswa.pengumuman.show', $item) }}"
                    class="group rounded-xl border border-emerald-200/80 bg-[#F3FAF7] p-5 transition hover:border-[#045C3E]/50 hover:bg-emerald-50/70"
                >
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex rounded-full bg-[#045C3E] px-2.5 py-0.5 text-[11px] font-medium text-white">
                            Disematkan
                        </span>
                        <span class="inline-flex rounded-full bg-white px-2.5 py-0.5 text-[11px] font-medium text-slate-600 ring-1 ring-slate-200">
                            {{ $item->kategori ?? 'Umum' }}
                        </span>
                        @if($prioritasPinned !== 'normal' && $prioritasPinned !== '')
                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-medium {{ $prioritasPinned === 'mendesak' ? 'bg-rose-50 text-rose-700 ring-rose-200' : 'bg-amber-50 text-amber-700 ring-amber-200' }} ring-1">
                                {{ ucfirst($prioritasPinned) }}
                            </span>
                        @endif
                    </div>

                    <h3 class="mt-3 text-base font-semibold text-slate-900 transition group-hover:text-[#045C3E]">
                        {{ $item->judul }}
                    </h3>

                    <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                        {{ \Illuminate\Support\Str::limit($item->ringkasan ?: strip_tags((string) ($item->isi ?? '')), 140) }}
                    </p>

                    <p class="mt-4 text-xs font-medium text-slate-500">
                        {{ $tglPinnedFmt }}
                    </p>
                </a>
            @endforeach
        </div>
    </section>
    @endif

    {{-- Semua Pengumuman --}}
    <section class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs space-y-4">
        <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3.5">
            <h2 class="text-base font-semibold text-slate-900">Semua Pengumuman</h2>
            <p class="text-xs font-medium text-slate-500">{{ $totalPengumuman }} pengumuman</p>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($daftarPengumuman as $item)
                @php
                    $tglItem = $item->tanggal_terbit ?? $item->created_at;
                    $tglItemFmt = $tglItem ? \Illuminate\Support\Carbon::parse($tglItem)->translatedFormat('d M Y') : '-';
                    $prioritasItem = strtolower((string) ($item->prioritas ?? 'normal'));
                @endphp
                <a
                    href="{{ route('siswa.pengumuman.show', $item) }}"
                    class="group block py-4 first:pt-1 last:pb-1 transition hover:bg-slate-50/70 -mx-2 px-2 rounded-xl"
                >
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-medium text-slate-600">
                                    {{ $item->kategori ?? 'Umum' }}
                                </span>
                                @if($prioritasItem !== 'normal' && $prioritasItem !== '')
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-medium {{ $prioritasItem === 'mendesak' ? 'bg-rose-50 text-rose-700 ring-rose-200' : 'bg-amber-50 text-amber-700 ring-amber-200' }} ring-1">
                                        {{ ucfirst($prioritasItem) }}
                                    </span>
                                @endif
                                @if(($item->target_audiens ?? null) === 'siswa')
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-[#045C3E] ring-1 ring-emerald-200">
                                        Khusus siswa
                                    </span>
                                @endif
                            </div>

                            <h3 class="mt-2 text-base font-semibold text-slate-900 transition group-hover:text-[#045C3E]">
                                {{ $item->judul }}
                            </h3>

                            <p class="mt-1 text-sm leading-relaxed text-slate-600">
                                {{ \Illuminate\Support\Str::limit($item->ringkasan ?: strip_tags((string) ($item->isi ?? '')), 180) }}
                            </p>
                        </div>

                        <div class="shrink-0 text-right">
                            <p class="text-xs font-semibold text-slate-600">
                                {{ $tglItemFmt }}
                            </p>
                            <p class="mt-1 text-xs text-slate-400">
                                {{ $item->creator->name ?? 'Sekolah' }}
                            </p>
                        </div>
                    </div>
                </a>
            @empty
                <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/60 px-6 py-12 text-center">
                    <p class="text-sm font-semibold text-slate-800">Belum ada pengumuman</p>
                    <p class="mt-1 text-xs text-slate-500">
                        Saat ada informasi baru dari sekolah, pengumuman akan tampil di sini.
                    </p>
                </div>
            @endforelse
        </div>

        @if(method_exists($daftarPengumuman, 'hasPages') && $daftarPengumuman->hasPages())
            <div class="pt-3 border-t border-slate-100">
                {{ $daftarPengumuman->links() }}
            </div>
        @endif
    </section>
</div>
@endsection