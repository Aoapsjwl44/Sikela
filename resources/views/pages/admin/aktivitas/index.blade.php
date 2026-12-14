@extends('layouts.admin.admin')

@section('title', 'Semua Aktivitas - SIKELA')

@section('content')
<main class="flex-1 space-y-5 px-4 py-6 pb-24 sm:px-6 lg:px-8">
    <div>
        <nav class="flex items-center gap-1.5 font-label text-label-sm text-light-outline"><a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a><span>/</span><span class="text-light-primary">Semua Aktivitas</span></nav>
        <h2 class="mt-1 font-headline text-headline-md text-light-on-surface">Semua Aktivitas</h2>
        <p class="font-body text-body-sm text-light-outline">Pantau riwayat aktivitas pengguna dan modul penting SIKELA.</p>
    </div>

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-6">
        @foreach([
            ['total','Total Aktivitas','bg-white'],['today','Hari Ini','bg-emerald-50/50'],['pengguna','Pengguna','bg-white'],['keuangan','Keuangan','bg-white'],['data_master','Data Master','bg-white'],['chatbot','Chatbot','bg-white']
        ] as $card)
            <article class="rounded-xl border border-light-outline-variant {{ $card[2] }} p-4 shadow-sm"><p class="font-label text-label-sm text-light-outline">{{ $card[1] }}</p><p class="mt-2 font-headline text-headline-lg text-light-on-surface tabular-nums">{{ number_format($stats[$card[0]]) }}</p></article>
        @endforeach
    </section>

    <section class="grid grid-cols-1 gap-4 xl:grid-cols-3">
        <article class="rounded-xl border border-light-outline-variant bg-white p-5 xl:col-span-2">
            <div class="flex items-center justify-between"><div><h3 class="font-headline text-title-lg">Aktivitas 7 Hari Terakhir</h3><p class="text-sm text-light-outline">Jumlah aktivitas tercatat per hari</p></div></div>
            <div class="mt-5 flex h-44 items-end gap-3">
                @foreach($chart['totals'] as $i => $total)
                    @php $max = max(1, max($chart['totals'])); $height = $total ? max(12, round(($total/$max)*150)) : 4; @endphp
                    <div class="flex flex-1 flex-col items-center justify-end gap-2"><span class="text-xs font-medium text-slate-600">{{ $total }}</span><div class="w-full max-w-12 rounded-t-md bg-emerald-600" style="height: {{ $height }}px"></div><span class="text-xs text-slate-500">{{ $chart['labels'][$i] }}</span></div>
                @endforeach
            </div>
        </article>
        <article class="rounded-xl border border-light-outline-variant bg-white p-5"><h3 class="font-headline text-title-lg">Per Kategori</h3><div class="mt-4 space-y-3">@foreach($chart['categories'] as $item)<div class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2.5"><span class="text-sm text-slate-700">{{ $item['label'] }}</span><span class="font-label text-label-md text-slate-900">{{ number_format($item['total']) }}</span></div>@endforeach</div></article>
    </section>

    <form method="GET" class="grid grid-cols-1 gap-3 rounded-xl border border-light-outline-variant bg-white p-4 md:grid-cols-12">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari pengguna atau deskripsi..." class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm md:col-span-3">
        <select name="category" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm md:col-span-2"><option value="">Semua Kategori</option>@foreach(['pengguna'=>'Pengguna','keuangan'=>'Keuangan','data_master'=>'Data Master','chatbot'=>'Chatbot'] as $key=>$label)<option value="{{ $key }}" {{ request('category')==$key?'selected':'' }}>{{ $label }}</option>@endforeach</select>
        <select name="action" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm md:col-span-2"><option value="">Semua Jenis</option>@foreach(['create'=>'Penambahan','update'=>'Perubahan','delete'=>'Penghapusan'] as $key=>$label)<option value="{{ $key }}" {{ request('action')==$key?'selected':'' }}>{{ $label }}</option>@endforeach</select>
        <input type="date" name="start_date" value="{{ request('start_date') }}" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm md:col-span-1"><input type="date" name="end_date" value="{{ request('end_date') }}" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm md:col-span-1">
        <select name="sort" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm md:col-span-1"><option value="newest" {{ request('sort')!='oldest'?'selected':'' }}>Terbaru</option><option value="oldest" {{ request('sort')=='oldest'?'selected':'' }}>Terlama</option></select>
        <button class="rounded-lg bg-emerald-700 px-3 py-2.5 text-sm font-semibold text-white md:col-span-1">Filter</button>
        <a href="{{ route('admin.aktivitas.index') }}" class="rounded-lg border border-slate-300 px-3 py-2.5 text-center text-sm text-slate-700 md:col-span-1">Reset</a>
    </form>

    @include('pages.admin.aktivitas.partials.table')
</main>
@endsection
