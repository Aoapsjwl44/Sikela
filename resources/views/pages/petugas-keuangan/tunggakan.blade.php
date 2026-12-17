
@extends('layouts.petugas_keuangan.petugas_keuangan')

@section('title', 'Daftar Tunggakan SPP')
@section('page-title', 'Daftar Tunggakan SPP')

@section('content')

@php
    // Tingkat otomatis mengikuti akun petugas
    $tingkatPetugas = auth()->user()->tingkat?->nama_tingkat;

    // Data sementara untuk tampilan
    $semuaTunggakan = [
        [
            'id' => 1,
            'nis' => '2026001',
            'nama' => 'Andi Saputra',
            'kelas' => 'X RPL 1',
            'jurusan' => 'RPL',
            'tingkat' => 'X',
            'bulan' => 'Oktober, November',
            'jumlah' => 500000,
            'status' => 'Belum Lunas',
        ],
        [
            'id' => 2,
            'nis' => '2026002',
            'nama' => 'Dewi Anggraini',
            'kelas' => 'X RPL 2',
            'jurusan' => 'RPL',
            'tingkat' => 'X',
            'bulan' => 'November',
            'jumlah' => 250000,
            'status' => 'Belum Lunas',
        ],
        [
            'id' => 3,
            'nis' => '2026003',
            'nama' => 'Rizal Maulana',
            'kelas' => 'X TKJ 1',
            'jurusan' => 'TKJ',
            'tingkat' => 'X',
            'bulan' => 'September, Oktober',
            'jumlah' => 500000,
            'status' => 'Belum Lunas',
        ],
        [
            'id' => 4,
            'nis' => '2026004',
            'nama' => 'Siti Rahma',
            'kelas' => 'X TKJ 2',
            'jurusan' => 'TKJ',
            'tingkat' => 'X',
            'bulan' => 'November',
            'jumlah' => 250000,
            'status' => 'Sebagian',
        ],
        [
            'id' => 5,
            'nis' => '2026101',
            'nama' => 'Muhammad Fajar',
            'kelas' => 'XI RPL 1',
            'jurusan' => 'RPL',
            'tingkat' => 'XI',
            'bulan' => 'November',
            'jumlah' => 250000,
            'status' => 'Belum Lunas',
        ],
        [
            'id' => 6,
            'nis' => '2026201',
            'nama' => 'Putri Amelia',
            'kelas' => 'XII TKJ 1',
            'jurusan' => 'TKJ',
            'tingkat' => 'XII',
            'bulan' => 'Oktober, November',
            'jumlah' => 500000,
            'status' => 'Belum Lunas',
        ],
    ];

    // Batasi data berdasarkan tingkat petugas
    $dataTingkat = collect($semuaTunggakan)
        ->where('tingkat', $tingkatPetugas);

    // Ringkasan berdasarkan seluruh data tingkat petugas
    $jumlahSiswa = $dataTingkat->count();
    $totalTunggakan = $dataTingkat->sum('jumlah');

    // Pilihan jurusan otomatis dari data tingkat petugas
    $daftarJurusan = $dataTingkat
        ->pluck('jurusan')
        ->unique()
        ->sort()
        ->values();

    // Filter pencarian
    $cari = request('cari', '');
    $jurusanDipilih = request('jurusan', '');
    $statusDipilih = request('status', '');

    $hasilTunggakan = $dataTingkat->filter(function ($item) use (
        $cari,
        $jurusanDipilih,
        $statusDipilih
    ) {
        $sesuaiPencarian =
            str_contains(strtolower($item['nama']), strtolower($cari)) ||
            str_contains($item['nis'], $cari);

        $sesuaiJurusan = $jurusanDipilih === '' ||
            $item['jurusan'] === $jurusanDipilih;

        $sesuaiStatus = $statusDipilih === '' ||
            $item['status'] === $statusDipilih;

        return $sesuaiPencarian &&
               $sesuaiJurusan &&
               $sesuaiStatus;
    });
@endphp


<div class="space-y-6">

    {{-- HEADER HALAMAN --}}
    <div class="flex flex-col md:flex-row
                md:items-center md:justify-between gap-3">

        <div>
            <h1 class="text-2xl font-bold text-green-950">
                Daftar Tunggakan SPP
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Kelola dan pantau pembayaran SPP siswa yang belum lunas.
            </p>
        </div>

        <div class="bg-green-100 text-green-800
                    px-4 py-2 rounded-lg text-sm font-semibold">
            Tingkat {{ $tingkatPetugas ?? '-' }}
        </div>

    </div>


    {{-- RINGKASAN TUNGGAKAN --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

        <div class="bg-white rounded-xl border border-gray-200
                    shadow-sm p-5">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-gray-500">
                        Siswa Menunggak
                    </p>

                    <h2 class="text-2xl font-bold text-gray-800 mt-2">
                        {{ $jumlahSiswa }}
                    </h2>

                    <p class="text-xs text-gray-400 mt-2">
                        Siswa pada tingkat {{ $tingkatPetugas ?? '-' }}
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-yellow-100
                            text-yellow-700 flex items-center
                            justify-center text-2xl">
                    !
                </div>

            </div>

        </div>


        <div class="bg-white rounded-xl border border-gray-200
                    shadow-sm p-5">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-gray-500">
                        Total Tunggakan
                    </p>

                    <h2 class="text-2xl font-bold text-red-600 mt-2">
                        Rp {{ number_format($totalTunggakan, 0, ',', '.') }}
                    </h2>

                    <p class="text-xs text-gray-400 mt-2">
                        Akumulasi tunggakan SPP
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-red-100
                            text-red-600 flex items-center
                            justify-center text-2xl">
                    Rp
                </div>

            </div>

        </div>

    </div>


    {{-- TABEL DAFTAR TUNGGAKAN --}}
    <div class="bg-white rounded-xl border border-gray-200
                shadow-sm p-5">

        <div class="mb-5">

            <h2 class="text-lg font-bold text-gray-800">
                Data Tunggakan Siswa
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Daftar siswa yang memiliki tunggakan pembayaran SPP.
            </p>

        </div>


        {{-- FILTER DAN PENCARIAN --}}
        <form action="{{ route('petugas-keuangan.tunggakan') }}"
              method="GET"
              class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-5">

            <div class="md:col-span-2">

                <label class="block text-sm font-medium
                              text-gray-700 mb-2">
                    Cari Siswa
                </label>

                <input type="text"
                       name="cari"
                       value="{{ $cari }}"
                       placeholder="Cari nama siswa atau NIS..."
                       class="w-full border border-gray-200
                              rounded-lg px-4 py-2.5 text-sm
                              outline-none focus:ring-2
                              focus:ring-green-500">

            </div>


            <div>

                <label class="block text-sm font-medium
                              text-gray-700 mb-2">
                    Jurusan
                </label>

                <select name="jurusan"
                        class="w-full border border-gray-200
                               rounded-lg px-4 py-2.5 text-sm
                               outline-none focus:ring-2
                               focus:ring-green-500">

                    <option value="">
                        Semua Jurusan
                    </option>

                    @foreach ($daftarJurusan as $jurusan)
                        <option value="{{ $jurusan }}"
                            {{ $jurusanDipilih === $jurusan ? 'selected' : '' }}>
                            {{ $jurusan }}
                        </option>
                    @endforeach

                </select>

            </div>


            <div>

                <label class="block text-sm font-medium
                              text-gray-700 mb-2">
                    Status Pembayaran
                </label>

                <select name="status"
                        class="w-full border border-gray-200
                               rounded-lg px-4 py-2.5 text-sm
                               outline-none focus:ring-2
                               focus:ring-green-500">

                    <option value="">
                        Semua Status
                    </option>

                    <option value="Belum Lunas"
                        {{ $statusDipilih === 'Belum Lunas' ? 'selected' : '' }}>
                        Belum Lunas
                    </option>

                    <option value="Sebagian"
                        {{ $statusDipilih === 'Sebagian' ? 'selected' : '' }}>
                        Sebagian
                    </option>

                </select>

            </div>


            <div class="md:col-span-4 flex flex-wrap gap-2">

                <button type="submit"
                        class="bg-green-700 hover:bg-green-800
                               text-white px-5 py-2.5 rounded-lg
                               text-sm font-semibold transition">
                    Terapkan Filter
                </button>

                <a href="{{ route('petugas-keuangan.tunggakan') }}"
                   class="border border-gray-200 hover:bg-gray-50
                          text-gray-600 px-5 py-2.5 rounded-lg
                          text-sm font-semibold transition">
                    Reset
                </a>

            </div>

        </form>


        {{-- INFORMASI JUMLAH DATA --}}
        <div class="flex flex-col sm:flex-row
                    sm:items-center sm:justify-between gap-2 mb-4">

            <p class="text-sm text-gray-500">
                Menampilkan
                <span class="font-semibold text-gray-800">
                    {{ $hasilTunggakan->count() }}
                </span>
                data tunggakan
            </p>

        </div>


        {{-- TABEL --}}
        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-green-50 text-green-900">

                    <tr>
                        <th class="px-4 py-4 font-semibold">No.</th>
                        <th class="px-4 py-4 font-semibold">NIS</th>
                        <th class="px-4 py-4 font-semibold">Nama Siswa</th>
                        <th class="px-4 py-4 font-semibold">Kelas</th>
                        <th class="px-4 py-4 font-semibold">Jurusan</th>
                        <th class="px-4 py-4 font-semibold">Bulan Tertunggak</th>
                        <th class="px-4 py-4 font-semibold">Total Tunggakan</th>
                        <th class="px-4 py-4 font-semibold">Status</th>
                        <th class="px-4 py-4 font-semibold text-center">Aksi</th>
                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100">

                    @forelse ($hasilTunggakan as $index => $item)

                        <tr class="hover:bg-green-50/50 transition">

                            <td class="px-4 py-4 text-gray-600">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-4 py-4 text-gray-600">
                                {{ $item['nis'] }}
                            </td>

                            <td class="px-4 py-4">
                                <span class="font-semibold text-gray-800">
                                    {{ $item['nama'] }}
                                </span>
                            </td>

                            <td class="px-4 py-4 text-gray-600">
                                {{ $item['kelas'] }}
                            </td>

                            <td class="px-4 py-4 text-gray-600">
                                {{ $item['jurusan'] }}
                            </td>

                            <td class="px-4 py-4 text-gray-600">
                                {{ $item['bulan'] }}
                            </td>

                            <td class="px-4 py-4 font-semibold text-gray-800">
                                Rp {{ number_format($item['jumlah'], 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-4">

                                @if ($item['status'] === 'Belum Lunas')
                                    <span class="px-3 py-1 rounded-full
                                                 text-xs font-semibold
                                                 bg-red-100 text-red-700">
                                        Belum Lunas
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full
                                                 text-xs font-semibold
                                                 bg-yellow-100 text-yellow-700">
                                        Sebagian
                                    </span>
                                @endif

                            </td>

                            <td class="px-4 py-4 text-center">

                                <details class="relative inline-block text-left">

                                    <summary class="cursor-pointer list-none
                                                    inline-flex items-center
                                                    justify-center px-3 py-2
                                                    rounded-lg bg-green-50
                                                    text-green-700 font-semibold
                                                    hover:bg-green-100">
                                        Detail
                                    </summary>

                                    <div class="absolute right-0 z-20 mt-2
                                                w-64 bg-white border
                                                border-gray-200 rounded-xl
                                                shadow-lg p-4 text-left">

                                        <p class="font-bold text-gray-800 mb-3">
                                            Rincian Tunggakan
                                        </p>

                                        <div class="space-y-2 text-sm">

                                            <div class="flex justify-between gap-2">
                                                <span class="text-gray-500">NIS</span>
                                                <span class="font-medium">
                                                    {{ $item['nis'] }}
                                                </span>
                                            </div>

                                            <div class="flex justify-between gap-2">
                                                <span class="text-gray-500">Nama</span>
                                                <span class="font-medium">
                                                    {{ $item['nama'] }}
                                                </span>
                                            </div>

                                            <div class="flex justify-between gap-2">
                                                <span class="text-gray-500">Kelas</span>
                                                <span class="font-medium">
                                                    {{ $item['kelas'] }}
                                                </span>
                                            </div>

                                            <div class="border-t pt-2">

                                                <p class="text-gray-500 mb-1">
                                                    Bulan tertunggak
                                                </p>

                                                <p class="font-medium text-gray-800">
                                                    {{ $item['bulan'] }}
                                                </p>

                                            </div>

                                            <div class="border-t pt-2">

                                                <p class="text-gray-500 mb-1">
                                                    Total tunggakan
                                                </p>

                                                <p class="font-bold text-red-600">
                                                    Rp {{ number_format($item['jumlah'], 0, ',', '.') }}
                                                </p>

                                            </div>

                                        </div>

                                    </div>

                                </details>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9"
                                class="px-4 py-10 text-center">

                                <div class="flex flex-col items-center">

                                    <span class="text-3xl mb-2">📋</span>

                                    <p class="font-semibold text-gray-700">
                                        Data tunggakan tidak ditemukan
                                    </p>

                                    <p class="text-sm text-gray-400 mt-1">
                                        Coba ubah pencarian atau filter jurusan.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
