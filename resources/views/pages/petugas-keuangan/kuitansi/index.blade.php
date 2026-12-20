@extends('layouts.petugas_keuangan.petugas_keuangan')

@section('title', 'Kuitansi Pembayaran')
@section('page-title', 'Kuitansi Pembayaran')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h2 class="text-2xl font-bold text-gray-800">
            Kuitansi Pembayaran
        </h2>
        <p class="text-sm text-gray-500 mt-1">
            Daftar bukti pembayaran SPP siswa yang telah tercatat.
        </p>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-gray-500">Total Kuitansi</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-2">
                        {{ number_format($totalKuitansi) }}
                    </h3>
                </div>
                <div class="bg-emerald-100 text-emerald-600 p-3 rounded-xl">
                    <i data-lucide="receipt" class="w-6 h-6"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-gray-500">Total Pembayaran</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-2">
                        Rp {{ number_format($totalPembayaran, 0, ',', '.') }}
                    </h3>
                </div>
                <div class="bg-blue-100 text-blue-600 p-3 rounded-xl">
                    <i data-lucide="wallet" class="w-6 h-6"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-gray-100">
            <h3 class="font-bold text-gray-800">
                Riwayat Kuitansi
            </h3>
            <p class="text-sm text-gray-500 mt-1">
                Cari dan lihat bukti pembayaran siswa.
            </p>
        </div>

        {{-- Filter --}}
        <form method="GET" class="p-5 bg-gray-50 border-b border-gray-100">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">

                <div class="md:col-span-2">
                    <label class="text-sm font-medium text-gray-700">
                        Pencarian
                    </label>
                    <input
                        type="text"
                        name="cari" data-live-search="1" autocomplete="off"
                        value="{{ request('cari') }}"
                        placeholder="Nomor kuitansi, kode transaksi, nama atau NIS..."
                        class="w-full mt-1 px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none">
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">
                        Dari Tanggal
                    </label>
                    <input
                        type="date"
                        name="tanggal_mulai"
                        value="{{ request('tanggal_mulai') }}"
                        class="w-full mt-1 px-3 py-2.5 border border-gray-200 rounded-xl">
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">
                        Sampai Tanggal
                    </label>
                    <input
                        type="date"
                        name="tanggal_selesai"
                        value="{{ request('tanggal_selesai') }}"
                        class="w-full mt-1 px-3 py-2.5 border border-gray-200 rounded-xl">
                </div>

            </div>

            <div class="flex gap-2 mt-4">
                <button
                    type="submit"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl text-sm font-medium">
                    Cari Kuitansi
                </button>

                <a
                    href="{{ route('petugas-keuangan.kuitansi.index') }}"
                    class="bg-white border border-gray-200 text-gray-600 px-5 py-2.5 rounded-xl text-sm font-medium">
                    Reset
                </a>
            </div>
        </form>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No</th>
                        <th class="px-5 py-4 font-semibold">Nomor Kuitansi</th>
                        <th class="px-5 py-4 font-semibold">Kode Transaksi</th>
                        <th class="px-5 py-4 font-semibold">Siswa</th>
                        <th class="px-5 py-4 font-semibold">Tanggal</th>
                        <th class="px-5 py-4 font-semibold">Jumlah Bayar</th>
                        <th class="px-5 py-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($kuitansi as $index => $item)

                    <tr class="hover:bg-gray-50">

                        <td class="px-5 py-4 text-gray-500">
                            {{ $kuitansi->firstItem() + $index }}
                        </td>

                        <td class="px-5 py-4">
                            <span class="font-semibold text-emerald-700">
                                {{ $item->nomor_kuitansi }}
                            </span>
                        </td>

                        <td class="px-5 py-4">
                            <span class="font-semibold text-gray-800">
                                {{ $item->kode_transaksi ?: 'TRX-' . str_pad((string) $item->id, 6, '0', STR_PAD_LEFT) }}
                            </span>
                        </td>

                        <td class="px-5 py-4">
                            <p class="font-semibold text-gray-800">
                                {{ $item->siswa->nama_lengkap ?? '-' }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                NIS: {{ $item->siswa->NIS ?? '-' }}
                            </p>
                        </td>

                        <td class="px-5 py-4 text-gray-600">
                            {{ \Illuminate\Support\Carbon::parse($item->tanggal_bayar)->format('d/m/Y') }}
                        </td>

                        <td class="px-5 py-4 font-semibold text-gray-800">
                            Rp {{ number_format($item->nominal_bayar, 0, ',', '.') }}
                        </td>

                        <td class="px-5 py-4">
                            <div class="flex justify-center gap-2">

                                <a
                                    href="{{ route('petugas-keuangan.kuitansi.show', $item->id) }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 font-medium">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                    Lihat
                                </a>

                            </div>
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <i data-lucide="receipt" class="w-12 h-12 text-gray-300 mb-3"></i>
                                <p class="font-semibold text-gray-700">
                                    Belum Ada Kuitansi
                                </p>
                                <p class="text-sm text-gray-400 mt-1">
                                    Kuitansi akan muncul setelah pembayaran berhasil dicatat.
                                </p>
                            </div>
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        <div class="p-5 border-t border-gray-100">
            {{ $kuitansi->links() }}
        </div>

    </div>

</div>

@endsection
