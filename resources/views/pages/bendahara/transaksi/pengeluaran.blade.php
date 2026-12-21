@extends('layouts.bendahara.bendahara')

@section('title', 'Manajemen Pengeluaran Sekolah')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h3 class="text-lg font-bold text-emerald-950">Manajemen Pengeluaran Sekolah</h3>
            <p class="text-xs text-slate-500">Kelola dan pantau seluruh catatan pengeluaran operasional serta anggaran kas umum.</p>
        </div>
        <button type="button" onclick="toggleModal('modalTambahPengeluaran')" class="bg-amber-500 hover:bg-amber-400 text-emerald-950 font-bold text-sm px-4 py-2.5 rounded-xl shadow transition flex items-center">
            <i class="fas fa-plus-circle mr-2"></i> Buat Pengeluaran Baru
        </button>
    </div>

    <form method="GET" action="{{ route('bendahara.transaksi.pengeluaran') }}" class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-wrap items-end gap-3">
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
            <label for="tahun" class="text-xs font-semibold text-slate-600">Tahun Ajaran</label>
            <select id="tahun" name="tahun_ajaran_id" class="text-sm border-slate-300 rounded-xl focus:ring-emerald-500 py-2 px-3">
                @foreach($tahunAjarans as $ta)
                    <option value="{{ $ta->id }}" @selected((string) $selectedTahunAjaranId === (string) $ta->id)>
                        {{ $ta->tahun }}{{ $ta->is_active ? ' (Aktif)' : '' }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="flex flex-col gap-1 flex-1 min-w-[200px]">
            <label for="search" class="text-xs font-semibold text-slate-600">Pencarian</label>
            <input id="search" type="search" name="search" value="{{ $search }}" data-live-search="1" autocomplete="off" placeholder="Cari keterangan / kode transaksi..." class="w-full text-sm border-slate-300 rounded-xl py-2 px-3 focus:ring-emerald-500">
        </div>
        <button type="submit" class="bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm px-5 py-2.5 rounded-xl">Filter</button>
        <a href="{{ route('bendahara.transaksi.pengeluaran') }}" class="border border-slate-300 text-slate-700 hover:bg-slate-50 font-semibold text-sm px-5 py-2.5 rounded-xl">Reset</a>
    </form>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-4 py-3 bg-slate-50/40">
            <p class="font-body text-[12px] text-light-outline"><span id="pengeluaran-selected-count">0</span> data dipilih</p>
            <form id="form-bulk-delete-pengeluaran" method="POST" action="{{ route('bendahara.transaksi.pengeluaran.bulk-destroy') }}" onsubmit="return confirmBulkDeletePengeluaran(event)">
                @csrf
                @method('DELETE')
                <div id="pengeluaran-bulk-ids"></div>
                <button type="submit" id="btn-bulk-delete-pengeluaran" disabled class="inline-flex items-center gap-2 rounded-md border border-red-200 bg-white px-3 py-2 text-xs font-medium text-red-700 hover:bg-red-50 disabled:cursor-not-allowed disabled:opacity-50">Hapus Terpilih</button>
            </form>
        </div>
        <div class="overflow-x-auto pb-3">
            <table class="w-full min-w-[1100px] text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-green-50 text-green-900 text-xs uppercase">
                        <th class="py-3 px-4 w-10"><input type="checkbox" id="select-all-pengeluaran" class="h-4 w-4 rounded border-slate-300 text-emerald-700"></th>
                        <th class="py-3 px-4">Kode Transaksi</th>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Keterangan / Vendor</th>
                        <th class="py-3 px-4">Nominal</th>
                        <th class="py-3 px-4 text-center">Bukti</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pengeluarans as $item)
                        <tr class="h-16 border-b border-slate-200 hover:bg-green-50/50 transition">
                            <td class="py-3 px-4"><input type="checkbox" name="ids[]" value="{{ $item->id }}" class="row-check-pengeluaran h-4 w-4 rounded border-slate-300 text-emerald-700"></td>
                            <td class="py-3 px-4 font-mono text-xs font-bold text-rose-800">{{ $item->kode_transaksi ?: '-' }}</td>
                            <td class="py-3 px-4 text-xs text-slate-600">{{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d M Y') }}</td>
                            <td class="py-3 px-4 text-xs text-slate-600">{{ $item->keterangan ?: '' }}</td>
                            <td class="py-3 px-4 font-bold text-rose-600">- Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-center">
                                @if($item->bukti_transaksi)
                                    <a href="{{ asset('storage/' . ltrim($item->bukti_transaksi, '/')) }}" target="_blank" rel="noopener" class="text-xs text-emerald-700 font-semibold underline">Lihat</a>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                <button type="button" onclick="openEditPengeluaran({{ json_encode(['id' => $item->id, 'nominal' => $item->nominal, 'tanggal' => $item->tanggal_transaksi, 'keterangan' => $item->keterangan]) }})" class="text-emerald-700 hover:text-emerald-900 text-xs font-semibold mr-2" title="Ubah"><i class="fas fa-edit"></i></button>
                                <form action="{{ route('bendahara.transaksi.pengeluaran.delete', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pengeluaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-800 text-xs font-semibold" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-8 text-center text-xs text-slate-400">Tidak ada data pengeluaran untuk filter ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="modalTambahPengeluaran" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200">
            <div class="flex justify-between items-center mb-4 border-b pb-3">
                <h4 class="font-bold text-emerald-950 text-base">Form Pencatatan Pengeluaran Baru</h4>
                <button type="button" onclick="toggleModal('modalTambahPengeluaran')" class="text-slate-400 hover:text-slate-600"><i class="fas fa-times text-lg"></i></button>
            </div>
            <form action="{{ route('bendahara.transaksi.pengeluaran.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div><label class="block text-xs font-semibold text-slate-700 mb-1">Nominal Pengeluaran (Rp)</label><input type="number" min="0.01" step="0.01" name="nominal" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500" required></div>
                <div><label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Transaksi</label><input type="date" name="tanggal_transaksi" value="{{ date('Y-m-d') }}" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500" required></div>
                <div><label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan / Penerima Pembayaran (Vendor)</label><textarea name="keterangan" rows="3" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500"></textarea></div>
                <div><label class="block text-xs font-semibold text-slate-700 mb-1">Bukti Transaksi / Nota (Opsional)</label><input type="file" name="bukti_transaksi" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs text-slate-500"></div>
                <div class="flex justify-end gap-3 pt-4 border-t">
                    <button type="button" onclick="toggleModal('modalTambahPengeluaran')" class="px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-600">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-amber-500 text-emerald-950">Simpan Pengeluaran</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalEditPengeluaran" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200">
            <div class="flex justify-between items-center mb-4 border-b pb-3">
                <h4 class="font-bold text-emerald-950 text-base">Ubah Pengeluaran</h4>
                <button type="button" onclick="toggleModal('modalEditPengeluaran')" class="text-slate-400 hover:text-slate-600"><i class="fas fa-times text-lg"></i></button>
            </div>
            <form id="formEditPengeluaran" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div><label class="block text-xs font-semibold text-slate-700 mb-1">Nominal Pengeluaran (Rp)</label><input id="editPengeluaranNominal" type="number" min="0.01" step="0.01" name="nominal" class="w-full text-sm border-slate-300 rounded-xl" required></div>
                <div><label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Transaksi</label><input id="editPengeluaranTanggal" type="date" name="tanggal_transaksi" class="w-full text-sm border-slate-300 rounded-xl" required></div>
                <div><label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan / Vendor</label><textarea id="editPengeluaranKeterangan" name="keterangan" rows="3" class="w-full text-sm border-slate-300 rounded-xl"></textarea></div>
                <div><label class="block text-xs font-semibold text-slate-700 mb-1">Ganti Bukti (Opsional)</label><input type="file" name="bukti_transaksi" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs text-slate-500"></div>
                <div class="flex justify-end gap-3 pt-4 border-t">
                    <button type="button" onclick="toggleModal('modalEditPengeluaran')" class="px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-600">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-emerald-700 text-white">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleModal(modalId) {
        document.getElementById(modalId).classList.toggle('hidden');
    }

    function openEditPengeluaran(item) {
        document.getElementById('formEditPengeluaran').action = `{{ url('/bendahara/transaksi/pengeluaran') }}/${item.id}`;
        document.getElementById('editPengeluaranNominal').value = item.nominal;
        document.getElementById('editPengeluaranTanggal').value = item.tanggal;
        document.getElementById('editPengeluaranKeterangan').value = item.keterangan || '';
        toggleModal('modalEditPengeluaran');
    }

    function getPengeluaranRows(){ return Array.from(document.querySelectorAll('.row-check-pengeluaran')); }
    function syncPengeluaranBulk(){
        const rows=getPengeluaranRows(); const checked=rows.filter(c=>c.checked);
        const btn=document.getElementById('btn-bulk-delete-pengeluaran'); const count=document.getElementById('pengeluaran-selected-count'); const all=document.getElementById('select-all-pengeluaran');
        if(btn) btn.disabled=checked.length===0;
        if(count) count.textContent=String(checked.length);
        if(all){ all.checked=rows.length>0 && checked.length===rows.length; all.indeterminate=checked.length>0 && checked.length<rows.length; }
    }
    function confirmBulkDeletePengeluaran(e){
        const checked=getPengeluaranRows().filter(c=>c.checked);
        if(!checked.length){ e.preventDefault(); return false; }
        if(!window.confirm(`Hapus ${checked.length} pengeluaran terpilih? Tindakan ini tidak dapat dibatalkan.`)){ e.preventDefault(); return false; }
        const box=document.getElementById('pengeluaran-bulk-ids'); box.innerHTML='';
        checked.forEach(c=>{ const i=document.createElement('input'); i.type='hidden'; i.name='ids[]'; i.value=c.value; box.appendChild(i); });
        return true;
    }
    document.addEventListener('DOMContentLoaded', function(){
        const all=document.getElementById('select-all-pengeluaran');
        if(all) all.addEventListener('change', function(){ getPengeluaranRows().forEach(c=>{ c.checked=all.checked; }); syncPengeluaranBulk(); });
        document.querySelectorAll('.row-check-pengeluaran').forEach(c=> c.addEventListener('change', syncPengeluaranBulk));
        syncPengeluaranBulk();
    });
</script>
@endsection
