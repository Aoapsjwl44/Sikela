@props([
    'variant' => 'success',
    'title' => null,
    'dismissible' => true,
])

@php
    $variants = [
        'success' => [
            'wrap' => 'border-slate-200/90 bg-white text-slate-700 shadow-sm',
            'icon' => 'text-emerald-600',
            'title' => 'text-slate-900',
            'iconPath' => 'M4.5 12.75l6 6 9-13.5',
            'iconStroke' => '1.8',
            'defaultTitle' => 'Berhasil',
            'timeout' => 3000,
        ],
        'error' => [
            'wrap' => 'border-slate-200/90 bg-white text-slate-700 shadow-sm',
            'icon' => 'text-rose-600',
            'title' => 'text-slate-900',
            'iconPath' => 'M6 18 18 6M6 6l12 12',
            'iconStroke' => '1.8',
            'defaultTitle' => 'Terjadi kesalahan',
            'timeout' => 5000,
        ],
        'warning' => [
            'wrap' => 'border-slate-200/90 bg-white text-slate-700 shadow-sm',
            'icon' => 'text-amber-600',
            'title' => 'text-slate-900',
            'iconPath' => 'M12 9v3.75m0 3h.008v.008H12V15.75Zm-8.25.75h16.5L12 3 3.75 16.5Z',
            'iconStroke' => '1.8',
            'defaultTitle' => 'Perhatian',
            'timeout' => 5000,
        ],
        'info' => [
            'wrap' => 'border-slate-200/90 bg-white text-slate-700 shadow-sm',
            'icon' => 'text-sky-600',
            'title' => 'text-slate-900',
            'iconPath' => 'M11.25 11.25h1.5v5.25h-1.5v-5.25Zm0-3h1.5v1.5h-1.5v-1.5ZM12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Z',
            'iconStroke' => '1.8',
            'defaultTitle' => 'Informasi',
            'timeout' => 4000,
        ],
    ];

    $config = $variants[$variant] ?? $variants['info'];
    $resolvedTitle = $title ?? $config['defaultTitle'];
    $timeout = $config['timeout'] ?? 3000;
    $hasBody = trim((string) $slot) !== '';
@endphp

<div
    {{ $attributes->merge(['class' => 'pointer-events-auto w-full rounded-lg border px-3.5 py-3 ' . $config['wrap']]) }}
    role="{{ $variant === 'success' ? 'status' : 'alert' }}"
    data-admin-alert
    data-admin-alert-timeout="{{ $timeout }}"
>
    <div class="flex items-center gap-3">
        <span class="inline-flex h-4 w-4 shrink-0 items-center justify-center {{ $config['icon'] }}" aria-hidden="true">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="{{ $config['iconStroke'] }}">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $config['iconPath'] }}" />
            </svg>
        </span>

        <div class="min-w-0 flex-1">
            @if ($resolvedTitle)
                <p class="font-label text-[12px] font-semibold leading-5 {{ $config['title'] }}">{{ $resolvedTitle }}</p>
            @endif
            @if ($hasBody)
                <div class="font-body text-[12px] leading-5 text-slate-600 {{ $resolvedTitle ? 'mt-0.5' : '' }}">{{ $slot }}</div>
            @endif
        </div>

        @if ($dismissible)
            <button
                type="button"
                data-admin-alert-close
                class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md text-slate-400 transition-colors duration-150 hover:bg-slate-100 hover:text-slate-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-slate-300"
                aria-label="Tutup notifikasi"
            >
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        @endif
    </div>
</div>

