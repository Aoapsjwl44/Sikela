@extends('layouts.bendahara.bendahara')

@section('title', 'Laporan Kas Umum')

@section('content')
<div class="space-y-6 p-4 sm:p-6">

    {{-- Header Halaman & Tombol Export --}}
    <div class="flex flex-col justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:flex-row sm:items-center">
        <div>
            <h1 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">
                Laporan Kas Umum
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Rekapitulasi pemasukan, pengeluaran, dan saldo kas umum.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('bendahara.laporan.export.pdf', request()->query()) }}"
                class="inline-flex items-center gap-2 rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-rose-700 focus:ring-2 focus:ring-rose-500/40 focus:outline-none">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Export PDF</span>
            </a>

            <a href="{{ route('bendahara.laporan.export.excel', request()->query()) }}"
                class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700 focus:ring-2 focus:ring-emerald-500/40 focus:outline-none">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Export Excel</span>
            </a>
        </div>
    </div>

    {{-- Filter Form --}}
    <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
        <form action="{{ route('bendahara.laporan') }}" method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
            {{-- Bulan --}}
            <div class="lg:col-span-2">
                <label for="bulan" class="mb-1.5 block text-xs font-semibold tracking-wide text-slate-600 uppercase">
                    Bulan
                </label>
                <select name="bulan" id="bulan"
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-700 shadow-2xs transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none">
                    <option value="">Semua Bulan</option>
                    @foreach ([
                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                    ] as $num => $namaBulan)
                        <option value="{{ $num }}" {{ (string) $bulan === (string) $num ? 'selected' : '' }}>
                            {{ $namaBulan }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tahun --}}
            <div class="lg:col-span-2">
                <label for="tahun" class="mb-1.5 block text-xs font-semibold tracking-wide text-slate-600 uppercase">
                    Tahun
                </label>
                <select name="tahun" id="tahun"
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-700 shadow-2xs transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none">
                    <option value="">Semua Tahun</option>
                    @for ($y = date('Y') + 1; $y >= date('Y') - 5; $y--)
                        <option value="{{ $y }}" {{ (string) $tahun === (string) $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endfor
                </select>
            </div>

            {{-- Tipe Transaksi --}}
            <div class="lg:col-span-3">
                <label for="tipe" class="mb-1.5 block text-xs font-semibold tracking-wide text-slate-600 uppercase">
                    Tipe Transaksi
                </label>
                <select name="tipe" id="tipe"
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-700 shadow-2xs transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none">
                    <option value="">Semua Tipe</option>
                    <option value="pemasukan" {{ $tipe === 'pemasukan' ? 'selected' : '' }}>
                        Pemasukan (SPP & Non-SPP)
                    </option>
                    <option value="pengeluaran" {{ $tipe === 'pengeluaran' ? 'selected' : '' }}>
                        Pengeluaran
                    </option>
                </select>
            </div>

            {{-- Pencarian --}}
            <div class="lg:col-span-3">
                <label for="search" class="mb-1.5 block text-xs font-semibold tracking-wide text-slate-600 uppercase">
                    Cari
                </label>
                <input type="text" name="search" id="search" value="{{ $search }}"
                    placeholder="Kode / keterangan..."
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-700 placeholder-slate-400 shadow-2xs transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none">
            </div>

            {{-- Tombol Filter & Reset --}}
            <div class="flex items-center gap-2 lg:col-span-2">
                <button type="submit"
                    class="w-full rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-800 focus:ring-2 focus:ring-emerald-500/40 focus:outline-none">
                    Filter
                </button>
                <a href="{{ route('bendahara.laporan') }}"
                    class="rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-900">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Ringkasan Saldo (3 Cards) --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        {{-- Total Pemasukan --}}
        <div class="rounded-2xl border border-slate-200/80 border-l-4 border-l-emerald-500 bg-white p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Total Pemasukan</span>
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                    </svg>
                </span>
            </div>
            <p class="mt-2 text-2xl font-bold text-emerald-600">
                Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
            </p>
        </div>

        {{-- Total Pengeluaran --}}
        <div class="rounded-2xl border border-slate-200/80 border-l-4 border-l-rose-500 bg-white p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Total Pengeluaran</span>
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-rose-50 text-rose-600">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                    </svg>
                </span>
            </div>
            <p class="mt-2 text-2xl font-bold text-rose-600">
                Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
            </p>
        </div>

        {{-- Saldo Akhir --}}
        <div class="rounded-2xl border border-slate-200/80 border-l-4 border-l-teal-600 bg-white p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Saldo Akhir</span>
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-teal-50 text-teal-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <p class="mt-2 text-2xl font-bold text-teal-800">
                Rp {{ number_format($saldo, 0, ',', '.') }}
            </p>
        </div>
    </div>

    {{-- Tabel Laporan --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
        <div id="laporanTableViewport" class="overflow-x-auto" style="scrollbar-width:none;-ms-overflow-style:none;">
            <table id="laporanTable" class="w-full min-w-[1100px] border-collapse divide-y divide-slate-200 text-left text-sm">
                <thead class="border-b border-slate-200 bg-green-50 text-xs font-semibold uppercase text-green-900">
                    <tr class="h-14">
                        <th class="px-4 py-3.5 text-center">No</th>
                        <th class="px-4 py-3.5 text-left">Tanggal</th>
                        <th class="px-4 py-3.5 text-left">Kode Transaksi</th>
                        <th class="px-4 py-3.5 text-left">Tipe</th>
                        <th class="px-4 py-3.5 text-left">Keterangan</th>
                        <th class="px-4 py-3.5 text-right">Pemasukan</th>
                        <th class="px-4 py-3.5 text-right">Pengeluaran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($laporans as $index => $item)
                        @php
                            $isPemasukan = $item->tipe_transaksi !== 'pengeluaran';
                            $isSpp = $item->sumber === 'spp';
                            $kodeTransaksi = $isSpp
                                ? 'SPP-' . str_pad((string) $item->sumber_id, 5, '0', STR_PAD_LEFT)
                                : ($item->kode_transaksi ?? '-');
                            $keterangan = $isSpp
                                ? 'SPP' . (!empty($item->bulan_spp) ? ' ' . ucfirst((string) $item->bulan_spp) : '') . ' - ' . ($item->nama_siswa ?: 'Siswa') . ($item->nis_siswa ? ' (NIS: ' . $item->nis_siswa . ')' : '') . ($item->keterangan ? ' - ' . $item->keterangan : '')
                                : ($item->keterangan ?? '-');
                        @endphp
                        <tr class="h-16 border-b border-slate-200 transition hover:bg-green-50/50">
                            <td class="px-4 py-3.5 text-center font-medium text-slate-500">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-slate-700">
                                {{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3.5 font-mono text-xs font-medium whitespace-nowrap text-slate-800">
                                {{ $kodeTransaksi ?? '-' }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @if ($isPemasukan)
                                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-600/20">
                                        {{ $isSpp ? 'Pemasukan SPP' : 'Pemasukan Non-SPP' }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700 ring-1 ring-rose-600/20">
                                        Pengeluaran
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-slate-700">
                                {{ $keterangan ?: '-' }}
                            </td>
                            <td class="px-4 py-3.5 text-right font-semibold whitespace-nowrap text-emerald-600">
                                {{ $isPemasukan ? 'Rp ' . number_format($item->nominal, 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-4 py-3.5 text-right font-semibold whitespace-nowrap text-rose-600">
                                {{ !$isPemasukan ? 'Rp ' . number_format($item->nominal, 0, ',', '.') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-sm text-slate-400">
                                Tidak ada data transaksi pada periode yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if ($laporans->count() > 0)
                    <tfoot class="border-t-2 border-slate-200 bg-slate-50 font-semibold text-slate-800">
                        <tr>
                            <td colspan="5" class="px-4 py-3 text-right">Total</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap text-emerald-600">
                                Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap text-rose-600">
                                Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr class="bg-emerald-50/50 text-slate-900">
                            <td colspan="5" class="px-4 py-3.5 text-right font-bold">Saldo Akhir</td>
                            <td colspan="2" class="px-4 py-3.5 text-right text-base font-bold whitespace-nowrap text-teal-800">
                                Rp {{ number_format($saldo, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
        <div id="laporanScrollBottom" class="overflow-x-auto px-4 pb-1">
            <div id="laporanScrollBottomContent" class="h-2"></div>
        </div>

        @if ($laporans->total() > 0)
            <div class="flex flex-col gap-3 border-t border-slate-200 px-4 py-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-slate-600">
                    Showing {{ $laporans->firstItem() }} to {{ $laporans->lastItem() }} of {{ $laporans->total() }} results
                </p>
                <nav class="flex items-center gap-1">
                    @php
                        $currentPage = $laporans->currentPage();
                        $lastPage = $laporans->lastPage();
                        $pages = [];

                        if ($lastPage <= 10) {
                            $pages = range(1, $lastPage);
                        } elseif ($currentPage <= 10) {
                            $pages = range(1, 10);
                            $pages[] = 'ellipsis';
                            $pages[] = $lastPage;
                        } elseif ($currentPage >= $lastPage - 3) {
                            $pages = [1, 2, 'ellipsis'];
                            $pages = array_merge($pages, range(max(3, $lastPage - 3), $lastPage));
                        } else {
                            $pages = [1, 'ellipsis', $currentPage - 1, $currentPage, $currentPage + 1, 'ellipsis', $lastPage];
                        }
                    @endphp

                    <a href="{{ $laporans->previousPageUrl() ?: '#' }}"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-300 bg-white text-slate-600 {{ $laporans->onFirstPage() ? 'pointer-events-none opacity-50' : 'hover:bg-slate-50' }}">
                        &lsaquo;
                    </a>
                    @foreach ($pages as $page)
                        @if ($page === 'ellipsis')
                            <span class="inline-flex h-9 min-w-9 items-center justify-center px-2 text-sm text-slate-500">&hellip;</span>
                        @else
                            <a href="{{ $laporans->url($page) }}"
                                class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border px-2 text-sm {{ $page == $currentPage ? 'border-emerald-600 bg-emerald-600 text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50' }}">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                    <a href="{{ $laporans->nextPageUrl() ?: '#' }}"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-300 bg-white text-slate-600 {{ !$laporans->hasMorePages() ? 'pointer-events-none opacity-50' : 'hover:bg-slate-50' }}">
                        &rsaquo;
                    </a>
                </nav>
            </div>
        @endif
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const viewport = document.getElementById('laporanTableViewport');
        const bottomScroll = document.getElementById('laporanScrollBottom');
        const bottomContent = document.getElementById('laporanScrollBottomContent');
        const table = document.getElementById('laporanTable');

        if (!viewport || !bottomScroll || !table) return;

        const syncWidth = () => {
            const width = table.scrollWidth + 'px';
            bottomContent.style.width = width;
        };

        let syncing = false;
        const syncScroll = (source) => {
            if (syncing) return;
            syncing = true;
            [viewport, bottomScroll].forEach(target => {
                if (target !== source) target.scrollLeft = source.scrollLeft;
            });
            requestAnimationFrame(() => syncing = false);
        };

        viewport.addEventListener('scroll', () => syncScroll(viewport));
        bottomScroll.addEventListener('scroll', () => syncScroll(bottomScroll));

        syncWidth();
        window.addEventListener('resize', syncWidth);
    });
</script>
@endsection