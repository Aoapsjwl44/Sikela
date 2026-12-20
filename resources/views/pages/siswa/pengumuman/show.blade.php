@extends('layouts.siswa.siswa')

@section('page-title', 'Detail Pengumuman')

@section('content')
<div class="space-y-6 pb-10">
    <div>
        <a
            href="{{ route('siswa.pengumuman.index') }}"
            class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 transition hover:text-[#045C3E]"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
            </svg>
            <span>Kembali ke Pengumuman</span>
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
        <article class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-xs xl:col-span-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                    {{ $pengumuman->kategori }}
                </span>
                @if($pengumuman->prioritas !== 'normal')
                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $pengumuman->prioritas === 'mendesak' ? 'bg-rose-50 text-rose-700 ring-rose-200' : 'bg-amber-50 text-amber-700 ring-amber-200' }} ring-1">
                        {{ ucfirst($pengumuman->prioritas) }}
                    </span>
                @endif
                @if($pengumuman->is_pinned)
                    <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-[#045C3E] ring-1 ring-emerald-200">
                        Disematkan
                    </span>
                @endif
            </div>

            <h1 class="mt-4 text-2xl font-bold tracking-tight text-slate-900">
                {{ $pengumuman->judul }}
            </h1>

            <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 border-b border-slate-100 pb-4 text-xs font-medium text-slate-500">
                <span>{{ $pengumuman->creator->name ?? 'Sekolah' }}</span>
                <span>•</span>
                <span>{{ $pengumuman->tanggal_terbit?->translatedFormat('d F Y, H:i') ?? $pengumuman->created_at?->translatedFormat('d F Y, H:i') }}</span>
                @if($pengumuman->tanggal_berakhir)
                    <span>•</span>
                    <span>Berlaku sampai {{ $pengumuman->tanggal_berakhir->translatedFormat('d F Y, H:i') }}</span>
                @endif
            </div>

            @if($pengumuman->ringkasan)
                <div class="mt-5 rounded-xl border border-emerald-200/70 bg-[#F3FAF7] px-4 py-3.5 text-sm leading-relaxed text-slate-700">
                    {{ $pengumuman->ringkasan }}
                </div>
            @endif

            <div class="mt-6 whitespace-pre-line text-sm leading-7 text-slate-700">
                {{ $pengumuman->isi }}
            </div>

            @if($pengumuman->lampiran_path)
                <div class="mt-8 rounded-xl border border-slate-200 bg-slate-50/80 p-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Lampiran</p>
                    <div class="mt-2 flex flex-wrap items-center justify-between gap-3">
                        <p class="text-sm font-semibold text-slate-800">
                            {{ $pengumuman->lampiran_nama ?: 'Lampiran pengumuman' }}
                        </p>
                        <a
                            href="{{ asset('storage/' . $pengumuman->lampiran_path) }}"
                            target="_blank"
                            class="inline-flex items-center gap-2 rounded-xl bg-[#045C3E] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#034931]"
                        >
                            Buka Lampiran
                        </a>
                    </div>
                </div>
            @endif
        </article>

        <aside class="space-y-4 xl:col-span-4">
            <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Pengumuman Lainnya
                </h2>

                <div class="mt-4 divide-y divide-slate-100">
                    @forelse($lainnya as $item)
                        <a
                            href="{{ route('siswa.pengumuman.show', $item) }}"
                            class="group block py-3.5 first:pt-0 last:pb-0"
                        >
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#045C3E]">
                                {{ $item->kategori }}
                            </p>
                            <p class="mt-1 text-sm font-semibold text-slate-800 transition group-hover:text-[#045C3E]">
                                {{ $item->judul }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500">
                                {{ $item->tanggal_terbit?->translatedFormat('d M Y') ?? $item->created_at?->translatedFormat('d M Y') }}
                            </p>
                        </a>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada pengumuman lain.</p>
                    @endforelse
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection