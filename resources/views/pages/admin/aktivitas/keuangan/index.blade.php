@extends('layouts.admin.admin')

@section('title', 'Aktivitas Keuangan - SIKELA')

@section('content')
<main class="flex-1 space-y-5 px-4 py-6 pb-24 sm:px-6 lg:px-8">
    <div>
        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-label-sm text-light-outline">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
            <span>/</span><span class="text-light-primary">Aktivitas Keuangan</span>
        </nav>
        <h2 class="mt-1 font-headline text-headline-md text-light-on-surface">Aktivitas Keuangan</h2>
        <p class="font-body text-body-sm text-light-outline">Riwayat aktivitas terkait transaksi dan pengelolaan keuangan.</p>
    </div>

    <section class="grid grid-cols-2 gap-4 lg:grid-cols-5">
        @foreach(['total'=>'Total','today'=>'Hari Ini','create'=>'Penambahan','update'=>'Perubahan','delete'=>'Penghapusan'] as $key=>$label)
        <article class="rounded-xl border border-light-outline-variant bg-white p-4">
            <p class="text-sm text-light-outline">{{ $label }}</p>
            <p class="mt-2 font-headline text-headline-lg">{{ number_format($stats[$key]) }}</p>
        </article>
        @endforeach
    </section>
    <form method="GET" class="grid grid-cols-1 gap-3 rounded-xl border border-light-outline-variant bg-white p-4 md:grid-cols-12">
        <input name="q" value="{{ request('q') }}" placeholder="Cari transaksi atau deskripsi..." class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm md:col-span-4">
        <select name="action" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm md:col-span-2">
            <option value="">Semua Jenis</option>
            @foreach(['create'=>'Penambahan','update'=>'Perubahan','delete'=>'Penghapusan'] as $key=>$label)
            <option value="{{ $key }}" {{ request('action')==$key?'selected':'' }}>{{ $label }}</option>
            @endforeach
        </select>
        <input type="date" name="start_date" value="{{ request('start_date') }}" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm md:col-span-2">
        <input type="date" name="end_date" value="{{ request('end_date') }}" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm md:col-span-2">
        <button class="rounded-lg bg-emerald-700 px-3 py-2.5 text-sm text-white">Filter</button>
        <a href="{{ route('admin.aktivitas.keuangan') }}" class="rounded-lg border border-slate-300 px-3 py-2.5 text-center text-sm">Reset</a>
    </form>
    @include('pages.admin.aktivitas.partials.table')
</main>
@endsection
