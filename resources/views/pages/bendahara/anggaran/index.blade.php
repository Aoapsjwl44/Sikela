
@extends('layouts.bendahara.bendahara')

@section('title', 'Pemeriksaan Pengajuan Anggaran')

@section('content')
<div class="space-y-6">

    <!-- Header & Tombol Buat Anggaran Baru -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h3 class="text-lg font-bold text-emerald-950">Daftar Pengajuan Dana Unit/Kegiatan</h3>
            <p class="text-xs text-slate-500">Bertindak sebagai pemeriksa administrasi dan keuangan sebelum disetujui.</p>
        </div>
        <button onclick="toggleModal('modalTambahAnggaran')" class="bg-amber-500 hover:bg-amber-400 text-emerald-950 font-bold text-sm px-4 py-2.5 rounded-xl shadow transition flex items-center">
            <i class="fas fa-plus-circle mr-2"></i> Buat Pengajuan Dana
        </button>
    </div>

    @if($errors->any())
        <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <p class="font-semibold">Pengajuan belum tersimpan. Periksa kembali:</p>
            <ul class="mt-1 list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Daftar List Pengajuan -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div id="anggaran-list" data-anggaran-list class="space-y-4" aria-live="polite">
            @forelse($anggarans as $item)
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    @if($item->status_pengajuan == 'pending')
                        <span class="bg-amber-100 text-amber-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Menunggu Pemeriksaan</span>
                    @elseif($item->status_pengajuan == 'disetujui')
                        <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Disetujui</span>
                    @elseif($item->status_pengajuan == 'ditolak')
                        <span class="bg-rose-100 text-rose-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Ditolak / Revisi</span>
                    @endif

                    <h4 class="font-bold text-emerald-950 mt-1">{{ $item->judul_pengajuan }}</h4>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Kode: <span class="font-mono font-semibold">{{ $item->kode_pengajuan }}</span> • 
                        Diajukan oleh: {{ $item->bendahara->name ?? 'Bendahara' }} • 
                        Nominal: <strong class="text-emerald-900">Rp {{ number_format($item->nominal_pengajuan, 0, ',', '.') }}</strong>
                    </p>
                    <p class="text-xs text-slate-600 mt-1 bg-white p-2 rounded-lg border border-slate-200">
                        <strong>Rincian:</strong> {{ $item->rincian_pengajuan }}
                    </p>
                    
                    @if($item->catatan_pengajuan)
                    <p class="text-xs text-rose-600 mt-1 bg-rose-50 p-2 rounded-lg border border-rose-200">
                        <strong>Catatan:</strong> {{ $item->catatan_pengajuan }}
                    </p>
                    @endif
                </div>

                @if($item->status_pengajuan == 'pending')
                    <span class="text-xs text-amber-700 italic">Menunggu persetujuan Admin</span>
                @else
                    <span class="text-xs text-slate-400 italic">Sudah diproses Admin</span>
                @endif
            </div>
            @empty
            <div class="text-center py-8 text-xs text-slate-400">
                Belum ada pengajuan dana yang masuk.
            </div>
            @endforelse
        </div>
        <p data-anggaran-refresh-status role="status" class="mt-3 text-right text-[11px] text-slate-400">Status diperbarui otomatis setiap 15 detik.</p>
    </div>

    <!-- Modal Form Buat Pengajuan Dana -->
    <div id="modalTambahAnggaran" class="fixed inset-0 z-50 {{ $errors->any() ? '' : 'hidden' }} bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200">
            <div class="flex justify-between items-center mb-4 border-b pb-3">
                <h4 class="font-bold text-emerald-950 text-base">Form Pengajuan Dana Baru</h4>
                <button onclick="toggleModal('modalTambahAnggaran')" class="text-slate-400 hover:text-slate-600">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>

            <form action="{{ route('bendahara.anggaran.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Judul / Nama Pengajuan</label>
                    <input type="text" name="judul_pengajuan" value="{{ old('judul_pengajuan') }}" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500" placeholder="Contoh: Perbaikan Lab Komputer" required maxlength="150">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nominal Diajukan (Rp)</label>
                    <input type="number" name="nominal_pengajuan" value="{{ old('nominal_pengajuan') }}" min="0.01" max="9999999999999.99" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500" placeholder="Contoh: 8500000" step="0.01" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Rincian Pengajuan & RAB</label>
                    <textarea name="rincian_pengajuan" rows="3" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500" placeholder="Jelaskan rincian kebutuhan dana..." required>{{ old('rincian_pengajuan') }}</textarea>
                </div>
                
                <div class="flex justify-end gap-3 pt-4 border-t">
                    <button type="button" onclick="toggleModal('modalTambahAnggaran')" class="px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-amber-500 text-emerald-950 hover:bg-amber-400 shadow">Simpan Pengajuan</button>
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

    (function () {
        let isRefreshing = false;

        async function refreshAnggaranList() {
            if (isRefreshing || document.hidden) return;

            const currentList = document.querySelector('[data-anggaran-list]');
            const status = document.querySelector('[data-anggaran-refresh-status]');
            if (!currentList || !status) return;

            isRefreshing = true;
            try {
                const response = await fetch(window.location.href, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    cache: 'no-store',
                });
                if (!response.ok) throw new Error('Gagal mengambil status pengajuan.');

                const html = await response.text();
                const refreshedDocument = new DOMParser().parseFromString(html, 'text/html');
                const refreshedList = refreshedDocument.querySelector('[data-anggaran-list]');
                if (!refreshedList) throw new Error('Daftar pengajuan tidak ditemukan pada respons.');

                currentList.replaceWith(refreshedList);
                status.textContent = 'Status diperbarui ' + new Date().toLocaleTimeString('id-ID') + '.';
            } catch (error) {
                status.textContent = 'Status belum dapat diperbarui. Coba muat ulang halaman.';
                console.error('Pembaruan status anggaran gagal:', error);
            } finally {
                isRefreshing = false;
            }
        }

        window.setInterval(refreshAnggaranList, 15000);
    })();
</script>
@endsection