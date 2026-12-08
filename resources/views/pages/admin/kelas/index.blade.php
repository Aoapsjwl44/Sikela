@extends('layouts.admin.admin')

@section('title', 'Data Kelas — SIKELA v2.0')

@section('content')
<main class="flex-1 space-y-5 px-4 py-6 pb-24 sm:px-6 lg:px-8">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-label-sm text-light-outline">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
                <span>/</span><span>Data Master</span><span>/</span><span class="text-light-primary">Data Kelas</span>
            </nav>
            <h2 class="mt-1 font-headline text-headline-md text-light-on-surface">Data Kelas</h2>
            <p class="font-body text-body-sm text-light-outline">Kelola rombongan belajar serta daftar siswa di dalamnya.</p>
        </div>
        <button type="button" onclick="openKelasModal()" class="inline-flex items-center gap-2 rounded-md bg-light-primary px-4 py-2.5 font-label text-label-md text-light-on-primary hover:bg-emerald-800">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add_business</span>
            <span>Tambah Kelas</span>
        </button>
    </div>

    <!-- Statistik Ringkasan -->
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 transition-colors hover:border-light-primary/40">
            <div class="flex items-start justify-between gap-2">
                <div><p class="font-label text-label-md text-light-outline">Total Kelas</p><p id="stat-total-kelas" class="mt-2 font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $kelas->count() }}</p></div>
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary"><span class="material-symbols-outlined text-[18px]">meeting_room</span></div>
            </div>
            <p class="mt-3 font-body text-body-sm text-light-outline">Seluruh rombongan belajar</p>
        </article>
        <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 transition-colors hover:border-light-primary/40">
            <div class="flex items-start justify-between gap-2">
                <div><p class="font-label text-label-md text-light-outline">Kelas Aktif</p><p id="stat-aktif-kelas" class="mt-2 font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $kelas->where('status', 'Aktif')->count() }}</p></div>
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary"><span class="material-symbols-outlined text-[18px]">class</span></div>
            </div>
            <p class="mt-3 font-body text-body-sm text-light-outline">Aktif digunakan saat ini</p>
        </article>
        <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 transition-colors hover:border-light-primary/40">
            <div class="flex items-start justify-between gap-2">
                <div><p class="font-label text-label-md text-light-outline">Siswa Tertampung</p><p id="stat-siswa-kelas" class="mt-2 font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $kelas->sum(fn($k) => $k->siswa ? $k->siswa->count() : 0) }}</p></div>
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary"><span class="material-symbols-outlined text-[18px]">groups</span></div>
            </div>
            <p class="mt-3 font-body text-body-sm text-light-outline">Penempatan siswa aktif</p>
        </article>
    </section>

    <!-- Tabel dan Filter -->
    <section class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
        <div class="grid grid-cols-1 gap-3 border-b border-light-outline-variant pb-4 md:grid-cols-12">
            <div class="md:col-span-6"><input type="text" id="k-search" placeholder="Cari nama kelas atau jurusan..." class="w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm focus:border-light-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary"></div>
            <div class="md:col-span-5">
                <select id="k-status" class="w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm focus:border-light-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
                    <option value="">Semua Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>
            <div class="md:col-span-1"><button type="button" onclick="resetKelasFilter()" class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-low px-3 py-2 font-label text-label-sm">Reset</button></div>
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full min-w-[780px] border-collapse text-left">
                <thead>
                    <tr class="border-b border-light-outline-variant bg-light-surface-container-low/60 font-label text-label-sm uppercase tracking-wider text-light-outline">
                        <th class="px-3 py-3">No.</th>
                        <th class="px-3 py-3">Nama Kelas</th>
                        <th class="px-3 py-3">Tingkat</th>
                        <th class="px-3 py-3">Jurusan</th>
                        <th class="px-3 py-3">Jumlah Siswa</th>
                        <th class="px-3 py-3">Status</th>
                        <th class="px-3 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="kelas-tbody" class="divide-y divide-light-outline-variant font-body text-body-sm">
                    @forelse($kelas as $index => $k)
                    <tr class="hover:bg-light-surface-container-low/40" data-status="{{ $k->status }}">
                        <td class="px-3 py-3 tabular-nums text-light-outline">{{ $index + 1 }}</td>
                        <td class="px-3 py-3 font-medium">{{ $k->nama }}</td>
                        <td class="px-3 py-3">{{ $k->tingkat }}</td>
                        <td class="px-3 py-3">{{ $k->jurusan ?? '-' }}</td>
                        <td class="px-3 py-3 tabular-nums">{{ $k->siswa ? $k->siswa->count() : 0 }} Siswa</td>
                        <td class="px-3 py-3">
                            <span class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $k->status == 'Aktif' ? 'bg-success-surface text-on-success-surface' : 'bg-light-error-container text-light-on-error-container' }}">
                                {{ $k->status }}
                            </span>
                        </td>
                        <td class="px-3 py-3 text-right whitespace-nowrap space-x-1.5">
                            <button type="button" onclick="detailKelas({{ json_encode($k->load('siswa')) }})" title="Lihat Detail & Siswa" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface-variant transition-colors hover:border-light-primary/40 hover:text-light-primary"><span class="material-symbols-outlined text-[17px]">visibility</span></button>
                            <button type="button" onclick="openKelasModal({{ json_encode($k) }})" title="Edit Kelas" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-light-primary/30 bg-success-surface/50 text-light-primary transition-colors hover:bg-success-surface"><span class="material-symbols-outlined text-[17px]">edit</span></button>
                            <form action="{{ route('admin.kelas.destroy', $k->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Hapus Kelas" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-light-error/30 bg-light-error-container/40 text-light-on-error-container transition-colors hover:bg-light-error-container"><span class="material-symbols-outlined text-[17px]">delete</span></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-10 text-center font-label text-label-lg text-light-on-surface">Tidak ada data kelas ditemukan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>

<!-- Modal Tambah/Edit Kelas -->
<div id="modal-kelas" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-6 shadow-xl">
        <div class="flex items-center justify-between border-b border-light-outline-variant pb-3">
            <h3 id="modal-kelas-title" class="font-headline text-headline-sm">Tambah Data Kelas</h3>
            <button type="button" onclick="closeKelasModal()" class="rounded p-1 text-light-outline"><span class="material-symbols-outlined text-[20px]">close</span></button>
        </div>
        <div id="kelas-error" class="mt-3 hidden rounded-md border border-light-error/30 bg-light-error-container/50 px-3 py-2 font-body text-body-sm text-light-on-error-container"></div>
        
        <form id="form-kelas" method="POST" action="{{ route('admin.kelas.store') }}" class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
            @csrf
            <input type="hidden" name="_method" id="form-kelas-method" value="POST">
            
            <div><label class="block font-label text-label-sm">Nama Kelas *</label><input type="text" name="nama" id="k-nama" required class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm"></div>
            <div>
                <label class="block font-label text-label-sm">Tingkat *</label>
                <select name="tingkat" id="k-tingkat" class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm">
                    <option value="X">X</option>
                    <option value="XI">XI</option>
                    <option value="XII">XII</option>
                </select>
            </div>
            <div class="sm:col-span-2"><label class="block font-label text-label-sm">Jurusan</label><input type="text" name="jurusan" id="k-jurusan" class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm"></div>
            <div class="sm:col-span-2">
                <label class="block font-label text-label-sm">Status *</label>
                <select name="status" id="k-form-status" class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm">
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>
            <div class="sm:col-span-2 flex justify-end gap-2.5 border-t border-light-outline-variant pt-4">
                <button type="button" onclick="closeKelasModal()" class="rounded-md border border-light-outline-variant px-4 py-2 font-label text-label-md">Batal</button>
                <button type="submit" class="rounded-md bg-light-primary px-4 py-2 font-label text-label-md text-light-on-primary">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Detail Kelas -->
<div id="modal-detail-kelas" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-6 shadow-xl">
        <div class="flex items-center justify-between border-b border-light-outline-variant pb-3">
            <h3 id="detail-kelas-title" class="font-headline text-headline-sm">Detail Kelas</h3>
            <button type="button" onclick="closeDetailKelas()" class="rounded p-1 text-light-outline"><span class="material-symbols-outlined text-[20px]">close</span></button>
        </div>
        <div id="detail-kelas-info" class="mt-4 grid grid-cols-2 gap-3 rounded-md bg-light-surface-container-low p-4 font-body text-body-sm"></div>
        <h4 class="mt-4 font-label text-label-lg text-light-on-surface">Daftar Siswa Terdaftar</h4>
        <div id="detail-kelas-siswa" class="mt-2 max-h-56 overflow-y-auto rounded-md border border-light-outline-variant p-2"></div>
        <div class="mt-5 flex justify-end border-t border-light-outline-variant pt-4">
            <button type="button" onclick="closeDetailKelas()" class="rounded-md bg-light-primary px-4 py-2 font-label text-label-md text-light-on-primary">Tutup</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openKelasModal(data = null) {
        const modal = document.getElementById('modal-kelas');
        const form = document.getElementById('form-kelas');
        const title = document.getElementById('modal-kelas-title');
        const methodInput = document.getElementById('form-kelas-method');
        const errorDiv = document.getElementById('kelas-error');

        if (errorDiv) errorDiv.classList.add('hidden');
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        if (data && data.id) {
            title.textContent = 'Edit Data Kelas';
            form.action = `/admin/kelas/${data.id}`;
            methodInput.value = 'PUT';

            document.getElementById('k-nama').value = data.nama || '';
            document.getElementById('k-tingkat').value = data.tingkat || 'X';
            document.getElementById('k-jurusan').value = data.jurusan || '';
            document.getElementById('k-form-status').value = data.status || 'Aktif';
        } else {
            title.textContent = 'Tambah Data Kelas';
            form.action = "{{ route('admin.kelas.store') }}";
            methodInput.value = 'POST';
            form.reset();
        }
    }

    function closeKelasModal() {
        const modal = document.getElementById('modal-kelas');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function detailKelas(data) {
        const modal = document.getElementById('modal-detail-kelas');
        const info = document.getElementById('detail-kelas-info');
        const siswaContainer = document.getElementById('detail-kelas-siswa');

        document.getElementById('detail-kelas-title').textContent = `Detail Kelas - ${data.nama}`;
        
        info.innerHTML = `
            <div><span class="text-light-outline">Tingkat / Jurusan:</span> <span class="font-medium">${data.tingkat} ${data.jurusan || ''}</span></div>
            <div><span class="text-light-outline">Jumlah Siswa:</span> <span class="font-medium">${data.siswa ? data.siswa.length : 0} Siswa</span></div>
            <div class="col-span-2"><span class="text-light-outline">Status:</span> <span class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-0.5 font-label text-label-sm ${data.status == 'Aktif' ? 'bg-success-surface text-on-success-surface' : 'bg-light-error-container text-light-on-error-container'}">${data.status}</span></div>
        `;

        if (data.siswa && data.siswa.length > 0) {
            siswaContainer.innerHTML = `
                <table class="w-full text-left font-body text-body-sm">
                    <thead class="bg-light-surface-container-low font-label text-label-sm text-light-outline">
                        <tr>
                            <th class="px-3 py-2">NIS</th>
                            <th class="px-3 py-2">Nama Siswa</th>
                            <th class="px-3 py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        ${data.siswa.map(s => `
                            <tr>
                                <td class="px-3 py-2 font-mono text-mono-sm">${s.nis || '-'}</td>
                                <td class="px-3 py-2">${s.nama}</td>
                                <td class="px-3 py-2">${s.status}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            `;
        } else {
            siswaContainer.innerHTML = '<p class="p-4 text-center font-body text-body-sm text-light-outline">Belum ada siswa di kelas ini.</p>';
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDetailKelas() {
        const modal = document.getElementById('modal-detail-kelas');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('k-search');
        const statusSelect = document.getElementById('k-status');

        function filterTable() {
            const query = searchInput.value.toLowerCase();
            const status = statusSelect.value;
            
            const rows = document.querySelectorAll('#kelas-tbody tr');
            rows.forEach(row => {
                if (!row.dataset.status) return; 
                const text = row.innerText.toLowerCase();
                const rowStatus = row.dataset.status;

                const matchQuery = text.includes(query);
                const matchStatus = !status || rowStatus === status;

                if (matchQuery && matchStatus) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        if(searchInput) searchInput.addEventListener('input', filterTable);
        if(statusSelect) statusSelect.addEventListener('change', filterTable);
    });

    function resetKelasFilter() {
        document.getElementById('k-search').value = '';
        document.getElementById('k-status').value = '';
        const rows = document.querySelectorAll('#kelas-tbody tr');
        rows.forEach(row => row.style.display = '');
    }
</script>
@endpush