@extends('layouts.admin.admin')

@section('title', 'Data Kelas - SIKELA')

@section('content')
<main class="flex-1 space-y-6 px-4 py-6 pb-24 sm:px-6 lg:px-8">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="flex items-start gap-4">
            <div class="mt-1 hidden h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100 sm:flex">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9-4 9 4-9 4-9-4z"/><path stroke-linecap="round" stroke-linejoin="round" d="M7 10v4c0 1.657 2.239 3 5 3s5-1.343 5-3v-4"/></svg>
            </div>
            <div>
                <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-label-sm text-light-outline">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
                    <span>/</span><span>Data Master</span><span>/</span><span class="text-light-primary">Data Kelas</span>
                </nav>
                <h2 class="mt-1 font-headline text-headline-md tracking-tight text-light-on-surface">Data Kelas</h2>
                <p class="mt-1 font-body text-body-sm text-light-outline">Kelola rombongan belajar, tingkat, dan keterkaitannya dengan tahun ajaran.</p>
            </div>
        </div>
        <button type="button" onclick="openKelasModal()" class="inline-flex items-center gap-2 rounded-lg bg-emerald-700 px-4 py-2.5 font-label text-label-md text-white shadow-sm shadow-emerald-900/10 transition hover:bg-emerald-800">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Kelas</span>
        </button>
    </div>

    @if(session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50/80 px-4 py-3 text-emerald-800">
            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p class="font-body text-body-sm">{{ session('success') }}</p>
        </div>
    @endif
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50/80 px-4 py-3 text-red-700">
            <ul class="list-disc pl-5 font-body text-body-sm">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <article class="rounded-xl border border-light-outline-variant bg-white p-5 shadow-sm shadow-slate-200/40">
            <p class="font-label text-label-md text-light-outline">Total Kelas</p>
            <p class="mt-3 font-headline text-headline-lg tracking-tight text-light-on-surface tabular-nums">{{ $kelas->count() }}</p>
            <p class="mt-2 font-body text-body-sm text-light-outline">Rombongan belajar terdaftar.</p>
        </article>
        <article class="rounded-xl border border-emerald-200/70 bg-emerald-50/40 p-5 shadow-sm shadow-emerald-100/40">
            <p class="font-label text-label-md text-emerald-800/80">Kelas Aktif</p>
            <p class="mt-3 font-headline text-headline-lg tracking-tight text-emerald-950 tabular-nums">{{ $kelas->where('status', 'Aktif')->count() }}</p>
            <p class="mt-2 font-body text-body-sm text-emerald-800/70">Siap digunakan untuk penempatan siswa.</p>
        </article>
        <article class="rounded-xl border border-light-outline-variant bg-white p-5 shadow-sm shadow-slate-200/40">
            <p class="font-label text-label-md text-light-outline">Siswa Tertampung</p>
            <p class="mt-3 font-headline text-headline-lg tracking-tight text-light-on-surface tabular-nums">{{ $kelas->sum(fn($k) => $k->siswa ? $k->siswa->count() : 0) }}</p>
            <p class="mt-2 font-body text-body-sm text-light-outline">Total siswa terhubung ke kelas.</p>
        </article>
    </section>

    <section class="rounded-xl border border-light-outline-variant bg-white shadow-sm shadow-slate-200/40">
        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-light-outline-variant px-5 py-4">
            <div>
                <h3 class="font-headline text-title-lg text-light-on-surface">Daftar Kelas</h3>
                <p class="mt-0.5 font-body text-body-sm text-light-outline">Pantau komposisi kelas, tahun ajaran, dan jumlah siswa.</p>
            </div>
            <div class="grid w-full grid-cols-1 gap-3 md:w-auto md:grid-cols-[minmax(0,280px)_180px_auto]">
                <label class="relative block">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input type="text" id="k-search" placeholder="Cari kelas, tingkat, tahun ajaran..." class="w-full rounded-lg border border-slate-300 py-2.5 pl-9 pr-3 font-body text-body-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                </label>
                <select id="k-status" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                    <option value="">Semua Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
                <button type="button" onclick="resetKelasFilter()" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 font-label text-label-sm text-slate-700 hover:bg-slate-50">Reset</button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] border-collapse text-left">
                <thead>
                    <tr class="border-b border-light-outline-variant bg-slate-50/80 font-label text-label-sm uppercase tracking-[0.06em] text-light-outline">
                        <th class="px-5 py-3.5">No.</th>
                        <th class="px-5 py-3.5">Nama Kelas</th>
                        <th class="px-5 py-3.5">Tingkat</th>
                        <th class="px-5 py-3.5">Tahun Ajaran</th>
                        <th class="px-5 py-3.5">Jumlah Siswa</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="kelas-tbody" class="divide-y divide-light-outline-variant font-body text-body-sm">
                    @forelse($kelas as $index => $k)
                    <tr class="transition hover:bg-slate-50/70" data-status="{{ $k->status }}">
                        <td class="px-5 py-4 tabular-nums text-light-outline">{{ $index + 1 }}</td>
                        <td class="px-5 py-4">
                            <div class="font-medium text-light-on-surface">{{ $k->nama_kelas }}</div>
                            <div class="mt-0.5 text-xs text-light-outline">Rombel {{ $k->tingkat_kelas }}</div>
                        </td>
                        <td class="px-5 py-4"><span class="inline-flex rounded-md bg-slate-100 px-2.5 py-1 font-label text-label-sm text-slate-700 ring-1 ring-slate-200">{{ $k->tingkat_kelas }}</span></td>
                        <td class="px-5 py-4 text-light-on-surface">{{ $k->tahunAjaran->tahun ?? $k->tahun_ajaran ?? '-' }}</td>
                        <td class="px-5 py-4">
                            <span class="tabular-nums font-medium text-light-on-surface">{{ $k->siswa ? $k->siswa->count() : 0 }}</span>
                            <span class="text-light-outline">siswa</span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 font-label text-label-sm {{ $k->status == 'Aktif' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-slate-100 text-slate-600 ring-1 ring-slate-200' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $k->status == 'Aktif' ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                {{ $k->status }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <button type="button" onclick='detailKelas(@json($k->load(["siswa","tahunAjaran"])))' title="Detail" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-800"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg></button>
                                <button type="button" onclick='openKelasModal(@json($k))' title="Edit" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-700"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg></button>
                                <form action="{{ route('admin.kelas.destroy', $k->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-14 text-center">
                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9-4 9 4-9 4-9-4z"/><path stroke-linecap="round" stroke-linejoin="round" d="M7 10v4c0 1.657 2.239 3 5 3s5-1.343 5-3v-4"/></svg>
                            </div>
                            <p class="mt-4 font-label text-label-lg text-light-on-surface">Belum ada data kelas</p>
                            <p class="mt-1 font-body text-body-sm text-light-outline">Tambahkan kelas agar siswa dapat dikelompokkan per rombel.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>

<div id="modal-kelas" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 p-4 backdrop-blur-[2px]">
    <div class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-900/10">
        <div class="flex items-start justify-between gap-4 border-b border-slate-200 pb-4">
            <div>
                <p class="font-label text-label-sm uppercase tracking-[0.08em] text-emerald-700">Data Master</p>
                <h3 id="modal-kelas-title" class="mt-1 font-headline text-headline-sm text-light-on-surface">Tambah Data Kelas</h3>
                <p class="mt-1 font-body text-body-sm text-light-outline">Isi identitas rombel dan hubungkan dengan tahun ajaran.</p>
            </div>
            <button type="button" onclick="closeKelasModal()" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-700"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
        </div>
        <form id="form-kelas" method="POST" action="{{ route('admin.kelas.store') }}" class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
            @csrf
            <input type="hidden" name="_method" id="form-kelas-method" value="POST">
            <div class="sm:col-span-2">
                <label class="block font-label text-label-sm text-light-on-surface">Nama Kelas <span class="text-red-500">*</span></label>
                <input type="text" name="nama_kelas" id="k-nama" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 font-body text-body-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15" placeholder="Contoh: X-A">
            </div>
            <div>
                <label class="block font-label text-label-sm text-light-on-surface">Tingkat <span class="text-red-500">*</span></label>
                <select name="tingkat_kelas" id="k-tingkat" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 font-body text-body-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                    <option value="X">X</option><option value="XI">XI</option><option value="XII">XII</option>
                </select>
            </div>
            <div>
                <label class="block font-label text-label-sm text-light-on-surface">Status <span class="text-red-500">*</span></label>
                <select name="status" id="k-form-status" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 font-body text-body-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                    <option value="Aktif">Aktif</option><option value="Nonaktif">Nonaktif</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="block font-label text-label-sm text-light-on-surface">Tahun Ajaran</label>
                <select name="tahun_ajaran_id" id="k-tahun-ajaran" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 font-body text-body-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                    <option value="">- Pilih Tahun Ajaran -</option>
                    @foreach($tahunAjarans as $ta)
                        <option value="{{ $ta->id }}">{{ $ta->tahun }} {{ $ta->is_active ? '(Aktif)' : '' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2 flex justify-end gap-3 border-t border-slate-200 pt-4">
                <button type="button" onclick="closeKelasModal()" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 font-label text-label-md text-slate-700 hover:bg-slate-50">Batal</button>
                <button type="submit" class="rounded-lg bg-emerald-700 px-4 py-2.5 font-label text-label-md text-white shadow-sm shadow-emerald-900/10 hover:bg-emerald-800">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<div id="modal-detail-kelas" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 p-4 backdrop-blur-[2px]">
    <div class="w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-2xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-900/10">
        <div class="flex items-start justify-between gap-4 border-b border-slate-200 pb-4">
            <div>
                <p class="font-label text-label-sm uppercase tracking-[0.08em] text-emerald-700">Detail Kelas</p>
                <h3 id="detail-kelas-title" class="mt-1 font-headline text-headline-sm text-light-on-surface">Detail Kelas</h3>
            </div>
            <button type="button" onclick="closeDetailKelas()" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-700"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
        </div>
        <div id="detail-kelas-info" class="mt-5 grid grid-cols-1 gap-3 rounded-xl bg-slate-50 p-4 font-body text-body-sm ring-1 ring-slate-200 sm:grid-cols-2"></div>
        <div class="mt-5">
            <h4 class="font-label text-label-lg text-light-on-surface">Daftar Siswa Terdaftar</h4>
            <p class="mt-0.5 font-body text-body-sm text-light-outline">Siswa yang saat ini terhubung dengan kelas ini.</p>
        </div>
        <div id="detail-kelas-siswa" class="mt-3 max-h-60 overflow-y-auto rounded-xl border border-slate-200"></div>
        <div class="mt-5 flex justify-end border-t border-slate-200 pt-4">
            <button type="button" onclick="closeDetailKelas()" class="rounded-lg bg-emerald-700 px-4 py-2.5 font-label text-label-md text-white hover:bg-emerald-800">Tutup</button>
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
        modal.classList.remove('hidden'); modal.classList.add('flex');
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
    function closeKelasModal(){ const m=document.getElementById('modal-kelas'); m.classList.add('hidden'); m.classList.remove('flex'); }
    function detailKelas(data) {
        const modal = document.getElementById('modal-detail-kelas');
        const info = document.getElementById('detail-kelas-info');
        const siswaContainer = document.getElementById('detail-kelas-siswa');
        const ta = (data.tahun_ajaran && typeof data.tahun_ajaran === 'object' && data.tahun_ajaran.tahun) ? data.tahun_ajaran.tahun : ((typeof data.tahun_ajaran === 'string' ? data.tahun_ajaran : '') || '-');
        document.getElementById('detail-kelas-title').textContent = `Detail Kelas - ${data.nama_kelas || ''}`;
        info.innerHTML = `
            <div><p class="text-xs uppercase tracking-wide text-slate-500">Tingkat</p><p class="mt-1 font-medium text-slate-800">${data.tingkat_kelas || '-'}</p></div>
            <div><p class="text-xs uppercase tracking-wide text-slate-500">Tahun Ajaran</p><p class="mt-1 font-medium text-slate-800">${ta}</p></div>
            <div><p class="text-xs uppercase tracking-wide text-slate-500">Jumlah Siswa</p><p class="mt-1 font-medium text-slate-800">${data.siswa ? data.siswa.length : 0} siswa</p></div>
            <div><p class="text-xs uppercase tracking-wide text-slate-500">Status</p><p class="mt-1"><span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 font-label text-label-sm ${data.status == 'Aktif' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-slate-100 text-slate-600 ring-1 ring-slate-200'}"><span class="h-1.5 w-1.5 rounded-full ${data.status == 'Aktif' ? 'bg-emerald-500' : 'bg-slate-400'}"></span>${data.status || '-'}</span></p></div>`;
        if (data.siswa && data.siswa.length > 0) {
            siswaContainer.innerHTML = `<table class="w-full text-left font-body text-body-sm"><thead class="bg-slate-50 font-label text-label-sm text-slate-500"><tr><th class="px-4 py-3">NIS</th><th class="px-4 py-3">Nama Siswa</th><th class="px-4 py-3">Status</th></tr></thead><tbody class="divide-y divide-slate-200">${data.siswa.map(s => `<tr><td class="px-4 py-3 font-mono text-mono-sm text-slate-600">${s.NIS || s.nis || '-'}</td><td class="px-4 py-3 text-slate-800">${s.nama_lengkap || s.nama || '-'}</td><td class="px-4 py-3 text-slate-600">${s.status || '-'}</td></tr>`).join('')}</tbody></table>`;
        } else {
            siswaContainer.innerHTML = '<div class="px-4 py-10 text-center"><p class="font-label text-label-md text-slate-700">Belum ada siswa di kelas ini.</p><p class="mt-1 font-body text-body-sm text-slate-500">Siswa yang ditempatkan ke kelas ini akan muncul di sini.</p></div>';
        }
        modal.classList.remove('hidden'); modal.classList.add('flex');
    }
    function closeDetailKelas(){ const m=document.getElementById('modal-detail-kelas'); m.classList.add('hidden'); m.classList.remove('flex'); }
    function resetKelasFilter(){ document.getElementById('k-search').value=''; document.getElementById('k-status').value=''; filterKelasTable(); }
    function filterKelasTable(){
        const q=(document.getElementById('k-search').value||'').toLowerCase();
        const st=document.getElementById('k-status').value;
        document.querySelectorAll('#kelas-tbody tr[data-status]').forEach(row=>{
            const text=row.innerText.toLowerCase();
            const okQ=!q || text.includes(q);
            const okS=!st || row.dataset.status===st;
            row.style.display = (okQ && okS) ? '' : 'none';
        });
    }
    document.addEventListener('DOMContentLoaded', function(){
        document.getElementById('k-search').addEventListener('input', filterKelasTable);
        document.getElementById('k-status').addEventListener('change', filterKelasTable);
    });
</script>
@endpush
