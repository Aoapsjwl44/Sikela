@extends('layouts.admin.admin')

@section('title', 'Data Siswa — SIKELA v2.0')

@section('content')
<div class="space-y-5 pb-24">
    <div class="flex flex-wrap items-start justify-between gap-4">
      <div>
        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-label-sm text-light-outline">
          <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
          <span>/</span><span>Data Master</span><span>/</span><span class="text-light-primary">Data Siswa</span>
        </nav>
        <h2 class="mt-1 font-headline text-headline-md text-light-on-surface">Data Siswa</h2>
        <p class="font-body text-body-sm text-light-outline">Kelola identitas master siswa, penempatan kelas, wali, dan status keaktifan.</p>
      </div>
      <button type="button" onclick="openSiswaModal()" class="inline-flex items-center gap-2 rounded-md bg-light-primary px-4 py-2.5 font-label text-label-md text-light-on-primary transition-colors hover:bg-emerald-800">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person_add</span>
        <span>Tambah Siswa</span>
      </button>
    </div>

    <!-- Kartu Statistik Ringkasan Data Siswa -->
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan Data Siswa">
      <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 transition-colors hover:border-light-primary/40">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="font-label text-label-md text-light-outline">Total Siswa</p>
            <p id="stat-total-siswa" class="mt-2 font-headline text-headline-lg text-light-on-surface tabular-nums">0</p>
          </div>
          <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">groups</span>
          </div>
        </div>
      </article>
      <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 transition-colors hover:border-light-primary/40">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="font-label text-label-md text-light-outline">Siswa Aktif</p>
            <p id="stat-aktif-siswa" class="mt-2 font-headline text-headline-lg text-light-on-surface tabular-nums">0</p>
          </div>
          <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">how_to_reg</span>
          </div>
        </div>
      </article>
      <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 transition-colors hover:border-light-primary/40">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="font-label text-label-md text-light-outline">Lulus / Pindah / Nonaktif</p>
            <p id="stat-nonaktif-siswa" class="mt-2 font-headline text-headline-lg text-light-on-surface tabular-nums">0</p>
          </div>
          <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">school</span>
          </div>
        </div>
      </article>
      <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 transition-colors hover:border-light-primary/40">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="font-label text-label-md text-light-outline">Kelas Terisi</p>
            <p id="stat-kelas-siswa" class="mt-2 font-headline text-headline-lg text-light-on-surface tabular-nums">0</p>
          </div>
          <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-success-surface text-light-primary">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">meeting_room</span>
          </div>
        </div>
      </article>
    </section>

    <section class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
      <div class="grid grid-cols-1 gap-3 border-b border-light-outline-variant pb-4 md:grid-cols-12">
        <div class="md:col-span-4"><input type="text" id="f-search" placeholder="Cari NISN, NIS, atau nama siswa..." class="w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm focus:border-light-primary focus:outline-none"></div>
        <div class="md:col-span-3"><select id="f-kelas" class="w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm"><option value="">Semua Kelas</option></select></div>
        <div class="md:col-span-2"><select id="f-jk" class="w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm"><option value="">Semua Gender</option><option value="Laki-laki">Laki-laki</option><option value="Perempuan">Perempuan</option></select></div>
        <div class="md:col-span-2"><select id="f-status" class="w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm"><option value="">Semua Status</option><option value="Aktif">Aktif</option><option value="Nonaktif">Nonaktif</option><option value="Lulus">Lulus</option><option value="Pindah">Pindah</option></select></div>
        <div class="md:col-span-1"><button type="button" onclick="resetSiswaFilter()" class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-low px-3 py-2 font-label text-label-sm">Reset</button></div>
      </div>

      <div class="mt-4 overflow-x-auto">
        <table class="w-full min-w-[820px] border-collapse text-left">
          <thead>
            <tr class="border-b border-light-outline-variant bg-light-surface-container-low/60 font-label text-label-sm uppercase tracking-wider text-light-outline">
              <th class="px-3 py-3">No.</th>
              <th class="px-3 py-3">NISN</th>
              <th class="px-3 py-3">NIS</th>
              <th class="px-3 py-3">Nama Lengkap</th>
              <th class="px-3 py-3">Jenis Kelamin</th>
              <th class="px-3 py-3">Kelas</th>
              <th class="px-3 py-3">Status</th>
              <th class="px-3 py-3 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody id="siswa-tbody" class="divide-y divide-light-outline-variant font-body text-body-sm"></tbody>
        </table>
      </div>
      <div id="siswa-empty" class="hidden py-10 text-center"><p class="font-label text-label-lg text-light-on-surface">Tidak ada data siswa ditemukan</p></div>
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
          // Pastikan action form delete mengarah persis ke /admin/siswa/{id} (tanpa /index)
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

      // Pastikan id benar-benar ada dan merupakan angka/valid
      if (id !== null && id !== '' && !isNaN(id)) {
          const s = siswasData.find(x => x.id == id);
          if (s) {
              document.getElementById('modal-siswa-title').textContent = 'Edit Data Siswa';
              
              // Gunakan URL Helper Laravel yang aman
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