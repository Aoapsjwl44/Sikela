@extends('layouts.admin.admin')

@section('title', 'Tahun Ajaran - SIKELA')

@section('content')
    <main class="flex-1 space-y-5 px-4 py-4 pb-16 sm:px-5 lg:px-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div class="flex min-w-0 flex-1 items-start gap-4">
                <div
                    class="mt-1 hidden h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100 sm:flex">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 7V3m8 4V3m-9 8h10m-12 8h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <nav aria-label="Breadcrumb"
                        class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
                        <span>/</span><span>Data Master</span><span>/</span><span class="text-light-primary">Tahun
                            Ajaran</span>
                    </nav>
                    <h2 class="mt-1 font-headline text-[20px] font-semibold leading-7 tracking-tight text-light-on-surface">
                        Tahun Ajaran</h2>
                    <p class="mt-1 font-body text-[12px] text-light-outline">Atur periode akademik sekolah dan tentukan
                        tahun ajaran yang sedang aktif. Mengaktifkan tahun ajaran akan mengarahkan data admin ke periode
                        tersebut.</p>
                </div>
            </div>
            <button type="button" onclick="openTaModal()"
                class="inline-flex items-center gap-2 rounded-lg bg-emerald-700 px-3 py-2 font-label text-[12px] text-white shadow-sm shadow-emerald-900/10 transition hover:bg-emerald-800">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Tahun Ajaran</span>
            </button>
        </div>

        @php $aktif = $tahunAjarans->firstWhere('is_active', true); @endphp
        <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-label text-[12px] text-light-outline">Total Tahun Ajaran</p>
                        <p
                            class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">
                            {{ $tahunAjarans->count() }}</p>
                        <p class="mt-1.5 font-body text-[12px] text-light-outline">Periode yang terdaftar di sistem.</p>
                    </div>
                    <div
                        class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-50 text-slate-600 ring-1 ring-slate-200">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                </div>
            </article>
            <article class="rounded-lg border border-emerald-200/70 bg-emerald-50/40 p-4 shadow-sm shadow-emerald-100/40">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-label text-[12px] text-emerald-800/80">Tahun Ajaran Aktif</p>
                        <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-emerald-950">
                            {{ $aktif->tahun ?? 'Belum ditetapkan' }}</p>
                        <p class="mt-1.5 font-body text-[12px] text-emerald-800/70">Acuan data kelas, siswa, tagihan,
                            transaksi, dan dashboard.</p>
                    </div>
                    <div
                        class="flex h-9 w-9 items-center justify-center rounded-lg bg-white text-emerald-700 ring-1 ring-emerald-200">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                </div>
            </article>
            <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-label text-[12px] text-light-outline">Kebijakan Sistem</p>
                        <p class="mt-3 font-label text-title-md text-light-on-surface">Satu periode aktif</p>
                        <p class="mt-1.5 font-body text-[12px] text-light-outline">Aktivasi tahun ajaran baru memicu promosi
                            otomatis (idempoten). Data tahun sebelumnya tetap tersimpan sebagai arsip.</p>
                    </div>
                    <div
                        class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-50 text-slate-600 ring-1 ring-slate-200">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" />
                        </svg>
                    </div>
                </div>
            </article>
        </section>

        <section class="rounded-lg border border-light-outline-variant bg-white shadow-sm shadow-slate-200/40">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-light-outline-variant px-4 py-3">
                <div>
                    <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Daftar Tahun Ajaran</h3>
                    <p class="mt-0.5 font-body text-[12px] text-light-outline">Kelola periode akademik. Aktifkan tahun
                        ajaran untuk melihat/beralih data (termasuk arsip).</p>
                </div>
                <div
                    class="rounded-lg bg-slate-50 px-3 py-2 font-label text-[11px] text-light-outline ring-1 ring-slate-200">
                    {{ $tahunAjarans->count() }} data</div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[860px] border-collapse text-left">
                    <thead>
                        <tr
                            class="border-b border-light-outline-variant bg-slate-50/80 font-label text-[11px] uppercase tracking-[0.06em] text-light-outline">
                            <th class="px-3 py-2.5">No.</th>
                            <th class="px-3 py-2.5">Tahun Ajaran</th>
                            <th class="px-3 py-2.5">Periode</th>
                            <th class="px-3 py-2.5">Status</th>
                            <th class="px-3 py-2.5">Pembaruan Terakhir</th>
                            <th class="px-3 py-2.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant font-body text-[12px]">
                        @forelse($tahunAjarans as $index => $ta)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-4 py-3 tabular-nums text-light-outline">{{ $index + 1 }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-light-on-surface">{{ $ta->tahun }}</div>
                                </td>
                                <td class="px-4 py-3 text-light-outline">
                                    @if ($ta->tanggal_mulai || $ta->tanggal_selesai)
                                        {{ optional($ta->tanggal_mulai)->format('d M Y') ?? '-' }} s.d.
                                        {{ optional($ta->tanggal_selesai)->format('d M Y') ?? '-' }}
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span
                                        class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 font-label text-[11px] {{ $ta->is_active ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-slate-100 text-slate-600 ring-1 ring-slate-200' }}">
                                        <span
                                            class="h-1.5 w-1.5 rounded-full {{ $ta->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                        {{ $ta->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-light-outline">
                                    {{ optional($ta->updated_at)->format('d M Y, H:i') ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-1.5">
                                        @if (!$ta->is_active)
                                            <form action="{{ route('admin.tahun-ajaran.activate', $ta->id) }}"
                                                method="POST" class="inline-flex"
                                                data-admin-confirm="Aktifkan tahun ajaran {{ $ta->tahun }}? Data admin akan mengikuti tahun ajaran ini. Jika ini tahun ajaran baru, sistem akan menyiapkan kelas & promosi siswa otomatis secara idempoten (data tahun sebelumnya tetap aman)."
                                                data-admin-confirm-title="Aktifkan Tahun Ajaran"
                                                data-admin-confirm-label="Ya, Aktifkan"
                                                data-admin-confirm-variant="primary">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" title="Aktifkan tahun ajaran"
                                                    aria-label="Aktifkan tahun ajaran {{ $ta->tahun }}"
                                                    class="admin-action">
                                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                        stroke-width="1.8" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                        <button type="button" onclick='openTaModal(@json($ta))'
                                            title="Edit tahun ajaran" aria-label="Edit tahun ajaran {{ $ta->tahun }}"
                                            class="admin-action">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                            </svg>
                                        </button>
                                        <form action="{{ route('admin.tahun-ajaran.destroy', $ta->id) }}" method="POST"
                                            class="inline-flex"
                                            data-admin-confirm="Yakin ingin menghapus tahun ajaran {{ $ta->tahun }}? Data yang dihapus tidak dapat dikembalikan."
                                            data-admin-confirm-title="Hapus Tahun Ajaran"
                                            data-admin-confirm-label="Ya, Hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus tahun ajaran"
                                                aria-label="Hapus tahun ajaran {{ $ta->tahun }}"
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
                                <td colspan="6" class="px-4 py-10 text-center">
                                    <div
                                        class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M8 7V3m8 4V3m-9 8h10m-12 8h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <p class="mt-4 font-label text-[13px] text-light-on-surface">Belum ada tahun ajaran</p>
                                    <p class="mt-1 font-body text-[12px] text-light-outline">Tambahkan periode akademik
                                        pertama untuk mulai menghubungkan data kelas.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <div id="modal-ta"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 p-4 backdrop-blur-[2px]">
        <div class="w-full max-w-lg rounded-lg border border-slate-200 bg-white p-4 shadow-xl shadow-slate-900/10">
            <div class="flex items-start justify-between gap-4 border-b border-slate-200 pb-4">
                <div>
                    <p class="font-label text-[11px] uppercase tracking-[0.08em] text-emerald-700">Data Master</p>
                    <h3 id="modal-ta-title" class="mt-1 font-headline text-[16px] font-semibold text-light-on-surface">
                        Tambah Tahun Ajaran</h3>
                    <p class="mt-1 font-body text-[12px] text-light-outline">Gunakan format yang konsisten, misalnya
                        2025/2026.</p>
                </div>
                <button type="button" onclick="closeTaModal()"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-700"><svg
                        class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg></button>
            </div>
            <form id="form-ta" method="POST" action="{{ route('admin.tahun-ajaran.store') }}"
                class="mt-5 space-y-5">
                @csrf
                <input type="hidden" name="_method" id="form-ta-method" value="POST">
                <div>
                    <label class="block font-label text-[11px] text-light-on-surface">Tahun Ajaran <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="tahun" id="ta-tahun" required placeholder="Contoh: 2025/2026"
                        class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 font-body text-[12px] text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block font-label text-[11px] text-light-on-surface">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" id="ta-mulai"
                            class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 font-body text-[12px] text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                    </div>
                    <div>
                        <label class="block font-label text-[11px] text-light-on-surface">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" id="ta-selesai"
                            class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 font-body text-[12px] text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        <p class="mt-1 font-body text-[11px] text-slate-500">Dipakai scheduler rollover otomatis.</p>
                    </div>
                </div>
                <label class="flex items-start gap-3 rounded-lg border border-slate-200 bg-slate-50/70 px-3.5 py-3">
                    <input type="checkbox" name="is_active" id="ta-active" value="1"
                        class="mt-0.5 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                    <span>
                        <span class="block font-label text-[12px] text-light-on-surface">Jadikan tahun ajaran aktif</span>
                        <span class="mt-0.5 block font-body text-[12px] text-light-outline">Jika tahun ajaran baru
                            diaktifkan, sistem menyiapkan kelas & promosi siswa otomatis (idempoten). Data tahun sebelumnya
                            tetap jadi arsip.</span>
                    </span>
                </label>
                <div class="flex justify-end gap-3 border-t border-slate-200 pt-4">
                    <button type="button" onclick="closeTaModal()"
                        class="rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 transition hover:bg-slate-50">Batal</button>
                    <button type="submit"
                        class="rounded-lg bg-emerald-700 px-3 py-2 font-label text-[12px] text-white shadow-sm shadow-emerald-900/10 transition hover:bg-emerald-800">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function openTaModal(data = null) {
            const modal = document.getElementById('modal-ta');
            const form = document.getElementById('form-ta');
            const title = document.getElementById('modal-ta-title');
            const method = document.getElementById('form-ta-method');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            if (data && data.id) {
                title.textContent = 'Edit Tahun Ajaran';
                form.action = `/admin/tahun-ajaran/${data.id}`;
                method.value = 'PUT';
                document.getElementById('ta-tahun').value = data.tahun || '';
                document.getElementById('ta-mulai').value = data.tanggal_mulai ? String(data.tanggal_mulai).substring(0,
                    10) : '';
                document.getElementById('ta-selesai').value = data.tanggal_selesai ? String(data.tanggal_selesai).substring(
                    0, 10) : '';
                document.getElementById('ta-active').checked = !!data.is_active;
            } else {
                title.textContent = 'Tambah Tahun Ajaran';
                form.action = "{{ route('admin.tahun-ajaran.store') }}";
                method.value = 'POST';
                form.reset();
            }
        }

        function closeTaModal() {
            const modal = document.getElementById('modal-ta');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
@endpush
