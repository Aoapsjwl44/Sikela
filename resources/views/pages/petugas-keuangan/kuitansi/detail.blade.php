@extends('layouts.petugas_keuangan.petugas_keuangan')

@section('title', 'Kuitansi Pembayaran')
@section('page-title', 'Kuitansi Pembayaran')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="flex justify-between items-center mb-6 print:hidden">
        <div>
            <h2 class="text-xl font-bold text-gray-800">
                Detail Kuitansi
            </h2>
            <p class="text-sm text-gray-500">
                Bukti pembayaran SPP siswa
            </p>
        </div>

        @if (strtolower((string) $transaksi->status) === 'lunas')
            <button onclick="window.print()"
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-3 rounded-xl flex items-center gap-2">
                <span>Cetak Kuitansi</span>
            </button>
        @endif
    </div>

    <div id="area-kuitansi" class="bg-white border border-gray-200 rounded-2xl p-8 shadow-sm">

        {{-- Header --}}
        <div class="flex items-center justify-between border-b-2 border-emerald-600 pb-5">
            <div>
                <h1 class="text-2xl font-bold text-emerald-700">
                    SMK NURUL ISLAM
                </h1>
                <p class="text-sm text-gray-500">
                    Sistem Informasi Keuangan Sekolah
                </p>
            </div>

            <div class="text-right">
                <span class="bg-emerald-100 text-emerald-700 px-4 py-2 rounded-full text-xs font-bold">
                    {{ strtoupper($transaksi->status ?? 'lunas') }}
                </span>
            </div>
        </div>

        {{-- Judul --}}
        <div class="text-center py-7">
            <h2 class="text-2xl font-bold text-gray-800">
                KUITANSI PEMBAYARAN
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ strtolower((string) $transaksi->status) === 'lunas' ? 'Bukti Pembayaran SPP Siswa' : 'Detail transaksi SPP siswa' }}
            </p>
        </div>

        {{-- Nomor dan tanggal --}}
        <div class="bg-gray-50 rounded-xl p-4 mb-6">
            <div class="flex justify-between mb-2">
                <span class="text-gray-500 text-sm">Nomor Kuitansi</span>
                <span class="font-semibold text-gray-800">
                    {{ $transaksi->nomor_kuitansi ?? 'Belum tersedia' }}
                </span>
            </div>

            <div class="flex justify-between mb-2">
                <span class="text-gray-500 text-sm">Kode Transaksi</span>
                <span class="font-semibold text-gray-800">
                    {{ $transaksi->kode_transaksi ?: 'TRX-' . str_pad((string) $transaksi->id, 6, '0', STR_PAD_LEFT) }}
                </span>
            </div>

            <div class="flex justify-between">
                <span class="text-gray-500 text-sm">Tanggal Pembayaran</span>
                <span class="font-semibold text-gray-800">
                    {{ \Carbon\Carbon::parse($transaksi->tanggal_bayar)->format('d-m-Y') }}
                </span>
            </div>
        </div>

        {{-- Informasi siswa --}}
        <h3 class="font-bold text-gray-800 mb-3">
            Informasi Siswa
        </h3>

        <div class="space-y-3 mb-7">

            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">NIS</span>
                <span class="font-medium">
                    {{ $transaksi->siswa->NIS ?? '—' }}
                </span>
            </div>

            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Nama Siswa</span>
                <span class="font-medium">
                    {{ $transaksi->siswa->nama_lengkap ?? '—' }}
                </span>
            </div>

            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Kelas</span>
                <span class="font-medium">
                    {{ $transaksi->siswa->kelas->nama_kelas ?? '—' }}
                </span>
            </div>

        </div>

        {{-- Rincian pembayaran --}}
        <h3 class="font-bold text-gray-800 mb-3">
            Rincian Pembayaran
        </h3>

        <div class="overflow-x-auto mb-6">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-emerald-50 text-emerald-800">
                        <th class="text-left p-3">Keterangan</th>
                        <th class="text-right p-3">Jumlah</th>
                    </tr>
                </thead>

                <tbody>
                    <tr class="border-b">
                        <td class="p-3">
                            Pembayaran SPP
                        </td>

                        <td class="p-3 text-right font-medium">
                            Rp {{ number_format((float) $transaksi->nominal_bayar, 0, ',', '.') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Total --}}
        <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-5 mb-7">
            <p class="text-sm text-emerald-700 font-medium">
                TOTAL PEMBAYARAN
            </p>

            <h2 class="text-3xl font-bold text-emerald-700 mt-1">
                Rp {{ number_format((float) $transaksi->nominal_bayar, 0, ',', '.') }}
            </h2>
        </div>

        {{-- Petugas --}}
        <div class="flex justify-between items-end">
            <div>
                <p class="text-sm text-gray-500">Metode Pembayaran</p>
                <p class="font-semibold text-gray-800">
                    {{ $transaksi->metode_pembayaran ?? 'Pembayaran Langsung' }}
                </p>
            </div>

            <div class="text-center w-48">
                <p class="text-sm text-gray-500 mb-16">
                    Petugas Keuangan
                </p>

                <div class="border-t border-gray-400 pt-2 font-semibold">
                    {{ $transaksi->petugas->name ?? 'Petugas Keuangan' }}
                </div>
            </div>
        </div>

        <div class="border-t mt-8 pt-4 text-center">
            <p class="text-xs text-gray-500">
                {{ strtolower((string) $transaksi->status) === 'lunas' ? 'Simpan kuitansi ini sebagai bukti pembayaran SPP yang sah.' : 'Kuitansi tersedia setelah pembayaran berstatus lunas.' }}
            </p>
            <p class="text-xs text-gray-400 mt-1">
                SMK NURUL ISLAM
            </p>
        </div>

    </div>
</div>

<style>
@media print {
    @page {
        size: A4;
        margin: 15mm;
    }

    body {
        background: white !important;
    }

    body * {
        visibility: hidden;
    }

    #area-kuitansi,
    #area-kuitansi * {
        visibility: visible;
    }

    #area-kuitansi {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        max-width: none;
        border: none !important;
        box-shadow: none !important;
        border-radius: 0 !important;
    }
}
</style>

@endsection