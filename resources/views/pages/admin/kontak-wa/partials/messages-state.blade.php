@php
    $state = $state ?? 'empty';

    $stateMeta = match ($state) {
        'error' => [
            'icon' => 'cloud_off',
            'iconClasses' => 'bg-rose-50 text-rose-600 ring-rose-100',
            'title' => 'Gagal Memuat Pesan',
            'description' => 'Terjadi kendala saat mengambil data pesan. Silakan coba kembali.',
        ],
        'no-results' => [
            'icon' => 'search_off',
            'iconClasses' => 'bg-slate-50 text-slate-500 ring-slate-200',
            'title' => 'Tidak Ada Pesan yang Cocok',
            'description' => 'Coba gunakan kata kunci lain atau ubah filter status untuk menemukan pesan yang dicari.',
        ],
        default => [
            'icon' => 'inbox',
            'iconClasses' => 'bg-slate-50 text-slate-500 ring-slate-200',
            'title' => 'Belum Ada Pesan Masuk',
            'description' => 'Semua pesan yang dikirim melalui formulir kontak publik akan ditampilkan di sini.',
        ],
    };
@endphp

<div class="mx-auto flex w-full max-w-md flex-col items-center px-4 py-10 text-center sm:py-12">
    <span class="flex h-16 w-16 items-center justify-center rounded-2xl ring-1 ring-inset {{ $stateMeta['iconClasses'] }}" aria-hidden="true">
        <span class="material-symbols-outlined text-[28px]">{{ $stateMeta['icon'] }}</span>
    </span>

    <h4 class="mt-5 font-headline text-base font-semibold tracking-tight text-slate-900">{{ $stateMeta['title'] }}</h4>
    <p class="mt-1.5 text-sm leading-6 text-slate-500">{{ $stateMeta['description'] }}</p>

    @if ($state === 'empty')
        <span class="mt-5 inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-100">
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span>
            Kotak Masuk Siap Digunakan
        </span>
    @elseif ($state === 'no-results')
        <a href="{{ route('admin.kontak-wa.index') }}" class="mt-5 inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500/40">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">restart_alt</span>
            Reset Pencarian &amp; Filter
        </a>
    @else
        <a href="{{ request()->fullUrl() }}" class="mt-5 inline-flex items-center gap-1.5 rounded-lg bg-slate-900 px-3.5 py-2 text-xs font-medium text-white transition hover:bg-slate-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-slate-500/40">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">refresh</span>
            Coba Lagi
        </a>
    @endif
</div>
