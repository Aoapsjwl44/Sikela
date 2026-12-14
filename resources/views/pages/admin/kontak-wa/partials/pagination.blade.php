<div class="flex flex-col-reverse items-center justify-between gap-3 sm:flex-row">
    <p class="text-xs text-slate-500">
        Menampilkan
        <span class="font-semibold tabular-nums text-slate-700">{{ $paginator->firstItem() }}</span>
        <span class="mx-0.5">&ndash;</span>
        <span class="font-semibold tabular-nums text-slate-700">{{ $paginator->lastItem() }}</span>
        dari
        <span class="font-semibold tabular-nums text-slate-700">{{ number_format($paginator->total(), 0, ',', '.') }}</span>
        pesan
    </p>

    <nav class="flex items-center gap-1" role="navigation" aria-label="Navigasi halaman pesan">
        @if ($paginator->onFirstPage())
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-slate-200 bg-white text-slate-300" aria-disabled="true">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-slate-200 bg-white text-slate-600 transition-colors hover:bg-slate-50 hover:text-slate-900">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span>
            </a>
        @endif

        @php
            $windowStart = max(1, $paginator->currentPage() - 1);
            $windowEnd = min($paginator->lastPage(), $paginator->currentPage() + 1);
        @endphp

        @if ($windowStart > 1)
            <a href="{{ $paginator->url(1) }}" class="inline-flex h-8 min-w-8 items-center justify-center rounded-md border border-slate-200 bg-white px-2 text-xs font-medium tabular-nums text-slate-600 transition-colors hover:bg-slate-50 hover:text-slate-900">1</a>
            @if ($windowStart > 2)
                <span class="px-1 text-xs text-slate-400" aria-hidden="true">&hellip;</span>
            @endif
        @endif

        @foreach ($paginator->getUrlRange($windowStart, $windowEnd) as $page => $url)
            @if ($page === $paginator->currentPage())
                <span aria-current="page" class="inline-flex h-8 min-w-8 items-center justify-center rounded-md bg-emerald-700 px-2 text-xs font-semibold tabular-nums text-white">{{ $page }}</span>
            @else
                <a href="{{ $url }}" class="inline-flex h-8 min-w-8 items-center justify-center rounded-md border border-slate-200 bg-white px-2 text-xs font-medium tabular-nums text-slate-600 transition-colors hover:bg-slate-50 hover:text-slate-900">{{ $page }}</a>
            @endif
        @endforeach

        @if ($windowEnd < $paginator->lastPage())
            @if ($windowEnd < $paginator->lastPage() - 1)
                <span class="px-1 text-xs text-slate-400" aria-hidden="true">&hellip;</span>
            @endif
            <a href="{{ $paginator->url($paginator->lastPage()) }}" class="inline-flex h-8 min-w-8 items-center justify-center rounded-md border border-slate-200 bg-white px-2 text-xs font-medium tabular-nums text-slate-600 transition-colors hover:bg-slate-50 hover:text-slate-900">{{ $paginator->lastPage() }}</a>
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-slate-200 bg-white text-slate-600 transition-colors hover:bg-slate-50 hover:text-slate-900">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span>
            </a>
        @else
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-slate-200 bg-white text-slate-300" aria-disabled="true">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span>
            </span>
        @endif
    </nav>
</div>
