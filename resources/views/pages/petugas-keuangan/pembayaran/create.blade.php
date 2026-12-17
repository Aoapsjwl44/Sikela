
@extends('layouts.petugas_keuangan.petugas_keuangan')

@section('title', 'Input Pembayaran SPP')
@section('page-title', 'Input Pembayaran SPP')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div>
        <h1 class="text-2xl font-bold text-green-950">
            Input Pembayaran SPP
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Catat pembayaran SPP siswa sesuai tingkat yang menjadi tanggung jawab Anda.
        </p>
    </div>

    {{-- INFORMASI TINGKAT --}}
    <div class="bg-green-50 border border-green-200 rounded-xl p-5
                flex flex-col sm:flex-row sm:items-center
                sm:justify-between gap-3">

        <div>
            <p class="text-sm text-green-700">
                Tingkat yang Anda Kelola
            </p>
            <h2 class="text-2xl font-bold text-green-900 mt-1">
                Kelas {{ $tingkat }}
            </h2>
            <p class="text-xs text-green-700 mt-1">
                Anda hanya dapat menginput pembayaran siswa pada tingkat ini.
            </p>
        </div>

        @if ($tingkat === 'Belum ditentukan')
            <p class="mt-3 text-sm text-red-700">
                Akun petugas belum ditetapkan tingkat kelasnya. Hubungi administrator.
            </p>
        @endif

        <div class="w-12 h-12 rounded-xl bg-green-600
                    text-white flex items-center justify-center text-2xl">
            ✓
        </div>
    </div>

    {{-- FORM PEMBAYARAN --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-6">
            <h2 class="text-lg font-bold text-gray-800">
                Formulir Pembayaran
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Lengkapi informasi pembayaran siswa.
            </p>
        </div>

        <form action="{{ route('petugas-keuangan.pembayaran.store') }}"
              method="POST">

            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- TINGKAT --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Tingkat Kelas
                    </label>
                    <input type="text"
                           value="Kelas {{ $tingkat }}"
                           readonly
                           class="w-full border border-gray-200 bg-gray-100
                                  rounded-lg px-4 py-3 text-gray-600">
                </div>

                {{-- SISWA --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Pilih Siswa
                    </label>
                    <select name="siswa_id" required
                            class="w-full border border-gray-200 rounded-lg
                                   px-4 py-3 outline-none focus:ring-2
                                   focus:ring-green-500">

                        <option value="">Pilih siswa</option>

                        @forelse($siswas as $siswa)
                            <option value="{{ $siswa->id }}"
                                @selected(old('siswa_id') == $siswa->id)>
                                {{ $siswa->nama_lengkap }} - NIS {{ $siswa->NIS }}
                                ({{ $siswa->nama_kelas }})
                            </option>
                        @empty
                            <option value="" disabled>Tidak ada siswa aktif pada tingkat ini</option>
                        @endforelse

                    </select>
                </div>

                {{-- BULAN --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Bulan Pembayaran
                    </label>
                    <select name="bulan" required
                            class="w-full border border-gray-200 rounded-lg
                                   px-4 py-3 outline-none focus:ring-2
                                   focus:ring-green-500">

                        <option value="">Pilih bulan</option>
                        @foreach([
                            'Januari', 'Februari', 'Maret',
                            'April', 'Mei', 'Juni',
                            'Juli', 'Agustus', 'September',
                            'Oktober', 'November', 'Desember'
                        ] as $bulan)

                            <option value="{{ $bulan }}">
                                {{ $bulan }}
                            </option>

                        @endforeach
                    </select>
                </div>

                {{-- TAHUN --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Tahun Pembayaran
                    </label>
                    @if ($tahunAjaranAktif)
                        <input type="hidden" name="tahun_ajaran_id"
                               value="{{ $tahunAjaranAktif->id }}">
                        <input type="text" value="{{ $tahunAjaranAktif->tahun }}"
                               readonly
                               class="w-full border border-gray-200 bg-gray-100
                                       rounded-lg px-4 py-3 text-gray-600">
                    @else
                        <input type="text" value="Belum ada tahun ajaran aktif"
                               readonly
                               class="w-full border border-red-200 bg-red-50
                                       rounded-lg px-4 py-3 text-red-700">
                    @endif
                </div>

                {{-- TANGGAL --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Tanggal Pembayaran
                    </label>
                    <input type="date" name="tanggal"
                           value="{{ old('tanggal', date('Y-m-d')) }}"
                           required
                           class="w-full border border-gray-200 rounded-lg
                                  px-4 py-3 outline-none focus:ring-2
                                  focus:ring-green-500">
                </div>

                {{-- JUMLAH --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Jumlah Pembayaran
                    </label>
                    <input type="number" name="jumlah"
                           min="1" value="{{ old('jumlah') }}"
                           placeholder="Contoh: 250000"
                           required
                           class="w-full border border-gray-200 rounded-lg
                                  px-4 py-3 outline-none focus:ring-2
                                  focus:ring-green-500">
                </div>

                {{-- METODE --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Metode Pembayaran
                    </label>
                    <select name="metode_pembayaran" required
                            class="w-full border border-gray-200 rounded-lg
                                   px-4 py-3 outline-none focus:ring-2
                                   focus:ring-green-500">

                        <option value="">Pilih metode</option>
                        <option value="tunai" @selected(old('metode_pembayaran') === 'tunai')>Tunai</option>
                        <option value="transfer" @selected(old('metode_pembayaran') === 'transfer')>Transfer</option>

                    </select>
                </div>

                {{-- KETERANGAN --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Keterangan
                    </label>
                    <input type="text" name="keterangan"
                           value="{{ old('keterangan') }}"
                           placeholder="Keterangan tambahan (opsional)"
                           class="w-full border border-gray-200 rounded-lg
                                  px-4 py-3 outline-none focus:ring-2
                                  focus:ring-green-500">
                </div>

            </div>

            {{-- INFORMASI --}}
            <div class="mt-6 bg-yellow-50 border border-yellow-200
                        rounded-lg p-4">

                <p class="text-sm font-semibold text-yellow-800">
                    Informasi Pembayaran
                </p>

                <p class="text-xs text-yellow-700 mt-1">
                    Pastikan nama siswa, bulan pembayaran, dan nominal
                    sudah benar sebelum menyimpan transaksi.
                </p>

            </div>

            {{-- BUTTON --}}
            <div class="flex flex-col sm:flex-row justify-end gap-3 mt-6">

                <a href="{{ route('petugas-keuangan.dashboard') }}"
                   class="px-5 py-3 rounded-lg border border-gray-300
                          text-gray-600 text-sm font-semibold text-center
                          hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                        class="px-5 py-3 rounded-lg bg-green-600
                               text-white text-sm font-semibold
                               hover:bg-green-700 transition">
                    Simpan Pembayaran
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
