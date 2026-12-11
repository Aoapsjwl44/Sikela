@extends('layouts.bendahara.bendahara')

@section('title', 'Manajemen Jenis Pembayaran & Tagihan')

@section('content')
<div class="space-y-6">
    <!-- Header Aksi -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h3 class="text-lg font-bold text-emerald-950">Daftar Jenis Pembayaran & Master Tagihan</h3>
            <p class="text-xs text-slate-500">Kelola SPP, uang kegiatan, biaya administrasi, dan jenis tagihan lainnya.</p>
        </div>
        <button onclick="toggleModal('modalTambahTagihan')" class="bg-amber-500 hover:bg-amber-400 text-emerald-950 font-bold text-sm px-4 py-2.5 rounded-xl shadow transition flex items-center">
            <i class="fas fa-plus mr-2"></i> Tambah Jenis Tagihan
        </button>
    </div>

    <!-- Tabel Daftar Tagihan -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                        <th class="py-3 px-4">Nama Tagihan</th>
                        <th class="py-3 px-4">Nominal</th>
                        <th class="py-3 px-4">Periode & Tenggat</th>
                        <th class="py-3 px-4">Target Siswa</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($tagihans as $item)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3 px-4">
                            <p class="font-bold text-slate-800">{{ $item->nama_tagihan }}</p>
                            <p class="text-xs text-slate-400">{{ $item->deskripsi }}</p>
                        </td>
                        <td class="py-3 px-4 font-bold text-emerald-950">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-xs text-slate-600">
                            <span class="capitalize font-semibold">{{ str_replace('_', ' ', $item->periode) }}</span><br>
                            Mulai: {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }}<br>
                            Jatuh Tempo: {{ \Carbon\Carbon::parse($item->batas_waktu)->format('d M Y') }}
                        </td>
                        <td class="py-3 px-4 text-xs text-slate-600">{{ $item->target_sasaran }}</td>
                        <td class="py-3 px-4">
                            @if($item->is_aktif)
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-800">Aktif</span>
                            @else
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-rose-100 text-rose-800">Nonaktif</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center space-x-2">
                            <form action="{{ route('bendahara.tagihan.jenis.toggle', $item->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="{{ $item->is_aktif ? 'text-rose-600 hover:text-rose-800' : 'text-emerald-600 hover:text-emerald-800' }}" title="{{ $item->is_aktif ? 'Nonaktifkan' : 'Aktifkan' }}">
                                    <i class="fas {{ $item->is_aktif ? 'fa-ban' : 'fa-check-circle' }}"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-xs text-slate-400">Belum ada jenis tagihan yang dibuat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Form Tambah Jenis Tagihan -->
    <div id="modalTambahTagihan" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200">
            <div class="flex justify-between items-center mb-4 border-b pb-3">
                <h4 class="font-bold text-emerald-950 text-base">Tambah Jenis Tagihan Baru</h4>
                <button onclick="toggleModal('modalTambahTagihan')" class="text-slate-400 hover:text-slate-600">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>

            <form action="{{ route('bendahara.tagihan.jenis.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Tagihan</label>
                    <input type="text" name="nama_tagihan" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500" placeholder="Contoh: SPP Bulan Februari 2026" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Tagihan</label>
                    <textarea name="deskripsi" rows="2" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500" placeholder="Keterangan singkat tagihan..."></textarea>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nominal (Rp)</label>
                        <input type="number" name="nominal" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500" placeholder="Contoh: 350000" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Periode Pembayaran</label>
                        <select name="periode" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500" required>
                            <option value="bulanan">Bulanan</option>
                            <option value="sekali_bayar">Sekali Bayar (One Time)</option>
                            <option value="berulang">Berulang (Recurring)</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" value="{{ date('Y-m-d') }}" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Batas Waktu (Jatuh Tempo)</label>
                        <input type="date" name="batas_waktu" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500" required>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Target Siswa / Kelas</label>
                    <input type="text" name="target_sasaran" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500" placeholder="Contoh: Semua Kelas X, XI, XII" required>
                </div>
                
                <div class="flex justify-end gap-3 pt-4 border-t">
                    <button type="button" onclick="toggleModal('modalTambahTagihan')" class="px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-amber-500 text-emerald-950 hover:bg-amber-400 shadow">Simpan Tagihan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleModal(modalId) {
        const modal = document.getElementById(modalId);
        modal.classList.toggle('hidden');
    }
</script>
@endsection