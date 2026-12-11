@extends('layouts.bendahara.bendahara')

@section('title', 'Manajemen Pemasukan Sekolah')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h3 class="text-lg font-bold text-emerald-950">Manajemen Pemasukan Sekolah</h3>
            <p class="text-xs text-slate-500">{{ $jenis === 'spp' ? 'Riwayat pembayaran SPP siswa (hanya baca).' : 'Kelola dan pantau seluruh catatan pemasukan dana di luar pembayaran siswa.' }}</p>
        </div>
        @if($jenis !== 'spp')
            <button onclick="toggleModal('modalTambahPemasukan')" class="bg-amber-500 hover:bg-amber-400 text-emerald-950 font-bold text-sm px-4 py-2.5 rounded-xl shadow transition flex items-center">
                <i class="fas fa-plus-circle mr-2"></i> Buat Pemasukan Baru
            </button>
        @endif
    </div>

    <form method="GET" action="{{ route('bendahara.transaksi.pemasukan') }}" class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-wrap items-end gap-3">
        <div class="flex flex-col gap-1">
            <label for="jenis" class="text-xs font-semibold text-slate-600">Jenis Pemasukan</label>
            <select id="jenis" name="jenis" class="text-sm border-slate-300 rounded-xl focus:ring-emerald-500 py-2 px-3">
                <option value="umum" {{ $jenis === 'umum' ? 'selected' : '' }}>Pemasukan Umum</option>
                <option value="spp" {{ $jenis === 'spp' ? 'selected' : '' }}>Pemasukan SPP</option>
            </select>
        </div>
        <div class="flex flex-col gap-1">
            <label for="bulan" class="text-xs font-semibold text-slate-600">Bulan</label>
            <select id="bulan" name="bulan" class="text-sm border-slate-300 rounded-xl focus:ring-emerald-500 py-2 px-3">
                <option value="">Semua Bulan</option>
                @foreach($months as $num => $name)
                    <option value="{{ $num }}" {{ (string) $bulan === (string) $num ? 'selected' : '' }}>{{ $name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex flex-col gap-1">
            <label for="tahun" class="text-xs font-semibold text-slate-600">Tahun</label>
            <select id="tahun" name="tahun" class="text-sm border-slate-300 rounded-xl focus:ring-emerald-500 py-2 px-3">
                @for($y = (int) date('Y') + 10; $y >= (int) date('Y') - 10; $y--)
                    <option value="{{ $y }}" {{ (int) $tahun === $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </div>
        <div class="flex flex-col gap-1 flex-1 min-w-[200px]">
            <label for="search" class="text-xs font-semibold text-slate-600">Pencarian</label>
            <input id="search" type="search" name="search" value="{{ $search }}" placeholder="{{ $jenis === 'spp' ? 'Cari nama siswa / NIS / catatan...' : 'Cari keterangan / kode transaksi...' }}" class="w-full text-sm border-slate-300 rounded-xl py-2 px-3 focus:ring-emerald-500">
        </div>
        <button type="submit" class="bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm px-5 py-2.5 rounded-xl">Filter</button>
        <a href="{{ route('bendahara.transaksi.pemasukan') }}" class="border border-slate-300 text-slate-700 hover:bg-slate-50 font-semibold text-sm px-5 py-2.5 rounded-xl">Reset</a>
    </form>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                        <th class="py-3 px-4">Kode Transaksi</th>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">{{ $jenis === 'spp' ? 'Siswa' : 'Keterangan / Sumber' }}</th>
                        <th class="py-3 px-4">{{ $jenis === 'spp' ? 'Periode / Catatan' : 'Keterangan' }}</th>
                        <th class="py-3 px-4">Nominal</th>
                        <th class="py-3 px-4 text-center">{{ $jenis === 'spp' ? 'Metode' : 'Bukti' }}</th>
                        @if($jenis !== 'spp')
                            <th class="py-3 px-4 text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pemasukans as $item)
                        <tr class="hover:bg-slate-50">
                            @if($jenis === 'spp')
                                <td class="py-3 px-4 font-mono text-xs font-bold text-emerald-900">SPP-{{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td class="py-3 px-4 text-xs text-slate-600">{{ \Carbon\Carbon::parse($item->tanggal_bayar)->format('d M Y') }}</td>
                                <td class="py-3 px-4 text-xs">
                                    <p class="font-bold text-slate-800">{{ $item->nama_siswa }}</p>
                                    <p class="text-slate-500">NIS: {{ $item->nis_siswa }}</p>
                                </td>
                                <td class="py-3 px-4 text-xs text-slate-600">
                                    <p class="capitalize">{{ $item->bulan_saat_bayar }} {{ $item->tahun_ajaran ? '· ' . $item->tahun_ajaran : '' }}</p>
                                    @if($item->catatan)<p class="text-slate-400">{{ $item->catatan }}</p>@endif
                                </td>
                                <td class="py-3 px-4 font-bold text-emerald-700">+ Rp {{ number_format($item->nominal_bayar, 0, ',', '.') }}</td>
                                <td class="py-3 px-4 text-center text-xs capitalize text-slate-600">{{ $item->metode_pembayaran }}</td>
                            @else
                                <td class="py-3 px-4 font-mono text-xs font-bold text-emerald-900">{{ $item->kode_transaki }}</td>
                                <td class="py-3 px-4 text-xs text-slate-600">{{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d M Y') }}</td>
                                <td class="py-3 px-4 text-xs text-slate-600">{{ $item->keterangan ?: '-' }}</td>
                                <td class="py-3 px-4 font-bold text-emerald-700">+ Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                                <td class="py-3 px-4 text-center">
                                    @if($item->bukti_transaksi)
                                        <a href="{{ asset('storage/' . $item->bukti_transaksi) }}" target="_blank" rel="noopener" class="text-xs text-emerald-700 font-semibold underline">Lihat</a>
                                    @else
                                        <span class="text-xs text-slate-400">Tidak ada</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-center whitespace-nowrap">
                                    <button type="button" onclick="openEditPemasukan({{ json_encode(['id' => $item->id, 'nominal' => $item->nominal, 'tanggal' => $item->tanggal_transaksi, 'keterangan' => $item->keterangan]) }})" class="text-emerald-700 hover:text-emerald-900 text-xs font-semibold mr-2" title="Ubah"><i class="fas fa-edit"></i></button>
                                    <form action="{{ route('bendahara.transaksi.pemasukan.delete', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pemasukan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:text-rose-800 text-xs font-semibold" title="Hapus"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $jenis === 'spp' ? 6 : 6 }}" class="py-8 text-center text-xs text-slate-400">Tidak ada data pemasukan untuk filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($jenis !== 'spp')
        <div id="modalTambahPemasukan" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200">
                <div class="flex justify-between items-center mb-4 border-b pb-3">
                    <h4 class="font-bold text-emerald-950 text-base">Form Pencatatan Pemasukan Baru</h4>
                    <button type="button" onclick="toggleModal('modalTambahPemasukan')" class="text-slate-400 hover:text-slate-600"><i class="fas fa-times text-lg"></i></button>
                </div>
                <form action="{{ route('bendahara.transaksi.pemasukan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div><label class="block text-xs font-semibold text-slate-700 mb-1">Nominal (Rp)</label><input type="number" min="0.01" step="0.01" name="nominal" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500" required></div>
                    <div><label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Transaksi</label><input type="date" name="tanggal_transaksi" value="{{ date('Y-m-d') }}" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500" required></div>
                    <div><label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan / Sumber</label><textarea name="keterangan" rows="3" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500"></textarea></div>
                    <div><label class="block text-xs font-semibold text-slate-700 mb-1">Bukti Transaksi (Opsional)</label><input type="file" name="bukti_transaksi" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs text-slate-500"></div>
                    <div class="flex justify-end gap-3 pt-4 border-t">
                        <button type="button" onclick="toggleModal('modalTambahPemasukan')" class="px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-600">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-amber-500 text-emerald-950">Simpan Pemasukan</button>
                    </div>
                </form>
            </div>
        </div>

        <div id="modalEditPemasukan" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200">
                <div class="flex justify-between items-center mb-4 border-b pb-3">
                    <h4 class="font-bold text-emerald-950 text-base">Ubah Pemasukan</h4>
                    <button type="button" onclick="toggleModal('modalEditPemasukan')" class="text-slate-400 hover:text-slate-600"><i class="fas fa-times text-lg"></i></button>
                </div>
                <form id="formEditPemasukan" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div><label class="block text-xs font-semibold text-slate-700 mb-1">Nominal (Rp)</label><input id="editPemasukanNominal" type="number" min="0.01" step="0.01" name="nominal" class="w-full text-sm border-slate-300 rounded-xl" required></div>
                    <div><label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Transaksi</label><input id="editPemasukanTanggal" type="date" name="tanggal_transaksi" class="w-full text-sm border-slate-300 rounded-xl" required></div>
                    <div><label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan / Sumber</label><textarea id="editPemasukanKeterangan" name="keterangan" rows="3" class="w-full text-sm border-slate-300 rounded-xl"></textarea></div>
                    <div><label class="block text-xs font-semibold text-slate-700 mb-1">Ganti Bukti (Opsional)</label><input type="file" name="bukti_transaksi" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs text-slate-500"></div>
                    <div class="flex justify-end gap-3 pt-4 border-t">
                        <button type="button" onclick="toggleModal('modalEditPemasukan')" class="px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-600">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-emerald-700 text-white">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

<script>
    function toggleModal(modalId) {
        document.getElementById(modalId).classList.toggle('hidden');
    }

    function openEditPemasukan(item) {
        document.getElementById('formEditPemasukan').action = `{{ url('/bendahara/transaksi/pemasukan') }}/${item.id}`;
        document.getElementById('editPemasukanNominal').value = item.nominal;
        document.getElementById('editPemasukanTanggal').value = item.tanggal;
        document.getElementById('editPemasukanKeterangan').value = item.keterangan || '';
        toggleModal('modalEditPemasukan');
    }
</script>
@endsection
