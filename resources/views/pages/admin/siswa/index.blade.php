@extends('layouts.admin.admin')

@section('title', 'Data Siswa — SIKELA v2.0')

@section('content')
<div class="space-y-6 pb-24">
    <div class="flex flex-wrap items-start justify-between gap-4">
      <div class="flex items-start gap-4">
        <div class="mt-1 hidden h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100 sm:flex">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
        </div>
        <div>
          <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-label-sm text-light-outline">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
            <span>/</span><span>Data Master</span><span>/</span><span class="text-light-primary">Data Siswa</span>
          </nav>
          <h2 class="mt-1 font-headline text-headline-md tracking-tight text-light-on-surface">Data Siswa</h2>
          <p class="mt-1 font-body text-body-sm text-light-outline">Kelola identitas siswa, penempatan kelas, wali, dan status akademik secara terpusat.</p>
        </div>
      </div>
      <button type="button" onclick="openSiswaModal()" class="inline-flex items-center gap-2 rounded-lg bg-emerald-700 px-4 py-2.5 font-label text-label-md text-white shadow-sm shadow-emerald-900/10 transition hover:bg-emerald-800">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        <span>Tambah Siswa</span>
      </button>
    </div>

    <!-- Kartu Statistik Ringkasan Data Siswa -->
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan Data Siswa">
      <article class="rounded-xl border border-light-outline-variant bg-white p-5 shadow-sm shadow-slate-200/40">
        <div class="flex items-start justify-between gap-3">
          <div>
            <p class="font-label text-label-md text-light-outline">Total Siswa</p>
            <p id="stat-total-siswa" class="mt-3 font-headline text-headline-lg tracking-tight text-light-on-surface tabular-nums">0</p>
            <p class="mt-2 font-body text-body-sm text-light-outline">Seluruh data siswa tercatat.</p>
          </div>
          <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-50 text-slate-600 ring-1 ring-slate-200"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0z"/></svg></div>
        </div>
      </article>
      <article class="rounded-xl border border-emerald-200/70 bg-emerald-50/40 p-5 shadow-sm shadow-emerald-100/40">
        <div class="flex items-start justify-between gap-3">
          <div>
            <p class="font-label text-label-md text-emerald-800/80">Siswa Aktif</p>
            <p id="stat-aktif-siswa" class="mt-3 font-headline text-headline-lg tracking-tight text-emerald-950 tabular-nums">0</p>
            <p class="mt-2 font-body text-body-sm text-emerald-800/70">Siswa dengan status aktif.</p>
          </div>
          <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white text-emerald-700 ring-1 ring-emerald-200"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
        </div>
      </article>
      <article class="rounded-xl border border-light-outline-variant bg-white p-5 shadow-sm shadow-slate-200/40">
        <div class="flex items-start justify-between gap-3">
          <div>
            <p class="font-label text-label-md text-light-outline">Lulus / Pindah / Nonaktif</p>
            <p id="stat-nonaktif-siswa" class="mt-3 font-headline text-headline-lg tracking-tight text-light-on-surface tabular-nums">0</p>
            <p class="mt-2 font-body text-body-sm text-light-outline">Siswa di luar status aktif.</p>
          </div>
          <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-50 text-slate-600 ring-1 ring-slate-200"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422A12.083 12.083 0 0118 20.5c-1.47-.988-3.794-1.72-6-1.972-2.206.252-4.53.984-6 1.972a12.078 12.078 0 01-.16-9.922L12 14z"/></svg></div>
        </div>
      </article>
      <article class="rounded-xl border border-light-outline-variant bg-white p-5 shadow-sm shadow-slate-200/40">
        <div class="flex items-start justify-between gap-3">
          <div>
            <p class="font-label text-label-md text-light-outline">Kelas Terisi</p>
            <p id="stat-kelas-siswa" class="mt-3 font-headline text-headline-lg tracking-tight text-light-on-surface tabular-nums">0</p>
            <p class="mt-2 font-body text-body-sm text-light-outline">Kelas dengan siswa aktif.</p>
          </div>
          <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-50 text-slate-600 ring-1 ring-slate-200"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9-4 9 4-9 4-9-4z"/><path stroke-linecap="round" stroke-linejoin="round" d="M7 10v4c0 1.657 2.239 3 5 3s5-1.343 5-3v-4"/></svg></div>
        </div>
      </article>
    </section>

    <section class="rounded-xl border border-light-outline-variant bg-white shadow-sm shadow-slate-200/40">
      <div class="border-b border-light-outline-variant px-5 py-4">
        <div class="flex flex-wrap items-start justify-between gap-3">
          <div>
            <h3 class="font-headline text-title-lg text-light-on-surface">Daftar Siswa</h3>
            <p class="mt-0.5 font-body text-body-sm text-light-outline">Cari dan filter siswa berdasarkan identitas, kelas, gender, atau status.</p>
          </div>
        </div>
        <div class="mt-4 grid grid-cols-1 gap-3 md:grid-cols-12">
          <div class="md:col-span-4">
            <label class="relative block">
              <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></span>
              <input type="text" id="f-search" placeholder="Cari NISN, NIS, atau nama siswa..." class="w-full rounded-lg border border-slate-300 py-2.5 pl-9 pr-3 font-body text-body-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
            </label>
          </div>
          <div class="md:col-span-3"><select id="f-kelas" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15"><option value="">Semua Kelas</option></select></div>
          <div class="md:col-span-2"><select id="f-jk" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15"><option value="">Semua Gender</option><option value="Laki-laki">Laki-laki</option><option value="Perempuan">Perempuan</option></select></div>
          <div class="md:col-span-2"><select id="f-status" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15"><option value="">Semua Status</option><option value="Aktif">Aktif</option><option value="Nonaktif">Nonaktif</option><option value="Lulus">Lulus</option><option value="Pindah">Pindah</option></select></div>
          <div class="md:col-span-1"><button type="button" onclick="resetSiswaFilter()" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 font-label text-label-sm text-slate-700 hover:bg-slate-50">Reset</button></div>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full min-w-[860px] border-collapse text-left">
          <thead>
            <tr class="border-b border-light-outline-variant bg-slate-50/80 font-label text-label-sm uppercase tracking-[0.06em] text-light-outline">
              <th class="px-5 py-3.5">No.</th>
              <th class="px-5 py-3.5">NISN</th>
              <th class="px-5 py-3.5">NIS</th>
              <th class="px-5 py-3.5">Nama Lengkap</th>
              <th class="px-5 py-3.5">Jenis Kelamin</th>
              <th class="px-5 py-3.5">Kelas</th>
              <th class="px-5 py-3.5">Status</th>
              <th class="px-5 py-3.5 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody id="siswa-tbody" class="divide-y divide-light-outline-variant font-body text-body-sm"></tbody>
        </table>
      </div>
      <div id="siswa-empty" class="hidden px-5 py-14 text-center">
        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-500"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0z"/></svg></div>
        <p class="mt-4 font-label text-label-lg text-light-on-surface">Tidak ada data siswa ditemukan</p>
        <p class="mt-1 font-body text-body-sm text-light-outline">Coba ubah kata kunci atau filter pencarian.</p>
      </div>
    </section>
</div>
<!-- Modal Tambah/Edit Siswa -->
<div id="modal-siswa" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-6 shadow-xl">
      <div class="flex items-center justify-between border-b border-light-outline-variant pb-3">
        <h3 id="modal-siswa-title" class="font-headline text-headline-sm">Tambah Data Siswa</h3>
        <button type="button" onclick="closeSiswaModal()" class="rounded p-1 text-light-outline"><span class="material-symbols-outlined text-[20px]">close</span></button>
      </div>

      <form id="form-siswa" action="{{ route('admin.siswa.store') }}" method="POST" class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
        @csrf
        <input type="hidden" name="_method" id="form-method" value="POST">
        <input type="hidden" id="s-id">

        <div><label class="block font-label text-label-sm">NISN (10 Digit) *</label><input type="text" name="NISN" id="s-nisn" maxlength="10" required class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-mono text-mono-sm"></div>
        <div><label class="block font-label text-label-sm">NIS *</label><input type="text" name="NIS" id="s-nis" required class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-mono text-mono-sm"></div>
        <div class="sm:col-span-2"><label class="block font-label text-label-sm">Nama Lengkap *</label><input type="text" name="nama_lengkap" id="s-nama" required class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm"></div>
        <div><label class="block font-label text-label-sm">Username Login *</label><input type="text" name="username" id="s-username" required class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm"></div>
        <div><label class="block font-label text-label-sm">Jenis Kelamin *</label><select name="jenis_kelamin" id="s-jk" class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm"><option value="Laki-laki">Laki-laki</option><option value="Perempuan">Perempuan</option></select></div>
        <div><label class="block font-label text-label-sm">Tingkat Kelas *</label><select name="tingkat_id" id="s-tingkat" class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm"></select></div>
        <div><label class="block font-label text-label-sm">Kelas *</label><select name="kelas_id" id="s-kelas" class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm"></select></div>
        <div><label class="block font-label text-label-sm">Tahun Masuk *</label><input type="number" name="tahun_masuk" id="s-tahun" value="{{ date('Y') }}" class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-mono text-mono-sm"></div>
        <div><label class="block font-label text-label-sm">Status Siswa *</label><select name="status" id="s-status" class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm"><option value="Aktif">Aktif</option><option value="Nonaktif">Nonaktif</option><option value="Lulus">Lulus</option><option value="Pindah">Pindah</option></select></div>
        <div><label class="block font-label text-label-sm">Nama Wali *</label><input type="text" name="nama_wali" id="s-wali" required class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm"></div>
        <div><label class="block font-label text-label-sm">No HP Wali</label><input type="tel" name="no_hp_wali" id="s-hp-wali" class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-mono text-mono-sm"></div>
        <div><label class="block font-label text-label-sm">Kategori Keringanan</label><input type="text" name="kategori_keringanan" id="s-keringanan" value="Reguler" class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm"></div>

        <div class="sm:col-span-2 flex justify-end gap-2.5 border-t border-light-outline-variant pt-4">
          <button type="button" onclick="closeSiswaModal()" class="rounded-md border border-light-outline-variant px-4 py-2 font-label text-label-md">Batal</button>
          <button type="submit" class="rounded-md bg-light-primary px-4 py-2 font-label text-label-md text-light-on-primary">Simpan Data</button>
        </div>
      </form>
    </div>
</div>

<!-- Modal Detail Siswa -->
<div id="modal-detail-siswa" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-6 shadow-xl">
      <div class="flex items-center justify-between border-b border-light-outline-variant pb-3">
        <h3 class="font-headline text-headline-sm">Detail Identitas Siswa</h3>
        <button type="button" onclick="closeDetailSiswa()" class="rounded p-1 text-light-outline"><span class="material-symbols-outlined text-[20px]">close</span></button>
      </div>
      <div id="detail-siswa-body" class="mt-4 space-y-2.5 font-body text-body-sm"></div>
      <div class="mt-5 flex justify-end border-t border-light-outline-variant pt-4">
        <button type="button" onclick="closeDetailSiswa()" class="rounded-md bg-light-primary px-4 py-2 font-label text-label-md text-light-on-primary">Tutup</button>
      </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const siswasData = @json($siswas);
    const kelasData = @json($kelas);
    const tingkatData = @json($tingkatKelas ?? []);

    let currentPage = 1;
    const perPage = 5;

    function populateSelects() {
      document.getElementById('f-kelas').innerHTML = '<option value="">Semua Kelas</option>' + kelasData.map(k => `<option value="${k.id}">${esc(k.nama_kelas ?? k.nama)}</option>`).join('');
      document.getElementById('s-kelas').innerHTML = kelasData.map(k => `<option value="${k.id}">${esc(k.nama_kelas ?? k.nama)}</option>`).join('');
      document.getElementById('s-tingkat').innerHTML = tingkatData.map(t => `<option value="${t.id}">${esc(t.nama_tingkat ?? t.nama)}</option>`).join('');
    }

    function getFilteredSiswa() {
      const q = document.getElementById('f-search').value.trim().toLowerCase();
      const kId = document.getElementById('f-kelas').value;
      const jk = document.getElementById('f-jk').value;
      const st = document.getElementById('f-status').value;

      return siswasData.filter(s => {
        const matchQ = !q || s.nama_lengkap.toLowerCase().includes(q) || s.NISN.toLowerCase().includes(q) || s.NIS.toLowerCase().includes(q);
        const matchK = !kId || String(s.kelas_id) === kId;
        const matchJk = !jk || s.jenis_kelamin === jk;
        const matchSt = !st || s.status === st;
        return matchQ && matchK && matchJk && matchSt;
      });
    }

    function statusBadge(status) {
      const map = {
        'Aktif': 'bg-success-surface text-on-success-surface',
        'Lulus': 'bg-light-surface-container-high text-light-on-surface',
        'Pindah': 'bg-warning-surface text-on-warning-surface',
        'Nonaktif': 'bg-light-error-container text-light-on-error-container'
      };
      return `<span class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-0.5 font-label text-label-sm ${map[status] || 'bg-light-surface-container-high text-light-on-surface'}">${esc(status)}</span>`;
    }

    function renderSiswa() {
      document.getElementById('stat-total-siswa').textContent = siswasData.length;
      document.getElementById('stat-aktif-siswa').textContent = siswasData.filter(s => s.status === 'Aktif').length;
      document.getElementById('stat-nonaktif-siswa').textContent = siswasData.filter(s => s.status !== 'Aktif').length;
      document.getElementById('stat-kelas-siswa').textContent = new Set(siswasData.filter(s => s.status === 'Aktif').map(s => s.kelas_id)).size + ' Kelas';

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
          // URL aksi hapus harus mengarah ke /admin/siswa/{id} tanpa segmen /index.
          return `<tr class="hover:bg-light-surface-container-low/40">
            <td class="px-3 py-3 tabular-nums text-light-outline">${start + idx + 1}</td>
            <td class="px-3 py-3 font-mono text-mono-sm">${esc(s.NISN)}</td>
            <td class="px-3 py-3 font-mono text-mono-sm">${esc(s.NIS)}</td>
            <td class="px-3 py-3 font-medium">${esc(s.nama_lengkap)}</td>
            <td class="px-3 py-3">${esc(s.jenis_kelamin)}</td>
            <td class="px-3 py-3">${kls ? esc(kls.nama_kelas ?? kls.nama) : '-'}</td>
            <td class="px-3 py-3">${statusBadge(s.status)}</td>
            <td class="px-3 py-3 text-right whitespace-nowrap space-x-1.5">
              <button type="button" onclick="detailSiswa(${s.id})" title="Lihat Detail" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface-variant transition-colors hover:border-light-primary/40 hover:text-light-primary"><span class="material-symbols-outlined text-[17px]">visibility</span></button>
              <button type="button" onclick="openSiswaModal(${s.id})" title="Edit Siswa" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-light-primary/30 bg-success-surface/50 text-light-primary transition-colors hover:bg-success-surface"><span class="material-symbols-outlined text-[17px]">edit</span></button>
              <form action="{{ url('admin/siswa') }}/${s.id}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus siswa ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" title="Hapus Siswa" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-light-error/30 bg-light-error-container/40 text-light-on-error-container transition-colors hover:bg-light-error-container"><span class="material-symbols-outlined text-[17px]">delete</span></button>
              </form>
            </td>
          </tr>`;
        }).join('');
      }
    }

    function openSiswaModal(id = null) {
      const form = document.getElementById('form-siswa');
      const methodInput = document.getElementById('form-method');
      form.reset();

      // Validasi id sebelum mengisi form edit.
      if (id !== null && id !== '' && !isNaN(id)) {
          const s = siswasData.find(x => x.id == id);
          if (s) {
              document.getElementById('modal-siswa-title').textContent = 'Edit Data Siswa';

              form.action = "{{ url('admin/siswa') }}/" + s.id;
              methodInput.value = 'PUT';

              document.getElementById('s-id').value = s.id;
              document.getElementById('s-nisn').value = s.NISN;
              document.getElementById('s-nis').value = s.NIS;
              document.getElementById('s-nama').value = s.nama_lengkap;
              document.getElementById('s-username').value = s.username;
              document.getElementById('s-jk').value = s.jenis_kelamin;
              document.getElementById('s-tingkat').value = s.tingkat_id;
              document.getElementById('s-kelas').value = s.kelas_id;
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
      }

      document.getElementById('modal-siswa').classList.remove('hidden');
      document.getElementById('modal-siswa').classList.add('flex');
    }

    function closeSiswaModal() { document.getElementById('modal-siswa').classList.add('hidden'); document.getElementById('modal-siswa').classList.remove('flex'); }

    function detailSiswa(id) {
      const s = siswasData.find(x => x.id === id), kls = kelasData.find(k => k.id === s.kelas_id);
      document.getElementById('detail-siswa-body').innerHTML = `
        <div class="grid grid-cols-3 gap-2 border-b border-light-outline-variant pb-2"><span class="text-light-outline">NISN / NIS</span><span class="col-span-2 font-mono">${esc(s.NISN)} / ${esc(s.NIS)}</span></div>
        <div class="grid grid-cols-3 gap-2 border-b border-light-outline-variant pb-2"><span class="text-light-outline">Nama Lengkap</span><span class="col-span-2 font-semibold">${esc(s.nama_lengkap)}</span></div>
        <div class="grid grid-cols-3 gap-2 border-b border-light-outline-variant pb-2"><span class="text-light-outline">Username</span><span class="col-span-2">${esc(s.username)}</span></div>
        <div class="grid grid-cols-3 gap-2 border-b border-light-outline-variant pb-2"><span class="text-light-outline">Jenis Kelamin</span><span class="col-span-2">${esc(s.jenis_kelamin)}</span></div>
        <div class="grid grid-cols-3 gap-2 border-b border-light-outline-variant pb-2"><span class="text-light-outline">Kelas</span><span class="col-span-2">${kls ? esc(kls.nama_kelas ?? kls.nama) : '-'}</span></div>
        <div class="grid grid-cols-3 gap-2 border-b border-light-outline-variant pb-2"><span class="text-light-outline">Wali Siswa</span><span class="col-span-2">${esc(s.nama_wali)} (${esc(s.no_hp_wali || '-')})</span></div>
        <div class="grid grid-cols-3 gap-2 border-b border-light-outline-variant pb-2"><span class="text-light-outline">Keringanan</span><span class="col-span-2">${esc(s.kategori_keringanan)}</span></div>
        <div class="grid grid-cols-3 gap-2"><span class="text-light-outline">Status</span><span class="col-span-2">${statusBadge(s.status)}</span></div>`;
      document.getElementById('modal-detail-siswa').classList.remove('hidden'); document.getElementById('modal-detail-siswa').classList.add('flex');
    }
    function closeDetailSiswa() { document.getElementById('modal-detail-siswa').classList.add('hidden'); document.getElementById('modal-detail-siswa').classList.remove('flex'); }

    function esc(str) {
      return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    ['f-search','f-kelas','f-jk','f-status'].forEach(i => document.getElementById(i).addEventListener('input', () => { currentPage = 1; renderSiswa(); }));

    populateSelects();
    renderSiswa();
</script>
@endpush
