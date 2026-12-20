@extends('layouts.admin.admin')

@section('title', 'Data Guru — SIKELA v2.0')

@section('content')
    <main class="flex-1 space-y-4 px-4 py-4 pb-16 sm:px-5 lg:px-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div class="min-w-0 flex-1">
                <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
                    <span>/</span><span>Data Master</span><span>/</span><span class="text-light-primary">Data Guru</span>
                </nav>
                <h2 class="mt-1 font-headline text-[18px] font-semibold text-light-on-surface">Data Guru</h2>
                <p class="font-body text-[12px] text-light-outline">Kelola data master identitas guru sekolah. Klik ikon mata
                    untuk melihat biodata lengkap guru.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2 lg:shrink-0">
                <button type="button" onclick="openImportInfoModal()"
                    class="inline-flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 font-label text-[12px] text-emerald-800 shadow-sm transition hover:bg-emerald-100">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                    </svg>
                    <span>Import</span>
                </button>
                <button type="button" onclick="exportGuru('excel')"
                    class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
                    <svg class="h-4 w-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 12L12 16.5m0 0L16.5 12M12 16.5V3" />
                    </svg>
                    <span>Export Excel</span>
                </button>
                <button type="button" onclick="exportGuru('pdf')"
                    class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
                    <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                    <span>Export PDF</span>
                </button>
                <button type="button" onclick="openGuruModal()"
                    class="inline-flex items-center gap-2 rounded-lg bg-emerald-700 px-3 py-2 font-label text-[12px] text-white shadow-sm shadow-emerald-900/10 transition hover:bg-emerald-800">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Data Guru</span>
                </button>
            </div>
        </div>


        <!-- Ringkasan Data Guru -->
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-3" aria-label="Ringkasan Data Guru">
            <article
                class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 transition-colors hover:border-light-primary/40">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p class="font-label text-[12px] text-light-outline">Total Guru</p>
                        <p id="stat-total-guru"
                            class="mt-2 font-headline text-[16px] font-semibold text-light-on-surface tabular-nums">
                            {{ $guru->count() }}</p>
                    </div>
                    <div
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">badge</span>
                    </div>
                </div>
                <p class="mt-3 font-body text-[12px] text-light-outline">Seluruh data identitas guru</p>
            </article>
            <article
                class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 transition-colors hover:border-light-primary/40">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p class="font-label text-[12px] text-light-outline">Guru Aktif</p>
                        <p id="stat-aktif-guru"
                            class="mt-2 font-headline text-[16px] font-semibold text-light-on-surface tabular-nums">
                            {{ $guru->where('status', 'Aktif')->count() }}</p>
                    </div>
                    <div
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">verified_user</span>
                    </div>
                </div>
                <p class="mt-3 font-body text-[12px] text-light-outline">Berstatus aktif di sekolah</p>
            </article>
            <article
                class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 transition-colors hover:border-light-primary/40">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p class="font-label text-[12px] text-light-outline">Guru Nonaktif</p>
                        <p id="stat-nonaktif-guru"
                            class="mt-2 font-headline text-[16px] font-semibold text-light-on-surface tabular-nums">
                            {{ $guru->where('status', 'Nonaktif')->count() }}</p>
                    </div>
                    <div
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person_off</span>
                    </div>
                </div>
                <p class="mt-3 font-body text-[12px] text-light-outline">Arsip data guru nonaktif</p>
            </article>
        </section>

        <!-- Tabel dan Filter -->
        <section class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
            <div class="border-b border-light-outline-variant px-4 py-3">
                <div>
                    <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Daftar Guru</h3>
                    <p class="mt-0.5 font-body text-[12px] text-light-outline">Pantau data guru, NIP, dan tahun ajaran.</p>
                </div>

                <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:items-center">
                        <div class="relative flex h-10 w-full items-center sm:w-72">
                            <span
                                class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                                <svg class="block h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input type="text" id="g-search" placeholder="Cari nama guru atau NIP..."
                                style="margin: 0;"
                                class="h-10 w-full rounded-lg border border-slate-300 bg-white py-0 pl-9 pr-3 font-body text-[12px] leading-normal text-slate-700 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        </div>

                        <form method="GET" action="{{ route('admin.guru.index') }}" style="margin: 0;"
                            class="flex h-10 w-full items-center sm:w-52">
                            <select name="tahun_ajaran_id" onchange="this.form.submit()" style="margin: 0;"
                                class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 py-0 pr-8 font-body text-[12px] leading-normal text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                                @foreach ($tahunAjarans ?? collect() as $ta)
                                    <option value="{{ $ta->id }}" @selected((int) ($selectedTahunAjaranId ?? 0) === (int) $ta->id)>
                                        {{ $ta->tahun }}{{ $ta->is_active ? ' (Aktif)' : '' }}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>

                    <div class="flex h-10 shrink-0 items-center gap-3">
                        <span
                            class="inline-flex h-10 items-center whitespace-nowrap font-body text-[12px] leading-none text-light-outline">
                            <strong id="guru-selected-count"
                                class="mr-1 font-medium tabular-nums text-light-on-surface">0</strong> data dipilih
                        </span>

                        <form id="form-bulk-delete-guru" method="POST" action="{{ route('admin.guru.bulk-destroy') }}"
                            onsubmit="return confirmBulkDeleteGuru(event)" style="margin: 0;"
                            class="flex h-10 shrink-0 items-center">
                            @csrf
                            @method('DELETE')
                            <div id="guru-bulk-ids"></div>
                            <button type="submit" id="btn-bulk-delete-guru" disabled style="margin: 0;"
                                class="inline-flex h-10 shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-red-200 bg-white px-3 font-label text-[12px] leading-none text-red-700 shadow-sm transition hover:bg-red-50 disabled:cursor-not-allowed disabled:opacity-50">
                                <svg class="block h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                </svg>
                                <span>Hapus Terpilih</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[740px] border-collapse text-left">
                    <thead>
                        <tr
                            class="border-b border-light-outline-variant bg-light-surface-container-low/60 font-label text-[11px] uppercase tracking-wider text-light-outline">
                            <th class="px-3 py-3 w-10"><input type="checkbox" id="select-all-guru"
                                    class="h-4 w-4 rounded border-slate-300 text-emerald-700"></th>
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
                            <tr class="hover:bg-light-surface-container-low/40" data-jk="{{ $g->jk }}"
                                data-status="{{ $g->status }}">
                                <td class="px-3 py-3"><input type="checkbox" name="ids[]" value="{{ $g->id }}"
                                        class="row-check-guru h-4 w-4 rounded border-slate-300 text-emerald-700"
                                        aria-label="Pilih {{ $g->nama }}"></td>
                                <td class="px-3 py-3 tabular-nums text-light-outline">{{ $index + 1 }}</td>
                                <td class="px-3 py-3 font-mono text-[12px]">{{ $g->nip ?? '-' }}</td>
                                <td class="px-3 py-3 font-medium">{{ $g->nama }}</td>
                                <td class="px-3 py-3">{{ $g->jk }}</td>
                                <td class="px-3 py-3 font-mono text-[12px]">{{ $g->telepon ?? '-' }}</td>
                                <td class="px-3 py-3">
                                    <span
                                        class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-0.5 font-label text-[11px] {{ $g->status == 'Aktif' ? 'bg-success-surface text-on-success-surface' : 'bg-light-error-container text-light-on-error-container' }}">
                                        {{ $g->status }}
                                    </span>
                                </td>
                                <td class="px-3 py-3 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button type="button" onclick="detailGuru({{ json_encode($g) }})"
                                            title="Lihat biodata lengkap guru"
                                            aria-label="Lihat biodata lengkap {{ $g->nama }}" class="admin-action">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                        </button>
                                        <button type="button" onclick="openGuruModal({{ json_encode($g) }})"
                                            title="Edit data guru" aria-label="Edit data guru {{ $g->nama }}"
                                            class="admin-action">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                            </svg>
                                        </button>
                                        <form action="{{ route('admin.guru.destroy', $g->id) }}" method="POST"
                                            class="inline-flex"
                                            data-admin-confirm="Yakin ingin menghapus data guru ini? Data yang dihapus tidak dapat dikembalikan."
                                            data-admin-confirm-title="Hapus Data Guru"
                                            data-admin-confirm-label="Ya, Hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus data guru"
                                                aria-label="Hapus data guru {{ $g->nama }}"
                                                class="admin-action admin-action--danger">
                                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                    stroke-width="1.8" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-10 text-center font-label text-[13px] text-light-on-surface">
                                    Tidak ada data guru ditemukan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div
                class="flex flex-col gap-3 border-t border-light-outline-variant px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex flex-wrap items-center gap-3">
                    <p id="guru-page-info" class="font-body text-[12px] text-light-outline">Menampilkan 0-0 dari 0 data.</p>
                    <label class="inline-flex items-center gap-2 font-body text-[12px] text-light-outline">
                        <span>Tampilkan</span>
                        <span class="relative inline-flex shrink-0 items-center">
                            <select id="guru-per-page"
                                class="min-w-[4.25rem] appearance-none rounded-lg border border-slate-300 bg-white py-1.5 pl-2.5 pr-8 font-body text-[12px] leading-5 text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                                <option value="10" selected>10</option>
                                <option value="15">15</option>
                                <option value="25">25</option>
                            </select>
                            <svg class="pointer-events-none absolute right-2 h-3.5 w-3.5 text-slate-500" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                        <span>data</span>
                    </label>
                </div>
                <nav id="guru-pagination" class="flex flex-wrap items-center gap-2" aria-label="Paginasi data guru">
                </nav>
            </div>
        </section>
    </main>

    <!-- Modal Tambah/Edit Guru -->
    <div id="modal-guru" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div
            class="w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-xl">
            <div class="flex items-center justify-between border-b border-light-outline-variant pb-3">
                <h3 id="modal-guru-title" class="font-headline text-[16px] font-semibold">Tambah Data Guru</h3>
                <button type="button" onclick="closeGuruModal()" class="rounded p-1 text-light-outline"><span
                        class="material-symbols-outlined text-[20px]">close</span></button>
            </div>

            <form id="form-guru" method="POST" action="{{ route('admin.guru.store') }}"
                class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">
                <input type="hidden" id="g-id">

                <div><label class="block font-label text-[11px]">NIP (Opsional)</label><input type="text"
                        name="nip" id="g-nip"
                        class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-mono text-[12px] focus:border-light-primary focus:outline-none">
                </div>
                <div><label class="block font-label text-[11px]">Nama Lengkap *</label><input type="text"
                        name="nama" id="g-nama" required
                        class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px] focus:border-light-primary focus:outline-none">
                </div>
                <div><label class="block font-label text-[11px]">Jenis Kelamin *</label><select name="jk"
                        id="g-form-jk"
                        class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px]">
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select></div>
                <div><label class="block font-label text-[11px]">Nomor Telepon</label><input type="tel"
                        name="telepon" id="g-telp"
                        class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-mono text-[12px]">
                </div>
                <div><label class="block font-label text-[11px]">Tempat Lahir</label><input type="text"
                        name="tempat_lahir" id="g-tempat"
                        class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px]">
                </div>
                <div><label class="block font-label text-[11px]">Tanggal Lahir</label><input type="date"
                        name="tgl_lhr" id="g-tgl"
                        class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-mono text-[12px]">
                </div>
                <div><label class="block font-label text-[11px]">Status *</label><select name="status"
                        id="g-form-status"
                        class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px]">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select></div>
                <div class="sm:col-span-2"><label class="block font-label text-[11px]">Alamat Lengkap</label>
                    <textarea name="alamat" id="g-alamat" rows="2"
                        class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px]"></textarea>
                </div>

                <div class="sm:col-span-2 flex justify-end gap-2.5 border-t border-light-outline-variant pt-4">
                    <button type="button" onclick="closeGuruModal()"
                        class="rounded-md border border-light-outline-variant px-3 py-2 font-label text-[12px]">Batal</button>
                    <button type="submit"
                        class="rounded-md bg-light-primary px-3 py-2 font-label text-[12px] text-light-on-primary">Simpan
                        Data</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Detail Lengkap Data Guru -->
    <div id="modal-detail-guru" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div
            class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-xl">
            <div class="flex items-center justify-between border-b border-light-outline-variant pb-3">
                <h3 class="font-headline text-[16px] font-semibold">Detail Lengkap Data Guru</h3>
                <button type="button" onclick="closeDetailGuru()" class="rounded p-1 text-light-outline"><span
                        class="material-symbols-outlined text-[20px]">close</span></button>
            </div>
            <div id="detail-guru-body" class="mt-4 space-y-2.5 font-body text-[12px]"></div>
            <div class="mt-5 flex justify-end border-t border-light-outline-variant pt-4">
                <button type="button" onclick="closeDetailGuru()"
                    class="rounded-md bg-light-primary px-3 py-2 font-label text-[12px] text-light-on-primary">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Modal Import Guru -->
    <div id="modal-import-info" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
        <div class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-lg bg-white p-5 shadow-xl">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Import Data Guru</h3>
                    <p class="mt-1 font-body text-[12px] text-light-outline">Unggah file Excel/CSV sesuai template.
                        Validasi per baris; jika ada error, import dibatalkan.</p>
                </div>
                <button type="button" onclick="closeImportInfoModal()"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-700"><svg
                        class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg></button>
            </div>
            <div
                class="mt-4 rounded-lg border border-emerald-100 bg-emerald-50/60 p-3 font-body text-[12px] text-emerald-900">
                <p class="font-medium">Template & ketentuan</p>
                <ul class="mt-1 list-disc pl-5 text-emerald-800">
                    <li>Gunakan template agar header sesuai.</li>
                    <li>Kolom wajib: nama, jk (Laki-laki/Perempuan), status (Aktif/Nonaktif).</li>
                    <li>Kolom opsional: nip, telepon, tempat_lahir, tgl_lahir (YYYY-MM-DD), alamat.</li>
                </ul>
                <a href="{{ route('admin.guru.template') }}"
                    class="mt-2 inline-flex items-center gap-1.5 font-medium text-emerald-700 underline">
                    <svg class="h-4 w-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 12L12 16.5m0 0L16.5 12M12 16.5V3" />
                    </svg>
                    <span>Unduh template import</span>
                </a>
            </div>

            @if (session('import_errors') && count(session('import_errors')) > 0)
                <div
                    class="mt-4 max-h-44 overflow-y-auto rounded-lg border border-red-200 bg-red-50 p-3 font-body text-[12px] text-red-700">
                    <p class="font-medium">Rincian error import:</p>
                    <ul class="mt-1.5 list-disc space-y-1 pl-5">
                        @foreach (session('import_errors') as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.guru.import') }}" method="POST" enctype="multipart/form-data"
                class="mt-4 space-y-4">
                @csrf
                <div>
                    <label class="block font-label text-[12px] text-slate-700">File Excel/CSV</label>
                    <input type="file" name="file" accept=".xlsx,.xls,.csv" required
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] file:mr-3 file:rounded-md file:border-0 file:bg-emerald-50 file:px-3 file:py-1.5 file:text-emerald-700">
                    <p class="mt-1 font-body text-[12px] text-slate-500">Maks. 5 MB. Format: .xlsx, .xls, .csv.</p>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeImportInfoModal()"
                        class="rounded-lg border border-slate-300 px-3 py-2 font-label text-[12px] text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit"
                        class="rounded-lg bg-emerald-700 px-3 py-2 font-label text-[12px] text-white hover:bg-emerald-800">Proses
                        Import</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const selectedTahunAjaranIdGuru = @json($selectedTahunAjaranId ?? null);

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

        let guruCurrentPage = 1;
        let guruPerPage = 10;

        function getGuruRows() {
            return Array.from(document.querySelectorAll('.row-check-guru'));
        }

        function getVisibleGuruRows() {
            return getGuruRows().filter((c) => {
                const row = c.closest('tr');
                return row && row.style.display !== 'none';
            });
        }

        function syncGuruBulk() {
            const rows = getVisibleGuruRows();
            const allRows = getGuruRows();
            const checked = allRows.filter(c => c.checked);
            const btn = document.getElementById('btn-bulk-delete-guru');
            const count = document.getElementById('guru-selected-count');
            const all = document.getElementById('select-all-guru');
            if (btn) btn.disabled = checked.length === 0;
            if (count) count.textContent = String(checked.length);
            if (all) {
                all.checked = rows.length > 0 && rows.every(c => c.checked);
                all.indeterminate = rows.some(c => c.checked) && !rows.every(c => c.checked);
            }
        }

        function confirmBulkDeleteGuru(e) {
            const checked = getGuruRows().filter(c => c.checked);
            if (!checked.length) {
                e.preventDefault();
                return false;
            }
            const ok = window.confirm(
                `Hapus ${checked.length} data guru terpilih? Data yang dihapus tidak dapat dikembalikan.`);
            if (!ok) {
                e.preventDefault();
                return false;
            }
            const box = document.getElementById('guru-bulk-ids');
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

        function getGuruMatchedRows() {
            const q = String(document.getElementById('g-search')?.value || '').toLowerCase().trim();
            return Array.from(document.querySelectorAll('#guru-tbody tr')).filter((row) => {
                if (!row.dataset.jk) return false;
                return !q || row.innerText.toLowerCase().includes(q);
            });
        }

        function renderGuruPagination(totalItems, totalPages) {
            const container = document.getElementById('guru-pagination');
            const info = document.getElementById('guru-page-info');
            if (!container || !info) return;
            const start = (guruCurrentPage - 1) * guruPerPage + 1;
            const end = totalItems > 0 ? Math.min(guruCurrentPage * guruPerPage, totalItems) : 0;
            const rangeStart = totalItems > 0 ? start : 0;
            info.textContent = `Menampilkan ${rangeStart}-${end} dari ${totalItems} data.`;
            const pages = [];
            let startPage = Math.max(1, guruCurrentPage - 2);
            let endPage = Math.min(totalPages, startPage + 4);
            startPage = Math.max(1, endPage - 4);
            for (let p = startPage; p <= endPage; p++) pages.push(p);
            const btnBase =
                'inline-flex min-h-9 min-w-9 items-center justify-center rounded-lg border px-3 font-label text-[12px] shadow-sm transition';
            const btnIdle = 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50';
            const btnActive = 'border-emerald-700 bg-emerald-700 text-white shadow-sm';
            const btnDisabled = 'border-slate-200 bg-slate-100 text-slate-400';
            let html =
                `<button type="button" data-page="${guruCurrentPage - 1}" class="${btnBase} ${guruCurrentPage === 1 ? btnDisabled : btnIdle}" aria-label="Halaman sebelumnya" ${guruCurrentPage === 1 ? 'disabled' : ''}>Sebelumnya</button>`;
            if (startPage > 1) {
                html += `<button type="button" data-page="1" class="${btnBase} ${btnIdle}">1</button>`;
                if (startPage > 2) html += `<span class="px-1 font-body text-[12px] text-slate-400">...</span>`;
            }
            pages.forEach((p) => {
                html +=
                    `<button type="button" data-page="${p}" class="${btnBase} ${p === guruCurrentPage ? btnActive : btnIdle}" ${p === guruCurrentPage ? 'aria-current="page" disabled' : ''}>${p}</button>`;
            });
            if (endPage < totalPages) {
                if (endPage < totalPages - 1) html += `<span class="px-1 font-body text-[12px] text-slate-400">...</span>`;
                html +=
                    `<button type="button" data-page="${totalPages}" class="${btnBase} ${btnIdle}">${totalPages}</button>`;
            }
            html +=
                `<button type="button" data-page="${guruCurrentPage + 1}" class="${btnBase} ${guruCurrentPage === totalPages ? btnDisabled : btnIdle}" aria-label="Halaman berikutnya" ${guruCurrentPage === totalPages ? 'disabled' : ''}>Berikutnya</button>`;
            container.innerHTML = html;
        }

        function filterGuruTable(resetPage = false) {
            if (resetPage) guruCurrentPage = 1;
            const allRows = Array.from(document.querySelectorAll('#guru-tbody tr')).filter((row) => row.dataset.jk);
            const matched = getGuruMatchedRows();
            const totalPages = Math.max(1, Math.ceil(matched.length / guruPerPage));
            if (guruCurrentPage > totalPages) guruCurrentPage = totalPages;
            const start = (guruCurrentPage - 1) * guruPerPage;
            const end = start + guruPerPage;
            const visible = new Set(matched.slice(start, end));
            allRows.forEach((row) => {
                row.style.display = visible.has(row) ? '' : 'none';
            });
            renderGuruPagination(matched.length, totalPages);
            syncGuruBulk();
        }

        function initGuruSearch() {
            const searchInput = document.getElementById('g-search');
            if (searchInput) searchInput.addEventListener('input', function() {
                filterGuruTable(true);
            });

            const taSelect = document.querySelector('select[name="tahun_ajaran_id"]');
            if (taSelect) {
                taSelect.addEventListener('change', function() {
                    guruCurrentPage = 1;
                });
            }

            const selectAll = document.getElementById('select-all-guru');
            if (selectAll) selectAll.addEventListener('change', function() {
                getVisibleGuruRows().forEach((c) => {
                    c.checked = selectAll.checked;
                });
                syncGuruBulk();
            });
            document.querySelectorAll('.row-check-guru').forEach(c => c.addEventListener('change', syncGuruBulk));

            const perPageEl = document.getElementById('guru-per-page');
            if (perPageEl) perPageEl.addEventListener('change', function() {
                guruPerPage = Number(this.value) || 10;
                filterGuruTable(true);
            });
            const paginationEl = document.getElementById('guru-pagination');
            if (paginationEl) paginationEl.addEventListener('click', function(e) {
                const btn = e.target.closest('button[data-page]');
                if (!btn) return;
                const page = Number(btn.dataset.page);
                const totalPages = Math.max(1, Math.ceil(getGuruMatchedRows().length / guruPerPage));
                if (Number.isNaN(page) || page < 1 || page > totalPages) return;
                guruCurrentPage = page;
                filterGuruTable(false);
            });

            filterGuruTable(false);

            @if ((session('import_errors') && count(session('import_errors')) > 0) || $errors->has('file'))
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
            const taVal = document.querySelector('select[name="tahun_ajaran_id"]')?.value || selectedTahunAjaranIdGuru;
            if (q) params.set('q', q);
            if (taVal) params.set('tahun_ajaran_id', String(taVal));
            const base = format === 'pdf' ? "{{ route('admin.guru.export.pdf') }}" :
                "{{ route('admin.guru.export.excel') }}";
            window.location.href = base + (params.toString() ? '?' + params.toString() : '');
        }
    </script>
@endpush
