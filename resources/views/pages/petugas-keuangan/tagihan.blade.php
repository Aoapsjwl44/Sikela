@extends('layouts.petugas_keuangan.petugas_keuangan')

@section('title', 'Tagihan Siswa')
@section('page-title', 'Tagihan Siswa')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-green-950">Tagihan Siswa</h1>
                <p class="mt-1 text-sm text-gray-500">
                    Ringkasan tagihan, pembayaran terverifikasi, dan sisa per siswa tingkat {{ $tingkatPetugas ?? '-' }}.
                </p>
            </div>
            <div class="rounded-lg bg-emerald-50 px-4 py-2 text-sm font-medium text-emerald-800">
                Tahun Ajaran {{ $tahunAjaran?->tahun ?? 'Belum tersedia' }}
            </div>
        </div>

        @if (!$tingkatDitentukan)
            <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800" role="status">
                Tingkat kelas belum ditetapkan untuk akun petugas ini. Hubungi administrator.
            </div>
        @endif

        <form method="GET" action="{{ route('petugas-keuangan.tagihan.index') }}"
            class="grid grid-cols-1 gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm md:grid-cols-2 xl:grid-cols-5">
            <label class="text-sm font-medium text-gray-700">
                Tahun Ajaran
                <select name="tahun_ajaran_id" class="mt-1 w-full rounded-lg border-gray-300 text-sm">
                    @forelse ($tahunAjaranList as $item)
                        <option value="{{ $item->id }}" @selected((int) $filters['tahun_ajaran_id'] === (int) $item->id)>
                            {{ $item->tahun }}{{ $item->is_active ? ' (Aktif)' : '' }}
                        </option>
                    @empty
                        <option value="" selected disabled>Belum ada tahun ajaran</option>
                    @endforelse
                </select>
            </label>

            <label class="text-sm font-medium text-gray-700">
                Cari Siswa
                <input type="search" name="cari" value="{{ $filters['cari'] }}"
                    placeholder="Nama atau NIS" class="mt-1 w-full rounded-lg border-gray-300 text-sm">
            </label>

            <label class="text-sm font-medium text-gray-700">
                Kelas
                <select name="kelas_id" class="mt-1 w-full rounded-lg border-gray-300 text-sm">
                    <option value="">Semua kelas</option>
                    @foreach ($kelasList as $kelas)
                        <option value="{{ $kelas['id'] }}" @selected((string) $filters['kelas_id'] === (string) $kelas['id'])>
                            {{ $kelas['nama'] }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="text-sm font-medium text-gray-700">
                Status Tagihan
                <select name="status" class="mt-1 w-full rounded-lg border-gray-300 text-sm">
                    <option value="">Semua status</option>
                    @foreach (['Belum Lunas', 'Sebagian', 'Lunas'] as $status)
                        <option value="{{ $status }}" @selected($filters['status'] === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </label>

            <div class="flex items-end gap-2">
                <button type="submit"
                    class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">
                    Terapkan
                </button>
                <a href="{{ route('petugas-keuangan.tagihan.index') }}"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Reset
                </a>
            </div>
        </form>

        @if (!$tahunAjaranAktif)
            <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800" role="status">
                @if ($tahunAjaran)
                    Belum ada tahun ajaran aktif. Menampilkan tahun terbaru yang tersedia; untuk tahun nonaktif,
                    hanya tagihan dengan transaksi historis yang tercatat akan ditampilkan.
                @else
                    Belum ada tahun ajaran yang terdaftar.
                @endif
            </div>
        @endif

        @if ($tahunAjaran && !$tahunAjaran->is_active && !$adaRiwayat)
            <div class="rounded-lg border border-blue-200 bg-blue-50 p-4 text-sm text-blue-800" role="status">
                Tidak ada transaksi historis tercatat untuk tingkat ini pada tahun ajaran {{ $tahunAjaran->tahun }}.
                Siswa tanpa transaksi tidak diasumsikan memiliki tunggakan.
            </div>
        @endif

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['label' => 'Siswa Ditampilkan', 'value' => number_format($jumlahSiswa, 0, ',', '.'), 'color' => 'text-gray-900'],
                ['label' => 'Total Tagihan', 'value' => 'Rp ' . number_format($totalTagihan, 0, ',', '.'), 'color' => 'text-gray-900'],
                ['label' => 'Total Dibayar', 'value' => 'Rp ' . number_format($totalDibayar, 0, ',', '.'), 'color' => 'text-emerald-700'],
                ['label' => 'Sisa Tunggakan', 'value' => 'Rp ' . number_format($totalTunggakan, 0, ',', '.'), 'color' => 'text-red-700'],
            ] as $ringkasan)
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">{{ $ringkasan['label'] }}</p>
                    <p class="mt-2 text-xl font-bold {{ $ringkasan['color'] }}">{{ $ringkasan['value'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Siswa</th>
                            <th class="px-4 py-3">Kelas</th>
                            <th class="px-4 py-3 text-right">Tagihan</th>
                            <th class="px-4 py-3 text-right">Dibayar</th>
                            <th class="px-4 py-3 text-right">Sisa</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Rincian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($tagihanSiswa as $item)
                            <tr class="align-top hover:bg-gray-50">
                                <td class="px-4 py-4">
                                    <p class="font-semibold text-gray-800">{{ $item['nama'] }}</p>
                                    <p class="mt-1 text-xs text-gray-500">NIS {{ $item['nis'] }}</p>
                                </td>
                                <td class="px-4 py-4 text-gray-600">{{ $item['kelas'] }}</td>
                                <td class="px-4 py-4 text-right text-gray-700">
                                    Rp {{ number_format($item['tagihan'], 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-4 text-right text-emerald-700">
                                    Rp {{ number_format($item['dibayar'], 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-4 text-right font-semibold {{ $item['sisa'] > 0 ? 'text-red-700' : 'text-gray-700' }}">
                                    Rp {{ number_format($item['sisa'], 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold
                                        {{ $item['status'] === 'Lunas' ? 'bg-green-100 text-green-700' : ($item['status'] === 'Sebagian' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                        {{ $item['status'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    <details>
                                        <summary class="cursor-pointer font-semibold text-emerald-700">Lihat</summary>
                                        <div class="mt-2 min-w-56 space-y-2 text-xs text-gray-600">
                                            <p>Tingkat tagihan: {{ $item['tingkat_tagihan'] }}</p>
                                            <p>Transaksi tercatat: {{ $item['jumlah_transaksi'] }}</p>
                                            @forelse ($item['transaksi'] as $transaksi)
                                                <div class="border-t border-gray-100 pt-2">
                                                    <p>{{ $transaksi['bulan'] }} · {{ $transaksi['tanggal'] }}</p>
                                                    <p>Rp {{ number_format($transaksi['jumlah'], 0, ',', '.') }}
                                                        ({{ \Illuminate\Support\Str::headline($transaksi['status']) }})
                                                    </p>
                                                </div>
                                            @empty
                                                <p>Belum ada pembayaran tercatat.</p>
                                            @endforelse
                                        </div>
                                    </details>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-gray-500">
                                    Tidak ada tagihan yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($tagihanSiswa->hasPages())
                <div class="border-t border-gray-100 px-4 py-3">
                    {{ $tagihanSiswa->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
