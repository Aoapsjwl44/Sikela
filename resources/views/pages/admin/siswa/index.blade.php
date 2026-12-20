@extends('layouts.admin.admin')

@section('title', 'Data Siswa â€” SIKELA v2.0')

@section('content')
    <div class="space-y-4 pb-4">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div class="flex min-w-0 flex-1 items-start gap-4">
                <div
                    class="mt-1 hidden h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100 sm:flex">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg>
                </div>
                <div>
                    <nav aria-label="Breadcrumb"
                        class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
                        <span>/</span><span>Data Master</span><span>/</span><span class="text-light-primary">Data
                            Siswa</span>
                    </nav>
                    <h2 class="mt-1 font-headline text-[20px] font-semibold leading-7 tracking-tight text-light-on-surface">
                        Data Siswa</h2>
                    <p class="mt-1 font-body text-[12px] text-light-outline">Kelola identitas siswa, penempatan kelas, wali,
                        dan status akademik secara terpusat.</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 lg:shrink-0">
                <button type="button" onclick="openImportInfoModal()"
                    class="inline-flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 font-label text-[12px] text-emerald-800 shadow-sm transition hover:bg-emerald-100">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                    </svg>
                    <span>Import</span>
                </button>
                <button type="button" onclick="exportSiswa('excel')"
                    class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
                    <svg class="h-4 w-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 12L12 16.5m0 0L16.5 12M12 16.5V3" />
                    </svg>
                    <span>Export Excel</span>
                </button>
                <button type="button" onclick="exportSiswa('pdf')"
                    class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
                    <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                    <span>Export PDF</span>
                </button>
                <button type="button" onclick="openSiswaModal()"
                    class="inline-flex items-center gap-2 rounded-lg bg-emerald-700 px-3 py-2 font-label text-[12px] text-white shadow-sm shadow-emerald-900/10 transition hover:bg-emerald-800">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Siswa</span>
                </button>
            </div>
        </div>


        <!-- Kartu Statistik Ringkasan Data Siswa -->
        <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan Data Siswa">
            <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-label text-[12px] text-light-outline">Total Siswa</p>
                        <p id="stat-total-siswa"
                            class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">
                            0</p>
                        <p class="mt-1.5 font-body text-[12px] text-light-outline">Seluruh data siswa tercatat.</p>
                    </div>
                    <div
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-50 text-slate-600 ring-1 ring-slate-200">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg></div>
                </div>
            </article>
            <article class="rounded-lg border border-emerald-200/70 bg-emerald-50/40 p-4 shadow-sm shadow-emerald-100/40">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-label text-[12px] text-emerald-800/80">Siswa Aktif</p>
                        <p id="stat-aktif-siswa"
                            class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-emerald-950 tabular-nums">
                            0</p>
                        <p class="mt-1.5 font-body text-[12px] text-emerald-800/70">Siswa dengan status aktif.</p>
                    </div>
                    <div
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white text-emerald-700 ring-1 ring-emerald-200">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg></div>
                </div>
            </article>
            <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-label text-[12px] text-light-outline">Lulus / Pindah / Nonaktif</p>
                        <p id="stat-nonaktif-siswa"
                            class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">
                            0</p>
                        <p class="mt-1.5 font-body text-[12px] text-light-outline">Siswa di luar status aktif.</p>
                    </div>
                    <div
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-50 text-slate-600 ring-1 ring-slate-200">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 14l6.16-3.422A12.083 12.083 0 0118 20.5c-1.47-.988-3.794-1.72-6-1.972-2.206.252-4.53.984-6 1.972a12.078 12.078 0 01-.16-9.922L12 14z" />
                        </svg></div>
                </div>
            </article>
            <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-label text-[12px] text-light-outline">Kelas Terisi</p>
                        <p id="stat-kelas-siswa"
                            class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">
                            0</p>
                        <p class="mt-1.5 font-body text-[12px] text-light-outline">Kelas dengan siswa aktif.</p>
                    </div>
                    <div
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-50 text-slate-600 ring-1 ring-slate-200">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9-4 9 4-9 4-9-4z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M7 10v4c0 1.657 2.239 3 5 3s5-1.343 5-3v-4" />
                        </svg></div>
                </div>
            </article>
        </section>

        <section class="rounded-lg border border-light-outline-variant bg-white shadow-sm shadow-slate-200/40">
            <div class="border-b border-light-outline-variant px-4 py-3">
                <div>
                    <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Daftar Siswa</h3>
                    <p class="mt-0.5 font-body text-[12px] text-light-outline">Cari siswa berdasarkan NISN, NIS, atau nama
                        siswa. Data mengikuti tahun ajaran yang dipilih/aktif.</p>
                </div>

                <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:items-center">
                        <div class="relative flex h-10 w-full items-center sm:w-72">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                                <svg class="block h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input type="text" id="f-search" placeholder="Cari NISN, NIS, atau nama siswa..."
                                style="margin: 0;"
                                class="h-10 w-full rounded-lg border border-slate-300 bg-white py-0 pl-9 pr-3 font-body text-[12px] leading-normal text-slate-700 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        </div>

                        <form method="GET" action="{{ route('admin.siswa.index') }}" style="margin: 0;"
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
                            <strong id="siswa-selected-count"
                                class="mr-1 font-medium tabular-nums text-light-on-surface">0</strong> data dipilih
                        </span>

                        <form id="form-bulk-delete-siswa" method="POST" action="{{ route('admin.siswa.bulk-destroy') }}"
                            onsubmit="return confirmBulkDeleteSiswa(event)" style="margin: 0;"
                            class="flex h-10 shrink-0 items-center">
                            @csrf
                            @method('DELETE')
                            <div id="siswa-bulk-ids"></div>
                            <button type="submit" id="btn-bulk-delete-siswa" disabled style="margin: 0;"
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

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1320px] border-collapse text-left">
                    <thead>
                        <tr
                            class="border-b border-light-outline-variant bg-slate-50/80 font-label text-[11px] uppercase tracking-[0.06em] text-light-outline">
                            <th class="w-10 px-3 py-2.5"><input type="checkbox" id="select-all-siswa"
                                    class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-500/30"
                                    aria-label="Pilih semua siswa"></th>
                            <th class="px-3 py-2.5">No.</th>
                            <th class="px-3 py-2.5">NISN</th>
                            <th class="px-3 py-2.5">NIS</th>
                            <th class="px-3 py-2.5">Nama Lengkap</th>
                            <th class="px-3 py-2.5">L/P</th>
                            <th class="px-3 py-2.5">Tingkat</th>
                            <th class="px-3 py-2.5">Kelas / Rombel</th>
                            <th class="px-3 py-2.5">Tahun Ajaran</th>
                            <th class="px-3 py-2.5">Status</th>
                            <th class="px-3 py-2.5">Nama Wali</th>
                            <th class="px-3 py-2.5">No. HP Wali</th>
                            <th class="px-3 py-2.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="siswa-tbody" class="divide-y divide-light-outline-variant font-body text-[12px]"></tbody>
                </table>
            </div>

            <div id="siswa-empty" class="hidden px-4 py-10 text-center">
                <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg></div>
                <p class="mt-4 font-label text-[13px] text-light-on-surface">Tidak ada data siswa ditemukan</p>
                <p class="mt-1 font-body text-[12px] text-light-outline">Coba ubah kata kunci pencarian.</p>
            </div>

            <div
                class="flex flex-col gap-3 border-t border-light-outline-variant px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex flex-wrap items-center gap-3">
                    <p id="siswa-page-info" class="font-body text-[12px] text-light-outline">Menampilkan 0 data.</p>
                    <label class="inline-flex items-center gap-2 font-body text-[12px] text-light-outline">
                        <span>Tampilkan</span>
                        <span class="relative inline-flex shrink-0 items-center">
                            <select id="siswa-per-page"
                                class="min-w-[4.25rem] appearance-none rounded-md border border-slate-300 bg-white py-1.5 pl-2.5 pr-8 font-body text-[12px] leading-5 text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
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
                <nav id="siswa-pagination" class="flex flex-wrap items-center gap-1.5" aria-label="Paginasi data siswa">
                </nav>
            </div>
        </section>
    </div>

    <!-- Modal Tambah/Edit Siswa -->
    <div id="modal-siswa" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div
            class="w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-xl">
            <div class="flex items-center justify-between border-b border-light-outline-variant pb-3">
                <h3 id="modal-siswa-title" class="font-headline text-[16px] font-semibold">Tambah Data Siswa</h3>
                <button type="button" onclick="closeSiswaModal()" class="rounded p-1 text-light-outline"><span
                        class="material-symbols-outlined text-[20px]">close</span></button>
            </div>

            <form id="form-siswa" action="{{ route('admin.siswa.store') }}" method="POST"
                class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">
                <input type="hidden" id="s-id">

                <div><label class="block font-label text-[11px]">NISN (10 Digit) *</label><input type="text"
                        name="NISN" id="s-nisn" maxlength="10" required
                        class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-mono text-[12px]">
                </div>
                <div><label class="block font-label text-[11px]">NIS *</label><input type="text" name="NIS"
                        id="s-nis" required
                        class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-mono text-[12px]">
                </div>
                <div class="sm:col-span-2"><label class="block font-label text-[11px]">Nama Lengkap *</label><input
                        type="text" name="nama_lengkap" id="s-nama" required
                        class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px]">
                </div>
                <div><label class="block font-label text-[11px]">Username Login (otomatis = NISN) *</label><input
                        type="text" name="username" id="s-username" required readonly
                        class="mt-1 w-full rounded-md border border-light-outline-variant bg-slate-50 px-3 py-2 font-body text-[12px] text-slate-600">
                </div>
                <div><label class="block font-label text-[11px]">Tanggal Lahir (password = YYYY-MM-DD) *</label><input
                        type="date" name="tanggal_lahir" id="s-tanggal-lahir" required
                        class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-mono text-[12px]">
                </div>
                <div><label class="block font-label text-[11px]">Jenis Kelamin *</label><select name="jenis_kelamin"
                        id="s-jk"
                        class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px]">
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select></div>
                @if ($showTingkatColumn ?? false)
                    <div>
                        <label class="block font-label text-[11px]">Tingkat Kelas *</label>
                        <input type="hidden" name="tingkat_id" id="s-tingkat-id">
                        <select id="s-tingkat" required
                            class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px]"></select>
                    </div>
                    <div><label class="block font-label text-[11px]">Kelas *</label><select name="kelas_id"
                            id="s-kelas" required
                            class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px]"></select>
                    </div>
                @else
                    <input type="hidden" name="tingkat_id" id="s-tingkat-id" value="">
                    <input type="hidden" id="s-tingkat" value="">
                    <div class="sm:col-span-2">
                        <label class="block font-label text-[11px]">Kelas *</label>
                        <select name="kelas_id" id="s-kelas" required
                            class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px]"></select>
                        <p class="mt-1 font-body text-[11px] text-light-outline">Nama kelas ditampilkan tanpa awalan
                            tingkat (contoh: PPLG 1). Tingkat diambil dari data kelas.</p>
                    </div>
                @endif
                <div><label class="block font-label text-[11px]">Tahun Masuk *</label><input type="number"
                        name="tahun_masuk" id="s-tahun" value="{{ date('Y') }}"
                        class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-mono text-[12px]">
                </div>
                <div><label class="block font-label text-[11px]">Status Siswa *</label><select name="status"
                        id="s-status"
                        class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px]">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                        <option value="Lulus">Lulus</option>
                        <option value="Pindah">Pindah</option>
                    </select></div>
                <div><label class="block font-label text-[11px]">Nama Wali *</label><input type="text"
                        name="nama_wali" id="s-wali" required
                        class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px]">
                </div>
                <div><label class="block font-label text-[11px]">No HP Wali</label><input type="tel"
                        name="no_hp_wali" id="s-hp-wali"
                        class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-mono text-[12px]">
                </div>
                <div><label class="block font-label text-[11px]">Kategori Keringanan</label><input type="text"
                        name="kategori_keringanan" id="s-keringanan" value="Reguler"
                        class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px]">
                </div>

                <div class="sm:col-span-2 flex justify-end gap-2.5 border-t border-light-outline-variant pt-4">
                    <button type="button" onclick="closeSiswaModal()"
                        class="rounded-md border border-light-outline-variant px-3 py-2 font-label text-[12px]">Batal</button>
                    <button type="submit"
                        class="rounded-md bg-light-primary px-3 py-2 font-label text-[12px] text-light-on-primary">Simpan
                        Data</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Detail Siswa -->
    <div id="modal-detail-siswa" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div
            class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-xl">
            <div class="flex items-center justify-between border-b border-light-outline-variant pb-3">
                <h3 class="font-headline text-[16px] font-semibold">Detail Identitas Siswa</h3>
                <button type="button" onclick="closeDetailSiswa()" class="rounded p-1 text-light-outline"><span
                        class="material-symbols-outlined text-[20px]">close</span></button>
            </div>
            <div id="detail-siswa-body" class="mt-4 space-y-2.5 font-body text-[12px]"></div>
            <div class="mt-5 flex justify-end border-t border-light-outline-variant pt-4">
                <button type="button" onclick="closeDetailSiswa()"
                    class="rounded-md bg-light-primary px-3 py-2 font-label text-[12px] text-light-on-primary">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Modal Import Siswa -->
    <div id="modal-import-info" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
        <div class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-lg bg-white p-5 shadow-xl">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Import Data Siswa</h3>
                    <p class="mt-1 font-body text-[12px] text-light-outline">Unggah file Excel/CSV sesuai template. Data
                        divalidasi per baris; jika ada error, import dibatalkan.</p>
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
                    <li>Kolom wajib: nisn, nis, nama_lengkap, tanggal_lahir, jenis_kelamin, nama_kelas, nama_tingkat,
                        tahun_masuk, nama_wali, status.</li>
                    <li>Format tanggal lahir: <span class="font-mono">YYYY-MM-DD</span> (contoh: 2009-08-17). Username akun
                        otomatis = NISN, password awal = tanggal lahir.</li>
                    <li>Nama kelas/tingkat harus sudah ada di Data Master.</li>
                </ul>
                <a href="{{ route('admin.siswa.template') }}"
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

            <form action="{{ route('admin.siswa.import') }}" method="POST" enctype="multipart/form-data"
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
        const siswasData = @json($siswas);
        const kelasData = @json($kelas);
        const tingkatData = @json($tingkatKelas ?? []);

        let currentPage = 1;
        let perPage = 10;

        function esc(val) {
            return String(val ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function getTingkatLabel(t) {
            return t?.nama_tingkat ?? t?.tingkat_kelas ?? t?.nama ?? '';
        }

        function getKelasLabel(k) {
            return k?.nama_kelas ?? k?.nama ?? '';
        }

        function normalizeText(val) {
            return String(val ?? '').trim().toLowerCase();
        }

        function getUniqueTingkatLevels() {
            const seen = new Set();
            const levels = [];

            tingkatData.forEach((t) => {
                const label = String(getTingkatLabel(t)).trim();
                const key = normalizeText(label);
                if (!label || seen.has(key)) return;
                seen.add(key);
                levels.push(label);
            });

            const order = {
                x: 1,
                xi: 2,
                xii: 3
            };
            levels.sort((a, b) => {
                const aa = order[normalizeText(a)] ?? 99;
                const bb = order[normalizeText(b)] ?? 99;
                if (aa !== bb) return aa - bb;
                return a.localeCompare(b, 'id');
            });

            return levels;
        }

        function resolveTingkatRecord(levelName) {
            const level = normalizeText(levelName);
            if (!level) return null;

            return tingkatData.find(t => normalizeText(getTingkatLabel(t)) === level) || null;
        }

        function syncHiddenTingkatId() {
            const hidden = document.getElementById('s-tingkat-id');
            const tingkatSelect = document.getElementById('s-tingkat');
            const kelasSelect = document.getElementById('s-kelas');
            if (!hidden) return;

            const kelasId = kelasSelect ? String(kelasSelect.value ?? '') : '';
            const selectedKelas = kelasData.find(k => String(k.id) === String(kelasId));
            let level = tingkatSelect ? String(tingkatSelect.value ?? '').trim() : '';

            if (!level && selectedKelas) {
                level = String(selectedKelas.tingkat_kelas ?? '').trim();
                if (tingkatSelect && tingkatSelect.tagName !== 'SELECT') {
                    tingkatSelect.value = level;
                }
            }

            const record = resolveTingkatRecord(level);

            // Simpan ID record tingkat_kelas yang sesuai tingkat (X/XI/XII).
            hidden.value = record ? String(record.id) : '';
        }

        function populateKelasOptions(selectedLevel = '', selectedKelasId = '') {
            const tingkatSelect = document.getElementById('s-tingkat');
            const kelasSelect = document.getElementById('s-kelas');
            if (!tingkatSelect || !kelasSelect) return;

            const level = normalizeText(selectedLevel !== '' && selectedLevel !== null && selectedLevel !== undefined ?
                selectedLevel :
                tingkatSelect.value);

            const filteredKelas = level ?
                kelasData.filter(k => normalizeText(k.tingkat_kelas) === level) :
                kelasData;

            const listToRender = filteredKelas.length > 0 ? filteredKelas : kelasData;

            kelasSelect.innerHTML =
                '<option value="">-- Pilih Kelas --</option>' +
                listToRender.map(k => `<option value="${k.id}">${esc(getKelasLabel(k))}</option>`).join('');

            if (selectedKelasId !== '' && selectedKelasId !== null && selectedKelasId !== undefined && String(
                    selectedKelasId) !== '') {
                kelasSelect.value = String(selectedKelasId);
            }

            syncHiddenTingkatId();
        }

        function populateSelects(selectedTingkatId = '', selectedKelasId = '') {
            const tingkatSelect = document.getElementById('s-tingkat');
            const hidden = document.getElementById('s-tingkat-id');

            const selectedTingkatRecord = tingkatData.find(t => String(t.id) === String(selectedTingkatId));
            const selectedKelas = kelasData.find(k => String(k.id) === String(selectedKelasId));
            const selectedLevel = selectedTingkatRecord ?
                String(getTingkatLabel(selectedTingkatRecord)).trim() :
                String(selectedKelas?.tingkat_kelas ?? '').trim();

            if (tingkatSelect && tingkatSelect.tagName === 'SELECT') {
                const levels = getUniqueTingkatLevels();
                tingkatSelect.innerHTML =
                    '<option value="">-- Pilih Tingkat --</option>' +
                    levels.map(level => `<option value="${esc(level)}">${esc(level)}</option>`).join('');

                if (selectedLevel) {
                    tingkatSelect.value = selectedLevel;
                }
            } else if (tingkatSelect) {
                tingkatSelect.value = selectedLevel;
            }

            if (hidden) {
                hidden.value = selectedTingkatId !== '' && selectedTingkatId !== null && selectedTingkatId !== undefined ?
                    String(selectedTingkatId) :
                    '';
            }

            populateKelasOptions(selectedLevel, selectedKelasId);
        }

        function getFilteredSiswa() {
            const q = document.getElementById('f-search').value.trim().toLowerCase();

            return siswasData.filter(s => !q ||
                String(s.nama_lengkap ?? '').toLowerCase().includes(q) ||
                String(s.NISN ?? '').toLowerCase().includes(q) ||
                String(s.NIS ?? '').toLowerCase().includes(q)
            );
        }

        function statusBadge(status) {
            const map = {
                'Aktif': 'bg-success-surface text-on-success-surface',
                'Lulus': 'bg-light-surface-container-high text-light-on-surface',
                'Pindah': 'bg-warning-surface text-on-warning-surface',
                'Nonaktif': 'bg-light-error-container text-light-on-error-container'
            };
            return `<span class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-0.5 font-label text-[11px] ${map[status] || 'bg-light-surface-container-high text-light-on-surface'}">${esc(status)}</span>`;
        }

        function renderSiswaPagination(totalItems, totalPages) {
            const container = document.getElementById('siswa-pagination');
            const info = document.getElementById('siswa-page-info');
            if (!container || !info) return;

            if (totalItems === 0) {
                info.textContent = 'Menampilkan 0 data.';
                container.innerHTML = '';
                return;
            }

            const start = (currentPage - 1) * perPage + 1;
            const end = Math.min(currentPage * perPage, totalItems);
            info.textContent = `Menampilkan ${start}-${end} dari ${totalItems} data.`;

            if (totalPages <= 1) {
                container.innerHTML = '';
                return;
            }

            const pages = [];
            const maxVisible = 5;
            let startPage = Math.max(1, currentPage - Math.floor(maxVisible / 2));
            let endPage = Math.min(totalPages, startPage + maxVisible - 1);
            startPage = Math.max(1, endPage - maxVisible + 1);
            for (let p = startPage; p <= endPage; p++) pages.push(p);

            const btnBase =
                'inline-flex min-w-9 items-center justify-center rounded-md border px-2.5 py-1.5 font-label text-[12px] transition';
            const btnIdle = 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50';
            const btnActive = 'border-emerald-700 bg-emerald-700 text-white shadow-sm';
            const btnDisabled = 'pointer-events-none border-slate-200 bg-slate-100 text-slate-400';

            let html =
                `<button type="button" data-page="${currentPage - 1}" class="${btnBase} ${currentPage === 1 ? btnDisabled : btnIdle}" aria-label="Halaman sebelumnya">Sebelumnya</button>`;
            if (startPage > 1) {
                html += `<button type="button" data-page="1" class="${btnBase} ${btnIdle}">1</button>`;
                if (startPage > 2) html += `<span class="px-1 font-body text-[12px] text-slate-400">...</span>`;
            }
            pages.forEach((p) => {
                html +=
                    `<button type="button" data-page="${p}" class="${btnBase} ${p === currentPage ? btnActive : btnIdle}" aria-label="Halaman ${p}">${p}</button>`;
            });
            if (endPage < totalPages) {
                if (endPage < totalPages - 1) html += `<span class="px-1 font-body text-[12px] text-slate-400">...</span>`;
                html +=
                    `<button type="button" data-page="${totalPages}" class="${btnBase} ${btnIdle}">${totalPages}</button>`;
            }
            html +=
                `<button type="button" data-page="${currentPage + 1}" class="${btnBase} ${currentPage === totalPages ? btnDisabled : btnIdle}" aria-label="Halaman berikutnya">Berikutnya</button>`;

            container.innerHTML = html;
        }

        function renderSiswa() {
            document.getElementById('stat-total-siswa').textContent = siswasData.length;
            document.getElementById('stat-aktif-siswa').textContent = siswasData.filter(s => s.status === 'Aktif').length;
            document.getElementById('stat-nonaktif-siswa').textContent = siswasData.filter(s => s.status !== 'Aktif')
            .length;
            document.getElementById('stat-kelas-siswa').textContent = new Set(siswasData.filter(s => s.status === 'Aktif')
                .map(s => s.kelas_id)).size + ' Kelas';

            const filtered = getFilteredSiswa();
            const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));
            if (currentPage > totalPages) currentPage = totalPages;
            const start = (currentPage - 1) * perPage;
            const pageRows = filtered.slice(start, start + perPage);

            const tbody = document.getElementById('siswa-tbody');
            const empty = document.getElementById('siswa-empty');

            if (!pageRows.length) {
                tbody.innerHTML = '';
                empty.classList.remove('hidden');
            } else {
                empty.classList.add('hidden');
                tbody.innerHTML = pageRows.map((s, idx) => {
                    const kls = kelasData.find(k => k.id === s.kelas_id);
                    const tingkat = (s.tingkat && s.tingkat.nama_tingkat) ? s.tingkat.nama_tingkat : (kls ? (kls.tingkat_kelas || '-') : '-');
                    const rombel = kls ? (kls.nama_kelas || '-') : '-';
                    const ta = (s.tahun_ajaran && s.tahun_ajaran.tahun) ? s.tahun_ajaran.tahun : ((kls && kls.tahun_ajaran && kls.tahun_ajaran.tahun) ? kls.tahun_ajaran.tahun : (kls ? (kls.tahun_ajaran || '-') : '-'));
                    return `<tr class="hover:bg-light-surface-container-low/40">
            <td class="px-3 py-3"><input type="checkbox" name="ids[]" value="${s.id}" class="row-check-siswa h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-500/30" aria-label="Pilih ${esc(s.nama_lengkap)}"></td>
            <td class="px-3 py-3 tabular-nums text-light-outline">${start + idx + 1}</td>
            <td class="px-3 py-3 font-mono text-[12px]">${esc(s.NISN)}</td>
            <td class="px-3 py-3 font-mono text-[12px]">${esc(s.NIS)}</td>
            <td class="px-3 py-3 font-medium text-light-on-surface">${esc(s.nama_lengkap)}</td>
            <td class="px-3 py-3">${esc(s.jenis_kelamin)}</td>
            <td class="px-3 py-3"><span class="inline-flex rounded-md bg-slate-100 px-2.5 py-1 font-label text-[11px] text-slate-700 ring-1 ring-slate-200">${esc(tingkat)}</span></td>
            <td class="px-3 py-3 font-medium text-light-on-surface">${esc(rombel)}</td>
            <td class="px-3 py-3 text-light-outline">${esc(ta)}</td>
            <td class="px-3 py-3">${statusBadge(s.status)}</td>
            <td class="px-3 py-3">${esc(s.nama_wali || '-')}</td>
            <td class="px-3 py-3 font-mono text-[12px] text-light-outline">${esc(s.no_hp_wali || '-')}</td>
            <td class="px-3 py-3 text-right whitespace-nowrap">
              <div class="flex items-center justify-end gap-1.5">
                <button type="button" onclick="detailSiswa(${s.id})" title="Lihat detail siswa" aria-label="Lihat detail siswa ${esc(s.nama_lengkap)}" class="admin-action">
                  <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </button>
                <button type="button" onclick="openSiswaModal(${s.id})" title="Edit data siswa" aria-label="Edit data siswa ${esc(s.nama_lengkap)}" class="admin-action">
                  <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                </button>
                <form action="{{ url('admin/siswa') }}/${s.id}" method="POST" class="inline-flex" data-admin-confirm="Yakin ingin menghapus siswa ini? Data yang dihapus tidak dapat dikembalikan." data-admin-confirm-title="Hapus Data Siswa" data-admin-confirm-label="Ya, Hapus">
                  @csrf
                  @method('DELETE')
                  <button type="submit" title="Hapus data siswa" aria-label="Hapus data siswa ${esc(s.nama_lengkap)}" class="admin-action admin-action--danger">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                  </button>
                </form>
              </div>
            </td>
          </tr>`;
                }).join('');
            }
            renderSiswaPagination(filtered.length, totalPages);
            syncSiswaBulkSelection();
        }

        function openSiswaModal(id = null) {
            const form = document.getElementById('form-siswa');
            const methodInput = document.getElementById('form-method');
            form.reset();

            if (id !== null && id !== '' && !isNaN(id)) {
                const s = siswasData.find(x => x.id == id);
                if (s) {
                    document.getElementById('modal-siswa-title').textContent = 'Edit Data Siswa';
                    form.action = "{{ url('admin/siswa') }}/" + s.id;
                    methodInput.value = 'PUT';

                    populateSelects(s.tingkat_id ?? '', s.kelas_id ?? '');

                    document.getElementById('s-id').value = s.id;
                    document.getElementById('s-nisn').value = s.NISN;
                    document.getElementById('s-nis').value = s.NIS;
                    document.getElementById('s-nama').value = s.nama_lengkap;
                    document.getElementById('s-username').value = s.username || s.NISN || '';
                    document.getElementById('s-tanggal-lahir').value = (s.tanggal_lahir || '').toString().slice(0, 10);
                    document.getElementById('s-jk').value = s.jenis_kelamin;
                    if (s.kelas_id) {
                        document.getElementById('s-kelas').value = String(s.kelas_id);
                    }
                    syncHiddenTingkatId();
                    document.getElementById('s-tahun').value = s.tahun_masuk;
                    document.getElementById('s-status').value = s.status;
                    document.getElementById('s-wali').value = s.nama_wali;
                    document.getElementById('s-hp-wali').value = s.no_hp_wali || '';
                    document.getElementById('s-keringanan').value = s.kategori_keringanan || 'Reguler';
                }
            } else {
                document.getElementById('modal-siswa-title').textContent = 'Tambah Data Siswa';
                form.action = "{{ route('admin.siswa.store') }}";
                methodInput.value = 'POST';
                document.getElementById('s-tanggal-lahir').value = '';
                document.getElementById('s-username').value = '';
                populateSelects('', '');
            }

            document.getElementById('modal-siswa').classList.remove('hidden');
            document.getElementById('modal-siswa').classList.add('flex');
        }

        function closeSiswaModal() {
            document.getElementById('modal-siswa').classList.add('hidden');
            document.getElementById('modal-siswa').classList.remove('flex');
        }

        function detailSiswa(id) {
            const s = siswasData.find(x => x.id === id);
            const kls = s ? kelasData.find(k => k.id === s.kelas_id) : null;
            if (!s) return;

            document.getElementById('detail-siswa-body').innerHTML =
                `
        <div class="grid grid-cols-3 gap-2 border-b border-light-outline-variant pb-2"><span class="text-light-outline">NISN / NIS</span><span class="col-span-2 font-mono">${esc(s.NISN)} / ${esc(s.NIS)}</span></div>
        <div class="grid grid-cols-3 gap-2 border-b border-light-outline-variant pb-2"><span class="text-light-outline">Nama Lengkap</span><span class="col-span-2 font-semibold">${esc(s.nama_lengkap)}</span></div>
        <div class="grid grid-cols-3 gap-2 border-b border-light-outline-variant pb-2"><span class="text-light-outline">Username</span><span class="col-span-2">${esc(s.username || s.NISN)}</span></div>
        <div class="grid grid-cols-3 gap-2 border-b border-light-outline-variant pb-2"><span class="text-light-outline">Tanggal Lahir</span><span class="col-span-2 font-mono">${esc((s.tanggal_lahir || '').toString().slice(0, 10) || '-')}</span></div>
        <div class="grid grid-cols-3 gap-2 border-b border-light-outline-variant pb-2"><span class="text-light-outline">Jenis Kelamin</span><span class="col-span-2">${esc(s.jenis_kelamin)}</span></div>
        <div class="grid grid-cols-3 gap-2 border-b border-light-outline-variant pb-2"><span class="text-light-outline">Kelas</span><span class="col-span-2">${kls ? esc(getKelasLabel(kls)) : '-'}</span></div>
        <div class="grid grid-cols-3 gap-2 border-b border-light-outline-variant pb-2"><span class="text-light-outline">Wali Siswa</span><span class="col-span-2">${esc(s.nama_wali || '-')}</span></div>
        <div class="grid grid-cols-3 gap-2 border-b border-light-outline-variant pb-2"><span class="text-light-outline">No. HP Wali</span><span class="col-span-2 font-mono">${esc(s.no_hp_wali || '-')}</span></div>
        <div class="grid grid-cols-3 gap-2 border-b border-light-outline-variant pb-2"><span class="text-light-outline">Keringanan</span><span class="col-span-2">${esc(s.kategori_keringanan)}</span></div>
        <div class="grid grid-cols-3 gap-2"><span class="text-light-outline">Status</span><span class="col-span-2">${statusBadge(s.status)}</span></div>`;
            document.getElementById('modal-detail-siswa').classList.remove('hidden');
            document.getElementById('modal-detail-siswa').classList.add('flex');
        }

        function closeDetailSiswa() {
            document.getElementById('modal-detail-siswa').classList.add('hidden');
            document.getElementById('modal-detail-siswa').classList.remove('flex');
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

        function exportSiswa(format) {
            const params = new URLSearchParams();
            const q = (document.getElementById('f-search').value || '').trim();
            if (q) params.set('q', q);
            const base = format === 'pdf' ? "{{ route('admin.siswa.export.pdf') }}" :
                "{{ route('admin.siswa.export.excel') }}";
            window.location.href = base + (params.toString() ? '?' + params.toString() : '');
        }

        function getSiswaRowChecks() {
            return Array.from(document.querySelectorAll('.row-check-siswa'));
        }

        function syncSiswaBulkSelection() {
            const rows = getSiswaRowChecks();
            const checked = rows.filter((cb) => cb.checked);
            const selectAll = document.getElementById('select-all-siswa');
            const countEl = document.getElementById('siswa-selected-count');
            const btn = document.getElementById('btn-bulk-delete-siswa');
            if (countEl) countEl.textContent = String(checked.length);
            if (btn) btn.disabled = checked.length === 0;
            if (selectAll) {
                selectAll.checked = rows.length > 0 && checked.length === rows.length;
                selectAll.indeterminate = checked.length > 0 && checked.length < rows.length;
            }
        }

        function confirmBulkDeleteSiswa(event) {
            const checked = getSiswaRowChecks().filter((cb) => cb.checked);
            if (!checked.length) {
                event.preventDefault();
                return false;
            }
            const ok = window.confirm(
                `Hapus ${checked.length} data siswa terpilih? Data yang dihapus tidak dapat dikembalikan.`);
            if (!ok) {
                event.preventDefault();
                return false;
            }
            const container = document.getElementById('siswa-bulk-ids');
            container.innerHTML = '';
            checked.forEach((cb) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = cb.value;
                container.appendChild(input);
            });
            return true;
        }

        document.addEventListener('DOMContentLoaded', function() {
            populateSelects('', '');
            renderSiswa();

            const selectAllSiswa = document.getElementById('select-all-siswa');
            if (selectAllSiswa) {
                selectAllSiswa.addEventListener('change', function() {
                    getSiswaRowChecks().forEach((cb) => {
                        cb.checked = selectAllSiswa.checked;
                    });
                    syncSiswaBulkSelection();
                });
            }
            const siswaTbody = document.getElementById('siswa-tbody');
            if (siswaTbody) {
                siswaTbody.addEventListener('change', function(e) {
                    if (e.target && e.target.classList.contains('row-check-siswa'))
                syncSiswaBulkSelection();
                });
            }

            const nisnEl = document.getElementById('s-nisn');
            if (nisnEl) {
                const syncUsername = () => {
                    const u = document.getElementById('s-username');
                    if (u) u.value = (nisnEl.value || '').trim();
                };
                nisnEl.addEventListener('input', syncUsername);
                syncUsername();
            }

            const tingkatEl = document.getElementById('s-tingkat');
            if (tingkatEl) {
                tingkatEl.addEventListener('change', function() {
                    populateKelasOptions(this.value, '');
                });
            }

            const kelasEl = document.getElementById('s-kelas');
            if (kelasEl) {
                kelasEl.addEventListener('change', function() {
                    const tingkatEl2 = document.getElementById('s-tingkat');
                    const selectedKelas = kelasData.find(k => String(k.id) === String(this.value));
                    if (tingkatEl2 && selectedKelas && !String(tingkatEl2.value || '').trim()) {
                        const level = String(selectedKelas.tingkat_kelas ?? '').trim();
                        if (level) tingkatEl2.value = level;
                    }
                    syncHiddenTingkatId();
                });
            }

            document.getElementById('f-search').addEventListener('input', function() {
                currentPage = 1;
                renderSiswa();
            });

            const perPageEl = document.getElementById('siswa-per-page');
            if (perPageEl) {
                perPageEl.addEventListener('change', function() {
                    perPage = Number(this.value) || 10;
                    currentPage = 1;
                    renderSiswa();
                });
            }

            const paginationEl = document.getElementById('siswa-pagination');
            if (paginationEl) {
                paginationEl.addEventListener('click', function(e) {
                    const btn = e.target.closest('button[data-page]');
                    if (!btn) return;
                    const page = Number(btn.dataset.page);
                    const totalPages = Math.max(1, Math.ceil(getFilteredSiswa().length / perPage));
                    if (Number.isNaN(page) || page < 1 || page > totalPages) return;
                    currentPage = page;
                    renderSiswa();
                });
            }

            @if ((session('import_errors') && count(session('import_errors')) > 0) || $errors->has('file'))
                openImportInfoModal();
            @endif
        });
    </script>
@endpush

