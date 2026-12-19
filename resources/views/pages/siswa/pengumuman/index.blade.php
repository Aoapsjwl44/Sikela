@extends('layouts.siswa.siswa')

@section('page-title', 'Pengumuman')

@section('content')
<div class="space-y-6 pb-8">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <p class="font-label text-label-sm uppercase tracking-[0.08em] text-emerald-700">Informasi Sekolah</p>
            <h1 class="mt-1 font-headline text-headline-md tracking-tight text-slate-900">Pengumuman</h1>
            <p class="mt-1 font-body text-body-sm text-slate-500">Informasi resmi untuk siswa. Hanya pengumuman yang relevan dan masih berlaku yang ditampilkan.</p>
        </div>
    </div>

    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/40">
        <form method="GET" action="{{ route('siswa.pengumuman.index') }}" class="grid grid-cols-1 gap-3 md:grid-cols-12">
            <div class="md:col-span-7">
                <label class="block font-label text-label-sm text-slate-500">Cari pengumuman</label>
                <input type="text" name="q" value="{{ $q }}" data-live-search="1" autocomplete="off" placeholder="Cari judul atau kata kunci..." class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
            </div>
            <div class="md:col-span-3">
                <label class="block font-label text-label-sm text-slate-500">Kategori</label>
                <select name="kategori" data-live-filter="1" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                    <option value="">Semua kategori</option>
                    @foreach($kategoriOptions as $opt)
                        <option value="{{ $opt }}" {{ $kategori === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2 flex items-end gap-2">
                @if(($q ?? '') !== '' || ($kategori ?? '') !== '')
                    <a href="{{ route('siswa.pengumuman.index') }}" class="inline-flex w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 font-label text-label-sm text-slate-700 hover:bg-slate-50">Reset</a>
                @endif
            </div>
        </form>
    </section>

    @if($pinned->count() > 0 && $q === '' && $kategori === '')
    <section class="space-y-3">
        <h2 class="font-label text-label-md text-slate-700">Disematkan</h2>
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            @foreach($pinned as $item)
                <a href="{{ route('siswa.pengumuman.show', $item) }}" class="group rounded-xl border border-emerald-200/70 bg-emerald-50/30 p-5 shadow-sm shadow-emerald-100/30 transition hover:border-emerald-300">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex rounded-full bg-emerald-100 px-2 py-0.5 font-label text-[11px] text-emerald-800 ring-1 ring-emerald-200">Disematkan</span>
                        <span class="inline-flex rounded-full bg-white px-2 py-0.5 font-label text-[11px] text-slate-600 ring-1 ring-slate-200">{{ $item->kategori }}</span>
                        @if($item->prioritas !== 'normal')
                            <span class="inline-flex rounded-full px-2 py-0.5 font-label text-[11px] {{ $item->prioritas === 'mendesak' ? 'bg-rose-50 text-rose-700 ring-rose-200' : 'bg-amber-50 text-amber-700 ring-amber-200' }} ring-1">{{ ucfirst($item->prioritas) }}</span>
                        @endif
                    </div>
                    <h3 class="mt-3 font-headline text-title-lg text-slate-900 group-hover:text-emerald-800">{{ $item->judul }}</h3>
                    <p class="mt-2 font-body text-body-sm leading-relaxed text-slate-600">{{ \Illuminate\Support\Str::limit($item->ringkasan ?: strip_tags($item->isi), 140) }}</p>
                    <p class="mt-4 font-label text-label-sm text-slate-500">{{ $item->tanggal_terbit?->translatedFormat('d F Y') ?? $item->created_at?->translatedFormat('d F Y') }}</p>
                </a>
            @endforeach
        </div>
    </section>
    @endif

    <section class="space-y-3">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-label text-label-md text-slate-700">Semua Pengumuman</h2>
            <p class="font-label text-label-sm text-slate-500">{{ $pengumuman->total() }} pengumuman</p>
        </div>

        <div class="space-y-3">
            @forelse($pengumuman as $item)
                <a href="{{ route('siswa.pengumuman.show', $item) }}" class="block rounded-xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/30 transition hover:border-slate-300 hover:bg-slate-50/40">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex rounded-full bg-slate-100 px-2 py-0.5 font-label text-[11px] text-slate-600 ring-1 ring-slate-200">{{ $item->kategori }}</span>
                                @if($item->prioritas !== 'normal')
                                    <span class="inline-flex rounded-full px-2 py-0.5 font-label text-[11px] {{ $item->prioritas === 'mendesak' ? 'bg-rose-50 text-rose-700 ring-rose-200' : 'bg-amber-50 text-amber-700 ring-amber-200' }} ring-1">{{ ucfirst($item->prioritas) }}</span>
                                @endif
                                @if($item->target_audiens === 'siswa')
                                    <span class="inline-flex rounded-full bg-sky-50 px-2 py-0.5 font-label text-[11px] text-sky-700 ring-1 ring-sky-200">Khusus siswa</span>
                                @endif
                            </div>
                            <h3 class="mt-2 font-headline text-title-md text-slate-900">{{ $item->judul }}</h3>
                            <p class="mt-1.5 font-body text-body-sm leading-relaxed text-slate-600">{{ \Illuminate\Support\Str::limit($item->ringkasan ?: strip_tags($item->isi), 180) }}</p>
                        </div>
                        <div class="shrink-0 text-right">
                            <p class="font-label text-label-sm text-slate-500">{{ $item->tanggal_terbit?->translatedFormat('d M Y') ?? $item->created_at?->translatedFormat('d M Y') }}</p>
                            <p class="mt-1 text-xs text-slate-400">{{ $item->creator->name ?? 'Sekolah' }}</p>
                        </div>
                    </div>
                </a>
            @empty
                <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50/70 px-6 py-14 text-center">
                    <p class="font-label text-label-lg text-slate-800">Belum ada pengumuman</p>
                    <p class="mt-1 font-body text-body-sm text-slate-500">Saat ada informasi baru dari sekolah, pengumuman akan tampil di sini.</p>
                </div>
            @endforelse
        </div>

        <div class="pt-2">{{ $pengumuman->links() }}</div>
    </section>
</div>
@endsection
