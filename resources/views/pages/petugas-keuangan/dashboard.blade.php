
@extends('layouts.petugas_keuangan.petugas_keuangan')

@section('title', 'Dashboard Petugas Keuangan')
@section('page-title', 'Dashboard Petugas Keuangan')

@section('content')

@php
    $cards = [
        [
            'judul' => 'Pemasukan SPP Hari Ini',
            'nilai' => '—',
            'keterangan' => 'Total pembayaran hari ini',
            'ikon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
            'warna' => 'green',
        ],
        [
            'judul' => 'Pemasukan Bulan Ini',
            'nilai' => '—',
            'keterangan' => 'Total pembayaran bulan ini',
            'ikon' => 'M8 7V3m8 4V3M4 11h16 M5 5h14v16H5z',
            'warna' => 'blue',
        ],
        [
            'judul' => 'Total Transaksi',
            'nilai' => '—',
            'keterangan' => 'Transaksi SPP bulan ini',
            'ikon' => 'M3 5h18v14H3z M3 10h18 M7 15h4 M16 14l2 2 3-4',
            'warna' => 'purple',
        ],
        [
            'judul' => 'Siswa Sudah Membayar',
            'nilai' => '—',
            'keterangan' => 'Siswa telah melunasi SPP',
            'ikon' => 'M9 12l2 2 4-4 M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
            'warna' => 'green',
        ],
        [
            'judul' => 'Siswa Belum Membayar',
            'nilai' => '—',
            'keterangan' => 'Siswa memiliki tunggakan',
            'ikon' => 'M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm9-5v4m0 3h.01',
            'warna' => 'red',
        ],
        [
            'judul' => 'Total Tunggakan',
            'nilai' => '—',
            'keterangan' => 'Akumulasi SPP belum dibayar',
            'ikon' => 'M12 8v4m0 4h.01 M10 3h4l8 15H2z',
            'warna' => 'yellow',
        ],
    ];
@endphp

<div class="space-y-6">

    {{-- HEADER DASHBOARD --}}
    <div class="flex flex-col md:flex-row md:items-center
                md:justify-between gap-3">

        <div>
            <h1 class="text-2xl font-bold text-green-950">
                Selamat Datang,
                {{ auth()->user()->name ?? 'Petugas Keuangan' }}
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Kelola pembayaran dan transaksi SPP siswa.
            </p>
        </div>

        <div class="bg-yellow-100 text-yellow-800
                    px-4 py-2 rounded-lg text-sm font-medium">
            Tahun Ajaran —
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

                    <div class="w-11 h-11 rounded-xl
                                flex items-center justify-center

                        @if($card['warna'] === 'green')
                            bg-green-100 text-green-700
                        @elseif($card['warna'] === 'blue')
                            bg-blue-100 text-blue-700
                        @elseif($card['warna'] === 'purple')
                            bg-purple-100 text-purple-700
                        @elseif($card['warna'] === 'red')
                            bg-red-100 text-red-600
                        @else
                            bg-yellow-100 text-yellow-700
                        @endif
                    ">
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
               class="flex items-center gap-4 p-4 rounded-xl
                      bg-green-50 border border-green-200
                      hover:bg-green-100 transition">

                <div class="w-12 h-12 rounded-xl bg-green-600
                            text-white flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 5v14m-7-7h14" />
                    </svg>
                </div>

                <div>
                    <h3 class="font-semibold text-green-900">
                        Input Pembayaran
                    </h3>

                    <p class="text-xs text-gray-500 mt-1">
                        Catat pembayaran SPP siswa
                    </p>
                </div>

            </a>


            <a href="{{ route('petugas-keuangan.pembayaran.index') }}"
               class="flex items-center gap-4 p-4 rounded-xl
                      bg-blue-50 border border-blue-200
                      hover:bg-blue-100 transition">

                <div class="w-12 h-12 rounded-xl bg-blue-600
                            text-white flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3 5h18v14H3z M3 10h18 M7 15h4 M16 14l2 2 3-4" />
                    </svg>
                </div>

                <div>
                    <h3 class="font-semibold text-blue-900">
                        Riwayat Transaksi
                    </h3>

                    <p class="text-xs text-gray-500 mt-1">
                        Lihat seluruh pembayaran SPP
                    </p>
                </div>

            </a>


            <a href="{{ route('petugas-keuangan.tunggakan') }}"
               class="flex items-center gap-4 p-4 rounded-xl
                      bg-yellow-50 border border-yellow-200
                      hover:bg-yellow-100 transition">

                <div class="w-12 h-12 rounded-xl bg-yellow-500
                            text-white flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 8v4m0 4h.01 M10 3h4l8 15H2z" />
                    </svg>
                </div>

                <div>
                    <h3 class="font-semibold text-yellow-900">
                        Data Tunggakan
                    </h3>

                    <p class="text-xs text-gray-500 mt-1">
                        Periksa siswa yang belum membayar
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
               class="text-sm text-green-700 font-semibold
                      hover:text-green-900">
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

                        <span class="text-xs bg-green-100
                                     text-green-700 px-3 py-1 rounded-full">
                            {{ $item['lunas'] }} Lunas
                        </span>
                    </div>

                    <h2 class="text-xl font-bold text-green-700 mt-4">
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
                        <span class="text-green-600">
                            Sudah membayar
                        </span>

                        <span class="font-semibold text-green-700">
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

                        <div class="bg-green-500 h-2 rounded-full"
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
    <div class="bg-white rounded-2xl border border-gray-100
                shadow-sm p-5 md:p-6">

        <div class="flex flex-col md:flex-row
                    justify-between gap-4 mb-6">

            <div>
                <h2 class="text-lg font-bold text-gray-800">
                    Grafik Pemasukan SPP
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Perkembangan pemasukan SPP siswa.
                </p>
            </div>

        </div>

        <div class="flex h-80 items-center justify-center text-sm text-gray-500">
            Data grafik belum tersedia.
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
               class="text-sm text-green-700 font-semibold">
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
                                <span class="px-3 py-1 rounded-full
                                             text-xs bg-green-100
                                             text-green-700">
                                    Berhasil
                                </span>
                            </td>

                            <td class="px-4 py-4">
                                <span class="text-green-700 font-semibold">
                                    Terkirim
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
                        <th class="px-4 py-3">Bulan Tertunggak</th>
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
