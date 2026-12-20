@extends('layouts.admin.admin')



@section('title', 'Kontak & Pesan Masuk - SIKELA')



@section('content')

<div class="space-y-4 pb-4">

    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">

        <div>

            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">

                <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>

                <span>/</span><span class="text-light-primary">Kontak & Pesan Masuk</span>

            </nav>

            <h2 class="mt-1 font-headline text-[20px] font-semibold leading-7 tracking-tight text-light-on-surface">Kontak & Pesan Masuk</h2>

            <p class="mt-1 font-body text-[12px] text-light-outline">Kelola informasi kontak resmi dan tindak lanjuti pesan yang masuk dari halaman kontak publik.</p>

        </div>

        <a href="{{ route('landing.home') }}#kontak" target="_blank" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 hover:bg-slate-50">

            <span>Lihat Halaman Kontak</span>

        </a>

    </div>



    <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">

        <article class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm shadow-slate-200/40"><p class="font-label text-[12px] text-slate-500">Total Pesan</p><p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-slate-900 tabular-nums">{{ $stats['total'] }}</p></article>

        <article class="rounded-xl border border-amber-200/70 bg-amber-50/40 p-5 shadow-sm shadow-amber-100/40"><p class="font-label text-[12px] text-amber-800/80">Baru</p><p class="mt-2 font-headline text-[16px] font-semibold tracking-tight text-amber-950 tabular-nums">{{ $stats['baru'] }}</p></article>

        <article class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm shadow-slate-200/40"><p class="font-label text-[12px] text-slate-500">Sudah Dibaca</p><p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-slate-900 tabular-nums">{{ $stats['dibaca'] }}</p></article>

        <article class="rounded-lg border border-emerald-200/70 bg-emerald-50/40 p-4 shadow-sm shadow-emerald-100/40"><p class="font-label text-[12px] text-emerald-800/80">Ditindaklanjuti</p><p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-emerald-950 tabular-nums">{{ $stats['ditindaklanjuti'] }}</p></article>

    </section>



    <div class="grid grid-cols-1 gap-4 xl:grid-cols-12">

        <section class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm shadow-slate-200/40 xl:col-span-4">

            <div class="border-b border-slate-200 pb-4">

                <h3 class="font-headline text-[18px] font-semibold text-slate-900">Informasi Kontak</h3>

                <p class="mt-1 font-body text-[12px] text-slate-500">Ditampilkan di halaman kontak publik.</p>

            </div>

            <form method="POST" action="{{ route('admin.kontak-wa.settings.update') }}" class="mt-5 space-y-4">

                @csrf

                @method('PUT')

                <div>

                    <label class="block font-label text-[11px] text-slate-700">Email</label>

                    <input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email']) }}" placeholder="Contoh: info@sekolah.sch.id" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">

                </div>

                <div>

                    <label class="block font-label text-[11px] text-slate-700">Nomor Telepon</label>

                    <input type="text" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone']) }}" placeholder="Contoh: (0263) 123456" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">

                </div>

                <div>

                    <label class="block font-label text-[11px] text-slate-700">Nomor WhatsApp (format internasional, tanpa +)</label>

                    <input type="text" name="contact_whatsapp" value="{{ old('contact_whatsapp', $settings['contact_whatsapp']) }}" placeholder="62812xxxxxxxx" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">

                </div>

                <div>

                    <label class="block font-label text-[11px] text-slate-700">Jam Layanan</label>

                    <input type="text" name="contact_hours" value="{{ old('contact_hours', $settings['contact_hours']) }}" placeholder="Contoh: Senin - Jumat: 07.00 - 15.30 WIB" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">

                </div>

                <div>

                    <label class="block font-label text-[11px] text-slate-700">Alamat</label>

                    <textarea name="contact_address" rows="3" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">{{ old('contact_address', $settings['contact_address']) }}</textarea>

                </div>

                <div>

                    <label class="block font-label text-[11px] text-slate-700">URL Embed Peta (opsional)</label>

                    <input type="text" name="contact_map_url" value="{{ old('contact_map_url', $settings['contact_map_url']) }}" placeholder="https://www.google.com/maps/embed?..." class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">

                </div>

                <div class="flex justify-end pt-2">

                    <button type="submit" class="rounded-lg bg-emerald-700 px-3 py-2 font-label text-[12px] text-white hover:bg-emerald-800">Simpan Kontak</button>

                </div>

            </form>

        </section>



        @php

            $loadError = $loadError ?? false;



            $statusBadgeClasses = static fn (?string $statusValue): string => match ($statusValue) {

                'baru' => 'bg-amber-50 text-amber-700 ring-amber-200',

                'dibaca' => 'bg-sky-50 text-sky-700 ring-sky-200',

                'ditindaklanjuti' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',

                'diarsipkan' => 'bg-slate-100 text-slate-600 ring-slate-200',

                default => 'bg-slate-100 text-slate-600 ring-slate-200',

            };



            $senderInitials = static function (?string $name): string {

                $initials = collect(preg_split('/\s+/', trim((string) $name), -1, PREG_SPLIT_NO_EMPTY) ?: [])

                    ->take(2)

                    ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))

                    ->implode('');



                return $initials !== '' ? $initials : '?';

            };



            $messagesEmpty = $messages->total() === 0;

            $state = $loadError

                ? 'error'

                : ($messagesEmpty ? ($stats['total'] === 0 ? 'empty' : 'no-results') : null);

        @endphp



        <section class="flex flex-col rounded-lg border border-slate-200 bg-white shadow-sm shadow-slate-200/40 xl:col-span-8">

            <div class="border-b border-slate-200 px-5 py-5">

                <div class="flex flex-wrap items-start justify-between gap-x-6 gap-y-3">

                    <div class="flex min-w-0 items-start gap-3">

                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-50 text-slate-600 ring-1 ring-inset ring-slate-200" aria-hidden="true">

                            <span class="material-symbols-outlined text-[20px]">inbox</span>

                        </span>

                        <div class="min-w-0">

                            <h3 class="font-headline text-base font-semibold tracking-tight text-slate-900">Pesan Masuk</h3>

                            <p class="mt-0.5 text-sm text-slate-500">Pesan yang masuk melalui formulir kontak publik.</p>

                        </div>

                    </div>



                    @unless ($loadError)

                        <div class="flex flex-wrap items-center gap-2 lg:shrink-0">

                                                        <a href="{{ route('admin.kontak-wa.export.excel', ['q' => $q]) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
                                <svg class="h-4 w-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 12L12 16.5m0 0L16.5 12M12 16.5V3"/></svg>
                                <span>Export Excel</span>
                            </a>
                            <a href="{{ route('admin.kontak-wa.export.pdf', ['q' => $q]) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
                                <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                <span>Export PDF</span>
                            </a>

                            <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600 ring-1 ring-inset ring-slate-200">

                                <span class="material-symbols-outlined text-[14px] text-slate-500" aria-hidden="true">forum</span>

                                <span>Total Pesan</span>

                                <span class="font-semibold tabular-nums text-slate-800">{{ number_format($stats['total'], 0, ',', '.') }}</span>

                            </span>

                            @if ($stats['baru'] > 0)

                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-200">

                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500" aria-hidden="true"></span>

                                    <span>Belum Dibaca</span>

                                    <span class="font-semibold tabular-nums">{{ number_format($stats['baru'], 0, ',', '.') }}</span>

                                </span>

                            @endif

                        </div>

                    @endunless

                </div>

            </div>



            <div class="border-b border-slate-200 px-4 py-3">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <form method="GET" action="{{ route('admin.kontak-wa.index') }}" class="flex w-full flex-col gap-2 sm:flex-row sm:items-center lg:max-w-xl">
                        <input type="hidden" name="per_page" value="{{ $perPage }}">
                        <div class="relative min-w-0 flex-1">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400" aria-hidden="true">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </span>
                            <input id="message-search" type="text" name="q" value="{{ $q }}" data-live-search="1" autocomplete="off" placeholder="Cari nama, email, subjek, atau isi pesan..." class="h-10 w-full rounded-lg border border-slate-300 bg-white py-0 pl-9 pr-3 font-body text-[12px] leading-normal text-slate-900 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        </div>
                        @if(($q ?? '') !== '')
                            <a href="{{ route('admin.kontak-wa.index') }}" class="inline-flex h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 font-label text-[12px] leading-none text-slate-700 hover:bg-slate-50 sm:flex-none">Reset</a>
                        @endif
                    </form>
                    <div class="flex flex-wrap items-center gap-3 lg:flex-nowrap">
                        <p class="whitespace-nowrap font-body text-[12px] text-light-outline"><span id="pesan-selected-count">0</span> data dipilih</p>
                        <form id="form-bulk-delete-pesan" method="POST" action="{{ route('admin.kontak-wa.bulk-destroy') }}" onsubmit="return confirmBulkDeletePesan(event)" class="shrink-0">
                            @csrf
                            @method('DELETE')
                            <div id="pesan-bulk-ids"></div>
                            <button type="submit" id="btn-bulk-delete-pesan" disabled class="inline-flex h-10 items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-red-200 bg-white px-3 font-label text-[12px] leading-none text-red-700 shadow-sm transition hover:bg-red-50 disabled:cursor-not-allowed disabled:opacity-50">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                <span>Hapus Terpilih</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div data-messages-content class="flex flex-1 flex-col">

                <div class="hidden md:flex md:flex-1 md:flex-col">

                    <div class="flex-1 overflow-x-auto">

                        <table class="w-full table-fixed border-collapse text-left {{ $state ? 'h-full' : '' }}">

                            <thead>

                                <tr class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">

                                    <th scope="col" class="w-10 px-3 py-2.5 font-semibold"><input type="checkbox" id="select-all-pesan" class="h-4 w-4 rounded border-slate-300 text-emerald-700"></th>

                                    <th scope="col" class="w-[32%] px-3 py-2.5 font-semibold">Pengirim</th>

                                    <th scope="col" class="px-3 py-2.5 font-semibold">Subjek &amp; Pesan</th>

                                    <th scope="col" class="w-[152px] px-3 py-2.5 font-semibold">Status</th>

                                    <th scope="col" class="w-[112px] px-3 py-2.5 text-right font-semibold">Aksi</th>

                                </tr>

                            </thead>

                            <tbody class="divide-y divide-slate-200 text-sm">

                                @if ($state)

                                    <tr>

                                        <td colspan="5" class="h-full px-5 align-middle">

                                            @include('pages.admin.kontak-wa.partials.messages-state', ['state' => $state])

                                        </td>

                                    </tr>

                                @else

                                    @foreach ($messages as $msg)

                                        <tr class="align-top transition-colors hover:bg-slate-50/70">

                                            <td class="px-4 py-3"><input type="checkbox" name="ids[]" value="{{ $msg->id }}" class="row-check-pesan h-4 w-4 rounded border-slate-300 text-emerald-700" aria-label="Pilih pesan dari {{ $msg->name }}"></td>

                                            <td class="px-4 py-3">

                                                <div class="flex items-start gap-3">

                                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xs font-semibold text-slate-600 ring-1 ring-inset ring-slate-200" aria-hidden="true">{{ $senderInitials($msg->name) }}</span>

                                                    <div class="min-w-0">

                                                        <div class="flex items-center gap-1.5">

                                                            <p class="truncate font-semibold text-slate-900">{{ $msg->name }}</p>

                                                            @if ($msg->status === 'baru')

                                                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-amber-500" aria-hidden="true"></span>

                                                            @endif

                                                        </div>

                                                        <p class="mt-0.5 truncate text-xs text-slate-500" title="{{ $msg->email }}">{{ $msg->email }}</p>

                                                        <p class="mt-1 text-[11px] tabular-nums text-slate-400">{{ $msg->created_at?->format('d M Y, H:i') }}</p>

                                                    </div>

                                                </div>

                                            </td>

                                            <td class="px-4 py-3">

                                                <p class="truncate font-medium text-slate-800" title="{{ $msg->subject }}">{{ $msg->subject ?: '(Tanpa subjek)' }}</p>

                                                <p class="mt-1 line-clamp-2 text-xs leading-5 text-slate-500">{{ \Illuminate\Support\Str::limit((string) $msg->message, 140) }}</p>

                                            </td>

                                            <td class="px-4 py-3">

                                                <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 ring-inset {{ $statusBadgeClasses($msg->status) }}">

                                                    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70" aria-hidden="true"></span>

                                                    {{ $msg->status_label }}

                                                </span>

                                            </td>

                                            <td class="px-4 py-3">

                                                <div class="flex items-center justify-end gap-1.5">
                                                    <a href="{{ route('admin.kontak-wa.show', $msg) }}" title="Lihat detail pesan" aria-label="Lihat detail pesan dari {{ $msg->name }}" class="admin-action">
                                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                    </a>
                                                    <form method="POST" action="{{ route('admin.kontak-wa.destroy', $msg) }}" class="inline-flex" data-admin-confirm="Hapus pesan ini? Tindakan ini tidak dapat dibatalkan." data-admin-confirm-title="Hapus Pesan" data-admin-confirm-label="Ya, Hapus">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" title="Hapus pesan" aria-label="Hapus pesan dari {{ $msg->name }}" class="admin-action admin-action--danger">
                                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                                        </button>
                                                    </form>
                                                </div>

                                            </td>

                                        </tr>

                                    @endforeach

                                @endif

                            </tbody>

                        </table>

                    </div>

                </div>



                <div class="{{ $state ? 'flex flex-1 flex-col justify-center' : '' }} md:hidden">

                    @if ($state)

                        @include('pages.admin.kontak-wa.partials.messages-state', ['state' => $state])

                    @else

                        <ul role="list" class="divide-y divide-slate-200">

                            @foreach ($messages as $msg)

                                <li class="px-4 py-4">

                                    <div class="flex items-start gap-3">

                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xs font-semibold text-slate-600 ring-1 ring-inset ring-slate-200" aria-hidden="true">{{ $senderInitials($msg->name) }}</span>

                                        <div class="min-w-0 flex-1">

                                            <div class="flex items-start justify-between gap-2">

                                                <div class="min-w-0">

                                                    <p class="truncate font-semibold text-slate-900">{{ $msg->name }}</p>

                                                    <p class="mt-0.5 truncate text-xs text-slate-500">{{ $msg->email }}</p>

                                                </div>

                                                <span class="inline-flex shrink-0 items-center gap-1.5 whitespace-nowrap rounded-full px-2 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $statusBadgeClasses($msg->status) }}">

                                                    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70" aria-hidden="true"></span>

                                                    {{ $msg->status_label }}

                                                </span>

                                            </div>

                                            <p class="mt-2 truncate font-medium text-slate-800">{{ $msg->subject ?: '(Tanpa subjek)' }}</p>

                                            <p class="mt-0.5 line-clamp-2 text-xs leading-5 text-slate-500">{{ \Illuminate\Support\Str::limit((string) $msg->message, 160) }}</p>

                                            <div class="mt-3 flex items-center justify-between gap-3">

                                                <p class="text-[11px] tabular-nums text-slate-400">{{ $msg->created_at?->format('d M Y, H:i') }}</p>

                                                <div class="flex items-center gap-1.5">
                                                    <a href="{{ route('admin.kontak-wa.show', $msg) }}" title="Lihat detail pesan" aria-label="Lihat detail pesan dari {{ $msg->name }}" class="admin-action">
                                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                    </a>
                                                    <form method="POST" action="{{ route('admin.kontak-wa.destroy', $msg) }}" class="inline-flex" data-admin-confirm="Hapus pesan ini? Tindakan ini tidak dapat dibatalkan." data-admin-confirm-title="Hapus Pesan" data-admin-confirm-label="Ya, Hapus">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" title="Hapus pesan" aria-label="Hapus pesan dari {{ $msg->name }}" class="admin-action admin-action--danger">
                                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                                        </button>
                                                    </form>
                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </li>

                            @endforeach

                        </ul>

                    @endif

                </div>



                @if (! $loadError)

                    <div data-messages-pagination>

                        {{ $messages->links('pages.admin.kontak-wa.partials.pagination', ['perPage' => $perPage, 'perPageOptions' => $perPageOptions]) }}

                    </div>

                @endif

            </div>

        </section>

    </div>

</div>



@push('scripts')
<script>
    (function () {
        const panel = document.querySelector('[data-messages-content]');
        if (!panel) return;

        document.querySelectorAll('[data-messages-pagination] a').forEach(function (link) {
            link.addEventListener('click', function (event) {
                if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) return;
                panel.classList.add('opacity-60', 'transition-opacity');
            });
        });

        window.addEventListener('pageshow', function () {
            panel.classList.remove('opacity-60', 'transition-opacity');
        });
    })();

    function getPesanRows(){ return Array.from(document.querySelectorAll('.row-check-pesan')); }
    function syncPesanBulk(){
        const rows=getPesanRows(); const checked=rows.filter(c=>c.checked);
        const btn=document.getElementById('btn-bulk-delete-pesan'); const count=document.getElementById('pesan-selected-count'); const all=document.getElementById('select-all-pesan');
        if(btn) btn.disabled=checked.length===0;
        if(count) count.textContent=String(checked.length);
        if(all){ all.checked=rows.length>0 && checked.length===rows.length; all.indeterminate=checked.length>0 && checked.length<rows.length; }
    }
    window.confirmBulkDeletePesan = function(e){
        const checked=getPesanRows().filter(c=>c.checked);
        if(!checked.length){ e.preventDefault(); return false; }
        if(!window.confirm(`Hapus ${checked.length} pesan terpilih? Tindakan ini tidak dapat dibatalkan.`)){ e.preventDefault(); return false; }
        const box=document.getElementById('pesan-bulk-ids'); box.innerHTML='';
        checked.forEach(c=>{ const i=document.createElement('input'); i.type='hidden'; i.name='ids[]'; i.value=c.value; box.appendChild(i); });
        return true;
    };
    document.addEventListener('DOMContentLoaded', function(){
        const all=document.getElementById('select-all-pesan');
        if(all) all.addEventListener('change', function(){ getPesanRows().forEach(c=>{ c.checked=all.checked; }); syncPesanBulk(); });
        document.querySelectorAll('.row-check-pesan').forEach(c=> c.addEventListener('change', syncPesanBulk));
        syncPesanBulk();
    });
</script>
@endpush

@endsection


