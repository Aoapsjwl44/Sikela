
@extends('layouts.petugas_keuangan.petugas_keuangan')

@section('title', 'Tunggakan Tahun Ajaran Sebelumnya')
@section('page-title', 'Tunggakan Tahun Ajaran Sebelumnya')

@section('content')

<div class="space-y-6">

    {{-- HEADER HALAMAN --}}
    <div class="flex flex-col gap-4 rounded-2xl border border-emerald-800
                bg-gradient-to-r from-emerald-950 via-emerald-900 to-teal-900
                p-5 text-white shadow-lg md:flex-row md:items-center
                md:justify-between md:p-6">

        <div class="flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center
                        rounded-xl bg-emerald-400/15 text-emerald-200
                        ring-1 ring-emerald-300/30">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 8v4m0 4h.01M10 3h4l8 18H2z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-emerald-200/80">
                    Tagihan SPP
                </p>
                <h1 class="mt-1 text-xl font-bold sm:text-2xl">
                    Tunggakan Tahun Ajaran Sebelumnya
                </h1>
                <p class="mt-1 text-sm text-emerald-100/75">
                    Pantau tagihan SPP tahun ajaran sebelumnya yang belum lunas.
                </p>
            </div>
        </div>

        <div class="w-fit rounded-xl border border-emerald-300/20
                    bg-white/10 px-4 py-2 text-sm font-semibold text-emerald-50">
            Tingkat {{ $tingkatPetugas }} · Tahun aktif {{ $tahunAjaranAktif->tahun ?? 'Belum ditetapkan' }}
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
                        Tagihan belum lunas pada tingkat {{ $tingkatPetugas }}
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl
                            bg-gradient-to-br from-emerald-100 to-teal-100 text-emerald-700">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm9-5v6m0 3h.01" />
                    </svg>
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
                        Total tagihan belum lunas
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl
                            bg-gradient-to-br from-teal-100 to-emerald-100 text-teal-700">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="3" y="6" width="18" height="14" rx="2" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18m-9 3v4m-2-2h4" />
                    </svg>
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
                @if ($gunakanArsip)
                    Data tunggakan lama tersimpan sebagai arsip tanpa tahun ajaran.
                @else
                    Menampilkan transaksi SPP belum lunas dari tahun ajaran sebelum tahun aktif.
                @endif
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
                       data-live-search="1"
                       autocomplete="off"
                       placeholder="Cari nama siswa atau NIS..."
                       class="w-full border border-gray-200
                              rounded-lg px-4 py-2.5 text-sm
                              outline-none focus:ring-2
                              focus:ring-emerald-500 focus:border-emerald-500">

            </div>


            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Tahun Ajaran Sebelumnya
                </label>
                <select name="tahun_ajaran_id" data-live-filter="1"
                        class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    @forelse ($tahunAjaranLalu as $tahunPilihan)
                        <option value="{{ $tahunPilihan->id }}" @selected((int) request('tahun_ajaran_id', $tahunAjaranDipilih->id ?? 0) === (int) $tahunPilihan->id)>
                            {{ $tahunPilihan->tahun }}
                        </option>
                    @empty
                        <option value="">Belum ada tahun ajaran sebelumnya</option>
                    @endforelse
                </select>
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
                               focus:ring-emerald-500 focus:border-emerald-500">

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


            <div class="md:col-span-4 flex flex-wrap justify-end gap-2">
                @if ($cari !== '' || $jurusanDipilih !== '' || request()->filled('tahun_ajaran_id'))
                    <a href="{{ route('petugas-keuangan.tunggakan') }}"
                       class="border border-gray-200 hover:bg-gray-50
                              text-gray-600 px-5 py-2.5 rounded-lg
                              text-sm font-semibold transition">
                        Reset Filter
                    </a>
                @endif
                <button type="submit"
                        class="rounded-lg bg-gradient-to-r from-emerald-600 to-teal-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:from-emerald-700 hover:to-teal-800">
                    Terapkan Filter
                </button>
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
                @if ($gunakanArsip)
                    tagihan arsip belum lunas (tahun ajaran tidak tercatat)
                @else
                    tagihan belum lunas dari tahun ajaran {{ $tahunAjaranDipilih->tahun }}
                @endif
            </p>

        </div>


        {{-- TABEL --}}
        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-emerald-50 text-emerald-950">

                    <tr>
                        <th class="px-4 py-4 font-semibold">No.</th>
                        <th class="px-4 py-4 font-semibold">NIS / NISN</th>
                        <th class="px-4 py-4 font-semibold">Nama Siswa</th>
                        <th class="px-4 py-4 font-semibold">Kelas</th>
                        <th class="px-4 py-4 font-semibold">Jurusan</th>
                        <th class="px-4 py-4 font-semibold">Tahun Ajaran</th>
                        <th class="px-4 py-4 font-semibold">Nominal Tagihan</th>
                        <th class="px-4 py-4 font-semibold">Status</th>
                        <th class="px-4 py-4 font-semibold text-center">Aksi</th>
                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100">

                    @forelse ($tunggakan as $index => $item)

                        <tr class="hover:bg-emerald-50/50 transition">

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
                                {{ $item->tahun_ajaran }}
                                @if ($gunakanArsip)
                                    <span class="mt-1 block text-xs text-gray-400">{{ $item->nama_tagihan }}</span>
                                @endif
                            </td>

                            <td class="px-4 py-4 font-semibold text-gray-800">
                                Rp {{ number_format((float) $item->sisa_tunggakan, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-4">

                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                    {{ str_replace('_', ' ', ucfirst($item->status_pembayaran)) }}
                                </span>

                            </td>

                            <td class="px-4 py-4 text-center">

                                <details class="relative inline-block text-left">

                                    <summary class="cursor-pointer list-none
                                                    inline-flex items-center
                                                    justify-center px-3 py-2
                                                    rounded-lg bg-emerald-50
                                                    text-emerald-700 font-semibold
                                                    hover:bg-emerald-100">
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
                                                    Jenis tagihan
                                                </p>

                                                <p class="font-medium text-gray-800">
                                                    {{ $item->nama_tagihan ?? 'SPP' }}
                                                </p>

                                            </div>

                                            <div class="border-t pt-2">

                                                <p class="text-gray-500 mb-1">
                                                    Tahun ajaran
                                                </p>

                                                <p class="font-medium text-gray-800">
                                                    {{ $item->tahun_ajaran }}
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
