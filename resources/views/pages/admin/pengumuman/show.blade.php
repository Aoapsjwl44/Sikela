@extends('layouts.admin.admin')

@section('title', 'Detail Pengumuman - SIKELA')

@section('content')
<main class="flex-1 space-y-5 px-4 py-4 pb-16 sm:px-5 lg:px-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div class="min-w-0 flex-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
                <span>/</span><a href="{{ route('admin.pengumuman.index') }}" class="hover:text-light-primary">Pengumuman</a>
                <span>/</span><span class="text-light-primary">Detail</span>
            </nav>
            <div class="mt-2 flex flex-wrap items-center gap-2">
                @php
                    $st = $pengumuman->effective_status;
                    $statusClass = match($st) {
                        'terbit' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                        'draft' => 'bg-slate-100 text-slate-600 ring-slate-200',
                        'terjadwal' => 'bg-amber-50 text-amber-700 ring-amber-200',
                        'arsip' => 'bg-stone-100 text-stone-600 ring-stone-200',
                        'kedaluwarsa' => 'bg-rose-50 text-rose-700 ring-rose-200',
                        default => 'bg-slate-100 text-slate-600 ring-slate-200',
                    };
                    $prioClass = match($pengumuman->prioritas) {
                        'mendesak' => 'text-rose-700 bg-rose-50 ring-rose-200',
                        'penting' => 'text-amber-700 bg-amber-50 ring-amber-200',
                        default => 'text-slate-600 bg-slate-100 ring-slate-200',
                    };
                @endphp
                <span class="inline-flex rounded-full px-2.5 py-1 font-label text-[11px] ring-1 {{ $statusClass }}">{{ $pengumuman->status_label }}</span>
                <span class="inline-flex rounded-full px-2.5 py-1 font-label text-[11px] ring-1 {{ $prioClass }}">{{ ucfirst($pengumuman->prioritas) }}</span>
                <span class="inline-flex rounded-full bg-slate-50 px-2.5 py-1 font-label text-[11px] text-slate-700 ring-1 ring-slate-200">{{ $pengumuman->kategori }}</span>
                @if($pengumuman->is_pinned)
                    <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 font-label text-[11px] text-emerald-700 ring-1 ring-emerald-200">Disematkan</span>
                @endif
            </div>
            <h1 class="mt-3 font-headline text-title-lg tracking-tight text-slate-900">{{ $pengumuman->judul }}</h1>
            @if($pengumuman->ringkasan)
                <p class="mt-2 max-w-3xl font-body text-[13px] text-slate-600">{{ $pengumuman->ringkasan }}</p>
            @endif
        </div>
        <a href="{{ route('admin.pengumuman.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 hover:bg-slate-50">Kembali</a>
    </div>

    <div class="grid grid-cols-1 gap-4 xl:grid-cols-12">
        <article class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm shadow-slate-200/40 xl:col-span-8">
            <div class="prose prose-slate max-w-none font-body text-[15px] leading-7 text-slate-700">
                {!! nl2br(e($pengumuman->isi)) !!}
            </div>

            @if($pengumuman->lampiran_path)
                <div class="mt-8 rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="font-label text-[11px] uppercase tracking-[0.06em] text-slate-500">Lampiran</p>
                    <div class="mt-2 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="font-medium text-slate-800">{{ $pengumuman->lampiran_nama ?: 'Lampiran pengumuman' }}</p>
                            <p class="mt-0.5 text-sm text-slate-500">File terlampir untuk pengumuman ini.</p>
                        </div>
                        <a href="{{ asset('storage/' . $pengumuman->lampiran_path) }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2 font-label text-[11px] text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">Buka Lampiran</a>
                    </div>
                </div>
            @endif
        </article>

        <aside class="space-y-4 xl:col-span-4">
            <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm shadow-slate-200/40">
                <h3 class="font-headline text-title-md text-slate-900">Informasi Publikasi</h3>
                <dl class="mt-4 space-y-3 font-body text-[12px]">
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Target audiens</dt><dd class="font-medium text-slate-800">{{ $pengumuman->target_audiens === 'semua' ? 'Semua pengguna' : ucfirst($pengumuman->target_audiens) }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Tanggal terbit</dt><dd class="font-medium text-slate-800">{{ $pengumuman->tanggal_terbit?->format('d M Y, H:i') ?? '-' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Berakhir</dt><dd class="font-medium text-slate-800">{{ $pengumuman->tanggal_berakhir?->format('d M Y, H:i') ?? '-' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Dibuat oleh</dt><dd class="font-medium text-slate-800">{{ $pengumuman->creator->name ?? '-' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Pembaruan terakhir</dt><dd class="font-medium text-slate-800">{{ $pengumuman->updated_at?->format('d M Y, H:i') ?? '-' }}</dd></div>
                </dl>
            </div>
            <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-5">
                <p class="font-label text-[12px] text-slate-800">Catatan visibilitas</p>
                <p class="mt-1.5 font-body text-[12px] text-slate-600">Pengumuman hanya tampil kepada pengguna yang sesuai target audiens dan masih dalam periode tayang (status terbit/terjadwal yang sudah aktif, belum kedaluwarsa, dan tidak diarsipkan).</p>
            </div>
        </aside>
    </div>
</main>
@endsection
