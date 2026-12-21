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
                        <th class="py-3 px-4">Tanggal & Tenggat</th>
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
                            <button type="button"
                                onclick="openEditTagihan(this)"
                                data-id="{{ $item->id }}"
                                data-nama="{{ e($item->nama_tagihan) }}"
                                data-deskripsi="{{ e($item->deskripsi) }}"
                                data-nominal="{{ $item->nominal }}"
                                data-tanggal-mulai="{{ $item->tanggal_mulai }}"
                                data-batas-waktu="{{ $item->batas_waktu }}"
                                data-target="{{ e($item->target_sasaran) }}"
                                class="text-emerald-700 hover:text-emerald-900" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('bendahara.tagihan.jenis.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus jenis tagihan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:text-rose-800" title="Hapus">
                                    <i class="fas fa-trash"></i>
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
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nominal (Rp)</label>
                    <input type="number" id="tagihanNominal" name="nominal" min="0" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500" placeholder="Contoh: 350000" required>
                    <p id="nominalTargetInfo" class="mt-1 text-[11px] text-slate-500">Nominal Bendahara akan diterapkan ke kelas target.</p>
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
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tingkat Kelas</label>
                        <select id="targetTingkat" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500" required>
                            <option value="">Pilih tingkat kelas</option>
                            @foreach($tingkatOptions as $tingkat)
                                <option value="{{ $tingkat->nama_tingkat }}">{{ $tingkat->nama_tingkat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="relative">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jurusan</label>
                        <button type="button" id="targetJurusanToggle" class="flex w-full items-center justify-between rounded-xl border border-slate-300 bg-white px-3 py-2 text-left text-sm text-slate-600 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20" aria-expanded="false">
                            <span id="targetJurusanLabel">Pilih jurusan</span>
                            <i class="fas fa-chevron-down text-[10px]"></i>
                        </button>
                        <div id="targetJurusanMenu" class="absolute bottom-full z-30 mb-1 hidden max-h-52 w-full overflow-y-auto rounded-xl border border-slate-200 bg-white p-2 shadow-lg">
                            @foreach($jurusans as $jurusan)
                                <label class="flex cursor-pointer items-center gap-2 rounded-lg px-2 py-2 text-sm text-slate-700 hover:bg-emerald-50">
                                    <input type="checkbox" class="target-jurusan-check rounded border-slate-300 text-emerald-600 focus:ring-emerald-500" value="{{ $jurusan->id }}">
                                    <span>{{ $jurusan->kode_jurusan ?: $jurusan->nama_jurusan }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
                <input type="hidden" id="targetKey" name="target_key" value="">
                
                <div class="flex justify-end gap-3 pt-4 border-t">
                    <button type="button" onclick="toggleModal('modalTambahTagihan')" class="px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-amber-500 text-emerald-950 hover:bg-amber-400 shadow">Simpan Tagihan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalEditTagihan" class="fixed inset-0 z-50 hidden flex bg-slate-900/50 backdrop-blur-xs items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200">
            <div class="flex justify-between items-center mb-4 border-b pb-3">
                <h4 class="font-bold text-emerald-950 text-base">Edit Jenis Tagihan</h4>
                <button type="button" onclick="toggleModal('modalEditTagihan')" class="text-slate-400 hover:text-slate-600">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>
            <form id="formEditTagihan" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Tagihan</label>
                    <input id="editNamaTagihan" type="text" name="nama_tagihan" class="w-full text-sm border-slate-300 rounded-xl" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Tagihan</label>
                    <textarea id="editDeskripsiTagihan" name="deskripsi" rows="2" class="w-full text-sm border-slate-300 rounded-xl"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nominal (Rp)</label>
                    <input id="editNominalTagihan" type="number" name="nominal" min="0" class="w-full text-sm border-slate-300 rounded-xl" required>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Mulai</label>
                        <input id="editTanggalMulai" type="date" name="tanggal_mulai" class="w-full text-sm border-slate-300 rounded-xl" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Batas Waktu</label>
                        <input id="editBatasWaktu" type="date" name="batas_waktu" class="w-full text-sm border-slate-300 rounded-xl" required>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tingkat Kelas</label>
                        <select id="editTargetTingkat" class="w-full text-sm border-slate-300 rounded-xl" required>
                            <option value="">Pilih tingkat</option>
                            @foreach($tingkatOptions as $tingkat)
                                <option value="{{ $tingkat->nama_tingkat }}">{{ $tingkat->nama_tingkat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="relative">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jurusan</label>
                        <button type="button" id="editTargetJurusanToggle" class="flex w-full items-center justify-between rounded-xl border border-slate-300 bg-white px-3 py-2 text-left text-sm text-slate-600" aria-expanded="false">
                            <span id="editTargetJurusanLabel">Pilih jurusan</span>
                            <i class="fas fa-chevron-down text-[10px]"></i>
                        </button>
                        <div id="editTargetJurusanMenu" class="absolute bottom-full z-30 mb-1 hidden max-h-52 w-full overflow-y-auto rounded-xl border border-slate-200 bg-white p-2 shadow-lg">
                            @foreach($jurusans as $jurusan)
                                <label class="flex cursor-pointer items-center gap-2 rounded-lg px-2 py-2 text-sm text-slate-700 hover:bg-emerald-50">
                                    <input type="checkbox" class="edit-target-jurusan-check rounded border-slate-300 text-emerald-600 focus:ring-emerald-500" value="{{ $jurusan->id }}">
                                    <span>{{ $jurusan->kode_jurusan ?: $jurusan->nama_jurusan }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
                <input type="hidden" id="editTargetKey" name="target_key">
                <div class="flex justify-end gap-3 pt-4 border-t">
                    <button type="button" onclick="toggleModal('modalEditTagihan')" class="px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-600">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-amber-500 text-emerald-950">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const targetCombinations = @json($targetCombinations);

    function toggleModal(modalId) {
        const modal = document.getElementById(modalId);
        modal.classList.toggle('hidden');
    }

    function updateTarget() {
        const tingkat = document.getElementById('targetTingkat').value;
        const jurusanIds = Array.from(document.querySelectorAll('.target-jurusan-check:checked')).map(input => input.value);
        const targetKey = tingkat && jurusanIds.length ? `tingkat:${tingkat}|jurusan:${jurusanIds.join(',')}` : '';
        document.getElementById('targetKey').value = targetKey;

        const combinationExists = targetCombinations.some(item =>
            item.tingkat === tingkat && jurusanIds.some(jurusanId => String(item.jurusan_id) === jurusanId)
        );
        const nominalInfo = document.getElementById('nominalTargetInfo');

        if (!targetKey) {
            nominalInfo.textContent = targetKey
                ? 'Kombinasi tingkat kelas dan jurusan tidak ditemukan.'
                : 'Pilih tingkat kelas dan jurusan target.';
            nominalInfo.className = 'mt-1 text-[11px] text-rose-600';
            return;
        }

        const semuaKombinasiAda = jurusanIds.every(jurusanId =>
            targetCombinations.some(item => item.tingkat === tingkat && String(item.jurusan_id) === jurusanId)
        );
        if (!combinationExists || !semuaKombinasiAda) {
            nominalInfo.textContent = 'Salah satu kombinasi tingkat kelas dan jurusan tidak ditemukan.';
            nominalInfo.className = 'mt-1 text-[11px] text-rose-600';
            return;
        }

        nominalInfo.textContent = 'Nominal ini akan disimpan pada jenis tagihan dan diterapkan ke kelas target.';
        nominalInfo.className = 'mt-1 text-[11px] text-emerald-700';
    }

    document.getElementById('targetTingkat')?.addEventListener('change', updateTarget);

    function updateEditTarget() {
        const tingkat = document.getElementById('editTargetTingkat').value;
        const jurusanIds = Array.from(document.querySelectorAll('.edit-target-jurusan-check:checked')).map(input => input.value);
        document.getElementById('editTargetKey').value =
            tingkat && jurusanIds.length ? `tingkat:${tingkat}|jurusan:${jurusanIds.join(',')}` : '';
    }

    function setupJurusanDropdown(toggleId, menuId, labelId, checkClass) {
        const toggle = document.getElementById(toggleId);
        const menu = document.getElementById(menuId);
        const label = document.getElementById(labelId);

        toggle?.addEventListener('click', function () {
            menu.classList.toggle('hidden');
            toggle.setAttribute('aria-expanded', String(!menu.classList.contains('hidden')));
        });

        document.querySelectorAll('.' + checkClass).forEach(input => {
            input.addEventListener('change', function () {
                const selected = Array.from(document.querySelectorAll('.' + checkClass + ':checked'));
                label.textContent = selected.length
                    ? selected.map(item => item.nextElementSibling.textContent.trim()).join(', ')
                    : 'Pilih jurusan';
                checkClass === 'target-jurusan-check' ? updateTarget() : updateEditTarget();
            });
        });

        document.addEventListener('click', function (event) {
            if (!toggle?.contains(event.target) && !menu?.contains(event.target)) {
                menu?.classList.add('hidden');
                toggle?.setAttribute('aria-expanded', 'false');
            }
        });
    }

    setupJurusanDropdown('targetJurusanToggle', 'targetJurusanMenu', 'targetJurusanLabel', 'target-jurusan-check');
    setupJurusanDropdown('editTargetJurusanToggle', 'editTargetJurusanMenu', 'editTargetJurusanLabel', 'edit-target-jurusan-check');

    function openEditTagihan(button) {
        document.getElementById('formEditTagihan').action =
            @json(route('bendahara.tagihan.jenis.update', ['id' => '__ID__'])).replace('__ID__', button.dataset.id);
        document.getElementById('editNamaTagihan').value = button.dataset.nama;
        document.getElementById('editDeskripsiTagihan').value = button.dataset.deskripsi || '';
        document.getElementById('editNominalTagihan').value = button.dataset.nominal;
        document.getElementById('editTanggalMulai').value = button.dataset.tanggalMulai?.substring(0, 10) || '';
        document.getElementById('editBatasWaktu').value = button.dataset.batasWaktu?.substring(0, 10) || '';

        const targetMatch = (button.dataset.target || '').match(/^Tingkat\s+(.+?)\s+-\s+Jurusan\s+(.+)$/);
        const tingkatSelect = document.getElementById('editTargetTingkat');
        const jurusanInputs = document.querySelectorAll('.edit-target-jurusan-check');

        if (targetMatch) {
            tingkatSelect.value = targetMatch[1];
            jurusanInputs.forEach(input => input.checked = false);
            const jurusanLabels = targetMatch[2].split(/\s*,\s*Jurusan\s*/);
            jurusanInputs.forEach(input => {
                input.checked = jurusanLabels.some(label => input.nextElementSibling.textContent.trim() === label.trim());
            });
            document.getElementById('editTargetJurusanLabel').textContent =
                Array.from(jurusanInputs).filter(input => input.checked).map(input => input.nextElementSibling.textContent.trim()).join(', ') || 'Pilih jurusan';
        } else {
            tingkatSelect.value = '';
            jurusanInputs.forEach(input => input.checked = false);
            document.getElementById('editTargetJurusanLabel').textContent = 'Pilih jurusan';
        }

        updateEditTarget();
        toggleModal('modalEditTagihan');
    }

    document.getElementById('editTargetTingkat')?.addEventListener('change', updateEditTarget);
</script>
@endsection