@extends('layouts.admin.admin')

@section('title', 'Persetujuan Pengajuan Anggaran - SIKELA')
@section('page_title', 'Anggaran')
@section('page_subtitle', 'Tinjau pengajuan dana dari Bendahara')

@section('content')
@php
    $statusStyles = [
        'pending' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'disetujui' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'ditolak' => 'bg-rose-50 text-rose-700 ring-rose-200',
    ];
    $statusLabels = [
        'pending' => 'Menunggu',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
    ];
    $pendingCount = $anggarans->where('status_pengajuan', 'pending')->count();
@endphp

<div class="space-y-4 pb-4">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div class="min-w-0 flex-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
                <span>/</span><span>Monitoring Keuangan</span><span>/</span><span class="text-light-primary">Anggaran</span>
            </nav>
            <h2 class="mt-1 font-headline text-[20px] font-semibold leading-7 tracking-tight text-light-on-surface">Anggaran</h2>
            <p class="mt-1 font-body text-[12px] text-light-outline">Tinjau pengajuan dana dari Bendahara dan putuskan persetujuan atau penolakannya.</p>
        </div>
        <div class="inline-flex w-fit shrink-0 items-center gap-2 rounded-lg bg-amber-50 px-3 py-2 font-label text-[11px] text-amber-800 ring-1 ring-amber-200">
            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
            <span data-admin-anggaran-pending-count>{{ number_format($pendingCount) }}</span> menunggu
        </div>
    </div>

    <section data-admin-anggaran-list class="overflow-hidden rounded-lg border border-light-outline-variant bg-white shadow-sm shadow-slate-200/40">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-light-outline-variant px-4 py-3">
            <div>
                <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Daftar Pengajuan</h3>
                <p class="mt-0.5 font-body text-[12px] text-light-outline">Pengajuan yang sudah diproses tetap tersedia untuk ditinjau.</p>
            </div>
            <div class="rounded-lg bg-slate-50 px-3 py-2 font-label text-[11px] text-light-outline ring-1 ring-slate-200">
                <span data-admin-anggaran-total-count>{{ number_format($anggarans->count()) }}</span> data
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1080px] border-collapse text-left">
                <thead>
                    <tr class="border-b border-light-outline-variant bg-slate-50/80 font-label text-[11px] uppercase tracking-[0.06em] text-light-outline">
                        <th class="px-3 py-2.5">Kode</th>
                        <th class="px-3 py-2.5">Pengajuan dan Rincian</th>
                        <th class="px-3 py-2.5">Pemohon</th>
                        <th class="px-3 py-2.5 text-right">Nominal</th>
                        <th class="px-3 py-2.5">Status</th>
                        <th class="px-3 py-2.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant font-body text-[12px]">
                    @forelse($anggarans as $item)
                        <tr class="align-top transition hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-4 py-3">
                                <span class="font-mono text-[11px] text-light-on-surface">{{ $item->kode_pengajuan }}</span>
                            </td>
                            <td class="max-w-[28rem] px-4 py-3">
                                <p class="font-label text-[12px] font-semibold text-light-on-surface">{{ $item->judul_pengajuan }}</p>
                                <p class="mt-1 whitespace-pre-line leading-5 text-light-outline">{{ $item->rincian_pengajuan }}</p>
                                @if($item->catatan_pengajuan)
                                    <p class="mt-2 rounded-md border border-rose-100 bg-rose-50/70 px-2.5 py-2 text-[11px] leading-4 text-rose-700">
                                        <span class="font-label font-semibold">Catatan Admin:</span> {{ $item->catatan_pengajuan }}
                                    </p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-light-on-surface">{{ $item->bendahara?->name ?? '-' }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-right font-label font-semibold tabular-nums text-light-on-surface">
                                Rp {{ number_format((float) $item->nominal_pengajuan, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-1 font-label text-[11px] font-medium ring-1 {{ $statusStyles[$item->status_pengajuan] ?? 'bg-slate-100 text-slate-600 ring-slate-200' }}">
                                    {{ $statusLabels[$item->status_pengajuan] ?? ucfirst($item->status_pengajuan) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                @if($item->status_pengajuan === 'pending')
                                    <div class="flex flex-col justify-end gap-2 xl:flex-row xl:items-center">
                                        <form action="{{ route('admin.anggaran.setujui', $item->id) }}" method="POST" class="m-0">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-emerald-700 px-3 font-label text-[11px] font-semibold text-white shadow-sm shadow-emerald-900/10 transition hover:bg-emerald-800">
                                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">check</span>
                                                Setujui
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.anggaran.tolak', $item->id) }}" method="POST" class="m-0 flex flex-col gap-2 sm:flex-row">
                                            @csrf
                                            @method('PATCH')
                                            <label class="sr-only" for="catatan-pengajuan-{{ $item->id }}">Catatan penolakan opsional</label>
                                            <input id="catatan-pengajuan-{{ $item->id }}" name="catatan_pengajuan" type="text" maxlength="2000" placeholder="Catatan penolakan (opsional)" class="h-9 w-full rounded-lg border border-slate-300 px-2.5 font-body text-[11px] text-slate-700 placeholder:text-slate-400 focus:border-rose-400 focus:outline-none focus:ring-2 focus:ring-rose-500/10 sm:w-48">
                                            <button type="submit" class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg border border-rose-200 bg-white px-3 font-label text-[11px] font-semibold text-rose-700 shadow-sm transition hover:bg-rose-50">
                                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">close</span>
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <p class="text-right font-body text-[11px] text-light-outline">Sudah diproses</p>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center">
                                <div class="mx-auto flex max-w-sm flex-col items-center">
                                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400 ring-1 ring-slate-200">
                                        <span class="material-symbols-outlined text-[24px]" aria-hidden="true">account_balance_wallet</span>
                                    </span>
                                    <p class="mt-3 font-label text-[13px] font-semibold text-slate-800">Belum ada pengajuan anggaran</p>
                                    <p class="mt-1 font-body text-[12px] leading-5 text-slate-500">Pengajuan dari Bendahara akan muncul di halaman ini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <p data-admin-anggaran-refresh-status role="status" aria-live="polite" class="text-right font-body text-[11px] text-slate-400">Daftar diperbarui otomatis setiap 15 detik.</p>
</div>

<script>
    (function () {
        let isRefreshing = false;

        async function refreshAnggaran() {
            if (isRefreshing || document.hidden) return;

            const currentList = document.querySelector('[data-admin-anggaran-list]');
            const currentPendingCount = document.querySelector('[data-admin-anggaran-pending-count]');
            const status = document.querySelector('[data-admin-anggaran-refresh-status]');
            if (!currentList || !currentPendingCount || !status) return;

            isRefreshing = true;
            try {
                const response = await fetch(window.location.href, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    cache: 'no-store',
                });
                if (!response.ok) throw new Error('Gagal mengambil daftar pengajuan anggaran.');

                const html = await response.text();
                const refreshedDocument = new DOMParser().parseFromString(html, 'text/html');
                const refreshedList = refreshedDocument.querySelector('[data-admin-anggaran-list]');
                const refreshedPendingCount = refreshedDocument.querySelector('[data-admin-anggaran-pending-count]');
                if (!refreshedList || !refreshedPendingCount || !refreshedList.querySelector('[data-admin-anggaran-total-count]')) {
                    throw new Error('Data pengajuan anggaran tidak ditemukan pada respons.');
                }
                if (currentList.contains(document.activeElement)) return;

                currentList.replaceWith(refreshedList);
                currentPendingCount.textContent = refreshedPendingCount.textContent;
                status.textContent = 'Daftar diperbarui ' + new Date().toLocaleTimeString('id-ID') + '.';
            } catch (error) {
                status.textContent = 'Daftar belum dapat diperbarui. Coba muat ulang halaman.';
                console.error('Pembaruan daftar anggaran gagal:', error);
            } finally {
                isRefreshing = false;
            }
        }

        window.setInterval(refreshAnggaran, 15000);
        document.addEventListener('visibilitychange', function () {
            if (!document.hidden) refreshAnggaran();
        });
    })();
</script>
@endsection
