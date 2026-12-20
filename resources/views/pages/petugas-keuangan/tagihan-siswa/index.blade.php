@extends('layouts.petugas_keuangan.petugas_keuangan')

@section('title', 'Tagihan Siswa')
@section('page-title', 'Tagihan Siswa')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-green-950">Tagihan Siswa</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola dan pantau jenis tagihan serta status pembayaran siswa.</p>
        </div>
        <div class="w-fit rounded-lg bg-green-100 px-4 py-2 text-sm font-semibold text-green-800">
            Tingkat {{ $tingkatPetugas }}
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Jumlah Tagihan</p>
            <h2 class="mt-2 text-2xl font-bold text-gray-800">{{ number_format($jumlahTagihan) }}</h2>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Tagihan</p>
            <h2 class="mt-2 text-2xl font-bold text-gray-800">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</h2>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Belum Dibayar</p>
            <h2 class="mt-2 text-2xl font-bold text-red-600">Rp {{ number_format($totalBelumLunas, 0, ',', '.') }}</h2>
        </div>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        <form action="{{ route('petugas-keuangan.tagihan-siswa.index') }}" method="GET" class="mb-5 grid grid-cols-1 gap-3 md:grid-cols-4">
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-medium text-gray-700">Cari Siswa</label>
                <input type="text" name="cari" value="{{ $cari }}" data-live-search="1" autocomplete="off" placeholder="Nama, NIS, atau NISN..." class="w-full rounded-lg border border-gray-200 px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-green-500">
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">Jenis Tagihan</label>
                <select name="jenis" data-live-filter="1" class="w-full rounded-lg border border-gray-200 px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-green-500">
                    <option value="">Semua Jenis</option>
                    @foreach ($jenisOptions as $jenis)
                        <option value="{{ $jenis->id }}" @selected((string) $jenisDipilih === (string) $jenis->id)>{{ $jenis->nama_tagihan }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">Status</label>
                <select name="status" data-live-filter="1" class="w-full rounded-lg border border-gray-200 px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-green-500">
                    <option value="">Semua Status</option>
                    <option value="Belum Lunas" @selected($statusDipilih === 'Belum Lunas')>Belum Lunas</option>
                    <option value="Lunas" @selected($statusDipilih === 'Lunas')>Lunas</option>
                </select>
            </div>
            @if ($cari !== '' || $jenisDipilih !== '' || $statusDipilih !== '')
                <div class="md:col-span-4">
                    <a href="{{ route('petugas-keuangan.tagihan-siswa.index') }}" class="inline-flex rounded-lg border border-gray-200 px-5 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50">Reset</a>
                </div>
            @endif
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-green-50 text-green-900">
                    <tr>
                        <th class="px-4 py-4 font-semibold">No.</th>
                        <th class="px-4 py-4 font-semibold">Siswa</th>
                        <th class="px-4 py-4 font-semibold">Kelas</th>
                        <th class="px-4 py-4 font-semibold">Jenis Tagihan</th>
                        <th class="px-4 py-4 font-semibold">Total</th>
                        <th class="px-4 py-4 font-semibold">Sudah Dibayar</th>
                        <th class="px-4 py-4 font-semibold">Sisa</th>
                        <th class="px-4 py-4 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($tagihan as $index => $item)
                        <tr class="hover:bg-green-50/50">
                            <td class="px-4 py-4 text-gray-600">{{ ($tagihan->firstItem() ?? 1) + $index }}</td>
                            <td class="px-4 py-4">
                                <p class="font-semibold text-gray-800">{{ $item->nama_siswa }}</p>
                                <p class="mt-1 text-xs text-gray-400">NIS: {{ $item->NIS ?? '-' }} · NISN: {{ $item->nisn_siswa }}</p>
                            </td>
                            <td class="px-4 py-4 text-gray-600">{{ $item->nama_kelas ?? '-' }}{{ $item->nama_jurusan ? ' · '.$item->nama_jurusan : '' }}</td>
                            <td class="px-4 py-4">
                                <p class="font-semibold text-gray-800">{{ $item->nama_tagihan }}</p>
                                <p class="mt-1 text-xs text-gray-400">{{ ucfirst(str_replace('_', ' ', $item->periode)) }} · batas {{ $item->batas_waktu ? \Illuminate\Support\Carbon::parse($item->batas_waktu)->translatedFormat('d M Y') : '-' }}</p>
                            </td>
                            <td class="px-4 py-4 font-semibold text-gray-800">Rp {{ number_format((float) $item->total_tagihan, 0, ',', '.') }}</td>
                            <td class="px-4 py-4 text-emerald-700">Rp {{ number_format((float) $item->sudah_dibayar, 0, ',', '.') }}</td>
                            <td class="px-4 py-4 font-semibold text-red-600">Rp {{ number_format((float) $item->sisa_tunggakan, 0, ',', '.') }}</td>
                            <td class="px-4 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $item->status_lunas === 'Lunas' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $item->status_lunas }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-gray-500">Data tagihan siswa tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5 border-t border-gray-100 pt-4">{{ $tagihan->links() }}</div>
    </div>
</div>
@endsection
