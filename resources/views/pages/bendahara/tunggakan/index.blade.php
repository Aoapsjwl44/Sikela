@extends('layouts.bendahara.bendahara')

@section('title', 'Monitoring Tunggakan Siswa')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        @if(session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <div class="flex flex-col gap-4 mb-6">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Monitoring Tunggakan Siswa</h3>
                        <p class="text-sm text-gray-500">Pantau sisa tagihan dan cicilan siswa per tingkat. Gunakan filter agar data mudah dibaca.</p>
                    </div>
                    <div class="text-xs text-gray-500 bg-gray-50 border border-gray-200 rounded-md px-3 py-2">
                        Total data: <span class="font-semibold text-gray-700">{{ $tunggakans->total() }}</span>
                    </div>
                </div>

                <!-- Filter -->
                <form method="GET" action="{{ route('bendahara.tunggakan.index') }}" class="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-medium text-gray-500 mb-1">Cari Siswa</label>
                        <input type="text" name="q" value="{{ $filters['q'] ?? request('q') }}" data-live-search="1" placeholder="Cari nama / NISN..." autocomplete="off" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-gray-500 mb-1">Tingkat</label>
                        <select name="tingkat" data-live-filter="1" class="w-full rounded-md border-gray-300 text-sm shadow-sm">
                            <option value="">Semua Tingkat</option>
                            @foreach($tingkatOptions as $tingkat)
                                <option value="{{ $tingkat->nama_tingkat }}" {{ ($filters['tingkat'] ?? request('tingkat')) == $tingkat->nama_tingkat ? 'selected' : '' }}>
                                    {{ $tingkat->nama_tingkat }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-gray-500 mb-1">Status</label>
                        <select name="status" data-live-filter="1" class="w-full rounded-md border-gray-300 text-sm shadow-sm">
                            <option value="">Semua Status</option>
                            <option value="Belum Lunas" {{ ($filters['status'] ?? request('status')) == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                            <option value="Lunas" {{ ($filters['status'] ?? request('status')) == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                        </select>
                    </div>
                    @if(($filters['q'] ?? '') !== '' || ($filters['tingkat'] ?? '') !== '' || ($filters['status'] ?? '') !== '')
                        <div class="sm:col-span-2 lg:col-span-4">
                            <a href="{{ route('bendahara.tunggakan.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Reset filter</a>
                        </div>
                    @endif
                </form>
            </div>

            <!-- Tabel Data Tunggakan -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NISN / Nama Siswa</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kelas & Jurusan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Tagihan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Tagihan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sudah Dibayar</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sisa Tagihan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tunggakan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($tunggakans as $index => $item)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ ($tunggakans->firstItem() ?? 0) + $index }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $item->nama_siswa }} <br>
                                <span class="text-xs text-gray-500">NISN: {{ $item->nisn_siswa }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                Kelas {{ $item->tingkat }} <br>
                                <span class="text-xs text-gray-500">{{ $item->jurusan ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->jenisTagihan->nama_tagihan ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rp {{ number_format($item->total_tagihan, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600 font-medium">Rp {{ number_format($item->sudah_dibayar, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600 font-bold">Rp {{ number_format(max(0, (float) $item->total_tagihan - (float) $item->sudah_dibayar), 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600 font-bold">Rp {{ number_format($item->sisa_tunggakan, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($item->status_lunas == 'Lunas')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Lunas</span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Belum Lunas</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data tunggakan siswa.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $tunggakans->links() }}
            </div>

        </div>
    </div>
</div>
@endsection