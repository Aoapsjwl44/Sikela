@php
    $currentPage = $paginator->currentPage();
    $lastPage = max(1, $paginator->lastPage());
    $pageItems = $lastPage <= 5
        ? range(1, $lastPage)
        : ($currentPage <= 3
            ? [1, 2, 3, 4, '...', $lastPage]
            : ($currentPage >= $lastPage - 2
                ? [1, '...', $lastPage - 3, $lastPage - 2, $lastPage - 1, $lastPage]
                : [1, '...', $currentPage - 1, $currentPage, $currentPage + 1, '...', $lastPage]));
    $buttonClass = 'inline-flex min-h-9 items-center justify-center rounded-lg border px-3 font-label text-[12px] transition shadow-sm';
@endphp

<div class="flex flex-col gap-3 border-t border-light-outline-variant px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
    <div class="flex flex-wrap items-center gap-3">
        <p class="font-body text-[12px] text-light-outline">
            Menampilkan {{ $paginator->firstItem() ?? 0 }}-{{ $paginator->lastItem() ?? 0 }} dari {{ number_format($paginator->total(), 0, ',', '.') }} data.
        </p>
        <form method="GET" action="{{ url()->current() }}" class="m-0">
            @foreach(request()->except(['page', 'per_page']) as $key => $value)
                @if(is_array($value))
                    @foreach($value as $nestedKey => $nestedValue)
                        @if(!is_array($nestedValue))
                            <input type="hidden" name="{{ $key }}[{{ $nestedKey }}]" value="{{ $nestedValue }}">
                        @endif
                    @endforeach
                @elseif($value !== null)
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endif
            @endforeach
            <label class="inline-flex items-center gap-2 font-body text-[12px] text-light-outline">
                <span>Tampilkan</span>
                <select name="per_page" onchange="this.form.submit()" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 font-body text-[12px] text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                    @foreach($perPageOptions as $option)
                        <option value="{{ $option }}" @selected($perPage === $option)>{{ $option }}</option>
                    @endforeach
                </select>
                <span>data</span>
            </label>
        </form>
    </div>

    <nav class="flex flex-wrap items-center gap-2" aria-label="Paginasi data">
        @if($paginator->onFirstPage())
            <span class="{{ $buttonClass }} pointer-events-none border-slate-200 bg-slate-100 text-slate-400" aria-disabled="true">Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="{{ $buttonClass }} border-slate-200 bg-white text-slate-700 hover:bg-slate-50">Sebelumnya</a>
        @endif

        @foreach($pageItems as $pageItem)
            @if($pageItem === '...')
                <span class="px-1 font-body text-[12px] text-slate-400" aria-hidden="true">...</span>
            @elseif($pageItem === $currentPage)
                <span class="{{ $buttonClass }} border-emerald-700 bg-emerald-700 text-white shadow-sm" aria-current="page">{{ $pageItem }}</span>
            @else
                <a href="{{ $paginator->url($pageItem) }}" class="{{ $buttonClass }} border-slate-200 bg-white text-slate-700 hover:bg-slate-50">{{ $pageItem }}</a>
            @endif
        @endforeach

        @if($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="{{ $buttonClass }} border-slate-200 bg-white text-slate-700 hover:bg-slate-50">Berikutnya</a>
        @else
            <span class="{{ $buttonClass }} pointer-events-none border-slate-200 bg-slate-100 text-slate-400" aria-disabled="true">Berikutnya</span>
        @endif
    </nav>
</div>
