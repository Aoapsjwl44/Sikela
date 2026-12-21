@extends('layouts.petugas_keuangan.petugas_keuangan')

@section('title', 'Riwayat Transaksi')
@section('page-title', 'Riwayat Transaksi')

@section('content')


<div class="space-y-6">

    {{-- HEADER --}}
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
                          d="M4 3h16v18l-2-1.5L16 21l-2-1.5L12 21l-2-1.5L8 21l-2-1.5L4 21z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 8h8M8 12h8M8 16h5" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-emerald-200/80">
                    Transaksi Keuangan
                </p>
                <h1 class="mt-1 text-xl font-bold sm:text-2xl">
                    Riwayat Transaksi SPP
                </h1>
                <p class="mt-1 text-sm text-emerald-100/75">
                    Kelola dan pantau seluruh pembayaran siswa pada tingkat Anda.
                </p>
            </div>
        </div>

        <a href="{{ route('petugas-keuangan.pembayaran.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl
                  bg-gradient-to-r from-emerald-500 to-teal-500 px-5 py-3
                  text-sm font-semibold text-white shadow-md transition
                  hover:from-emerald-400 hover:to-teal-400">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                 stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
            </svg>
            Input Pembayaran
        </a>

    </div>

    {{-- INFORMASI TINGKAT --}}
    <div class="bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-200 rounded-xl p-5
                flex flex-col sm:flex-row sm:items-center
                sm:justify-between gap-3">

        <div>
            <p class="text-sm text-emerald-700">
                Tingkat yang Dikelola
            </p>

            <h2 class="text-2xl font-bold text-emerald-950 mt-1">
                Kelas {{ $tingkat }}
            </h2>

            <p class="text-xs text-emerald-700 mt-1">
                Riwayat transaksi hanya menampilkan siswa tingkat {{ $tingkat }}.
            </p>
        </div>

        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-600 to-teal-700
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

                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-100 to-teal-100
                            text-emerald-700 flex items-center justify-center">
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

                    <h3 class="text-2xl font-bold text-emerald-700 mt-3">
                        Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                    </h3>
                </div>

                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-100 to-teal-100
                            text-emerald-700 flex items-center justify-center">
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

                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-teal-100 to-emerald-100
                            text-teal-700 flex items-center justify-center">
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
                                  focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold
                                  text-gray-600 mb-2">
                        Bulan
                    </label>

                    <select name="bulan"
                            class="w-full border border-gray-200 rounded-lg
                                   px-3 py-3 text-sm outline-none
                                   focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">

                        <option value="">Semua Bulan</option>

                        @foreach([
                            'Januari', 'Februari', 'Maret',
                            'April', 'Mei', 'Juni',
                            'Juli', 'Agustus', 'September',
                            'Oktober', 'November', 'Desember'
                        ] as $bulan)

                            <option value="{{ $loop->iteration }}"
                                @selected((string) request('bulan') === (string) $loop->iteration)>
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
                                   focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">

                        <option value="">Semua Jurusan</option>
                        @foreach($jurusanOptions as $jurusan)
                            <option value="{{ $jurusan->id }}"
                                @selected((string) request('jurusan') === (string) $jurusan->id)>
                                {{ $jurusan->nama_jurusan }}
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
                                   focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">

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
                            class="px-5 py-2.5 rounded-lg bg-gradient-to-r
                                from-emerald-600 to-teal-700 text-white
                                text-sm font-semibold hover:from-emerald-700
                                hover:to-teal-800">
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
                        <th class="px-5 py-4">Tahun Ajaran</th>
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
                                {{ ($transaksi->firstItem() ?? 1) + $index }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-semibold text-emerald-700">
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
                                                 text-xs bg-emerald-100
                                                 text-emerald-700">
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

                                        <a href="{{ route('petugas-keuangan.kuitansi.show', $item['kuitansi_id']) }}"
                                            title="Lihat detail dan kuitansi"
                                              class="w-9 h-9 rounded-lg bg-teal-50
                                                  text-teal-700 hover:bg-teal-100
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
                                    </a>

                                    @if($item['status'] === 'Berhasil')
                                        <a href="{{ route('petugas-keuangan.kuitansi.show', $item['kuitansi_id']) }}"
                                                title="Cetak Kuitansi"
                                                      class="w-9 h-9 rounded-lg bg-emerald-50
                                                          text-emerald-700 hover:bg-emerald-100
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
                                        </a>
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
                Menampilkan {{ $transaksi->firstItem() ?? 0 }}–{{ $transaksi->lastItem() ?? 0 }} dari {{ $transaksi->total() }} transaksi
                untuk tingkat {{ $tingkat }}.
            </p>

            {{ $transaksi->links() }}

        </div>

    </div>

    {{-- VERIFIKASI PEMBAYARAN --}}
    <div class="overflow-hidden rounded-2xl border border-emerald-200 bg-white shadow-sm">
        <div class="flex flex-col gap-2 border-b border-emerald-100 bg-emerald-50/60 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-gray-800">Verifikasi Pembayaran</h2>
                <p class="mt-1 text-sm text-gray-500">Pembayaran yang dikirim siswa dan menunggu pemeriksaan petugas.</p>
            </div>
            <span class="w-fit rounded-full bg-emerald-600 px-3 py-1 text-xs font-bold text-white">
                {{ $pembayaranMenunggu->count() }} Menunggu
            </span>
        </div>

        <div class="divide-y divide-gray-100">
            @forelse($pembayaranMenunggu as $pembayaran)
                <div class="grid gap-4 p-5 lg:grid-cols-[minmax(0,1fr)_180px]">
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <p class="text-xs text-gray-400">Siswa</p>
                            <p class="mt-1 font-semibold text-gray-800">{{ $pembayaran->siswa->nama_lengkap ?? '-' }}</p>
                            <p class="mt-1 text-xs text-gray-500">NIS: {{ $pembayaran->siswa->NIS ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">Kelas</p>
                            <p class="mt-1 font-semibold text-gray-800">{{ $pembayaran->siswa->kelas->nama_kelas ?? '-' }}</p>
                            <p class="mt-1 text-xs text-gray-500">{{ $pembayaran->tingkat_saat_bayar ?: 'Tingkat tidak tercatat' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">Pembayaran</p>
                            <p class="mt-1 font-semibold text-emerald-700">Rp {{ number_format((float) $pembayaran->nominal_bayar, 0, ',', '.') }}</p>
                            <p class="mt-1 text-xs text-gray-500">{{ ucfirst($pembayaran->metode_pembayaran ?? '-') }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">Tanggal / Tahun Ajaran</p>
                            <p class="mt-1 font-semibold text-gray-800">{{ $pembayaran->tanggal_bayar ? $pembayaran->tanggal_bayar->format('d/m/Y') : '-' }}</p>
                            <p class="mt-1 text-xs text-gray-500">{{ $pembayaran->tahunAjaran->tahun ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2 lg:items-end">
                        @if($pembayaran->bukti_bayar)
                            <a href="{{ asset('storage/'.$pembayaran->bukti_bayar) }}" target="_blank"
                               class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-teal-200 bg-teal-50 px-3 py-2 text-xs font-semibold text-teal-700 hover:bg-teal-100 lg:w-auto">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-6 9.75-6 9.75 6 9.75 6-3.75 6-9.75 6-9.75-6-9.75-6zm9.75 3a3 3 0 100-6 3 3 0 000 6z" />
                                </svg>
                                Lihat Bukti
                            </a>
                        @else
                            <span class="text-xs text-gray-400">Bukti belum dilampirkan</span>
                        @endif

                        <div class="flex w-full gap-2 lg:justify-end">
                            <form method="POST" action="{{ route('petugas-keuangan.pembayaran.verifikasi', $pembayaran->id) }}" class="flex-1 lg:flex-none">
                                @csrf
                                <button type="submit" class="w-full rounded-lg bg-emerald-600 px-3 py-2 text-xs font-bold text-white hover:bg-emerald-700">
                                    Setujui
                                </button>
                            </form>
                            <form method="POST" action="{{ route('petugas-keuangan.pembayaran.tolak', $pembayaran->id) }}" class="flex-1 lg:flex-none">
                                @csrf
                                <input type="hidden" name="catatan_verifikasi" value="Bukti pembayaran tidak dapat diverifikasi.">
                                <button type="submit" class="w-full rounded-lg bg-rose-600 px-3 py-2 text-xs font-bold text-white hover:bg-rose-700">
                                    Tolak
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center">
                    <p class="font-semibold text-gray-700">Tidak ada pembayaran yang menunggu verifikasi</p>
                    <p class="mt-1 text-sm text-gray-400">Pembayaran baru dari siswa akan tampil di sini.</p>
                </div>
            @endforelse
        </div>
    </div>

</div>

@endsection
