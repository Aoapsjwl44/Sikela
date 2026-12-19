
@extends('layouts.petugas_keuangan.petugas_keuangan')

@section('title', 'Riwayat Transaksi')
@section('page-title', 'Riwayat Transaksi')

@section('content')

@php
    // Data contoh untuk tampilan
    $tingkat = auth()->user()->tingkat ?? 'X';

    $transaksi = [
        [
            'kode' => 'SPP-202612-001',
            'nama' => 'Ahmad Fauzi',
            'nis' => '2026001',
            'kelas' => 'X PPLG 1',
            'jurusan' => 'PPLG',
            'bulan' => 'Desember',
            'tanggal' => '06 Des 2026',
            'jumlah' => 250000,
            'metode' => 'Tunai',
            'status' => 'Berhasil',
        ],
        [
            'kode' => 'SPP-202612-002',
            'nama' => 'Siti Rahma',
            'nis' => '2026002',
            'kelas' => 'X PPLG 1',
            'jurusan' => 'PPLG',
            'bulan' => 'Desember',
            'tanggal' => '06 Des 2026',
            'jumlah' => 250000,
            'metode' => 'Transfer',
            'status' => 'Berhasil',
        ],
        [
            'kode' => 'SPP-202612-003',
            'nama' => 'Muhammad Rizki',
            'nis' => '2026003',
            'kelas' => 'X TJKT 2',
            'jurusan' => 'TJKT',
            'bulan' => 'Desember',
            'tanggal' => '05 Des 2026',
            'jumlah' => 250000,
            'metode' => 'Tunai',
            'status' => 'Berhasil',
        ],
        [
            'kode' => 'SPP-202612-004',
            'nama' => 'Dewi Anggraini',
            'nis' => '2026004',
            'kelas' => 'X TJKT 2',
            'jurusan' => 'TJKT',
            'bulan' => 'Desember',
            'tanggal' => '04 Des 2026',
            'jumlah' => 250000,
            'metode' => 'Transfer',
            'status' => 'Menunggu',
        ],
    ];

    $transaksi = collect($transaksi);

    if (request('jurusan')) {
        $transaksi = $transaksi
            ->where('jurusan', request('jurusan'))
            ->values();
    }

    $totalTransaksi = count($transaksi);
    $totalPemasukan = collect($transaksi)
        ->where('status', 'Berhasil')
        ->sum('jumlah');
    $transaksiHariIni = collect($transaksi)
        ->where('tanggal', date('d M Y'))
        ->count();
@endphp

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center
                md:justify-between gap-3">

        <div>
            <h1 class="text-2xl font-bold text-green-950">
                Riwayat Transaksi SPP
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Kelola dan pantau seluruh pembayaran siswa pada tingkat Anda.
            </p>
        </div>

        <a href="{{ route('petugas-keuangan.pembayaran.create') }}"
           class="inline-flex items-center justify-center gap-2
                  bg-green-600 hover:bg-green-700 text-white
                  px-5 py-3 rounded-lg text-sm font-semibold transition">
            <span class="text-lg">+</span>
            Input Pembayaran
        </a>

    </div>

    {{-- INFORMASI TINGKAT --}}
    <div class="bg-green-50 border border-green-200 rounded-xl p-5
                flex flex-col sm:flex-row sm:items-center
                sm:justify-between gap-3">

        <div>
            <p class="text-sm text-green-700">
                Tingkat yang Dikelola
            </p>

            <h2 class="text-2xl font-bold text-green-900 mt-1">
                Kelas {{ $tingkat }}
            </h2>

            <p class="text-xs text-green-700 mt-1">
                Riwayat transaksi hanya menampilkan siswa tingkat {{ $tingkat }}.
            </p>
        </div>

        <div class="w-12 h-12 rounded-xl bg-green-600
                    text-white flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                 aria-hidden="true">
                <path d="M4 3h16v18l-2-1.5L16 21l-2-1.5L12 21l-2-1.5L8 21l-2-1.5L4 21z"/>
                <path d="M8 8h8M8 12h8M8 16h5"/>
            </svg>
        </div>

    </div>

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

        <div class="bg-white rounded-xl border border-gray-200
                    shadow-sm p-5">

            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm text-gray-500">
                        Total Transaksi
                    </p>

                    <h3 class="text-2xl font-bold text-gray-800 mt-3">
                        {{ $totalTransaksi }}
                    </h3>
                </div>

                <div class="w-11 h-11 rounded-xl bg-blue-100
                            text-blue-700 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="M4 3h16v18l-2-1.5L16 21l-2-1.5L12 21l-2-1.5L8 21l-2-1.5L4 21z"/>
                        <path d="M8 8h8M8 12h8M8 16h5"/>
                    </svg>
                </div>
            </div>

            <p class="text-xs text-gray-400 mt-4">
                Seluruh transaksi pada tingkat {{ $tingkat }}
            </p>

        </div>

        <div class="bg-white rounded-xl border border-gray-200
                    shadow-sm p-5">

            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm text-gray-500">
                        Total Pemasukan
                    </p>

                    <h3 class="text-2xl font-bold text-green-700 mt-3">
                        Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                    </h3>
                </div>

                <div class="w-11 h-11 rounded-xl bg-green-100
                            text-green-700 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true">
                        <rect x="3" y="6" width="18" height="14" rx="2"/>
                        <path d="M3 10h18M7 6V4h12v2"/>
                        <circle cx="12" cy="15" r="2"/>
                    </svg>
                </div>
            </div>

            <p class="text-xs text-gray-400 mt-4">
                Transaksi dengan status berhasil
            </p>

        </div>

        <div class="bg-white rounded-xl border border-gray-200
                    shadow-sm p-5">

            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm text-gray-500">
                        Transaksi Hari Ini
                    </p>

                    <h3 class="text-2xl font-bold text-gray-800 mt-3">
                        {{ $transaksiHariIni }}
                    </h3>
                </div>

                <div class="w-11 h-11 rounded-xl bg-yellow-100
                            text-yellow-700 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M16 3v4M8 3v4M3 10h18M8 14h.01M12 14h.01M16 14h.01M8 17h.01M12 17h.01"/>
                    </svg>
                </div>
            </div>

            <p class="text-xs text-gray-400 mt-4">
                Pembayaran yang tercatat hari ini
            </p>

        </div>

    </div>

    {{-- TABEL RIWAYAT --}}
    <div class="bg-white rounded-xl border border-gray-200
                shadow-sm">

        {{-- JUDUL --}}
        <div class="p-5 border-b border-gray-100">

            <h2 class="text-lg font-bold text-gray-800">
                Daftar Riwayat Pembayaran
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Daftar transaksi SPP siswa kelas {{ $tingkat }}.
            </p>

        </div>

        {{-- FILTER --}}
        <div class="p-5 border-b border-gray-100">

            <form method="GET"
                  action="{{ route('petugas-keuangan.pembayaran.index') }}"
                  class="grid grid-cols-1 sm:grid-cols-2
                         lg:grid-cols-5 gap-3">

                <div class="lg:col-span-2">
                    <label class="block text-xs font-semibold
                                  text-gray-600 mb-2">
                        Cari Siswa
                    </label>

                    <input type="text"
                           name="cari" data-live-search="1" autocomplete="off"
                           value="{{ request('cari') }}"
                           placeholder="Nama siswa atau NIS..."
                           class="w-full border border-gray-200 rounded-lg
                                  px-4 py-3 text-sm outline-none
                                  focus:ring-2 focus:ring-green-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold
                                  text-gray-600 mb-2">
                        Bulan
                    </label>

                    <select name="bulan"
                            class="w-full border border-gray-200 rounded-lg
                                   px-3 py-3 text-sm outline-none
                                   focus:ring-2 focus:ring-green-500">

                        <option value="">Semua Bulan</option>

                        @foreach([
                            'Januari', 'Februari', 'Maret',
                            'April', 'Mei', 'Juni',
                            'Juli', 'Agustus', 'September',
                            'Oktober', 'November', 'Desember'
                        ] as $bulan)

                            <option value="{{ $bulan }}"
                                @selected(request('bulan') == $bulan)>
                                {{ $bulan }}
                            </option>

                        @endforeach

                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold
                                  text-gray-600 mb-2">
                        Jurusan
                    </label>

                    <select name="jurusan"
                            class="w-full border border-gray-200 rounded-lg
                                   px-3 py-3 text-sm outline-none
                                   focus:ring-2 focus:ring-green-500">

                        <option value="">Semua Jurusan</option>
                        @foreach(['PPLG', 'TJKT', 'MPLB', 'AKL', 'DKV', 'OTOMOTIF'] as $jurusan)
                            <option value="{{ $jurusan }}"
                                @selected(request('jurusan') === $jurusan)>
                                {{ $jurusan }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold
                                  text-gray-600 mb-2">
                        Status
                    </label>

                    <select name="status"
                            class="w-full border border-gray-200 rounded-lg
                                   px-3 py-3 text-sm outline-none
                                   focus:ring-2 focus:ring-green-500">

                        <option value="">Semua Status</option>
                        <option value="Berhasil"
                            @selected(request('status') == 'Berhasil')>
                            Berhasil
                        </option>
                        <option value="Menunggu"
                            @selected(request('status') == 'Menunggu')>
                            Menunggu
                        </option>
                        <option value="Ditolak"
                            @selected(request('status') == 'Ditolak')>
                            Ditolak
                        </option>

                    </select>
                </div>

                <div class="sm:col-span-2 lg:col-span-5
                            flex flex-wrap gap-2 justify-end">

                    <a href="{{ route('petugas-keuangan.pembayaran.index') }}"
                       class="px-4 py-2.5 rounded-lg border border-gray-300
                              text-sm font-semibold text-gray-600
                              hover:bg-gray-50">
                        Reset
                    </a>

                    <button type="submit"
                            class="px-5 py-2.5 rounded-lg bg-green-600
                                   text-white text-sm font-semibold
                                   hover:bg-green-700">
                        Cari Transaksi
                    </button>

                </div>

            </form>

        </div>

        {{-- TABEL --}}
        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-4">No</th>
                        <th class="px-5 py-4">Kode Transaksi</th>
                        <th class="px-5 py-4">Siswa</th>
                        <th class="px-5 py-4">Kelas</th>
                        <th class="px-5 py-4">Bulan</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Jumlah</th>
                        <th class="px-5 py-4">Metode</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($transaksi as $index => $item)

                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-5 py-4 text-gray-500">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-semibold text-green-700">
                                    {{ $item['kode'] }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-gray-800">
                                    {{ $item['nama'] }}
                                </p>

                                <p class="text-xs text-gray-400 mt-1">
                                    NIS: {{ $item['nis'] }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $item['kelas'] }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $item['bulan'] }}
                            </td>

                            <td class="px-5 py-4 text-gray-600 whitespace-nowrap">
                                {{ $item['tanggal'] }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-gray-800 whitespace-nowrap">
                                Rp {{ number_format($item['jumlah'], 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $item['metode'] }}
                            </td>

                            <td class="px-5 py-4">

                                @if($item['status'] === 'Berhasil')

                                    <span class="px-3 py-1 rounded-full
                                                 text-xs bg-green-100
                                                 text-green-700">
                                        Berhasil
                                    </span>

                                @elseif($item['status'] === 'Menunggu')

                                    <span class="px-3 py-1 rounded-full
                                                 text-xs bg-yellow-100
                                                 text-yellow-700">
                                        Menunggu
                                    </span>

                                @else

                                    <span class="px-3 py-1 rounded-full
                                                 text-xs bg-red-100
                                                 text-red-700">
                                        Ditolak
                                    </span>

                                @endif

                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    <button type="button"
                                            onclick="alert('Detail transaksi {{ $item['kode'] }}')"
                                            title="Detail"
                                            class="w-9 h-9 rounded-lg bg-blue-50
                                                   text-blue-600 hover:bg-blue-100
                                                   flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             width="18" height="18"
                                             viewBox="0 0 24 24"
                                             fill="none" stroke="currentColor"
                                             stroke-width="2">
                                            <circle cx="11" cy="11" r="8"/>
                                            <path d="m21 21-4.35-4.35"/>
                                            <path d="M11 8v6m-3-3h6"/>
                                        </svg>
                                    </button>

                                    @if($item['status'] === 'Berhasil')
                                        <button type="button"
                                                onclick="window.print()"
                                                title="Cetak Kuitansi"
                                                class="w-9 h-9 rounded-lg bg-green-50
                                                       text-green-700 hover:bg-green-100
                                                       flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 width="18" height="18"
                                                 viewBox="0 0 24 24"
                                                 fill="none" stroke="currentColor"
                                                 stroke-width="2">
                                                <path d="M6 9V2h12v7"/>
                                                <path d="M6 18H4a2 2 0 0 1-2-2v-5
                                                         a2 2 0 0 1 2-2h16
                                                         a2 2 0 0 1 2 2v5
                                                         a2 2 0 0 1-2 2h-2"/>
                                                <path d="M6 14h12v8H6z"/>
                                            </svg>
                                        </button>
                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10"
                                class="px-5 py-12 text-center">

                                <div class="mb-3 flex justify-center text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                         stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M4 3h16v18l-2-1.5L16 21l-2-1.5L12 21l-2-1.5L8 21l-2-1.5L4 21z"/>
                                        <path d="M8 8h8M8 12h8M8 16h5"/>
                                    </svg>
                                </div>

                                <p class="font-semibold text-gray-700">
                                    Belum Ada Transaksi
                                </p>

                                <p class="text-sm text-gray-400 mt-1">
                                    Data pembayaran belum tersedia.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- FOOTER TABEL --}}
        <div class="p-5 border-t border-gray-100
                    flex flex-col sm:flex-row
                    justify-between items-center gap-3">

            <p class="text-xs text-gray-500">
                Menampilkan {{ count($transaksi) }} transaksi contoh
                untuk kelas {{ $tingkat }}.
            </p>

            <span class="text-xs text-gray-400">
                Data sementara untuk desain tampilan
            </span>

        </div>

    </div>

</div>

@endsection
