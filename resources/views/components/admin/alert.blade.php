@props([
    'variant' => 'success',
    'title' => null,
    'dismissible' => true,
])

@php
    $variants = [
        'success' => [
            'wrap' => 'border-emerald-200/80 bg-white text-slate-800 shadow-sm shadow-emerald-100/60',
            'accent' => 'bg-emerald-500',
            'iconWrap' => 'bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100',
            'title' => 'text-emerald-900',
            'path' => 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
            'defaultTitle' => 'Berhasil',
        ],
        'error' => [
            'wrap' => 'border-rose-200/80 bg-white text-slate-800 shadow-sm shadow-rose-100/60',
            'accent' => 'bg-rose-500',
            'iconWrap' => 'bg-rose-50 text-rose-600 ring-1 ring-rose-100',
            'title' => 'text-rose-900',
            'path' => 'M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
            'defaultTitle' => 'Terjadi kesalahan',
        ],
        'warning' => [
            'wrap' => 'border-amber-200/80 bg-white text-slate-800 shadow-sm shadow-amber-100/60',
            'accent' => 'bg-amber-500',
            'iconWrap' => 'bg-amber-50 text-amber-600 ring-1 ring-amber-100',
            'title' => 'text-amber-900',
            'path' => 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z',
            'defaultTitle' => 'Perhatian',
        ],
        'info' => [
            'wrap' => 'border-sky-200/80 bg-white text-slate-800 shadow-sm shadow-sky-100/60',
            'accent' => 'bg-sky-500',
            'iconWrap' => 'bg-sky-50 text-sky-600 ring-1 ring-sky-100',
            'title' => 'text-sky-900',
            'path' => 'M11.25 11.25l.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z',
            'defaultTitle' => 'Informasi',
        ],
    ];

    $config = $variants[$variant] ?? $variants['info'];
    $resolvedTitle = $title ?? $config['defaultTitle'];
@endphp

<div {{ $attributes->merge(['class' => 'relative overflow-hidden rounded-xl border px-4 py-3.5 pr-11 transition-all duration-200 ' . $config['wrap']]) }} role="alert" data-admin-alert data-admin-alert-timeout="4000">
    <span class="absolute inset-y-0 left-0 w-1 {{ $config['accent'] }}" aria-hidden="true"></span>
    <div class="flex items-start gap-3">
        <span class="mt-0.5 inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $config['iconWrap'] }}">
            <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $config['path'] }}" />
            </svg>
        </span>

        <div class="min-w-0 flex-1">
            @if ($resolvedTitle)
                <p class="font-label text-[12px] font-semibold leading-5 {{ $config['title'] }}">{{ $resolvedTitle }}</p>
            @endif
            <div class="font-body text-[12px] leading-5 text-slate-600 {{ $resolvedTitle ? 'mt-0.5' : '' }}">{{ $slot }}</div>
        </div>
    </div>

    @if ($dismissible)
        <button
            type="button"
            data-admin-alert-close
            class="absolute right-3 top-3 inline-flex h-7 w-7 items-center justify-center rounded-md text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500/40"
            aria-label="Tutup notifikasi"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    @endif
</div>
