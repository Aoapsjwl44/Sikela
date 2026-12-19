@extends('layouts.admin.admin')

@section('title', 'Data Kelas - SIKELA')

@section('content')
    <main class="flex-1 space-y-5 px-4 py-4 pb-16 sm:px-5 lg:px-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="flex items-start gap-4">
                <div
                    class="mt-1 hidden h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100 sm:flex">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9-4 9 4-9 4-9-4z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M7 10v4c0 1.657 2.239 3 5 3s5-1.343 5-3v-4" />
                    </svg>
                </div>
                <div>
                    <nav aria-label="Breadcrumb"
                        class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
                        <span>/</span><span>Data Master</span><span>/</span><span class="text-light-primary">Data
                            Kelas</span>
                    </nav>
                    <h2 class="mt-1 font-headline text-[20px] font-semibold leading-7 tracking-tight text-light-on-surface">
                        Data Kelas</h2>
                    <p class="mt-1 font-body text-[12px] text-light-outline">Kelola rombongan belajar, tingkat, dan
                        keterkaitannya dengan tahun ajaran.</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button" onclick="openImportInfoModal()"
                    class="inline-flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 font-label text-[12px] text-emerald-800 shadow-sm transition hover:bg-emerald-100">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                    </svg>
                    <span>Import</span>
                </button>
                <button type="button" onclick="exportKelas('excel')"
                    class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
                    <svg class="h-4 w-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 12L12 16.5m0 0L16.5 12M12 16.5V3" />
                    </svg>
                    <span>Export Excel</span>
                </button>
                <button type="button" onclick="exportKelas('pdf')"
                    class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
                    <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                    <span>Export PDF</span>
                </button>
                <button type="button" onclick="openKelasModal()"
                    class="inline-flex items-center gap-2 rounded-lg bg-emerald-700 px-3 py-2 font-label text-[12px] text-white shadow-sm shadow-emerald-900/10 transition hover:bg-emerald-800">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Kelas</span>
                </button>
            </div>
        </div>

        @if (session('success'))
            <div
                class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50/80 px-4 py-3 text-emerald-800">
                <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="font-body text-[12px]">{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50/80 px-4 py-3 text-red-700">
                <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <p class="font-body text-[12px]">{{ session('error') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50/80 px-4 py-3 text-red-700">
                <ul class="list-disc pl-5 font-body text-[12px]">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
                <p class="font-label text-[12px] text-light-outline">Total Kelas</p>
                <p
                    class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">
                    {{ $kelas->count() }}</p>
                <p class="mt-1.5 font-body text-[12px] text-light-outline">Rombongan belajar terdaftar.</p>
            </article>
            <article class="rounded-lg border border-emerald-200/70 bg-emerald-50/40 p-4 shadow-sm shadow-emerald-100/40">
                <p class="font-label text-[12px] text-emerald-800/80">Kelas Aktif</p>
                <p
                    class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-emerald-950 tabular-nums">
                    {{ $kelas->where('status', 'Aktif')->count() }}</p>
                <p class="mt-1.5 font-body text-[12px] text-emerald-800/70">Siap digunakan untuk penempatan siswa.</p>
            </article>
            <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
                <p class="font-label text-[12px] text-light-outline">Siswa Tertampung</p>
                <p
                    class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">
                    {{ $kelas->sum(fn($k) => $k->siswa ? $k->siswa->count() : 0) }}</p>
                <p class="mt-1.5 font-body text-[12px] text-light-outline">Total siswa terhubung ke kelas.</p>
            </article>
        </section>

        <section class="rounded-lg border border-light-outline-variant bg-white shadow-sm shadow-slate-200/40">
            <div class="border-b border-light-outline-variant px-4 py-3">
                <div>
                    <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Daftar Kelas</h3>
                    <p class="mt-0.5 font-body text-[12px] text-light-outline">Pantau komposisi kelas, tahun ajaran, dan
                        jumlah siswa.</p>
                </div>

                <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:items-center">
                        <div class="relative flex h-9 w-full items-center sm:w-72">
                            <span
                                class="pointer-events-none absolute left-3 flex h-4 w-4 items-center justify-center text-slate-400"
                                style="top: 50%; transform: translateY(-50%); margin: 0;">
                                <svg class="block h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input type="text" id="k-search" placeholder="Cari kelas, tingkat, atau tahun ajaran..."
                                style="margin: 0;"
                                class="h-9 w-full rounded-lg border border-slate-300 bg-white pl-9 pr-3 font-body text-[12px] leading-9 text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        </div>

                        <form method="GET" action="{{ route('admin.kelas.index') }}" style="margin: 0;"
                            class="flex h-9 w-full items-center sm:w-52">
                            <select name="tahun_ajaran_id" id="k-tahun-ajaran-filter" onchange="this.form.submit()"
                                style="margin: 0;"
                                class="h-9 w-full rounded-lg border border-slate-300 bg-white py-0 pl-3 pr-8 font-body text-[12px] leading-9 text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                                <option value="">Semua Tahun Ajaran</option>
                                @foreach ($tahunAjarans ?? collect() as $ta)
                                    <option value="{{ $ta->id }}" @selected((int) ($selectedTahunAjaranId ?? 0) === (int) $ta->id)>
                                        {{ $ta->tahun }}{{ $ta->is_active ? ' (Aktif)' : '' }}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>

                    <div class="flex h-9 shrink-0 items-center gap-3">
                        <span
                            class="inline-flex h-9 items-center whitespace-nowrap font-body text-[12px] leading-9 text-light-outline">
                            <strong id="kelas-selected-count"
                                class="mr-1 font-medium tabular-nums text-light-on-surface">0</strong> data dipilih
                        </span>

                        <form id="form-bulk-delete-kelas" method="POST"
                            action="{{ route('admin.kelas.bulk-destroy') }}"
                            onsubmit="return confirmBulkDeleteKelas(event)" style="margin: 0;"
                            class="flex h-9 shrink-0 items-center">
                            @csrf
                            @method('DELETE')
                            <div id="kelas-bulk-ids"></div>
                            <button type="submit" id="btn-bulk-delete-kelas" disabled style="margin: 0;"
                                class="inline-flex h-9 shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-red-200 bg-white px-3 font-label text-[12px] leading-none text-red-700 shadow-sm transition hover:bg-red-50 disabled:cursor-not-allowed disabled:opacity-50">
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
                <table class="w-full min-w-[820px] border-collapse text-left">
                    <thead>
                        <tr
                            class="border-b border-light-outline-variant bg-slate-50/80 font-label text-[11px] uppercase tracking-[0.06em] text-light-outline">
                            <th class="w-10 px-3 py-2.5"><input type="checkbox" id="select-all-kelas"
                                    class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-500/30"
                                    aria-label="Pilih semua kelas"></th>
                            <th class="px-3 py-2.5">No.</th>
                            <th class="px-3 py-2.5">Nama Kelas</th>
                            <th class="px-3 py-2.5">Tingkat</th>
                            <th class="px-3 py-2.5">Tahun Ajaran</th>
                            <th class="px-3 py-2.5">Jumlah Siswa</th>
                            <th class="px-3 py-2.5">Status</th>
                            <th class="px-3 py-2.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="kelas-tbody" class="divide-y divide-light-outline-variant font-body text-[12px]">
                        @forelse($kelas as $index => $k)
                            <tr class="transition hover:bg-slate-50/70" data-status="{{ $k->status }}">
                                <td class="px-3 py-3"><input type="checkbox" name="ids[]" value="{{ $k->id }}"
                                        class="row-check-kelas h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-500/30"
                                        aria-label="Pilih {{ $k->nama_kelas }}"></td>
                                <td class="px-4 py-3 tabular-nums text-light-outline">{{ $index + 1 }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-light-on-surface">{{ $k->nama_kelas }}</div>
                                    <div class="mt-0.5 text-xs text-light-outline">Rombel {{ $k->tingkat_kelas }}</div>
                                </td>
                                <td class="px-4 py-3"><span
                                        class="inline-flex rounded-md bg-slate-100 px-2.5 py-1 font-label text-[11px] text-slate-700 ring-1 ring-slate-200">{{ $k->tingkat_kelas }}</span>
                                </td>
                                <td class="px-4 py-3 text-light-on-surface">
                                    {{ $k->tahunAjaran->tahun ?? ($k->tahun_ajaran ?? '-') }}</td>
                                <td class="px-4 py-3">
                                    <span
                                        class="tabular-nums font-medium text-light-on-surface">{{ $k->siswa ? $k->siswa->count() : 0 }}</span>
                                    <span class="text-light-outline">siswa</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span
                                        class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 font-label text-[11px] {{ $k->status == 'Aktif' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-slate-100 text-slate-600 ring-1 ring-slate-200' }}">
                                        <span
                                            class="h-1.5 w-1.5 rounded-full {{ $k->status == 'Aktif' ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                        {{ $k->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button" onclick='detailKelas(@json($k->load(['siswa', 'tahunAjaran'])))'
                                            title="Detail"
                                            class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-800">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                        </button>
                                        <button type="button" onclick='openKelasModal(@json($k))'
                                            title="Edit"
                                            class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-700">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                            </svg>
                                        </button>
                                        <form action="{{ route('admin.kelas.destroy', $k->id) }}" method="POST"
                                            class="inline-block"
                                            onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor" stroke-width="1.8">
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
                                <td colspan="8" class="px-4 py-10 text-center">
                                    <div
                                        class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 7l9-4 9 4-9 4-9-4z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M7 10v4c0 1.657 2.239 3 5 3s5-1.343 5-3v-4" />
                                        </svg>
                                    </div>
                                    <p class="mt-4 font-label text-[13px] text-light-on-surface">Belum ada data kelas</p>
                                    <p class="mt-1 font-body text-[12px] text-light-outline">Tambahkan kelas agar siswa
                                        dapat dikelompokkan per rombel.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <div id="modal-kelas"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 p-4 backdrop-blur-[2px]">
        <div
            class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-lg border border-slate-200 bg-white p-4 shadow-xl shadow-slate-900/10">
            <div class="flex items-start justify-between gap-4 border-b border-slate-200 pb-4">
                <div>
                    <p class="font-label text-[11px] uppercase tracking-[0.08em] text-emerald-700">Data Master</p>
                    <h3 id="modal-kelas-title" class="mt-1 font-headline text-[16px] font-semibold text-light-on-surface">
                        Tambah Data Kelas</h3>
                    <p class="mt-1 font-body text-[12px] text-light-outline">Isi identitas rombel dan hubungkan dengan
                        tahun ajaran.</p>
                </div>
                <button type="button" onclick="closeKelasModal()"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-700">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="form-kelas" method="POST" action="{{ route('admin.kelas.store') }}"
                class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                @csrf
                <input type="hidden" name="_method" id="form-kelas-method" value="POST">
                <div class="sm:col-span-2">
                    <label class="block font-label text-[11px] text-light-on-surface">Nama Kelas <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="nama_kelas" id="k-nama" required
                        class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15"
                        placeholder="Contoh: X-A">
                </div>
                <div>
                    <label class="block font-label text-[11px] text-light-on-surface">Tingkat <span
                            class="text-red-500">*</span></label>
                    <select name="tingkat_kelas" id="k-tingkat"
                        class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        <option value="X">X</option>
                        <option value="XI">XI</option>
                        <option value="XII">XII</option>
                    </select>
                </div>
                <div>
                    <label class="block font-label text-[11px] text-light-on-surface">Status <span
                            class="text-red-500">*</span></label>
                    <select name="status" id="k-form-status"
                        class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block font-label text-[11px] text-light-on-surface">Tahun Ajaran</label>
                    <select name="tahun_ajaran_id" id="k-tahun-ajaran"
                        class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        <option value="">- Pilih Tahun Ajaran -</option>
                        @foreach ($tahunAjarans ?? collect() as $ta)
                            <option value="{{ $ta->id }}">{{ $ta->tahun }}
                                {{ $ta->is_active ? '(Aktif)' : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2 flex justify-end gap-3 border-t border-slate-200 pt-4">
                    <button type="button" onclick="closeKelasModal()"
                        class="rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit"
                        class="rounded-lg bg-emerald-700 px-3 py-2 font-label text-[12px] text-white shadow-sm shadow-emerald-900/10 hover:bg-emerald-800">Simpan
                        Data</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modal-detail-kelas"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 p-4 backdrop-blur-[2px]">
        <div
            class="w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-lg border border-slate-200 bg-white p-4 shadow-xl shadow-slate-900/10">
            <div class="flex items-start justify-between gap-4 border-b border-slate-200 pb-4">
                <div>
                    <p class="font-label text-[11px] uppercase tracking-[0.08em] text-emerald-700">Detail Kelas</p>
                    <h3 id="detail-kelas-title"
                        class="mt-1 font-headline text-[16px] font-semibold text-light-on-surface">Detail Kelas</h3>
                </div>
                <button type="button" onclick="closeDetailKelas()"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-700">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div id="detail-kelas-info"
                class="mt-5 grid grid-cols-1 gap-3 rounded-xl bg-slate-50 p-4 font-body text-[12px] ring-1 ring-slate-200 sm:grid-cols-2">
            </div>
            <div class="mt-5">
                <h4 class="font-label text-[13px] text-light-on-surface">Daftar Siswa Terdaftar</h4>
                <p class="mt-0.5 font-body text-[12px] text-light-outline">Siswa yang saat ini terhubung dengan kelas ini.
                </p>
            </div>
            <div id="detail-kelas-siswa" class="mt-3 max-h-60 overflow-y-auto rounded-xl border border-slate-200"></div>
            <div class="mt-5 flex justify-end border-t border-slate-200 pt-4">
                <button type="button" onclick="closeDetailKelas()"
                    class="rounded-lg bg-emerald-700 px-3 py-2 font-label text-[12px] text-white hover:bg-emerald-800">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Modal Import Kelas -->
    <div id="modal-import-info" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
        <div class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-lg bg-white p-5 shadow-xl">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Import Data Kelas</h3>
                    <p class="mt-1 font-body text-[12px] text-light-outline">Unggah file Excel/CSV sesuai template.
                        Validasi per baris; jika ada error, import dibatalkan.</p>
                </div>
                <button type="button" onclick="closeImportInfoModal()"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-700">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div
                class="mt-4 rounded-lg border border-emerald-100 bg-emerald-50/60 p-3 font-body text-[12px] text-emerald-900">
                <p class="font-medium">Template & ketentuan</p>
                <ul class="mt-1 list-disc pl-5 text-emerald-800">
                    <li>Gunakan template agar header sesuai.</li>
                    <li>Kolom wajib: nama_kelas, tingkat_kelas, status (Aktif/Nonaktif).</li>
                    <li>Kolom opsional: tahun_ajaran (contoh: 2025/2026, harus sudah ada di master Tahun Ajaran jika ingin
                        ditautkan).</li>
                </ul>
                <a href="{{ route('admin.kelas.template') }}"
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

            <form action="{{ route('admin.kelas.import') }}" method="POST" enctype="multipart/form-data"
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
        const selectedTahunAjaranIdKelas = @json($selectedTahunAjaranId ?? null);

        function openKelasModal(data = null) {
            const modal = document.getElementById('modal-kelas');
            const form = document.getElementById('form-kelas');
            const title = document.getElementById('modal-kelas-title');
            const methodInput = document.getElementById('form-kelas-method');
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            if (data && data.id) {
                title.textContent = 'Edit Data Kelas';
                form.action = `/admin/kelas/${data.id}`;
                methodInput.value = 'PUT';
                document.getElementById('k-nama').value = data.nama_kelas || '';
                document.getElementById('k-tingkat').value = data.tingkat_kelas || 'X';
                document.getElementById('k-form-status').value = data.status || 'Aktif';
                document.getElementById('k-tahun-ajaran').value = data.tahun_ajaran_id || '';
            } else {
                title.textContent = 'Tambah Data Kelas';
                form.action = "{{ route('admin.kelas.store') }}";
                methodInput.value = 'POST';
                form.reset();
            }
        }

        function closeKelasModal() {
            const m = document.getElementById('modal-kelas');
            m.classList.add('hidden');
            m.classList.remove('flex');
        }

        function detailKelas(data) {
            const modal = document.getElementById('modal-detail-kelas');
            const info = document.getElementById('detail-kelas-info');
            const siswaContainer = document.getElementById('detail-kelas-siswa');
            const ta = (data.tahun_ajaran && typeof data.tahun_ajaran === 'object' && data.tahun_ajaran.tahun) ?
                data.tahun_ajaran.tahun :
                ((typeof data.tahun_ajaran === 'string' ? data.tahun_ajaran : '') || '-');

            document.getElementById('detail-kelas-title').textContent = `Detail Kelas - ${data.nama_kelas || ''}`;
            info.innerHTML = `
            <div><p class="text-xs uppercase tracking-wide text-slate-500">Tingkat</p><p class="mt-1 font-medium text-slate-800">${data.tingkat_kelas || '-'}</p></div>
            <div><p class="text-xs uppercase tracking-wide text-slate-500">Tahun Ajaran</p><p class="mt-1 font-medium text-slate-800">${ta}</p></div>
            <div><p class="text-xs uppercase tracking-wide text-slate-500">Jumlah Siswa</p><p class="mt-1 font-medium text-slate-800">${data.siswa ? data.siswa.length : 0} siswa</p></div>
            <div><p class="text-xs uppercase tracking-wide text-slate-500">Status</p><p class="mt-1"><span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 font-label text-[11px] ${data.status == 'Aktif' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-slate-100 text-slate-600 ring-1 ring-slate-200'}"><span class="h-1.5 w-1.5 rounded-full ${data.status == 'Aktif' ? 'bg-emerald-500' : 'bg-slate-400'}"></span>${data.status || '-'}</span></p></div>
        `;

            if (data.siswa && data.siswa.length > 0) {
                siswaContainer.innerHTML =
                    `<table class="w-full text-left font-body text-[12px]"><thead class="bg-slate-50 font-label text-[11px] text-slate-500"><tr><th class="px-4 py-3">NIS</th><th class="px-4 py-3">Nama Siswa</th><th class="px-4 py-3">Status</th></tr></thead><tbody class="divide-y divide-slate-200">${data.siswa.map(s => `<tr><td class="px-4 py-3 font-mono text-[12px] text-slate-600">${s.NIS || s.nis || '-'}</td><td class="px-4 py-3 text-slate-800">${s.nama_lengkap || s.nama || '-'}</td><td class="px-4 py-3 text-slate-600">${s.status || '-'}</td></tr>`).join('')}</tbody></table>`;
            } else {
                siswaContainer.innerHTML =
                    '<div class="px-4 py-10 text-center"><p class="font-label text-[12px] text-slate-700">Belum ada siswa di kelas ini.</p><p class="mt-1 font-body text-[12px] text-slate-500">Siswa yang ditempatkan ke kelas ini akan muncul di sini.</p></div>';
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDetailKelas() {
            const m = document.getElementById('modal-detail-kelas');
            m.classList.add('hidden');
            m.classList.remove('flex');
        }

        function filterKelasTable() {
            const q = (document.getElementById('k-search')?.value || '').toLowerCase().trim();
            document.querySelectorAll('#kelas-tbody tr[data-status]').forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = (!q || text.includes(q)) ? '' : 'none';
            });
            syncKelasBulk();
        }

        function getKelasRows() {
            return Array.from(document.querySelectorAll('.row-check-kelas'));
        }

        function getVisibleKelasRows() {
            return getKelasRows().filter(c => {
                const r = c.closest('tr');
                return r && r.style.display !== 'none';
            });
        }

        function syncKelasBulk() {
            const rows = getVisibleKelasRows();
            const allRows = getKelasRows();
            const checked = allRows.filter(c => c.checked);
            const btn = document.getElementById('btn-bulk-delete-kelas');
            const count = document.getElementById('kelas-selected-count');
            const all = document.getElementById('select-all-kelas');

            if (btn) btn.disabled = checked.length === 0;
            if (count) count.textContent = String(checked.length);
            if (all) {
                all.checked = rows.length > 0 && rows.every(c => c.checked);
                all.indeterminate = rows.some(c => c.checked) && !rows.every(c => c.checked);
            }
        }

        function confirmBulkDeleteKelas(e) {
            const checked = getKelasRows().filter(c => c.checked);
            if (!checked.length) {
                e.preventDefault();
                return false;
            }
            const ok = window.confirm(
                `Hapus ${checked.length} data kelas terpilih? Data yang dihapus tidak dapat dikembalikan.`);
            if (!ok) {
                e.preventDefault();
                return false;
            }
            const box = document.getElementById('kelas-bulk-ids');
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

        function exportKelas(format) {
            const params = new URLSearchParams();
            const q = (document.getElementById('k-search')?.value || '').trim();
            const taVal = document.getElementById('k-tahun-ajaran-filter')?.value || selectedTahunAjaranIdKelas;
            if (q) params.set('q', q);
            if (taVal) params.set('tahun_ajaran_id', String(taVal));
            const base = format === 'pdf' ? "{{ route('admin.kelas.export.pdf') }}" :
                "{{ route('admin.kelas.export.excel') }}";
            window.location.href = base + (params.toString() ? '?' + params.toString() : '');
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('k-search')?.addEventListener('input', filterKelasTable);
            document.getElementById('select-all-kelas')?.addEventListener('change', function() {
                const checked = this.checked;
                getVisibleKelasRows().forEach(c => {
                    c.checked = checked;
                });
                syncKelasBulk();
            });
            document.querySelectorAll('.row-check-kelas').forEach(c => c.addEventListener('change', syncKelasBulk));
            syncKelasBulk();

            @if ((session('import_errors') && count(session('import_errors')) > 0) || $errors->has('file'))
                openImportInfoModal();
            @endif
        });
    </script>
@endpush
