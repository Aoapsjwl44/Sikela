
@extends('layouts.petugas_keuangan.petugas_keuangan')

@section('title', 'Rekapitulasi SPP')
@section('page-title', 'Rekapitulasi SPP')

@section('content')

@php
    $formatTanggal = function ($tanggal) {
        return \Illuminate\Support\Carbon::parse($tanggal)->translatedFormat('d F Y');
    };
@endphp


<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 rounded-2xl border border-emerald-800
                bg-gradient-to-r from-emerald-950 via-emerald-900 to-teal-900
                p-5 text-white shadow-lg md:flex-row md:items-center
                md:justify-between md:p-6">
        <div class="flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center
                        rounded-xl bg-emerald-400/15 text-emerald-200
                        ring-1 ring-emerald-300/30">
                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     aria-hidden="true">
                    <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-emerald-200/80">
                    Laporan Keuangan
                </p>
                <h2 class="mt-1 text-xl font-bold sm:text-2xl">
                    Rekapitulasi SPP
                </h2>
                <p class="mt-1 text-sm text-emerald-100/75">
                    Rekap pemasukan pembayaran SPP harian, bulanan, dan tahunan.
                </p>
            </div>
        </div>

        <div class="inline-flex w-fit items-center gap-2 rounded-xl border border-emerald-300/20 bg-white/10 px-4 py-2 text-emerald-50">
            <svg xmlns="http://www.w3.org/2000/svg"
                class="w-5 h-5 text-emerald-200" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 21h18"/>
                <path d="M5 21V7l8-4v18"/>
                <path d="M19 21V11l-6-4"/>
            </svg>
                <span class="text-sm font-semibold">
                Tingkat {{ $tingkatPetugas ?? 'Belum ditentukan' }}
            </span>
        </div>
    </div>


    {{-- PILIHAN JENIS REKAP --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-2 no-print">
        <div class="grid grid-cols-3 gap-2">

            <a href="{{ request()->fullUrlWithQuery(['jenis' => 'harian']) }}"
               class="flex flex-col sm:flex-row items-center justify-center gap-2 px-3 py-3 rounded-xl text-sm font-semibold transition
               {{ $jenis === 'harian' ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-500 hover:bg-gray-50' }}">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18"/>
                </svg>
                Harian
            </a>

            <a href="{{ request()->fullUrlWithQuery(['jenis' => 'bulanan']) }}"
               class="flex flex-col sm:flex-row items-center justify-center gap-2 px-3 py-3 rounded-xl text-sm font-semibold transition
               {{ $jenis === 'bulanan' ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-500 hover:bg-gray-50' }}">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18"/>
                    <path d="M8 14h.01M12 14h.01M16 14h.01"/>
                </svg>
                Bulanan
            </a>

            <a href="{{ request()->fullUrlWithQuery(['jenis' => 'tahunan']) }}"
               class="flex flex-col sm:flex-row items-center justify-center gap-2 px-3 py-3 rounded-xl text-sm font-semibold transition
               {{ $jenis === 'tahunan' ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-500 hover:bg-gray-50' }}">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18"/>
                    <path d="M8 14h8M8 17h5"/>
                </svg>
                Tahunan
            </a>

        </div>
    </div>


    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

        {{-- TOTAL PEMASUKAN --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">
                        Total Pemasukan
                    </p>
                    <h3 class="text-xl sm:text-2xl font-bold text-emerald-600 mt-2">
                        Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Berdasarkan periode dipilih
                    </p>
                </div>

                <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-6 h-6 text-emerald-600"
                         viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2v20"/>
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- TRANSAKSI --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">
                        Jumlah Transaksi
                    </p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-2">
                        {{ number_format($totalTransaksi, 0, ',', '.') }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Pembayaran diterima
                    </p>
                </div>

                <div class="w-12 h-12 bg-gradient-to-br from-emerald-100 to-teal-100 rounded-xl flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-6 h-6 text-emerald-700"
                         viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M8 2v4M16 2v4"/>
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <path d="M3 10h18"/>
                        <path d="m9 16 2 2 4-4"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- JUMLAH PERIODE --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">
                        Periode Ada Transaksi
                    </p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-2">
                        {{ $jumlahPeriode }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Periode dengan pemasukan
                    </p>
                </div>

                <div class="w-12 h-12 bg-gradient-to-br from-teal-100 to-emerald-100 rounded-xl flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-6 h-6 text-teal-700"
                         viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <path d="M16 2v4M8 2v4M3 10h18"/>
                    </svg>
                </div>
            </div>
        </div>

    </div>


    {{-- FILTER --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 no-print">

        <div class="flex items-center gap-2 mb-4">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-5 h-5 text-emerald-600"
                 viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2">
                <polygon points="22 3 2 3 10 12.5 10 19 14 21 14 12.5 22 3"/>
            </svg>

            <h3 class="font-semibold text-gray-800">
                Filter {{ ucfirst($jenis) }}
            </h3>
        </div>

        <form action="{{ url()->current() }}" method="GET"
              class="grid grid-cols-1 sm:grid-cols-3 gap-4">

            <input type="hidden" name="jenis" value="{{ $jenis }}">

            @if ($jenis === 'harian')

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-2">
                        Dari Tanggal
                    </label>
                    <input type="date" name="tanggal_mulai"
                           value="{{ $tanggalMulai }}" required
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-2">
                        Sampai Tanggal
                    </label>
                    <input type="date" name="tanggal_selesai"
                           value="{{ $tanggalSelesai }}"
                           min="{{ $tanggalMulai }}" required
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                </div>

            @elseif ($jenis === 'bulanan')

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-2">
                        Pilih Tahun
                    </label>
                    <select name="tahun"
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                        @foreach ($tahunTersedia as $tahunPilihan)
                            <option value="{{ $tahunPilihan }}" @selected((int) $tahun === (int) $tahunPilihan)>
                                {{ $tahunPilihan }}
                            </option>
                        @endforeach
                    </select>
                </div>

            @else

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-2">
                        Dari Tahun
                    </label>
                    <select name="tahun_mulai"
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                        @foreach ($tahunTersedia as $tahunPilihan)
                            <option value="{{ $tahunPilihan }}" @selected((int) $tahunMulai === (int) $tahunPilihan)>
                                {{ $tahunPilihan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-2">
                        Sampai Tahun
                    </label>
                    <select name="tahun_selesai"
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                        @foreach ($tahunTersedia as $tahunPilihan)
                            <option value="{{ $tahunPilihan }}" @selected((int) $tahunSelesai === (int) $tahunPilihan)>
                                {{ $tahunPilihan }}
                            </option>
                        @endforeach
                    </select>
                </div>

            @endif

            <div class="flex items-end gap-2">
                <button type="submit"
                        class="flex-1 inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl text-sm font-semibold transition">
                    Terapkan
                </button>

                <a href="{{ url()->current() }}?jenis={{ $jenis }}"
                   class="px-4 py-2.5 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50 text-sm font-medium transition">
                    Reset
                </a>
            </div>

        </form>
    </div>


    {{-- AREA LAPORAN CETAK --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden print-area">

        {{-- KOP LAPORAN --}}
        <div class="hidden print:block text-center border-b-2 border-gray-800 pb-4 mb-5">
            <h1 class="text-xl font-bold uppercase">
                Laporan Rekapitulasi Pembayaran SPP
            </h1>
            <h2 class="text-lg font-semibold">
                SMK NURUL ISLAM
            </h2>
            <p class="text-sm mt-1">
                Tingkat: {{ $tingkatPetugas }}
            </p>

            <p class="text-sm">
                @if ($jenis === 'harian')
                    Periode: {{ $formatTanggal($tanggalMulai) }}
                    s/d {{ $formatTanggal($tanggalSelesai) }}
                @elseif ($jenis === 'bulanan')
                    Tahun: {{ $tahun }}
                @else
                    Periode Tahun: {{ $tahunMulai }} - {{ $tahunSelesai }}
                @endif
            </p>
        </div>


        {{-- JUDUL TABEL --}}
        <div class="p-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

            <div>
                <h3 class="font-bold text-gray-800 text-lg">
                    {{ $judulTabel }}
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    @if ($jenis === 'harian')
                        {{ $formatTanggal($tanggalMulai) }}
                        s/d {{ $formatTanggal($tanggalSelesai) }}
                    @elseif ($jenis === 'bulanan')
                        Tahun {{ $tahun }}
                    @else
                        Tahun {{ $tahunMulai }} - {{ $tahunSelesai }}
                    @endif
                </p>
            </div>

            <button type="button" onclick="window.print()"
                    class="no-print inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-sm transition">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round"
                     stroke-linejoin="round">
                    <polyline points="6 9 6 2 18 2 18 9"/>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                    <rect x="6" y="14" width="12" height="8"/>
                </svg>

                Cetak Laporan
            </button>
        </div>


        {{-- TABEL --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No</th>
                        <th class="px-5 py-4 font-semibold">{{ $labelKolom }}</th>
                        <th class="px-5 py-4 font-semibold text-center">Transaksi</th>
                        <th class="px-5 py-4 font-semibold text-right">Pemasukan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($rekap as $index => $item)

                        <tr class="hover:bg-emerald-50/40 transition">

                            <td class="px-5 py-4 text-gray-500">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-gray-800">

                                @if ($jenis === 'harian')
                                    {{ $formatTanggal($item['tanggal']) }}
                                @elseif ($jenis === 'bulanan')
                                    {{ $namaBulan[$item['bulan']] }}
                                @else
                                    {{ $item['tahun'] }}
                                @endif

                            </td>

                            <td class="px-5 py-4 text-center">
                                <span class="inline-flex items-center justify-center min-w-10 px-3 py-1 rounded-full bg-teal-50 text-teal-700 font-semibold">
                                    {{ number_format($item['transaksi'], 0, ',', '.') }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-right font-semibold text-emerald-700">
                                Rp {{ number_format($item['pemasukan'], 0, ',', '.') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center mb-3">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="w-7 h-7 text-gray-400"
                                             viewBox="0 0 24 24"
                                             fill="none" stroke="currentColor"
                                             stroke-width="1.7">
                                            <rect x="3" y="4" width="18" height="18" rx="2"/>
                                            <path d="M16 2v4M8 2v4M3 10h18"/>
                                        </svg>
                                    </div>

                                    <p class="font-semibold text-gray-700">
                                        Belum Ada Data Rekap
                                    </p>

                                    <p class="text-sm text-gray-400 mt-1">
                                        Tidak ada transaksi pada periode yang dipilih.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

                <tfoot class="bg-emerald-50 border-t border-emerald-100">
                    <tr>
                        <td colspan="2" class="px-5 py-4 font-bold text-gray-800">
                            Total Pemasukan
                        </td>

                        <td class="px-5 py-4 text-center font-bold text-gray-800">
                            {{ number_format($totalTransaksi, 0, ',', '.') }}
                        </td>

                        <td class="px-5 py-4 text-right font-bold text-emerald-700">
                            Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>

            </table>
        </div>


        {{-- KETERANGAN --}}
        <div class="p-5 border-t border-gray-100 text-xs text-gray-500">
            <p>
                Keterangan: Laporan ini merupakan ringkasan pembayaran SPP
                yang telah diterima atau diverifikasi.
            </p>
        </div>


        {{-- TANDA TANGAN --}}
        <div class="hidden print:flex justify-end px-10 pt-10 pb-8">
            <div class="text-center text-sm w-64">
                <p>
                    Mengetahui,<br>
                    Petugas Keuangan
                </p>

                <div class="h-20"></div>

                <p class="font-semibold underline">
                    (................................)
                </p>
            </div>
        </div>

    </div>

</div>


{{-- CSS CETAK --}}
<style>
    @media print {
        @page {
            size: A4 portrait;
            margin: 15mm;
        }

        body * {
            visibility: hidden !important;
        }

        .print-area,
        .print-area * {
            visibility: visible !important;
        }

        .print-area {
            position: absolute !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            border: none !important;
            box-shadow: none !important;
            overflow: visible !important;
            border-radius: 0 !important;
            background: white !important;
        }

        .no-print {
            display: none !important;
        }

        .print-area table {
            width: 100% !important;
            border-collapse: collapse !important;
        }

        .print-area th,
        .print-area td {
            border: 1px solid #d1d5db !important;
            padding: 10px !important;
            color: #111827 !important;
        }

        .print-area thead {
            display: table-header-group;
        }

        .print-area tfoot {
            display: table-footer-group;
        }

        .print-area tr {
            page-break-inside: avoid;
        }

        .print-area .bg-emerald-50 {
            background: #ecfdf5 !important;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .print-area .bg-gray-50 {
            background: #f9fafb !important;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .print-area .hidden.print\:block {
            display: block !important;
        }

        .print-area .hidden.print\:flex {
            display: flex !important;
        }
    }
</style>

@endsection
