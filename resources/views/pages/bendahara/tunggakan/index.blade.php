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
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Monitoring Tunggakan Siswa</h3>
                    <p class="text-sm text-gray-500">Pantau sisa tagihan dan cicilan siswa per tingkat dan jurusan.</p>
                </div>

                <!-- Filter Tingkat Kelas & Jurusan -->
                <form method="GET" action="{{ route('bendahara.tunggakan.index') }}" class="flex flex-wrap gap-2">
                    <!-- Filter Tingkat -->
                    <select name="tingkat" class="rounded-md border-gray-300 text-sm shadow-sm" onchange="this.form.submit()">
                        <option value="">Semua Tingkat</option>
                        <option value="10" {{ request('tingkat') == '10' ? 'selected' : '' }}>Kelas 10</option>
                        <option value="11" {{ request('tingkat') == '11' ? 'selected' : '' }}>Kelas 11</option>
                        <option value="12" {{ request('tingkat') == '12' ? 'selected' : '' }}>Kelas 12</option>
                    </select>

                    <!-- Filter Jurusan -->
                    <select name="jurusan" class="rounded-md border-gray-300 text-sm shadow-sm" onchange="this.form.submit()">
                        <option value="">Semua Jurusan</option>
                        <option value="PPLG" {{ request('jurusan') == 'PPLG' ? 'selected' : '' }}>PPLG</option>
                        <option value="TJKT" {{ request('jurusan') == 'TJKT' ? 'selected' : '' }}>TJKT</option>
                        <option value="MPLB" {{ request('jurusan') == 'MPLB' ? 'selected' : '' }}>MPLB</option>
                        <option value="Akuntansi" {{ request('jurusan') == 'Akuntansi' ? 'selected' : '' }}>Akuntansi</option>
                        <option value="DKV" {{ request('jurusan') == 'DKV' ? 'selected' : '' }}>DKV</option>
                        <option value="Otomotif" {{ request('jurusan') == 'Otomotif' ? 'selected' : '' }}>Otomotif</option>
                    </select>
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
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sisa Tunggakan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi (Bendahara Umum)</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($tunggakans as $index => $item)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $index + 1 }}</td>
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
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600 font-bold">Rp {{ number_format($item->sisa_tunggakan, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($item->status_lunas == 'Lunas')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Lunas</span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Belum Lunas</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex gap-2">
                                <!-- Tombol Edit Khusus Bendahara Umum -->
                                <form action="{{ route('bendahara.tunggakan.update', $item->id) }}" method="POST" class="inline-flex items-center gap-1">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="sisa_tunggakan" value="{{ $item->sisa_tunggakan }}" class="w-28 text-xs rounded border-gray-300 shadow-sm" required>
                                    <button type="submit" class="text-indigo-600 hover:text-indigo-900 text-xs bg-indigo-50 px-2 py-1 rounded">Update</button>
                                </form>
                                
                                <!-- Hapus -->
                                <form action="{{ route('bendahara.tunggakan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data tunggakan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 text-xs bg-red-50 px-2 py-1 rounded">Hapus</button>
                                </form>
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

        </div>
    </div>
</div>
@endsection