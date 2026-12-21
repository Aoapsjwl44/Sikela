
@extends('layouts.petugas_keuangan.petugas_keuangan')

@section('title', 'Dashboard Petugas Keuangan')
@section('page-title', 'Dashboard Petugas Keuangan')

@section('content')

<div class="space-y-6">

    {{-- HEADER DASHBOARD --}}
    <div class="flex flex-col gap-4 rounded-2xl border border-emerald-800
                bg-gradient-to-r from-emerald-950 via-emerald-900 to-teal-900
                p-5 text-white shadow-lg sm:flex-row sm:items-center
                sm:justify-between sm:p-6">

        <div class="flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center
                        rounded-xl bg-emerald-400/15 text-emerald-200
                        ring-1 ring-emerald-300/30">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M3 3v18h18M7 14l4-4 4 4 6-7" />
                </svg>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em]
                          text-emerald-200/80">
                    Ringkasan Keuangan
                </p>
                <h1 class="mt-1 text-xl font-bold sm:text-2xl">
                    Selamat Datang,
                    {{ auth()->user()->name ?? 'Petugas Keuangan' }}
                </h1>
                <p class="mt-1 text-sm text-emerald-100/75">
                    Kelola pembayaran dan transaksi SPP siswa.
                </p>
            </div>
        </div>

        <div class="w-fit rounded-xl border border-emerald-300/20
                    bg-white/10 px-4 py-2 text-sm font-medium text-emerald-50">
            Tahun Ajaran {{ $tahunAjaranLabel }}
        </div>

    </div>


    {{-- RINGKASAN KEUANGAN --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

        @foreach ($cards as $card)

            <div class="bg-white rounded-xl border border-gray-200
                        shadow-sm p-5 hover:shadow-md transition">

                <div class="flex justify-between items-start">

                    <div>
                        <p class="text-sm text-gray-500">
                            {{ $card['judul'] }}
                        </p>

                        <h3 class="text-xl font-bold text-gray-800 mt-3">
                            {{ $card['nilai'] }}
                        </h3>
                    </div>

                    <div class="flex h-11 w-11 items-center justify-center
                                rounded-xl bg-gradient-to-br from-emerald-100
                                to-teal-100 text-emerald-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="2"
                             aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="{{ $card['ikon'] }}" />
                        </svg>
                    </div>

                </div>

                <p class="text-xs text-gray-400 mt-4">
                    {{ $card['keterangan'] }}
                </p>

            </div>

        @endforeach

    </div>


    {{-- AKSI CEPAT --}}
    <div class="bg-white rounded-xl border border-gray-200
                shadow-sm p-5">

        <div class="mb-5">
            <h2 class="text-lg font-bold text-gray-800">
                Transaksi Pembayaran SPP
            </h2>

            <p class="text-sm text-gray-500">
                Akses cepat untuk pengelolaan pembayaran siswa.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

            <a href="{{ route('petugas-keuangan.pembayaran.create') }}"
               class="flex items-center gap-4 rounded-xl border border-emerald-200
                    bg-emerald-50 p-4 transition hover:bg-emerald-100">

                <div class="flex h-12 w-12 items-center justify-center rounded-xl
                        bg-gradient-to-br from-emerald-600 to-teal-700 text-white">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 5v14m-7-7h14" />
                    </svg>
                </div>

                <div>
                    <h3 class="font-semibold text-emerald-950">
                        Input Pembayaran
                    </h3>

                    <p class="text-xs text-gray-500 mt-1">
                        Catat pembayaran SPP siswa
                    </p>
                </div>

            </a>


            <a href="{{ route('petugas-keuangan.pembayaran.index') }}"
               class="flex items-center gap-4 rounded-xl border border-teal-200
                    bg-teal-50 p-4 transition hover:bg-teal-100">

                <div class="flex h-12 w-12 items-center justify-center rounded-xl
                        bg-gradient-to-br from-teal-600 to-emerald-700 text-white">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3 5h18v14H3z M3 10h18 M7 15h4 M16 14l2 2 3-4" />
                    </svg>
                </div>

                <div>
                    <h3 class="font-semibold text-teal-950">
                        Riwayat Transaksi
                    </h3>

                    <p class="text-xs text-gray-500 mt-1">
                        Lihat seluruh pembayaran SPP
                    </p>
                </div>

            </a>


            <a href="{{ route('petugas-keuangan.tunggakan') }}"
               class="flex items-center gap-4 rounded-xl border border-emerald-200
                    bg-white p-4 transition hover:bg-emerald-50">

                <div class="flex h-12 w-12 items-center justify-center rounded-xl
                        bg-gradient-to-br from-emerald-600 to-teal-700 text-white">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 8v4m0 4h.01 M10 3h4l8 15H2z" />
                    </svg>
                </div>

                <div>
                    <h3 class="font-semibold text-emerald-950">
                        Data Tunggakan
                    </h3>

                    <p class="text-xs text-gray-500 mt-1">
                        Periksa siswa yang belum membayar
                    </p>
                </div>

            </a>

            <a href="{{ route('petugas-keuangan.tagihan-siswa.index') }}"
               class="flex items-center gap-4 p-4 rounded-xl
                      bg-emerald-50 border border-emerald-200
                      hover:bg-emerald-100 transition">

                <div class="w-12 h-12 rounded-xl bg-emerald-600
                            text-white flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                    </svg>
                </div>

                <div>
                    <h3 class="font-semibold text-emerald-900">
                        Tagihan Siswa
                    </h3>

                    <p class="text-xs text-gray-500 mt-1">
                        Lihat rincian semua tagihan
                    </p>
                </div>

            </a>

        </div>

    </div>


    {{-- REKAPITULASI PER TINGKAT --}}
    <div class="bg-white rounded-xl border border-gray-200
                shadow-sm p-5">

        <div class="flex flex-col md:flex-row
                    md:justify-between md:items-center gap-3 mb-5">

            <div>
                <h2 class="text-lg font-bold text-gray-800">
                    Rekapitulasi Pembayaran SPP
                </h2>

                <p class="text-sm text-gray-500">
                    Ringkasan pemasukan berdasarkan tingkat kelas.
                </p>
            </div>

            <a href="{{ route('petugas-keuangan.rekapitulasi') }}"
             class="text-sm font-semibold text-emerald-700
                 hover:text-teal-900">
                Lihat Rekap Lengkap →
            </a>

        </div>

        <div class="grid grid-cols-1 md:grid-cols-1 gap-4">

            @forelse (($tingkat ?? []) as $item)
                @php
                    $persentaseLunas = $item['siswa'] > 0
                        ? ($item['lunas'] / $item['siswa']) * 100
                        : 0;
                @endphp

                <div class="border border-gray-200 rounded-xl p-4">

                    <div class="flex justify-between items-center">
                        <h3 class="font-bold text-gray-800">
                            {{ $item['nama'] }}
                        </h3>

                        <span class="rounded-full bg-emerald-100 px-3 py-1
                                     text-xs text-emerald-700">
                            {{ $item['lunas'] }} Lunas
                        </span>
                    </div>

                    <h2 class="mt-4 text-xl font-bold text-emerald-700">
                        {{ $item['pemasukan'] }}
                    </h2>

                    <p class="text-xs text-gray-500 mt-1">
                        Pemasukan SPP
                    </p>

                    <div class="flex justify-between text-xs mt-5">
                        <span class="text-gray-500">
                            Total siswa
                        </span>

                        <span class="font-semibold">
                            {{ $item['siswa'] }}
                        </span>
                    </div>

                    <div class="flex justify-between text-xs mt-2">
                        <span class="text-emerald-600">
                            Sudah membayar
                        </span>

                        <span class="font-semibold text-emerald-700">
                            {{ $item['lunas'] }}
                        </span>
                    </div>

                    <div class="flex justify-between text-xs mt-2">
                        <span class="text-red-500">
                            Belum membayar
                        </span>

                        <span class="font-semibold text-red-600">
                            {{ $item['tunggakan'] }}
                        </span>
                    </div>

                    <div class="w-full bg-gray-100 rounded-full
                                h-2 mt-4 overflow-hidden">

                        <div class="h-2 rounded-full bg-gradient-to-r from-emerald-500 to-teal-500"
                             style="width: {{ round($persentaseLunas, 2) }}%;">
                        </div>

                    </div>

                    <p class="text-xs text-gray-400 mt-2">
                        {{ round($persentaseLunas) }}%
                        pembayaran selesai
                    </p>

                </div>

            @empty
                <p class="text-sm text-gray-500">
                    Data rekapitulasi belum tersedia.
                </p>
            @endforelse

        </div>

    </div>


    {{-- GRAFIK PEMASUKAN SPP --}}
    <div class="overflow-hidden rounded-2xl border border-slate-800
                bg-slate-950 text-white shadow-xl">

        <div class="flex flex-col gap-5 p-5 md:flex-row md:items-start
                    md:justify-between md:p-7">

            <div>
                <p class="text-sm font-medium text-slate-400">
                    Performa Pemasukan SPP
                </p>
                <div class="mt-3 flex flex-wrap items-end gap-x-4 gap-y-2">
                    <h2 class="text-3xl font-bold tracking-tight md:text-4xl">
                        Rp {{ number_format($pemasukanTahunIni, 0, ',', '.') }}
                    </h2>
                    <span class="mb-1 inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-semibold
                        {{ $trenBulanan >= 0 ? 'bg-emerald-400/10 text-emerald-300' : 'bg-rose-400/10 text-rose-300' }}">
                        <span aria-hidden="true">{{ $trenBulanan >= 0 ? '↗' : '↘' }}</span>
                        {{ number_format(abs($trenBulanan), 1, ',', '.') }}% bulan ini
                    </span>
                </div>
                <p class="mt-2 text-sm text-slate-400">
                    Total pemasukan tahun {{ now()->year }} · Dibandingkan bulan sebelumnya
                </p>
            </div>

            <div class="inline-flex w-fit items-center gap-2 rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs font-medium text-slate-300">
                <span class="h-2 w-2 rounded-full bg-emerald-400 shadow-[0_0_10px_2px_rgba(52,211,153,0.65)]"></span>
                SPP · {{ $tahunAjaranLabel }}
            </div>
        </div>

        <div class="px-3 pb-5 md:px-7 md:pb-7">
            <div class="h-64 w-full md:h-80">
                <svg class="h-full w-full overflow-visible" viewBox="0 0 980 310"
                     preserveAspectRatio="none" role="img"
                     aria-label="Grafik garis pemasukan SPP per bulan tahun {{ now()->year }}">
                    <defs>
                        <linearGradient id="income-area-gradient" x1="0" x2="0" y1="0" y2="1">
                            <stop offset="0%" stop-color="#34d399" stop-opacity="0.34" />
                            <stop offset="100%" stop-color="#34d399" stop-opacity="0" />
                        </linearGradient>
                        <filter id="income-line-glow" x="-30%" y="-30%" width="160%" height="160%">
                            <feGaussianBlur stdDeviation="4" result="blur" />
                            <feMerge><feMergeNode in="blur" /><feMergeNode in="SourceGraphic" /></feMerge>
                        </filter>
                    </defs>

                    @foreach ([65, 125, 185, 245] as $gridY)
                        <line x1="28" y1="{{ $gridY }}" x2="952" y2="{{ $gridY }}"
                              stroke="#334155" stroke-width="1" stroke-dasharray="4 8" />
                    @endforeach

                    <path d="{{ $grafikAreaPath }}" fill="url(#income-area-gradient)" />
                    <path d="{{ $grafikPath }}" fill="none" stroke="#34d399"
                          stroke-width="4" stroke-linecap="round" stroke-linejoin="round"
                          vector-effect="non-scaling-stroke" filter="url(#income-line-glow)" />

                    @foreach ($grafikPoints as $point)
                        <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="5"
                                fill="#0f172a" stroke="#6ee7b7" stroke-width="3"
                                vector-effect="non-scaling-stroke">
                            <title>{{ $point['label'] }}: Rp {{ number_format($point['nilai'], 0, ',', '.') }}</title>
                        </circle>
                    @endforeach

                    @foreach ($grafikPoints as $point)
                        <text x="{{ $point['x'] }}" y="300" text-anchor="middle"
                              fill="#94a3b8" font-size="12">{{ $point['label'] }}</text>
                    @endforeach
                </svg>
            </div>
            <div class="mt-4 flex items-center justify-between border-t border-slate-800 pt-4 text-xs text-slate-400">
                <span>Pemasukan tercatat</span>
                <span class="font-medium text-slate-300">Bulan berjalan: Rp {{ number_format($pemasukanBulanBerjalan, 0, ',', '.') }}</span>
            </div>
        </div>

    </div>


    {{-- TRANSAKSI TERBARU --}}
    <div class="bg-white rounded-xl border border-gray-200
                shadow-sm p-5">

        <div class="flex justify-between items-center mb-5">

            <div>
                <h2 class="text-lg font-bold text-gray-800">
                    Transaksi Terbaru
                </h2>

                <p class="text-sm text-gray-500">
                    Daftar pembayaran SPP yang terakhir dicatat.
                </p>
            </div>

            <a href="{{ route('petugas-keuangan.pembayaran.index') }}"
               class="text-sm font-semibold text-emerald-700">
                Lihat Semua →
            </a>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3">Siswa</th>
                        <th class="px-4 py-3">Kelas</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Jumlah</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Kuitansi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse (($transaksi ?? []) as $item)

                        <tr class="hover:bg-gray-50">

                            <td class="px-4 py-4 font-medium text-gray-800">
                                {{ $item['nama'] }}
                            </td>

                            <td class="px-4 py-4 text-gray-600">
                                {{ $item['kelas'] }}
                            </td>

                            <td class="px-4 py-4 text-gray-600">
                                {{ $item['tanggal'] }}
                            </td>

                            <td class="px-4 py-4 font-semibold text-gray-800">
                                {{ $item['jumlah'] }}
                            </td>

                            <td class="px-4 py-4">
                                <span class="px-3 py-1 rounded-full text-xs
                                    {{ strtolower($item['status']) === 'lunas' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ $item['status'] }}
                                </span>
                            </td>

                            <td class="px-4 py-4">
                                <span class="font-semibold {{ $item['kuitansi'] === 'Tersedia' ? 'text-green-700' : 'text-gray-500' }}">
                                    {{ $item['kuitansi'] }}
                                </span>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                Belum ada data transaksi.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- RIWAYAT VERIFIKASI --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-100 p-5">
            <h2 class="text-lg font-bold text-gray-800">
                Riwayat Verifikasi Pembayaran
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Pembayaran yang telah disetujui atau ditolak petugas.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3">Siswa</th>
                        <th class="px-4 py-3">Kelas</th>
                        <th class="px-4 py-3">Diverifikasi</th>
                        <th class="px-4 py-3 text-right">Jumlah</th>
                        <th class="px-4 py-3">Hasil</th>
                        <th class="px-4 py-3">Petugas</th>
                        <th class="px-4 py-3">Catatan</th>
                        <th class="px-4 py-3">Bukti</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($riwayatVerifikasi as $item)
                        <tr class="align-top hover:bg-gray-50">
                            <td class="px-4 py-4">
                                <p class="font-semibold text-gray-800">{{ $item->nama_lengkap }}</p>
                                <p class="mt-1 text-xs text-gray-500">NIS: {{ $item->NIS ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-4 text-gray-600">{{ $item->nama_kelas ?? '-' }}</td>
                            <td class="whitespace-nowrap px-4 py-4 text-gray-600">
                                {{ \Illuminate\Support\Carbon::parse($item->verified_at)->format('d/m/Y H:i') }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 text-right font-semibold text-gray-800">
                                Rp {{ number_format((float) $item->nominal_bayar, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold
                                    {{ strtolower((string) $item->status) === 'lunas' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ strtolower((string) $item->status) === 'lunas' ? 'Disetujui' : ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-gray-600">{{ $item->nama_verifikator ?? '-' }}</td>
                            <td class="px-4 py-4 text-gray-600">{{ $item->catatan_verifikasi ?: '-' }}</td>
                            <td class="px-4 py-4">
                                @if ($item->bukti_bayar)
                                    <a href="{{ asset('storage/'.$item->bukti_bayar) }}" target="_blank" rel="noopener noreferrer"
                                       class="font-semibold text-emerald-700 hover:text-emerald-900">
                                        Lihat Bukti
                                    </a>
                                @else
                                    <span class="text-gray-400">Tidak tersedia</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                Belum ada riwayat verifikasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($riwayatVerifikasi->hasPages())
            <div class="border-t border-gray-100 px-4 py-3">
                {{ $riwayatVerifikasi->links() }}
            </div>
        @endif
    </div>


    {{-- DAFTAR TUNGGAKAN --}}
    <div class="bg-white rounded-xl border border-gray-200
                shadow-sm p-5">

        <div class="flex flex-col sm:flex-row
                    justify-between gap-3 mb-5">

            <div>
                <h2 class="text-lg font-bold text-gray-800">
                    Daftar Tunggakan SPP
                </h2>

                <p class="text-sm text-gray-500">
                    Siswa yang belum menyelesaikan pembayaran SPP.
                </p>
            </div>

            <a href="{{ route('petugas-keuangan.tunggakan') }}"
               class="text-sm text-red-600 font-semibold">
                Lihat Semua →
            </a>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3">Nama Siswa</th>
                        <th class="px-4 py-3">Kelas</th>
                        <th class="px-4 py-3">Tahun Ajaran</th>
                        <th class="px-4 py-3">Total Tunggakan</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse (($tunggakan ?? []) as $item)

                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 font-medium text-gray-800">
                            {{ $item['nama'] }}
                        </td>
                        <td class="px-4 py-4 text-gray-600">
                            {{ $item['kelas'] }}
                        </td>
                        <td class="px-4 py-4 text-gray-600">
                            {{ $item['bulan'] }}
                        </td>
                        <td class="px-4 py-4 font-semibold text-red-600">
                            {{ $item['jumlah'] }}
                        </td>
                        <td class="px-4 py-4">
                            <span class="px-3 py-1 rounded-full text-xs bg-red-100 text-red-700">
                                Belum Lunas
                            </span>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                            Belum ada data tunggakan.
                        </td>
                    </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
