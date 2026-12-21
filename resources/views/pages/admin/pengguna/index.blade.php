@extends('layouts.admin.admin')

@section('title', 'Daftar Akun Pengguna - SIKELA')

@section('content')
<main class="flex-1 space-y-5 px-4 py-4 pb-16 sm:px-5 lg:px-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div class="flex min-w-0 flex-1 items-start gap-4">
            <div class="mt-1 hidden h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100 sm:flex">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                </svg>
            </div>
            <div>
                <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
                    <span>/</span><span>Manajemen Pengguna</span><span>/</span><span class="text-light-primary">Daftar Akun Pengguna</span>
                </nav>
                <h2 class="mt-1 font-headline text-[20px] font-semibold leading-7 tracking-tight text-light-on-surface">Daftar Akun Pengguna</h2>
                <p class="mt-1 font-body text-[12px] text-light-outline">Kelola akun akses sistem, peran pengguna, dan status aktif dengan aman.</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2 lg:shrink-0">
            <a href="{{ route('admin.pengguna.export.excel', array_filter(['q' => $filters['q'] ?? request('q'), 'status' => ($filters['status'] ?? 'semua') !== 'semua' ? $filters['status'] : null, 'role' => ($filters['role'] ?? 'semua') !== 'semua' ? $filters['role'] : null], fn($v) => $v !== null && $v !== '')) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg class="h-4 w-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 12L12 16.5m0 0L16.5 12M12 16.5V3"/></svg>
                <span>Export Excel</span>
            </a>
            <a href="{{ route('admin.pengguna.export.pdf', array_filter(['q' => $filters['q'] ?? request('q'), 'status' => ($filters['status'] ?? 'semua') !== 'semua' ? $filters['status'] : null, 'role' => ($filters['role'] ?? 'semua') !== 'semua' ? $filters['role'] : null], fn($v) => $v !== null && $v !== '')) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                <span>Export PDF</span>
            </a>
            <button type="button" onclick="openUserModal()" class="inline-flex items-center gap-2 rounded-lg bg-emerald-700 px-3 py-2 font-label text-[12px] text-white shadow-sm shadow-emerald-900/10 transition hover:bg-emerald-800">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Akun</span>
            </button>
        </div>
    </div>

    <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
            <p class="font-label text-[12px] text-light-outline">Total Akun</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">{{ $stats['total'] }}</p>
            <p class="mt-1.5 font-body text-[12px] text-light-outline">Seluruh akun terdaftar di sistem.</p>
        </article>
        <article class="rounded-lg border border-emerald-200/70 bg-emerald-50/40 p-4 shadow-sm shadow-emerald-100/40">
            <p class="font-label text-[12px] text-emerald-800/80">Akun Aktif</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-emerald-950 tabular-nums">{{ $stats['aktif'] }}</p>
            <p class="mt-1.5 font-body text-[12px] text-emerald-800/70">Dapat digunakan untuk masuk.</p>
        </article>
        <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
            <p class="font-label text-[12px] text-light-outline">Akun Nonaktif</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">{{ $stats['nonaktif'] }}</p>
            <p class="mt-1.5 font-body text-[12px] text-light-outline">Akses dinonaktifkan sementara.</p>
        </article>
        <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
            <p class="font-label text-[12px] text-light-outline">Akun Admin</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">{{ $stats['admin'] }}</p>
            <p class="mt-1.5 font-body text-[12px] text-light-outline">Pengelola akses administrasi.</p>
        </article>
    </section>

    <section class="rounded-lg border border-light-outline-variant bg-white shadow-sm shadow-slate-200/40" id="pengguna-section">
        <div class="border-b border-light-outline-variant px-4 py-3">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Akun Pengguna</h3>
                    <p class="mt-0.5 font-body text-[12px] text-light-outline">Cari akun berdasarkan nama, email, atau username, lalu kelola akses dari satu tempat.</p>
                </div>
                <div class="rounded-lg bg-slate-50 px-3 py-2 font-label text-[11px] text-light-outline ring-1 ring-slate-200" id="pengguna-total-badge">{{ number_format($users->total()) }} data</div>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-3 xl:grid-cols-12 xl:items-end">
                <form id="pengguna-filter-form" method="GET" action="{{ route('admin.pengguna.index') }}" class="grid grid-cols-1 gap-2 sm:grid-cols-2 xl:col-span-8 xl:grid-cols-12">
                    <input type="hidden" name="per_page" id="pengguna-filter-per-page" value="{{ $filters['per_page'] ?? $perPage }}">
                    <div class="sm:col-span-2 xl:col-span-6">
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </span>
                            <input type="text" name="q" id="pengguna-filter-q" value="{{ $filters['q'] ?? request('q') }}" data-pengguna-search="1" placeholder="Cari nama, email, atau username..." autocomplete="off" class="h-10 w-full rounded-lg border border-slate-300 bg-white py-0 pl-9 pr-3 font-body text-[12px] leading-normal text-slate-700 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        </div>
                    </div>
                    <div class="xl:col-span-3">
                        <select name="status" id="pengguna-filter-status" data-pengguna-filter="1" class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 py-0 font-body text-[12px] leading-normal text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                            <option value="semua" @selected(($filters['status'] ?? 'semua') === 'semua')>Semua Status</option>
                            <option value="aktif" @selected(($filters['status'] ?? '') === 'aktif')>Aktif</option>
                            <option value="nonaktif" @selected(($filters['status'] ?? '') === 'nonaktif')>Nonaktif</option>
                        </select>
                    </div>
                    <div class="xl:col-span-3">
                        <a href="{{ route('admin.pengguna.index') }}" data-pengguna-reset="1" class="inline-flex h-10 w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-3 font-label text-[12px] leading-none text-slate-700 shadow-sm transition hover:bg-slate-50">Reset Filter</a>
                    </div>
                </form>

                <div class="flex flex-wrap items-center gap-3 xl:col-span-4 xl:justify-end">
                    <p class="font-body text-[12px] text-light-outline"><span id="pengguna-selected-count">0</span> data dipilih</p>
                    <form id="form-bulk-delete-pengguna" method="POST" action="{{ route('admin.pengguna.bulk-destroy') }}" onsubmit="return confirmBulkDeletePengguna(event)">
                        @csrf
                        @method('DELETE')
                        <div id="pengguna-bulk-ids"></div>
                        <button type="submit" id="btn-bulk-delete-pengguna" disabled class="inline-flex items-center gap-2 rounded-lg border border-red-200 bg-white px-3 py-2 font-label text-[12px] text-red-700 shadow-sm transition hover:bg-red-50 disabled:cursor-not-allowed disabled:opacity-50">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                            <span>Hapus Terpilih</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div id="pengguna-list">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1040px] border-collapse text-left">
                <thead>
                    <tr class="border-b border-light-outline-variant bg-slate-50/80 font-label text-[11px] uppercase tracking-[0.06em] text-light-outline">
                        <th class="px-3 py-2.5 w-10">
                            <input type="checkbox" id="select-all-pengguna" class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-500/30" aria-label="Pilih semua pengguna">
                        </th>
                        <th class="px-3 py-2.5">Pengguna</th>
                        <th class="px-3 py-2.5">Kontak / Username</th>
                        <th class="px-3 py-2.5">Peran</th>
                        <th class="px-3 py-2.5">Status</th>
                        <th class="px-3 py-2.5">Aktivitas</th>
                        <th class="px-3 py-2.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant font-body text-[12px]">
                    @forelse($users as $u)
                    @php
                        $isSelf = auth()->id() === $u->id;
                        $roleLabel = $roleOptions[$u->role] ?? ucfirst(str_replace('_',' ', (string) $u->role));
                        $statusAktif = ($u->status ?? 'aktif') === 'aktif';
                    @endphp
                    <tr class="align-top transition hover:bg-slate-50/70">
                        <td class="px-3 py-3">
                            <input type="checkbox" name="ids[]" value="{{ $u->id }}" class="row-check-pengguna h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-500/30" {{ $isSelf ? 'disabled' : '' }} aria-label="Pilih {{ $u->name }}">
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-start gap-3">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-50 font-label text-[11px] font-semibold text-emerald-800 ring-1 ring-emerald-100">
                                    {{ strtoupper(mb_substr($u->name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <p class="font-medium text-light-on-surface">{{ $u->name }}</p>
                                        @if($isSelf)
                                            <span class="rounded-md bg-slate-100 px-2 py-0.5 font-label text-[11px] text-slate-600 ring-1 ring-slate-200">Akun Anda</span>
                                        @endif
                                    </div>
                                    @if($u->siswa)
                                        <p class="mt-0.5 text-xs text-light-outline">NIS {{ $u->siswa->NIS ?? '-' }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-slate-800">{{ $u->email }}</p>
                            <p class="mt-0.5 text-xs text-light-outline">{{ $u->username ? '@'.$u->username : 'Username belum diatur' }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 font-label text-[11px] text-slate-700 ring-1 ring-slate-200">{{ $roleLabel }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 font-label text-[11px] {{ $statusAktif ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-slate-100 text-slate-600 ring-1 ring-slate-200' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $statusAktif ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                {{ $statusAktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-light-outline">
                            <p>{{ $u->last_login_at ? $u->last_login_at->format('d M Y, H:i') : 'Belum ada login' }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1.5">
                                <button type="button" onclick='openUserModal(@json($u))' title="Edit akun pengguna" aria-label="Edit akun {{ $u->name }}" class="admin-action">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                                </button>
                                @if(!$isSelf)
                                @php
                                    $isLastAdmin = $u->role === 'admin' && $stats['admin'] <= 1;
                                @endphp
                                <button type="button"
                                        data-user-id="{{ $u->id }}"
                                        data-user-name="{{ $u->name }}"
                                        data-user-email="{{ $u->email }}"
                                        onclick="openDeleteModal(this)"
                                        title="{{ $isLastAdmin ? 'Akun administrator terakhir tidak dapat dihapus' : 'Hapus akun pengguna' }}"
                                        aria-label="Hapus akun {{ $u->name }}"
                                        @disabled($isLastAdmin)
                                        class="admin-action admin-action--danger">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                </button>
                                <form action="{{ route('admin.pengguna.toggle-status', $u) }}" method="POST" class="inline-flex" data-admin-confirm="{{ $statusAktif ? 'Nonaktifkan akun ini? Pengguna tidak dapat masuk sampai akun diaktifkan kembali.' : 'Aktifkan kembali akun ini? Pengguna akan dapat masuk kembali ke sistem.' }}" data-admin-confirm-title="{{ $statusAktif ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}" data-admin-confirm-label="{{ $statusAktif ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan' }}" data-admin-confirm-variant="{{ $statusAktif ? 'danger' : 'primary' }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" title="{{ $statusAktif ? 'Nonaktifkan akun' : 'Aktifkan akun' }}" aria-label="{{ $statusAktif ? 'Nonaktifkan akun' : 'Aktifkan akun' }} {{ $u->name }}" class="admin-action">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5.636 5.636a9 9 0 1012.728 0M12 3v9"/></svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center">
                            <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0z"/></svg>
                            </div>
                            <p class="mt-4 font-label text-[13px] text-light-on-surface">Belum ada akun yang cocok</p>
                            <p class="mt-1 font-body text-[12px] text-light-outline">Coba ubah kata kunci pencarian, atau tambahkan akun pengguna baru.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('pages.admin.partials.pagination', ['paginator' => $users, 'perPage' => $perPage, 'perPageOptions' => $perPageOptions])
        </div>
    </section>
</main>

<!-- Modal Tambah/Edit Akun -->
<div id="modal-user" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 p-4 backdrop-blur-[2px]">
    <div class="w-full max-w-2xl max-h-[92vh] overflow-y-auto rounded-lg border border-slate-200 bg-white p-4 shadow-xl shadow-slate-900/10">
        <div class="flex items-start justify-between gap-4 border-b border-slate-200 pb-4">
            <div>
                <p class="font-label text-[11px] uppercase tracking-[0.08em] text-emerald-700">Manajemen Pengguna</p>
                <h3 id="modal-user-title" class="mt-1 font-headline text-[16px] font-semibold text-light-on-surface">Tambah Akun Pengguna</h3>
                <p id="modal-user-subtitle" class="mt-1 font-body text-[12px] text-light-outline">Buat akun baru dengan peran dan status yang sesuai.</p>
            </div>
            <button type="button" onclick="closeUserModal()" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-700"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
        </div>

        <form id="form-user" method="POST" action="{{ route('admin.pengguna.store') }}" class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
            @csrf
            <input type="hidden" name="_method" id="form-user-method" value="POST">
            <input type="hidden" name="user_id" id="form-user-id" value="">

            <div id="form-user-errors" class="hidden sm:col-span-2 rounded-lg border border-red-200 bg-red-50/80 px-4 py-3 text-red-700">
                <p class="font-label text-[11px]">Periksa kembali input berikut:</p>
                <ul id="form-user-errors-list" class="mt-1 list-disc space-y-0.5 pl-5 font-body text-[12px]"></ul>
            </div>

            <div class="sm:col-span-2">
                <label class="block font-label text-[11px] text-light-on-surface">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="u-name" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15" placeholder="Nama pengguna">
            </div>
            <div>
                <label class="block font-label text-[11px] text-light-on-surface">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" id="u-email" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15" placeholder="nama@sekolah.sch.id">
            </div>
            <div>
                <label class="block font-label text-[11px] text-light-on-surface">Username</label>
                <input type="text" name="username" id="u-username" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15" placeholder="Opsional (huruf/angka/underscore)">
            </div>
            <div>
                <label class="block font-label text-[11px] text-light-on-surface">Peran <span class="text-red-500">*</span></label>
                <select name="role" id="u-role" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                    @foreach($roleOptions as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-label text-[11px] text-light-on-surface">Status <span class="text-red-500">*</span></label>
                <select name="status" id="u-status" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>
            <div>
                <label class="block font-label text-[11px] text-light-on-surface">Password <span id="u-password-required" class="text-red-500">*</span></label>
                <input type="password" name="password" id="u-password" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15" placeholder="Minimal 8 karakter">
                <p id="u-password-hint" class="mt-1 text-xs text-light-outline">Wajib saat membuat akun baru.</p>
            </div>
            <div>
                <label class="block font-label text-[11px] text-light-on-surface">Konfirmasi Password <span id="u-password-confirm-required" class="text-red-500">*</span></label>
                <input type="password" name="password_confirmation" id="u-password-confirmation" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15" placeholder="Ulangi password">
            </div>

            <div class="sm:col-span-2 flex justify-end gap-3 border-t border-slate-200 pt-4">
                <button type="button" onclick="closeUserModal()" class="rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 hover:bg-slate-50">Batal</button>
                <button type="submit" class="rounded-lg bg-emerald-700 px-3 py-2 font-label text-[12px] text-white shadow-sm shadow-emerald-900/10 hover:bg-emerald-800">Simpan Akun</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Hapus Akun -->
<div id="modal-delete" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 p-4 backdrop-blur-[2px]">
    <div class="w-full max-w-lg rounded-lg border border-slate-200 bg-white p-4 shadow-xl shadow-slate-900/10">
        <div class="flex items-start justify-between gap-4 border-b border-slate-200 pb-4">
            <div>
                <p class="font-label text-[11px] uppercase tracking-[0.08em] text-red-600">Keamanan Akun</p>
                <h3 class="mt-1 font-headline text-[16px] font-semibold text-light-on-surface">Hapus Pengguna?</h3>
                <p class="mt-1 font-body text-[12px] text-light-outline">Tindakan ini akan menghapus akses akun pengguna.</p>
            </div>
            <button type="button" onclick="closeDeleteModal()" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-700"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
        </div>
        <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
            <p id="delete-user-name" class="font-label text-[12px] text-light-on-surface">-</p>
            <p id="delete-user-email" class="mt-0.5 font-body text-[12px] text-light-outline">-</p>
        </div>
        <p class="mt-4 font-body text-[12px] text-slate-600">Apakah kamu yakin ingin menghapus akun <span id="delete-user-confirm-name" class="font-semibold text-light-on-surface">-</span>? Tindakan ini perlu dipertimbangkan karena dapat memengaruhi data yang berkaitan dengan pengguna.</p>
        <form id="form-delete" method="POST" action="#" class="mt-5 flex justify-end gap-3 border-t border-slate-200 pt-4">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeDeleteModal()" class="rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 hover:bg-slate-50">Batal</button>
            <button type="submit" class="rounded-lg bg-red-600 px-3 py-2 font-label text-[12px] text-white shadow-sm shadow-red-900/10 hover:bg-red-700">Ya, Hapus</button>
        </form>
    </div>
</div>
<script>
(function(){
  var btn=document.getElementById('btn-bulk-delete-pengguna');
  var countEl=document.getElementById('pengguna-selected-count');
  var idsWrap=document.getElementById('pengguna-bulk-ids');
  function rows(){ return Array.prototype.slice.call(document.querySelectorAll('.row-check-pengguna:not(:disabled)')); }
  function checked(){ return rows().filter(function(c){ return c.checked; }); }
  function sync(){
    var c=checked();
    var selectAll=document.getElementById('select-all-pengguna');
    if(countEl) countEl.textContent=c.length;
    if(btn) btn.disabled=c.length===0;
    if(selectAll){
      var r=rows();
      selectAll.checked = r.length>0 && c.length===r.length;
      selectAll.indeterminate = c.length>0 && c.length<r.length;
    }
  }
  document.addEventListener('change', function(e){
    if(!e.target) return;
    if(e.target.id === 'select-all-pengguna'){
      rows().forEach(function(c){ c.checked=e.target.checked; });
      sync();
      return;
    }
    if(e.target.classList && e.target.classList.contains('row-check-pengguna')) sync();
  });
  window.confirmBulkDeletePengguna=function(e){
    var c=checked();
    if(c.length===0){ e.preventDefault(); return false; }
    if(!confirm('Hapus '+c.length+' akun pengguna terpilih? Tindakan ini tidak dapat dibatalkan.')){ e.preventDefault(); return false; }
    if(idsWrap){ idsWrap.innerHTML=''; c.forEach(function(cb){ var i=document.createElement('input'); i.type='hidden'; i.name='ids[]'; i.value=cb.value; idsWrap.appendChild(i); }); }
    return true;
  };
  window.syncPenggunaBulkSelection = sync;
  sync();
})();
</script>
@endsection

@push('scripts')
<script>
function openUserModal(user = null) {
    const modal = document.getElementById('modal-user');
    const form = document.getElementById('form-user');
    const method = document.getElementById('form-user-method');
    const title = document.getElementById('modal-user-title');
    const subtitle = document.getElementById('modal-user-subtitle');
    const pass = document.getElementById('u-password');
    const pass2 = document.getElementById('u-password-confirmation');
    const req1 = document.getElementById('u-password-required');
    const req2 = document.getElementById('u-password-confirm-required');
    const hint = document.getElementById('u-password-hint');

    modal.classList.remove('hidden'); modal.classList.add('flex');
    form.reset();
    document.getElementById('form-user-id').value = '';
    document.getElementById('form-user-errors').classList.add('hidden');
    document.getElementById('form-user-errors-list').innerHTML = '';

    if (user && user.id) {
        document.getElementById('form-user-id').value = user.id;
        title.textContent = 'Edit Akun Pengguna';
        subtitle.textContent = 'Perbarui data akun. Kosongkan password jika tidak ingin mengubahnya.';
        form.action = "{{ url('admin/pengguna') }}/" + user.id;
        method.value = 'PUT';
        document.getElementById('u-name').value = user.name || '';
        document.getElementById('u-email').value = user.email || '';
        document.getElementById('u-username').value = user.username || '';
        document.getElementById('u-role').value = user.role || 'admin';
        document.getElementById('u-status').value = user.status || 'aktif';
        pass.required = false; pass2.required = false;
        req1.classList.add('hidden'); req2.classList.add('hidden');
        hint.textContent = 'Kosongkan jika password tidak diubah.';
    } else {
        title.textContent = 'Tambah Akun Pengguna';
        subtitle.textContent = 'Buat akun baru dengan peran dan status yang sesuai.';
        form.action = "{{ route('admin.pengguna.store') }}";
        method.value = 'POST';
        pass.required = true; pass2.required = true;
        req1.classList.remove('hidden'); req2.classList.remove('hidden');
        hint.textContent = 'Wajib saat membuat akun baru (minimal 8 karakter).';
    }
}
function closeUserModal(){ const m=document.getElementById('modal-user'); m.classList.add('hidden'); m.classList.remove('flex'); }
function openDeleteModal(button) {
    const modal = document.getElementById('modal-delete');
    const form = document.getElementById('form-delete');
    const name = button.dataset.userName || 'pengguna ini';
    const email = button.dataset.userEmail || '-';
    form.action = "{{ url('admin/pengguna') }}/" + button.dataset.userId;
    document.getElementById('delete-user-name').textContent = name;
    document.getElementById('delete-user-email').textContent = email;
    document.getElementById('delete-user-confirm-name').textContent = name;
    modal.classList.remove('hidden'); modal.classList.add('flex');
}
function closeDeleteModal(){ const m=document.getElementById('modal-delete'); m.classList.add('hidden'); m.classList.remove('flex'); }

// Buka kembali modal Edit beserta pesan validasi bila update gagal.
document.addEventListener('DOMContentLoaded', function () {
    const modalErrors = @json($errors->all());
    if (!modalErrors.length) return;

    @if(old('user_id'))
        openUserModal({
            id: {{ (int) old('user_id') }},
            name: @json(old('name', '')),
            email: @json(old('email', '')),
            username: @json(old('username', '')),
            role: @json(old('role', '')),
            status: @json(old('status', ''))
        });

        const list = document.getElementById('form-user-errors-list');
        modalErrors.forEach(function (message) {
            const item = document.createElement('li');
            item.textContent = message;
            list.appendChild(item);
        });
        document.getElementById('form-user-errors').classList.remove('hidden');
    @endif
});

// Real-time search/filter/pagination (AJAX, tanpa reload halaman)
(function () {
    var isLoading = false;
    var searchTimer = null;

    function qs(id) { return document.getElementById(id); }
    function buildUrl(pageUrl) {
        var url = pageUrl ? new URL(pageUrl, window.location.origin) : new URL("{{ route('admin.pengguna.index') }}", window.location.origin);
        var q = (qs('pengguna-filter-q') ? qs('pengguna-filter-q').value : '').trim();
        var status = qs('pengguna-filter-status') ? qs('pengguna-filter-status').value : 'semua';
        var perPage = qs('pengguna-filter-per-page') ? qs('pengguna-filter-per-page').value : '{{ $perPage ?? 10 }}';
        var perPageInList = document.querySelector('#pengguna-list select[name="per_page"]');
        if (perPageInList && perPageInList.value) perPage = perPageInList.value;
        if (q) url.searchParams.set('q', q); else url.searchParams.delete('q');
        if (status && status !== 'semua') url.searchParams.set('status', status); else url.searchParams.delete('status');
        url.searchParams.set('per_page', perPage || '10');
        if (!pageUrl) url.searchParams.delete('page');
        return url.toString();
    }

    async function loadList(url, pushState) {
        if (isLoading) return;
        var list = qs('pengguna-list');
        if (!list) return;
        isLoading = true;
        try {
            var res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' }, cache: 'no-store' });
            if (!res.ok) throw new Error('Gagal memuat data pengguna.');
            var html = await res.text();
            var doc = new DOMParser().parseFromString(html, 'text/html');
            var fresh = doc.getElementById('pengguna-list');
            if (!fresh) throw new Error('Daftar pengguna tidak ditemukan.');
            list.replaceWith(fresh);
            var freshBadge = doc.getElementById('pengguna-total-badge');
            var badge = qs('pengguna-total-badge');
            if (freshBadge && badge) badge.textContent = freshBadge.textContent;
            if (pushState !== false) window.history.replaceState({}, '', url);
            if (window.syncPenggunaBulkSelection) window.syncPenggunaBulkSelection();
        } catch (e) {
            console.error(e);
        } finally {
            isLoading = false;
        }
    }

    function submitFilters() {
        var hidden = qs('pengguna-filter-per-page');
        var perPageInList = document.querySelector('#pengguna-list select[name="per_page"]');
        if (hidden && perPageInList) hidden.value = perPageInList.value;
        loadList(buildUrl(), true);
    }

    var form = qs('pengguna-filter-form');
    if (form) form.addEventListener('submit', function (e) { e.preventDefault(); submitFilters(); });

    document.addEventListener('input', function (e) {
        if (!e.target || !e.target.matches('[data-pengguna-search]')) return;
        clearTimeout(searchTimer);
        searchTimer = setTimeout(submitFilters, 300);
    });

    document.addEventListener('change', function (e) {
        var el = e.target;
        if (!el) return;
        if (el.matches('[data-pengguna-filter]')) { submitFilters(); return; }
        if (el.matches('#pengguna-list select[name="per_page"]')) {
            var hidden = qs('pengguna-filter-per-page');
            if (hidden) hidden.value = el.value;
            submitFilters();
        }
    });

    document.addEventListener('click', function (e) {
        var reset = e.target.closest('[data-pengguna-reset]');
        if (reset) {
            e.preventDefault();
            if (qs('pengguna-filter-q')) qs('pengguna-filter-q').value = '';
            if (qs('pengguna-filter-status')) qs('pengguna-filter-status').value = 'semua';
            if (qs('pengguna-filter-per-page')) qs('pengguna-filter-per-page').value = '{{ $perPage ?? 10 }}';
            loadList(reset.getAttribute('href'), true);
            return;
        }
        var pageLink = e.target.closest('#pengguna-list a[href]');
        if (pageLink) {
            var href = pageLink.getAttribute('href') || '';
            if (href.indexOf('page=') !== -1 || href.indexOf('per_page=') !== -1) {
                e.preventDefault();
                loadList(href, true);
            }
        }
    });

    // Intercept per-page form submit from shared pagination partial (onchange=this.form.submit())
    document.addEventListener('submit', function (e) {
        var f = e.target;
        if (f && f.closest && f.closest('#pengguna-list') && f.querySelector('select[name="per_page"]')) {
            e.preventDefault();
            var sel = f.querySelector('select[name="per_page"]');
            var hidden = qs('pengguna-filter-per-page');
            if (hidden && sel) hidden.value = sel.value;
            submitFilters();
        }
    }, true);
})();
</script>
@endpush
