@extends('layouts.admin.admin')

@section('title', 'FAQ Chatbot Keuangan - SIKELA')

@section('content')
<div class="min-h-screen bg-light-surface-container-lowest">
  <main class="mx-auto max-w-6xl space-y-5 px-4 py-4 pb-16 sm:px-6">
    <div class="flex flex-wrap items-start justify-between gap-4">
      <div>
        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">
          <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
          <span>/</span><span class="text-light-primary">FAQ Chatbot Keuangan</span>
        </nav>
        <h2 class="mt-1 font-headline text-[20px] font-semibold leading-7 tracking-tight text-light-on-surface">FAQ Chatbot Keuangan</h2>
        <p class="mt-1 font-body text-[12px] text-light-outline">Kelola basis pengetahuan FAQ chatbot keuangan. Tambah, edit, atau hapus FAQ langsung tersimpan ke data chatbot.</p>
      </div>
      <button type="button" onclick="openKbModal()" class="rounded-md bg-light-primary px-4 py-2 font-label text-[11px] text-light-on-primary hover:bg-emerald-800">Tambah FAQ</button>
    </div>

    <section class="grid grid-cols-1 gap-3 sm:grid-cols-2">
      <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-4">
        <p class="font-label text-[11px] text-light-outline">Total FAQ</p>
        <p class="mt-1.5 font-headline text-[16px] font-semibold text-light-on-surface tabular-nums">{{ $knowledges->count() }} item</p>
        <p class="mt-1 font-body text-[12px] text-light-outline">Semua FAQ chatbot keuangan</p>
      </article>
      <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-4">
        <p class="font-label text-[11px] text-light-outline">FAQ Aktif</p>
        <p class="mt-1.5 font-headline text-[16px] font-semibold text-light-primary tabular-nums">{{ $kbCount }} item</p>
        <p class="mt-1 font-body text-[12px] text-light-outline">Dipakai untuk menjawab pertanyaan keuangan</p>
      </article>
    </section>

    <section class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
      <div class="flex flex-wrap items-center justify-between gap-3 border-b border-light-outline-variant pb-3">
        <div>
          <h3 class="font-headline text-[16px] font-semibold text-light-on-surface">Daftar FAQ / Basis Pengetahuan Keuangan</h3>
          <p class="font-body text-[12px] text-light-outline">Perubahan FAQ disimpan ke database dan langsung dipakai oleh chatbot keuangan.</p>
        </div>
      </div>
      <div class="mt-4 overflow-x-auto">
        <table class="w-full min-w-[860px] border-collapse text-left">
          <thead>
            <tr class="border-b border-light-outline-variant bg-light-surface-container-low/60 font-label text-[11px] uppercase tracking-wider text-light-outline">
              <th class="px-3 py-3">Pertanyaan</th>
              <th class="px-3 py-3">Kata Kunci</th>
              <th class="px-3 py-3">Jawaban</th>
              <th class="px-3 py-3">Status</th>
              <th class="px-3 py-3 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-outline-variant font-body text-[12px]">
            @forelse($knowledges as $kb)
              <tr class="align-top">
                <td class="px-3 py-3 text-light-on-surface">
                  <p class="font-medium">{{ $kb->pertanyaan }}</p>
                  <p class="mt-1 text-xs text-light-outline">{{ $kb->kategori ?: 'Tanpa kategori' }} · Prioritas {{ $kb->prioritas ?? 0 }}</p>
                </td>
                <td class="px-3 py-3 text-light-outline">{{ $kb->kata_kunci }}</td>
                <td class="px-3 py-3 text-light-outline">{{ \Illuminate\Support\Str::limit($kb->jawaban, 110) }}</td>
                <td class="px-3 py-3">{!! $kb->active ? '<span class="inline-flex rounded-full bg-emerald-50 px-2 py-0.5 text-xs text-emerald-700">Aktif</span>' : '<span class="inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-600">Nonaktif</span>' !!}</td>
                <td class="px-3 py-3">
                  <div class="flex items-center justify-end gap-1.5">
                    <button type="button" data-item="{{ json_encode(['id'=>$kb->id,'pertanyaan'=>$kb->pertanyaan,'kata_kunci'=>$kb->kata_kunci,'jawaban'=>$kb->jawaban,'kategori'=>$kb->kategori,'target_audience'=>$kb->target_audience,'prioritas'=>$kb->prioritas,'active'=>$kb->active]) }}" onclick="openKbEdit(this)" title="Edit FAQ" aria-label="Edit FAQ {{ $kb->pertanyaan }}" class="admin-action"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg></button>
                    <form method="POST" action="{{ route('admin.chatbot.keuangan.knowledge.destroy', $kb) }}" class="inline-flex" data-admin-confirm="Hapus FAQ ini? Tindakan tidak dapat dibatalkan." data-admin-confirm-title="Hapus FAQ Keuangan" data-admin-confirm-label="Ya, Hapus">@csrf @method('DELETE')<button type="submit" title="Hapus FAQ" aria-label="Hapus FAQ {{ $kb->pertanyaan }}" class="admin-action admin-action--danger"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg></button></form>
                  </div>
                </td>
              </tr>
            @empty
              <tr><td colspan="5" class="px-3 py-10 text-center text-light-outline">Belum ada FAQ/basis pengetahuan keuangan. Tambahkan aturan jawaban agar bot lebih akurat.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </main>
</div>

<div id="kb-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 p-4">
  <div class="w-full max-w-xl rounded-lg border border-slate-200 bg-white p-5 shadow-xl">
    <div class="flex items-start justify-between gap-4 border-b border-slate-200 pb-3">
      <div><p class="font-label text-[11px] uppercase tracking-[0.08em] text-emerald-700">Basis Pengetahuan</p><h3 id="kb-title" class="mt-1 font-headline text-[16px] font-semibold text-slate-900">Tambah FAQ Keuangan</h3></div>
      <button type="button" onclick="closeKbModal()" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup modal"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <form id="kb-form" method="POST" action="{{ route('admin.chatbot.keuangan.knowledge.store') }}" class="mt-4 space-y-3">
      @csrf
      <input type="hidden" name="_method" id="kb-method" value="POST">
      <div><label class="block font-label text-[11px] text-slate-700">Pertanyaan / Judul FAQ</label><input type="text" name="pertanyaan" id="kb-q" required class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-[12px] focus:border-emerald-500 focus:outline-none"></div>
      <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
        <div><label class="block font-label text-[11px] text-slate-700">Kategori</label><input type="text" name="kategori" id="kb-kategori" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-[12px] focus:border-emerald-500 focus:outline-none" placeholder="Contoh: Tagihan / Status / Riwayat"></div>
        <div><label class="block font-label text-[11px] text-slate-700">Target Audiens</label><input type="text" name="target_audience" id="kb-target" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-[12px] focus:border-emerald-500 focus:outline-none" placeholder="Contoh: pembayaran_siswa"></div>
        <div><label class="block font-label text-[11px] text-slate-700">Prioritas (0-100)</label><input type="number" name="prioritas" id="kb-prioritas" value="0" min="0" max="100" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-[12px] focus:border-emerald-500 focus:outline-none"></div>
      </div>
      <div><label class="block font-label text-[11px] text-slate-700">Kata Kunci (pisahkan koma)</label><input type="text" name="kata_kunci" id="kb-keywords" required class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-[12px] focus:border-emerald-500 focus:outline-none" placeholder="Contoh: tagihan, spp, bulan ini"></div>
      <div><label class="block font-label text-[11px] text-slate-700">Jawaban</label><textarea name="jawaban" id="kb-answer" rows="3" required class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-[12px] focus:border-emerald-500 focus:outline-none"></textarea></div>
      <input type="hidden" name="active" value="0">
      <label class="inline-flex items-center gap-2 font-body text-[12px] text-slate-700"><input type="checkbox" name="active" id="kb-active" value="1" checked class="rounded border-slate-300 text-emerald-600"> Aktif</label>
      <div class="flex justify-end gap-2 border-t border-slate-200 pt-3"><button type="button" onclick="closeKbModal()" class="rounded-md border border-slate-300 px-3 py-2 font-label text-[12px] text-slate-700 hover:bg-slate-50">Batal</button><button type="submit" class="rounded-md bg-emerald-700 px-4 py-2 font-label text-[12px] font-semibold text-white hover:bg-emerald-800">Simpan FAQ</button></div>
    </form>
  </div>
</div>

<script>
  const kbModal = document.getElementById('kb-modal');
  const kbForm = document.getElementById('kb-form');
  function openKbModal() {
    kbForm.reset();
    kbForm.action = @json(route('admin.chatbot.keuangan.knowledge.store'));
    document.getElementById('kb-method').value = 'POST';
    document.getElementById('kb-title').textContent = 'Tambah FAQ Keuangan';
    document.getElementById('kb-target').value = 'pembayaran_siswa';
    document.getElementById('kb-active').checked = true;
    kbModal.classList.remove('hidden');
    kbModal.classList.add('flex');
  }
  function openKbEdit(btn) {
    const item = JSON.parse(btn.dataset.item);
    kbForm.action = @json(route('admin.chatbot.keuangan.knowledge.update', ['knowledge' => '__ID__'])).replace('__ID__', item.id);
    document.getElementById('kb-method').value = 'PUT';
    document.getElementById('kb-title').textContent = 'Edit FAQ Keuangan';
    document.getElementById('kb-q').value = item.pertanyaan || '';
    document.getElementById('kb-kategori').value = item.kategori || '';
    document.getElementById('kb-target').value = item.target_audience || 'pembayaran_siswa';
    document.getElementById('kb-prioritas').value = item.prioritas || 0;
    document.getElementById('kb-keywords').value = item.kata_kunci || '';
    document.getElementById('kb-answer').value = item.jawaban || '';
    document.getElementById('kb-active').checked = !!item.active;
    kbModal.classList.remove('hidden');
    kbModal.classList.add('flex');
  }
  function closeKbModal() {
    kbModal.classList.add('hidden');
    kbModal.classList.remove('flex');
  }
  kbModal.addEventListener('click', function (e) { if (e.target === kbModal) closeKbModal(); });
</script>
@endsection
