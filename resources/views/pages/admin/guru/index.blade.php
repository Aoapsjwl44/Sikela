@extends('layouts.admin.admin')

@section('title', 'Data Guru — SIKELA v2.0')

@section('content')
<main class="flex-1 space-y-4 px-4 py-4 pb-16 sm:px-5 lg:px-6">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
                <span>/</span><span>Data Master</span><span>/</span><span class="text-light-primary">Data Guru</span>
            </nav>
            <h2 class="mt-1 font-headline text-[18px] font-semibold text-light-on-surface">Data Guru</h2>
            <p class="font-body text-[12px] text-light-outline">Kelola data master identitas guru sekolah. Klik ikon mata untuk melihat biodata lengkap guru.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" onclick="openImportInfoModal()" class="inline-flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 font-label text-[12px] text-emerald-800 shadow-sm transition hover:bg-emerald-100">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                <span>Import</span>
            </button>
            <button type="button" onclick="exportGuru('excel')" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg class="h-4 w-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 12L12 16.5m0 0L16.5 12M12 16.5V3"/></svg>
                <span>Export Excel</span>
            </button>
            <button type="button" onclick="exportGuru('pdf')" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                <span>Export PDF</span>
            </button>
            <button type="button" onclick="openGuruModal()" class="inline-flex items-center gap-2 rounded-lg bg-emerald-700 px-3 py-2 font-label text-[12px] text-white shadow-sm shadow-emerald-900/10 transition hover:bg-emerald-800">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Data Guru</span>
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50/80 px-4 py-3 text-emerald-800">
            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p class="font-body text-[12px]">{{ session('success') }}</p>
        </div>
    @endif
    @if(session('error'))
        <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50/80 px-4 py-3 text-red-700">
            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
            <p class="font-body text-[12px]">{{ session('error') }}</p>
        </div>
    @endif
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50/80 px-4 py-3 text-red-700">
            <ul class="list-disc pl-5 font-body text-[12px]">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <!-- Ringkasan Data Guru -->
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-3" aria-label="Ringkasan Data Guru">
        <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 transition-colors hover:border-light-primary/40">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="font-label text-[12px] text-light-outline">Total Guru</p>
                    <p id="stat-total-guru" class="mt-2 font-headline text-[16px] font-semibold text-light-on-surface tabular-nums">{{ $guru->count() }}</p>
                </div>
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">badge</span>
                </div>
            </div>
            <p class="mt-3 font-body text-[12px] text-light-outline">Seluruh data identitas guru</p>
        </article>
        <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 transition-colors hover:border-light-primary/40">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="font-label text-[12px] text-light-outline">Guru Aktif</p>
                    <p id="stat-aktif-guru" class="mt-2 font-headline text-[16px] font-semibold text-light-on-surface tabular-nums">{{ $guru->where('status', 'Aktif')->count() }}</p>
                </div>
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">verified_user</span>
                </div>
            </div>
            <p class="mt-3 font-body text-[12px] text-light-outline">Berstatus aktif di sekolah</p>
        </article>
        <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 transition-colors hover:border-light-primary/40">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="font-label text-[12px] text-light-outline">Guru Nonaktif</p>
                    <p id="stat-nonaktif-guru" class="mt-2 font-headline text-[16px] font-semibold text-light-on-surface tabular-nums">{{ $guru->where('status', 'Nonaktif')->count() }}</p>
                </div>
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person_off</span>
                </div>
            </div>
            <p class="mt-3 font-body text-[12px] text-light-outline">Arsip data guru nonaktif</p>
        </article>
    </section>

    <!-- Tabel dan Filter -->
    <section class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
        <div class="border-b border-light-outline-variant pb-4">
            <input type="text" id="g-search" placeholder="Cari nama guru atau NIP..." class="w-full max-w-md rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px] focus:border-light-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full min-w-[740px] border-collapse text-left">
                <thead>
                    <tr class="border-b border-light-outline-variant bg-light-surface-container-low/60 font-label text-[11px] uppercase tracking-wider text-light-outline">
                        <th class="px-3 py-3">No.</th>
                        <th class="px-3 py-3">NIP</th>
                        <th class="px-3 py-3">Nama Lengkap</th>
                        <th class="px-3 py-3">Jenis Kelamin</th>
                        <th class="px-3 py-3">Telepon</th>
                        <th class="px-3 py-3">Status</th>
                        <th class="px-3 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="guru-tbody" class="divide-y divide-light-outline-variant font-body text-[12px]">
                    @forelse($guru as $index => $g)
                    <tr class="hover:bg-light-surface-container-low/40" data-jk="{{ $g->jk }}" data-status="{{ $g->status }}">
                        <td class="px-3 py-3 tabular-nums text-light-outline">{{ $index + 1 }}</td>
                        <td class="px-3 py-3 font-mono text-[12px]">{{ $g->nip ?? '-' }}</td>
                        <td class="px-3 py-3 font-medium">{{ $g->nama }}</td>
                        <td class="px-3 py-3">{{ $g->jk }}</td>
                        <td class="px-3 py-3 font-mono text-[12px]">{{ $g->telepon ?? '-' }}</td>
                        <td class="px-3 py-3">
                            <span class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-0.5 font-label text-[11px] {{ $g->status == 'Aktif' ? 'bg-success-surface text-on-success-surface' : 'bg-light-error-container text-light-on-error-container' }}">
                                {{ $g->status }}
                            </span>
                        </td>
                        <td class="px-3 py-3 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-1.5">
                                <button type="button" onclick="detailGuru({{ json_encode($g) }})" title="Lihat biodata lengkap guru" aria-label="Lihat biodata lengkap {{ $g->nama }}" class="admin-action">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </button>
                                <button type="button" onclick="openGuruModal({{ json_encode($g) }})" title="Edit data guru" aria-label="Edit data guru {{ $g->nama }}" class="admin-action">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                                </button>
                                <form action="{{ route('admin.guru.destroy', $g->id) }}" method="POST" class="inline-flex" data-admin-confirm="Yakin ingin menghapus data guru ini? Data yang dihapus tidak dapat dikembalikan." data-admin-confirm-title="Hapus Data Guru" data-admin-confirm-label="Ya, Hapus">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus data guru" aria-label="Hapus data guru {{ $g->nama }}" class="admin-action admin-action--danger">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-10 text-center font-label text-[13px] text-light-on-surface">Tidak ada data guru ditemukan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>

<!-- Modal Tambah/Edit Guru -->
<div id="modal-guru" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-xl">
        <div class="flex items-center justify-between border-b border-light-outline-variant pb-3">
            <h3 id="modal-guru-title" class="font-headline text-[16px] font-semibold">Tambah Data Guru</h3>
            <button type="button" onclick="closeGuruModal()" class="rounded p-1 text-light-outline"><span class="material-symbols-outlined text-[20px]">close</span></button>
        </div>

        <form id="form-guru" method="POST" action="{{ route('admin.guru.store') }}" class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">
            <input type="hidden" id="g-id">

            <div><label class="block font-label text-[11px]">NIP (Opsional)</label><input type="text" name="nip" id="g-nip" class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-mono text-[12px] focus:border-light-primary focus:outline-none"></div>
            <div><label class="block font-label text-[11px]">Nama Lengkap *</label><input type="text" name="nama" id="g-nama" required class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px] focus:border-light-primary focus:outline-none"></div>
            <div><label class="block font-label text-[11px]">Jenis Kelamin *</label><select name="jk" id="g-form-jk" class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px]"><option value="Laki-laki">Laki-laki</option><option value="Perempuan">Perempuan</option></select></div>
            <div><label class="block font-label text-[11px]">Nomor Telepon</label><input type="tel" name="telepon" id="g-telp" class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-mono text-[12px]"></div>
            <div><label class="block font-label text-[11px]">Tempat Lahir</label><input type="text" name="tempat_lahir" id="g-tempat" class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px]"></div>
            <div><label class="block font-label text-[11px]">Tanggal Lahir</label><input type="date" name="tgl_lhr" id="g-tgl" class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-mono text-[12px]"></div>
            <div><label class="block font-label text-[11px]">Status *</label><select name="status" id="g-form-status" class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px]"><option value="Aktif">Aktif</option><option value="Nonaktif">Nonaktif</option></select></div>
            <div class="sm:col-span-2"><label class="block font-label text-[11px]">Alamat Lengkap</label><textarea name="alamat" id="g-alamat" rows="2" class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px]"></textarea></div>

            <div class="sm:col-span-2 flex justify-end gap-2.5 border-t border-light-outline-variant pt-4">
                <button type="button" onclick="closeGuruModal()" class="rounded-md border border-light-outline-variant px-3 py-2 font-label text-[12px]">Batal</button>
                <button type="submit" class="rounded-md bg-light-primary px-3 py-2 font-label text-[12px] text-light-on-primary">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Detail Lengkap Data Guru -->
<div id="modal-detail-guru" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-xl">
        <div class="flex items-center justify-between border-b border-light-outline-variant pb-3">
            <h3 class="font-headline text-[16px] font-semibold">Detail Lengkap Data Guru</h3>
            <button type="button" onclick="closeDetailGuru()" class="rounded p-1 text-light-outline"><span class="material-symbols-outlined text-[20px]">close</span></button>
        </div>
        <div id="detail-guru-body" class="mt-4 space-y-2.5 font-body text-[12px]"></div>
        <div class="mt-5 flex justify-end border-t border-light-outline-variant pt-4">
            <button type="button" onclick="closeDetailGuru()" class="rounded-md bg-light-primary px-3 py-2 font-label text-[12px] text-light-on-primary">Tutup</button>
        </div>
    </div>
</div>

<!-- Modal Import Guru -->
<div id="modal-import-info" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
    <div class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-lg bg-white p-5 shadow-xl">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Import Data Guru</h3>
                <p class="mt-1 font-body text-[12px] text-light-outline">Unggah file Excel/CSV sesuai template. Validasi per baris; jika ada error, import dibatalkan.</p>
            </div>
            <button type="button" onclick="closeImportInfoModal()" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-700"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
        </div>
        <div class="mt-4 rounded-lg border border-emerald-100 bg-emerald-50/60 p-3 font-body text-[12px] text-emerald-900">
            <p class="font-medium">Template & ketentuan</p>
            <ul class="mt-1 list-disc pl-5 text-emerald-800">
                <li>Gunakan template agar header sesuai.</li>
                <li>Kolom wajib: nama, jk (Laki-laki/Perempuan), status (Aktif/Nonaktif).</li>
                <li>Kolom opsional: nip, telepon, tempat_lahir, tgl_lahir (YYYY-MM-DD), alamat.</li>
            </ul>
            <a href="{{ route('admin.guru.template') }}" class="mt-2 inline-flex items-center gap-1.5 font-medium text-emerald-700 underline">
                <svg class="h-4 w-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 12L12 16.5m0 0L16.5 12M12 16.5V3"/></svg>
                <span>Unduh template import</span>
            </a>
        </div>

        @if(session('import_errors') && count(session('import_errors')) > 0)
            <div class="mt-4 max-h-44 overflow-y-auto rounded-lg border border-red-200 bg-red-50 p-3 font-body text-[12px] text-red-700">
                <p class="font-medium">Rincian error import:</p>
                <ul class="mt-1.5 list-disc space-y-1 pl-5">
                    @foreach(session('import_errors') as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.guru.import') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-4">
            @csrf
            <div>
                <label class="block font-label text-[12px] text-slate-700">File Excel/CSV</label>
                <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] file:mr-3 file:rounded-md file:border-0 file:bg-emerald-50 file:px-3 file:py-1.5 file:text-emerald-700">
                <p class="mt-1 font-body text-[12px] text-slate-500">Maks. 5 MB. Format: .xlsx, .xls, .csv.</p>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeImportInfoModal()" class="rounded-lg border border-slate-300 px-3 py-2 font-label text-[12px] text-slate-700 hover:bg-slate-50">Batal</button>
                <button type="submit" class="rounded-lg bg-emerald-700 px-3 py-2 font-label text-[12px] text-white hover:bg-emerald-800">Proses Import</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openGuruModal(data = null) {
        const modal = document.getElementById('modal-guru');
        const form = document.getElementById('form-guru');
        const title = document.getElementById('modal-guru-title');
        const methodInput = document.getElementById('form-method');

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        if (data && data.id) {
            title.textContent = 'Edit Data Guru';
            form.action = `/admin/guru/${data.id}`;
            methodInput.value = 'PUT';

            document.getElementById('g-nip').value = data.nip || '';
            document.getElementById('g-nama').value = data.nama || '';
            document.getElementById('g-form-jk').value = data.jk || 'Laki-laki';
            document.getElementById('g-telp').value = data.telepon || '';
            document.getElementById('g-tempat').value = data.tempat_Lahir || data.tempat_lahir || '';
            document.getElementById('g-tgl').value = (data.tgl_lhr || '').toString().slice(0, 10);
            document.getElementById('g-form-status').value = data.status || 'Aktif';
            document.getElementById('g-alamat').value = data.alamat || '';
        } else {
            title.textContent = 'Tambah Data Guru';
            form.action = "{{ route('admin.guru.store') }}";
            methodInput.value = 'POST';
            form.reset();
        }
    }

    function closeGuruModal() {
        const modal = document.getElementById('modal-guru');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function detailGuru(data) {
        const modal = document.getElementById('modal-detail-guru');
        const body = document.getElementById('detail-guru-body');

        body.innerHTML = `
            <div class="grid grid-cols-3 gap-2 border-b border-light-outline-variant pb-2"><span class="text-light-outline">NIP</span><span class="col-span-2 font-mono">${data.nip || '-'}</span></div>
            <div class="grid grid-cols-3 gap-2 border-b border-light-outline-variant pb-2"><span class="text-light-outline">Nama Lengkap</span><span class="col-span-2 font-semibold">${data.nama}</span></div>
            <div class="grid grid-cols-3 gap-2 border-b border-light-outline-variant pb-2"><span class="text-light-outline">Jenis Kelamin</span><span class="col-span-2">${data.jk}</span></div>
            <div class="grid grid-cols-3 gap-2 border-b border-light-outline-variant pb-2"><span class="text-light-outline">Tempat, Tgl Lahir</span><span class="col-span-2">${(data.tempat_Lahir || data.tempat_lahir || '-')}, ${(data.tgl_lhr ? String(data.tgl_lhr).slice(0,10) : '-')}</span></div>
            <div class="grid grid-cols-3 gap-2 border-b border-light-outline-variant pb-2"><span class="text-light-outline">Nomor Telepon</span><span class="col-span-2 font-mono">${data.telepon || '-'}</span></div>
            <div class="grid grid-cols-3 gap-2 border-b border-light-outline-variant pb-2"><span class="text-light-outline">Alamat Lengkap</span><span class="col-span-2">${data.alamat || '-'}</span></div>
            <div class="grid grid-cols-3 gap-2"><span class="text-light-outline">Status</span><span class="col-span-2">${data.status}</span></div>
        `;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDetailGuru() {
        const modal = document.getElementById('modal-detail-guru');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function initGuruSearch() {
        const searchInput = document.getElementById('g-search');
        function filterTable() {
            if (!searchInput) return;
            const query = searchInput.value.toLowerCase();

            const rows = document.querySelectorAll('#guru-tbody tr');
            rows.forEach(row => {
                if (!row.dataset.jk) return;
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        }

        if (searchInput) searchInput.addEventListener('input', filterTable);

        @if((session('import_errors') && count(session('import_errors')) > 0) || $errors->has('file'))
            openImportInfoModal();
        @endif
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initGuruSearch);
    } else {
        initGuruSearch();
    }

    function openImportInfoModal() {
        const modal = document.getElementById('modal-import-info');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    function closeImportInfoModal() {
        const modal = document.getElementById('modal-import-info');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    function exportGuru(format) {
        const params = new URLSearchParams();
        const q = document.getElementById('g-search').value.trim();
        if (q) params.set('q', q);
        const base = format === 'pdf' ? "{{ route('admin.guru.export.pdf') }}" : "{{ route('admin.guru.export.excel') }}";
        window.location.href = base + (params.toString() ? '?' + params.toString() : '');
    }
</script>
@endpush