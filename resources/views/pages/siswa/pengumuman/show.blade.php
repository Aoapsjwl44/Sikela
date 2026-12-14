@extends('layouts.siswa.siswa')

@section('page-title', 'Detail Pengumuman')

@section('content')
<div class="space-y-6 pb-8">
    <div>
        <a href="{{ route('siswa.pengumuman.index') }}" class="inline-flex items-center gap-2 font-label text-label-sm text-slate-500 hover:text-emerald-700">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            <span>Kembali ke Pengumuman</span>
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
        <article class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/40 xl:col-span-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 font-label text-label-sm text-slate-700 ring-1 ring-slate-200">{{ $pengumuman->kategori }}</span>
                @if($pengumuman->prioritas !== 'normal')
                    <span class="inline-flex rounded-full px-2.5 py-1 font-label text-label-sm {{ $pengumuman->prioritas === 'mendesak' ? 'bg-rose-50 text-rose-700 ring-rose-200' : 'bg-amber-50 text-amber-700 ring-amber-200' }} ring-1">{{ ucfirst($pengumuman->prioritas) }}</span>
                @endif
                @if($pengumuman->is_pinned)
                    <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 font-label text-label-sm text-emerald-700 ring-1 ring-emerald-200">Disematkan</span>
                @endif
            </div>

            <h1 class="mt-4 font-headline text-headline-md tracking-tight text-slate-900">{{ $pengumuman->judul }}</h1>
            <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 font-body text-body-sm text-slate-500">
                <span>{{ $pengumuman->creator->name ?? 'Sekolah' }}</span>
                <span>{{ $pengumuman->tanggal_terbit?->translatedFormat('d F Y, H:i') ?? $pengumuman->created_at?->translatedFormat('d F Y, H:i') }}</span>
                @if($pengumuman->tanggal_berakhir)
                    <span>Berlaku sampai {{ $pengumuman->tanggal_berakhir->translatedFormat('d F Y, H:i') }}</span>
                @endif
            </div>

            @if($pengumuman->ringkasan)
                <p class="mt-5 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 font-body text-body-md leading-relaxed text-slate-700">{{ $pengumuman->ringkasan }}</p>
            @endif

            <div class="mt-6 font-body text-[15px] leading-7 text-slate-700 whitespace-pre-line">{{ $pengumuman->isi }}</div>

            @if($pengumuman->lampiran_path)
                <div class="mt-8 rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="font-label text-label-sm uppercase tracking-[0.06em] text-slate-500">Lampiran</p>
                    <div class="mt-2 flex flex-wrap items-center justify-between gap-3">
                        <p class="font-medium text-slate-800">{{ $pengumuman->lampiran_nama ?: 'Lampiran pengumuman' }}</p>
                        <a href="{{ asset('storage/' . $pengumuman->lampiran_path) }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2 font-label text-label-sm text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">Buka Lampiran</a>
                    </div>
                </div>
            @endif
        </article>

        <aside class="space-y-4 xl:col-span-4">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/40">
                <h2 class="font-headline text-title-md text-slate-900">Pengumuman Lainnya</h2>
                <div class="mt-4 space-y-4">
                    @forelse($lainnya as $item)
                        <a href="{{ route('siswa.pengumuman.show', $item) }}" class="block border-b border-slate-100 pb-4 last:border-b-0 last:pb-0">
                            <p class="font-label text-[11px] uppercase tracking-wide text-slate-400">{{ $item->kategori }}</p>
                            <p class="mt-1 font-medium text-slate-800 hover:text-emerald-700">{{ $item->judul }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $item->tanggal_terbit?->translatedFormat('d M Y') ?? $item->created_at?->translatedFormat('d M Y') }}</p>
                        </a>
                    @empty
                        <p class="font-body text-body-sm text-slate-500">Belum ada pengumuman lain.</p>
                    @endforelse
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
