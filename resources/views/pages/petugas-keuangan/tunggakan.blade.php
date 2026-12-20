
@extends('layouts.petugas_keuangan.petugas_keuangan')

@section('title', 'Daftar Tunggakan SPP')
@section('page-title', 'Daftar Tunggakan SPP')

@section('content')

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
            Tingkat {{ $tingkatPetugas }} · Tahun Ajaran {{ $tahunAjaran->tahun ?? 'Belum ditetapkan' }}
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
                        Siswa belum lunas pada tingkat {{ $tingkatPetugas }}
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
                Daftar siswa aktif yang belum memenuhi nominal SPP tahun ajaran aktif.
            </p>

        </div>


        {{-- FILTER DAN PENCARIAN --}}
        <form action="{{ route('petugas-keuangan.tunggakan') }}"
              method="GET"
            class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-5">

            <div class="md:col-span-2">

                <label class="block text-sm font-medium
                              text-gray-700 mb-2">
                    Cari Siswa
                </label>

                <input type="text"
                       name="cari"
                       value="{{ $cari }}"
                       data-live-search="1"
                       autocomplete="off"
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

                <select name="jurusan" data-live-filter="1"
                        class="w-full border border-gray-200
                               rounded-lg px-4 py-2.5 text-sm
                               outline-none focus:ring-2
                               focus:ring-green-500">

                    <option value="">
                        Semua Jurusan
                    </option>

                    @foreach ($jurusanOptions as $jurusan)
                        <option value="{{ $jurusan->id }}"
                            @selected((string) $jurusanDipilih === (string) $jurusan->id)>
                            {{ $jurusan->nama_jurusan }}
                        </option>
                    @endforeach

                </select>

            </div>


            <div class="md:col-span-3 flex flex-wrap gap-2">
                @if($cari !== '' || $jurusanDipilih !== '')
                <a href="{{ route('petugas-keuangan.tunggakan') }}"
                   class="border border-gray-200 hover:bg-gray-50
                          text-gray-600 px-5 py-2.5 rounded-lg
                          text-sm font-semibold transition">
                    Reset
                </a>
                @endif
            </div>

        </form>


        {{-- INFORMASI JUMLAH DATA --}}
        <div class="flex flex-col sm:flex-row
                    sm:items-center sm:justify-between gap-2 mb-4">

            <p class="text-sm text-gray-500">
                Menampilkan
                <span class="font-semibold text-gray-800">
                    {{ $tunggakan->total() }}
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
                        <th class="px-4 py-4 font-semibold">NIS / NISN</th>
                        <th class="px-4 py-4 font-semibold">Nama Siswa</th>
                        <th class="px-4 py-4 font-semibold">Kelas</th>
                        <th class="px-4 py-4 font-semibold">Jurusan</th>
                        <th class="px-4 py-4 font-semibold">Tahun Ajaran</th>
                        <th class="px-4 py-4 font-semibold">Total Tunggakan</th>
                        <th class="px-4 py-4 font-semibold">Status</th>
                        <th class="px-4 py-4 font-semibold text-center">Aksi</th>
                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100">

                    @forelse ($tunggakan as $index => $item)

                        <tr class="hover:bg-green-50/50 transition">

                            <td class="px-4 py-4 text-gray-600">
                                {{ ($tunggakan->firstItem() ?? 1) + $index }}
                            </td>

                            <td class="px-4 py-4 text-gray-600">
                                {{ $item->NIS }} <span class="text-xs text-gray-400">/ {{ $item->NISN }}</span>
                            </td>

                            <td class="px-4 py-4">
                                <span class="font-semibold text-gray-800">
                                    {{ $item->nama_lengkap }}
                                </span>
                            </td>

                            <td class="px-4 py-4 text-gray-600">
                                {{ $item->nama_kelas }}
                            </td>

                            <td class="px-4 py-4 text-gray-600">
                                {{ $item->nama_jurusan ?? '—' }}
                            </td>

                            <td class="px-4 py-4 text-gray-600">
                                {{ $tahunAjaran->tahun ?? '—' }}
                            </td>

                            <td class="px-4 py-4 font-semibold text-gray-800">
                                Rp {{ number_format((float) $item->sisa_tunggakan, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-4">

                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                    Belum Lunas
                                </span>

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
                                                    {{ $item->NIS }}
                                                </span>
                                            </div>

                                            <div class="flex justify-between gap-2">
                                                <span class="text-gray-500">Nama</span>
                                                <span class="font-medium">
                                                    {{ $item->nama_lengkap }}
                                                </span>
                                            </div>

                                            <div class="flex justify-between gap-2">
                                                <span class="text-gray-500">Kelas</span>
                                                <span class="font-medium">
                                                    {{ $item->nama_kelas }}
                                                </span>
                                            </div>

                                            <div class="border-t pt-2">

                                                <p class="text-gray-500 mb-1">
                                                    Tahun ajaran
                                                </p>

                                                <p class="font-medium text-gray-800">
                                                    {{ $tahunAjaran->tahun ?? '—' }}
                                                </p>

                                            </div>

                                            <div class="border-t pt-2">

                                                <p class="text-gray-500 mb-1">
                                                    Total tunggakan
                                                </p>

                                                <p class="font-bold text-red-600">
                                                    Rp {{ number_format((float) $item->sisa_tunggakan, 0, ',', '.') }}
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

        <div class="mt-5 border-t border-gray-100 pt-4">
            {{ $tunggakan->links() }}
        </div>

    </div>

</div>

@endsection
