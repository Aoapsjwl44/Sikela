@extends('layouts.admin.admin')

@section('title', 'Tingkat Kelas - SIKELA')

@section('content')
    <main class="flex-1 space-y-5 px-4 py-4 pb-16 sm:px-5 lg:px-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
                    <span>/</span><span>Data Master</span><span>/</span><span class="text-light-primary">Tingkat Kelas</span>
                </nav>
                <h2 class="mt-1 font-headline text-[18px] font-semibold text-light-on-surface">Tingkat Kelas</h2>
                <p class="font-body text-[12px] text-light-outline">Kelola data tingkat kelas (X, XI, XII) yang dipakai pada data kelas dan siswa.</p>
            </div>
            <button type="button" onclick="openTingkatModal()"
                class="inline-flex items-center gap-2 rounded-lg bg-emerald-700 px-4 py-2.5 font-label text-[12px] font-semibold text-white shadow-sm transition hover:bg-emerald-800">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Tingkat Kelas</span>
            </button>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <p class="font-label text-[11px] font-medium tracking-[0.08em] text-slate-500 uppercase">Total Tingkat Kelas</p>
                        <p class="mt-3 font-headline text-[30px] font-semibold leading-none tracking-tight text-slate-900">{{ $tingkatKelas->count() }}</p>
                        <p class="mt-2 font-body text-[12px] text-slate-500">Level tersedia: X, XI, XII</p>
                    </div>
                    <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9-4 9 4-9 4-9-4z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 10v4c0 1.657 2.239 3 5 3s5-1.343 5-3v-4" />
                        </svg>
                    </span>
                </div>
            </div>
            <div class="relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <p class="font-label text-[11px] font-medium tracking-[0.08em] text-slate-500 uppercase">Total Siswa Terkait</p>
                        <p class="mt-3 font-headline text-[30px] font-semibold leading-none tracking-tight text-emerald-700">{{ $tingkatKelas->sum('siswa_count') }}</p>
                        <p class="mt-2 font-body text-[12px] text-slate-500">Siswa terhubung ke tingkat (sesuai filter tahun ajaran)</p>
                    </div>
                    <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-700 ring-1 ring-sky-100">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                    </span>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-5 py-4">
                <div>
                    <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Daftar Tingkat Kelas</h3>
                    <p class="mt-0.5 font-body text-[12px] text-light-outline">Pantau tingkat kelas dan jumlah siswa terkait.</p>
                </div>

                <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:items-center">
                        <div class="relative flex h-9 w-full items-center sm:w-72">
                            <span class="pointer-events-none absolute left-3 flex h-4 w-4 items-center justify-center text-slate-400" style="top: 50%; transform: translateY(-50%); margin: 0;">
                                <svg class="block h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input type="text" id="q" value="" autocomplete="off" placeholder="Cari tingkat kelas..." style="margin: 0;"
                                class="h-9 w-full rounded-lg border border-slate-300 bg-white pl-9 pr-3 font-body text-[12px] leading-9 text-slate-700 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        </div>

                        <form method="GET" action="{{ route('admin.tingkat-kelas.index') }}" style="margin: 0;" class="flex h-9 w-full items-center sm:w-52">
                            <select id="tingkat-ta" name="tahun_ajaran_id" onchange="this.form.submit()" style="margin: 0;"
                                class="h-9 w-full rounded-lg border border-slate-300 bg-white py-0 pl-3 pr-8 font-body text-[12px] leading-9 text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                                @foreach ($tahunAjarans ?? collect() as $ta)
                                    <option value="{{ $ta->id }}" @selected((string) ($selectedTahunAjaranId ?? '') === (string) $ta->id)>
                                        {{ $ta->tahun }}{{ $ta->is_active ? ' (Aktif)' : '' }}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>

                    <div class="flex h-9 shrink-0 items-center gap-3">
                        <button type="button" id="q-reset" style="margin: 0;"
                            class="hidden h-9 shrink-0 items-center justify-center rounded-lg border border-slate-300 bg-white px-3 font-label text-[12px] leading-none text-slate-700 hover:bg-slate-50">Reset</button>

                        <span class="inline-flex h-9 items-center whitespace-nowrap font-body text-[12px] leading-9 text-light-outline">
                            <strong id="tingkat-selected-count" class="mr-1 font-medium tabular-nums text-light-on-surface">0</strong> data dipilih
                        </span>

                        <form id="form-bulk-delete-tingkat" method="POST" action="{{ route('admin.tingkat-kelas.bulk-destroy') }}" onsubmit="return confirmBulkDeleteTingkat(event)" style="margin: 0;" class="flex h-9 shrink-0 items-center">
                            @csrf
                            @method('DELETE')
                            <div id="tingkat-bulk-ids"></div>
                            <button type="submit" id="btn-bulk-delete-tingkat" disabled style="margin: 0;"
                                class="inline-flex h-9 shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-red-200 bg-white px-3 font-label text-[12px] leading-none text-red-700 shadow-sm transition hover:bg-red-50 disabled:cursor-not-allowed disabled:opacity-50">
                                <svg class="block h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                </svg>
                                <span>Hapus Terpilih</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            @if ($errors->any())
                <div class="border-b border-rose-100 bg-rose-50 px-5 py-3">
                    <p class="font-label text-[12px] font-semibold text-rose-700">Periksa kembali input berikut:</p>
                    <ul class="mt-1 list-disc pl-5 font-body text-[12px] text-rose-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 w-10"><input type="checkbox" id="select-all-tingkat" class="h-4 w-4 rounded border-slate-300 text-emerald-700"></th>
                            <th class="px-4 py-3 font-label text-[11px] font-semibold uppercase tracking-wide text-slate-500">No</th>
                            <th class="px-4 py-3 font-label text-[11px] font-semibold uppercase tracking-wide text-slate-500">Nama Tingkat</th>
                            <th class="px-4 py-3 font-label text-[11px] font-semibold uppercase tracking-wide text-slate-500">Jumlah Siswa</th>
                            <th class="px-4 py-3 text-right font-label text-[11px] font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tingkat-tbody" class="divide-y divide-slate-100 bg-white">
                        @forelse ($tingkatKelas as $item)
                            <tr class="hover:bg-slate-50/70" data-search="{{ strtolower($item->nama_tingkat) }}">
                                <td class="px-4 py-3"><input type="checkbox" name="ids[]" value="{{ $item->id }}" class="row-check-tingkat h-4 w-4 rounded border-slate-300 text-emerald-700" aria-label="Pilih {{ $item->nama_tingkat }}"></td>
                                <td class="px-4 py-3 font-body text-[12px] text-slate-600">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3 font-body text-[12px] font-medium text-slate-800">
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 font-label text-[11px] text-emerald-700 ring-1 ring-emerald-100">{{ $item->nama_tingkat }}</span>
                                </td>
                                <td class="px-4 py-3 font-body text-[12px] text-slate-700">{{ $item->siswa_count ?? 0 }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button type="button" class="admin-action" title="Edit" onclick='openTingkatModal(@json($item))'>
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 7.125L16.862 4.487" />
                                            </svg>
                                        </button>
                                        <form method="POST" action="{{ route('admin.tingkat-kelas.destroy', $item->id) }}" class="inline-flex" data-admin-confirm="Hapus tingkat kelas {{ $item->nama_tingkat }}?" data-admin-confirm-title="Hapus Tingkat Kelas" data-admin-confirm-label="Ya, Hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="admin-action admin-action--danger" title="Hapus">
                                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center font-body text-[13px] text-slate-500">Belum ada data tingkat kelas.</td>
                            </tr>
                        @endforelse
                        <tr id="tingkat-no-result" class="hidden">
                            <td colspan="5" class="px-4 py-10 text-center font-body text-[13px] text-slate-500">Tidak ada tingkat kelas yang cocok dengan pencarian.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div id="tingkatModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 p-4">
        <div class="flex max-h-[calc(100vh-2rem)] w-full max-w-xl flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl">
            <div class="flex items-start justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <p class="font-label text-[11px] font-semibold uppercase tracking-[0.14em] text-emerald-700">Data Master</p>
                    <h3 id="tingkatModalTitle" class="mt-1 font-headline text-[18px] font-semibold text-slate-800">Tambah Tingkat Kelas</h3>
                    <p class="mt-1 font-body text-[12px] text-slate-500">Isi nama tingkat kelas (X, XI, atau XII).</p>
                </div>
                <button type="button" onclick="closeTingkatModal()" class="rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-600" aria-label="Tutup">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="tingkatForm" method="POST" action="{{ route('admin.tingkat-kelas.store') }}" class="flex min-h-0 flex-1 flex-col">
                @csrf
                <input type="hidden" name="_method" id="tingkatFormMethod" value="POST">
                <input type="hidden" name="id" id="tingkat_id" value="{{ old('id') }}">
                <div class="min-h-0 flex-1 space-y-4 overflow-y-auto px-5 py-5">
                    <div>
                        <label for="nama_tingkat" class="block font-label text-[12px] font-medium text-slate-700">Nama Tingkat <span class="text-rose-500">*</span></label>
                        <select id="nama_tingkat" name="nama_tingkat" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 font-body text-[13px] text-slate-800">
                            <option value="">Pilih tingkat</option>
                            <option value="X">X</option>
                            <option value="XI">XI</option>
                            <option value="XII">XII</option>
                        </select>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 border-t border-slate-200 bg-slate-50 px-5 py-4">
                    <button type="button" onclick="closeTingkatModal()" class="rounded-lg border border-slate-300 bg-white px-4 py-2 font-label text-[12px] font-medium text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="rounded-lg bg-emerald-700 px-4 py-2 font-label text-[12px] font-semibold text-white hover:bg-emerald-800">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openTingkatModal(item = null) {
            const modal = document.getElementById('tingkatModal');
            const form = document.getElementById('tingkatForm');
            const method = document.getElementById('tingkatFormMethod');
            const title = document.getElementById('tingkatModalTitle');

            form.reset();
            if (item) {
                title.textContent = 'Edit Tingkat Kelas';
                form.action = "{{ url('admin/tingkat-kelas') }}/" + item.id;
                method.value = 'PUT';
                document.getElementById('tingkat_id').value = item.id || '';
                document.getElementById('nama_tingkat').value = item.nama_tingkat || '';
            } else {
                title.textContent = 'Tambah Tingkat Kelas';
                form.action = "{{ route('admin.tingkat-kelas.store') }}";
                method.value = 'POST';
                document.getElementById('tingkat_id').value = '';
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeTingkatModal() {
            const modal = document.getElementById('tingkatModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function normalizeSearchText(value) {
            return String(value || '')
                .toLowerCase()
                .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                .replace(/[^a-z0-9]+/g, ' ')
                .trim();
        }

        function filterTingkatTable() {
            const input = document.getElementById('q');
            const resetBtn = document.getElementById('q-reset');
            const raw = input ? input.value : '';
            const q = normalizeSearchText(raw);
            const compactQ = q.replace(/\s+/g, '');
            const rows = document.querySelectorAll('#tingkat-tbody tr[data-search]');
            let visible = 0;

            rows.forEach(function(row) {
                const hay = normalizeSearchText(row.getAttribute('data-search') || row.textContent);
                const compactHay = hay.replace(/\s+/g, '');
                const match = !q || hay.includes(q) || (compactQ !== '' && compactHay.includes(compactQ));
                row.style.display = match ? '' : 'none';
                if (match) visible++;
            });

            const empty = document.getElementById('tingkat-no-result');
            if (empty) empty.classList.toggle('hidden', visible !== 0 || rows.length === 0);
            if (resetBtn) resetBtn.classList.toggle('hidden', raw.trim() === '');
        }

        function getTingkatRows() {
            return Array.from(document.querySelectorAll('.row-check-tingkat'));
        }

        function syncTingkatBulk() {
            const rows = getTingkatRows();
            const checked = rows.filter(c => c.checked);
            const btn = document.getElementById('btn-bulk-delete-tingkat');
            const count = document.getElementById('tingkat-selected-count');
            const all = document.getElementById('select-all-tingkat');
            if (btn) btn.disabled = checked.length === 0;
            if (count) count.textContent = String(checked.length);
            if (all) {
                all.checked = rows.length > 0 && checked.length === rows.length;
                all.indeterminate = checked.length > 0 && checked.length < rows.length;
            }
        }

        function confirmBulkDeleteTingkat(e) {
            const checked = getTingkatRows().filter(c => c.checked);
            if (!checked.length) {
                e.preventDefault();
                return false;
            }
            if (!window.confirm(`Hapus ${checked.length} data tingkat kelas terpilih? Data yang dihapus tidak dapat dikembalikan.`)) {
                e.preventDefault();
                return false;
            }
            const box = document.getElementById('tingkat-bulk-ids');
            box.innerHTML = '';
            checked.forEach(c => {
                const i = document.createElement('input');
                i.type = 'hidden';
                i.name = 'ids[]';
                i.value = c.value;
                box.appendChild(i);
            });
            return true;
        }

        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('tingkatModal');
            if (modal) {
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) closeTingkatModal();
                });
            }

            const qInput = document.getElementById('q');
            const resetBtn = document.getElementById('q-reset');
            if (qInput) {
                qInput.addEventListener('input', filterTingkatTable);
                qInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') e.preventDefault();
                });
            }
            if (resetBtn && qInput) {
                resetBtn.addEventListener('click', function() {
                    qInput.value = '';
                    filterTingkatTable();
                    qInput.focus();
                });
            }
            filterTingkatTable();
            const selectAllTingkat = document.getElementById('select-all-tingkat');
            if (selectAllTingkat) selectAllTingkat.addEventListener('change', function() {
                getTingkatRows().forEach(c => { c.checked = selectAllTingkat.checked; });
                syncTingkatBulk();
            });
            document.querySelectorAll('.row-check-tingkat').forEach(c => c.addEventListener('change', syncTingkatBulk));
            syncTingkatBulk();

            @if ($errors->any() && old('_method') === 'PUT')
                openTingkatModal({ id: @json(old('id')), nama_tingkat: @json(old('nama_tingkat')) });
            @elseif ($errors->any())
                openTingkatModal(null);
                document.getElementById('nama_tingkat').value = @json(old('nama_tingkat', ''));
            @endif
        });
    </script>
@endsection
