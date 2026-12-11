@extends('layouts.bendahara.bendahara')

@section('title', 'Pengelolaan Program Diskon & Beasiswa')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        @if(session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Manajemen Diskon & Beasiswa</h3>
                    <p class="text-sm text-gray-500">Atur program keringanan biaya dan beasiswa pusat di dieu.</p>
                </div>
                <button onclick="toggleForm()" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700">
                    + Tambah Program Diskon
                </button>
            </div>

            <!-- Form Tambah Program Diskon -->
            <div id="formTambah" class="hidden mb-6 p-4 bg-gray-50 border rounded-lg">
                <h4 class="text-md font-medium mb-3 text-gray-700">Buat Program Diskon/Beasiswa Baru</h4>
                <form action="{{ route('bendahara.diskon.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Program</label>
                            <input type="text" name="nama_program" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Contoh: Beasiswa Prestasi" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jenis Potongan</label>
                            <select name="jenis_potongan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                <option value="nominal">Nominal (Rp)</option>
                                <option value="persen">Persen (%)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nilai Potongan</label>
                            <input type="number" name="nilai_potongan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Contoh: 500000 atau 50" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Keterangan</label>
                        <textarea name="keterangan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" rows="2"></textarea>
                    </div>
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-green-700">Simpan Program</button>
                </form>
            </div>

            <!-- Tabel Daftar Program -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Program</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis & Nilai</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($programDiskon as $index => $item)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item->nama_program }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($item->jenis_potongan == 'nominal')
                                    Rp {{ number_format($item->nilai_potongan, 0, ',', '.') }}
                                @else
                                    {{ $item->nilai_potongan }}%
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->keterangan ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <span class="text-gray-400 italic text-xs">Dikelola Bendahara Umum</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data program diskon atau beasiswa.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<script>
    function toggleForm() {
        const form = document.getElementById('formTambah');
        form.classList.toggle('hidden');
    }
</script>
@endsection