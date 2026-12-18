@extends('layouts.admin.admin')

@section('content')
<div class="min-h-[884px] w-full bg-light-surface text-light-on-surface font-body antialiased">
  <main class="flex-1 space-y-4 px-4 py-4 pb-16 sm:px-5 lg:px-6">
    <div class="flex flex-wrap items-start justify-between gap-4">
      <div>
        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">
          <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
          <span>/</span><span>Layanan Chatbot</span><span>/</span><span class="text-light-primary">Chatbot Keuangan</span>
        </nav>
        <div class="mt-1 flex flex-wrap items-center gap-3">
          <h2 class="font-headline text-[18px] font-semibold text-light-on-surface">Chatbot Keuangan Siswa</h2>
          <span id="status-pill" class="inline-flex rounded-full {{ $config->status_aktif ? 'bg-success-surface text-on-success-surface' : 'bg-light-error-container text-light-on-error-container' }} px-3 py-0.5 font-label text-[11px]">{{ $config->status_aktif ? 'Aktif' : 'Nonaktif' }}</span>
        </div>
        <p class="mt-0.5 font-body text-[12px] text-light-outline">Atur bot keuangan, basis pengetahuan/FAQ, dan uji jawabannya. Bot menjawab data pribadi siswa hanya dari data yang tercatat.</p>
      </div>
      <button type="button" onclick="toggleBotStatus()" class="inline-flex items-center gap-2 rounded-md border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-label text-[12px] text-light-on-surface hover:bg-light-surface-container-low">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5.636 5.636a9 9 0 1012.728 0M12 3v9"/></svg>
        <span id="btn-toggle-text">{{ $config->status_aktif ? 'Nonaktifkan Layanan' : 'Aktifkan Layanan' }}</span>
      </button>
    </div>

    <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
      <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-4"><p class="font-label text-[11px] text-light-outline">Nama Chatbot</p><p id="info-name" class="mt-1.5 font-headline text-[16px] font-semibold text-light-on-surface">{{ $config->nama_bot }}</p><p class="mt-1 font-body text-[12px] text-light-outline">Konteks: keuangan siswa</p></article>
      <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-4"><p class="font-label text-[11px] text-light-outline">FAQ / Aturan Aktif</p><p class="mt-1.5 font-headline text-[16px] font-semibold text-light-primary tabular-nums">{{ $kbCount }} item</p><p class="mt-1 font-body text-[12px] text-light-outline">Basis pengetahuan bot keuangan</p></article>
      <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-4"><p class="font-label text-[11px] text-light-outline">Log Percakapan</p><p class="mt-1.5 font-headline text-[16px] font-semibold text-light-on-surface tabular-nums">{{ $logCount }}</p><p class="mt-1 font-body text-[12px] text-light-outline">Konteks pembayaran_siswa</p></article>
      <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-4"><p class="font-label text-[11px] text-light-outline">Sumber Data</p><p class="mt-1.5 font-headline text-[16px] font-semibold text-light-on-surface">DB + FAQ</p><p class="mt-1 font-body text-[12px] text-light-outline">Tagihan/riwayat/status dari data siswa terkait</p></article>
    </section>

    <section class="grid grid-cols-1 gap-4 xl:grid-cols-12">
      <form id="config-form" onsubmit="saveConfig(event)" class="space-y-4 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 xl:col-span-6">
        @csrf
        @method('PUT')
        <div class="border-b border-light-outline-variant pb-3">
          <h3 class="font-headline text-[16px] font-semibold text-light-on-surface">Pengaturan Chatbot Keuangan</h3>
          <p class="font-body text-[12px] text-light-outline">Konfigurasi identitas, batasan, dan pesan fallback/pengalihan.</p>
        </div>
        <div><label class="block font-label text-[12px] text-light-on-surface">Nama Chatbot</label><input type="text" id="cfg-name" name="nama_bot" value="{{ $config->nama_bot }}" required class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px] focus:border-light-primary focus:outline-none"></div>
        <div><label class="block font-label text-[12px] text-light-on-surface">Deskripsi Singkat</label><input type="text" id="cfg-desc" name="deskripsi" value="{{ $config->deskripsi }}" required class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px] focus:border-light-primary focus:outline-none"></div>
        <div><label class="block font-label text-[12px] text-light-on-surface">Pesan Sambutan</label><textarea id="cfg-welcome" name="pesan_sambutan" rows="2" required class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px] focus:border-light-primary focus:outline-none">{{ $config->pesan_sambutan }}</textarea></div>
        <div><label class="block font-label text-[12px] text-light-on-surface">Pesan Saat Pertanyaan Tidak Ditemukan</label><textarea id="cfg-fallback" name="pesan_fallback" rows="2" required class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px] focus:border-light-primary focus:outline-none">{{ $config->pesan_fallback }}</textarea></div>
        <div><label class="block font-label text-[12px] text-light-on-surface">Pesan Pengalihan ke Petugas</label><input type="text" id="cfg-redirect" name="pesan_pengalihan" value="{{ $config->pesan_pengalihan }}" required class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px] focus:border-light-primary focus:outline-none"></div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div><label class="block font-label text-[12px] text-light-on-surface">Batas Panjang Jawaban (karakter)</label><input type="number" id="cfg-maxlen" name="maks_panjang_jawaban" value="{{ $config->maks_panjang_jawaban }}" min="100" max="1500" class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-mono text-[12px] focus:border-light-primary focus:outline-none"></div>
          <div><label class="block font-label text-[12px] text-light-on-surface">Status Layanan</label><select id="cfg-active" name="status_aktif" class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px] focus:border-light-primary focus:outline-none"><option value="1" {{ $config->status_aktif ? 'selected' : '' }}>Aktif</option><option value="0" {{ !$config->status_aktif ? 'selected' : '' }}>Nonaktif</option></select></div>
        </div>
        <p class="font-body text-[12px] text-light-outline">Aturan keamanan: bot keuangan tidak mengarang nominal/data. Jika data tidak ditemukan atau akun tidak terhubung ke siswa, bot akan mengarahkan ke petugas.</p>
        <div class="flex justify-end border-t border-light-outline-variant pt-4"><button type="submit" class="rounded-md bg-light-primary px-5 py-2 font-label text-[12px] text-light-on-primary hover:bg-emerald-800">Simpan Pengaturan</button></div>
      </form>

      <div class="flex flex-col rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 xl:col-span-6">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-light-outline-variant pb-3">
          <div>
            <h3 class="font-headline text-[16px] font-semibold text-light-on-surface">Simulator Chat Keuangan</h3>
            <p class="font-body text-[12px] text-light-outline">Uji respons bot (knowledge + data nyata akun admin/siswa yang sedang login). Simulasi tidak disimpan ke log.</p>
          </div>
          <button type="button" onclick="resetPreview()" class="rounded-md border border-light-outline-variant bg-light-surface-container-low px-3 py-1.5 font-label text-[11px] text-light-on-surface hover:bg-light-surface-container">Reset</button>
        </div>
        <div class="mt-3 flex flex-wrap gap-1.5">
          <button type="button" onclick="quickAsk('Berapa tagihan SPP saya bulan ini?')" class="rounded-full border border-light-outline-variant bg-light-surface-container-low px-2.5 py-1 font-label text-[11px] text-light-on-surface hover:border-light-primary">Tagihan SPP</button>
          <button type="button" onclick="quickAsk('Bagaimana status pembayaran terakhir saya?')" class="rounded-full border border-light-outline-variant bg-light-surface-container-low px-2.5 py-1 font-label text-[11px] text-light-on-surface hover:border-light-primary">Status pembayaran</button>
          <button type="button" onclick="quickAsk('Tampilkan riwayat pembayaran saya.')" class="rounded-full border border-light-outline-variant bg-light-surface-container-low px-2.5 py-1 font-label text-[11px] text-light-on-surface hover:border-light-primary">Riwayat transaksi</button>
        </div>
        <div id="chat-messages" class="mt-3 flex-1 space-y-3 overflow-y-auto rounded-md border border-light-outline-variant bg-light-surface p-4" style="min-height: 280px; max-height: 360px;"></div>
        <form onsubmit="sendPreview(event)" class="mt-3 flex gap-2">
          <input type="text" id="preview-input" placeholder="Ketik pertanyaan keuangan untuk uji coba..." class="flex-1 rounded-md border border-light-outline-variant px-3 py-2 font-body text-[12px] focus:border-light-primary focus:outline-none">
          <button type="submit" class="inline-flex items-center gap-1.5 rounded-md bg-light-primary px-3 py-2 font-label text-[12px] text-light-on-primary hover:bg-emerald-800"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg><span>Kirim</span></button>
        </form>
      </div>
    </section>

    <section class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
      <div class="flex flex-wrap items-center justify-between gap-3 border-b border-light-outline-variant pb-3">
        <div>
          <h3 class="font-headline text-[16px] font-semibold text-light-on-surface">FAQ / Basis Pengetahuan Keuangan</h3>
          <p class="font-body text-[12px] text-light-outline">Aturan jawaban untuk pertanyaan keuangan umum. Gunakan kata kunci yang spesifik.</p>
        </div>
        <button type="button" onclick="openKbModal()" class="rounded-md bg-light-primary px-4 py-2 font-label text-[11px] text-light-on-primary hover:bg-emerald-800">Tambah FAQ</button>
      </div>
      <div class="mt-4 overflow-x-auto">
        <table class="w-full min-w-[980px] border-collapse text-left">
          <thead><tr class="border-b border-light-outline-variant bg-light-surface-container-low/60 font-label text-[11px] uppercase tracking-wider text-light-outline"><th class="px-3 py-3">Pertanyaan</th><th class="px-3 py-3">Kata Kunci</th><th class="px-3 py-3">Jawaban</th><th class="px-3 py-3">Status</th><th class="px-3 py-3 text-right">Aksi</th></tr></thead>
          <tbody class="divide-y divide-light-outline-variant font-body text-[12px]">
            @forelse($knowledges as $kb)
              <tr class="align-top">
                <td class="px-3 py-3 text-light-on-surface"><p class="font-medium">{{ $kb->pertanyaan }}</p><p class="mt-1 text-xs text-light-outline">{{ $kb->kategori ?: 'Tanpa kategori' }} · Prioritas {{ $kb->prioritas ?? 0 }}</p></td>
                <td class="px-3 py-3 text-light-outline">{{ \Illuminate\Support\Str::limit($kb->kata_kunci, 70) }}</td>
                <td class="px-3 py-3 text-light-outline">{{ \Illuminate\Support\Str::limit($kb->jawaban, 110) }}</td>
                <td class="px-3 py-3"><span class="inline-flex rounded-full px-2.5 py-1 font-label text-[11px] {{ $kb->active ? 'bg-success-surface text-on-success-surface' : 'bg-slate-100 text-slate-600' }}">{{ $kb->active ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td class="px-3 py-3"><div class="flex items-center justify-end gap-1.5">
                  <button type="button" data-item="{{ json_encode(['id'=>$kb->id,'pertanyaan'=>$kb->pertanyaan,'kata_kunci'=>$kb->kata_kunci,'jawaban'=>$kb->jawaban,'kategori'=>$kb->kategori,'target_audience'=>$kb->target_audience,'prioritas'=>$kb->prioritas,'active'=>$kb->active]) }}" onclick="openKbEdit(this)" title="Edit FAQ" aria-label="Edit FAQ {{ $kb->pertanyaan }}" class="admin-action"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg></button>
                  <form method="POST" action="{{ route('admin.chatbot.keuangan.knowledge.destroy', $kb) }}" class="inline-flex" data-admin-confirm="Hapus FAQ ini? Tindakan tidak dapat dibatalkan." data-admin-confirm-title="Hapus FAQ Keuangan" data-admin-confirm-label="Ya, Hapus">@csrf @method('DELETE')<button type="submit" title="Hapus FAQ" aria-label="Hapus FAQ {{ $kb->pertanyaan }}" class="admin-action admin-action--danger"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg></button></form>
                </div></td>
              </tr>
            @empty
              <tr><td colspan="5" class="px-3 py-10 text-center text-light-outline">Belum ada FAQ/basis pengetahuan keuangan. Tambahkan aturan jawaban agar bot lebih akurat.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>

    <section class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
      <div class="flex flex-wrap items-center justify-between gap-3 border-b border-light-outline-variant pb-3">
        <div>
          <h3 class="font-headline text-[16px] font-semibold text-light-on-surface">Log Percakapan Keuangan Terbaru</h3>
          <p class="font-body text-[12px] text-light-outline">Riwayat terbaru untuk pemantauan (konteks pembayaran siswa).</p>
        </div>
        <span class="rounded-md bg-light-surface-container-low px-3 py-1.5 font-label text-[11px] text-light-outline">{{ $recentLogs->count() }} ditampilkan</span>
      </div>
      <div class="mt-4 overflow-x-auto">
        <table class="w-full min-w-[860px] border-collapse text-left">
          <thead><tr class="border-b border-light-outline-variant bg-light-surface-container-low/60 font-label text-[11px] uppercase tracking-wider text-light-outline"><th class="px-3 py-3">Waktu</th><th class="px-3 py-3">Pengguna</th><th class="px-3 py-3">Status</th><th class="px-3 py-3">Pesan</th><th class="px-3 py-3">Balasan Bot</th></tr></thead>
          <tbody class="divide-y divide-light-outline-variant font-body text-[12px]">
            @forelse($recentLogs as $log)
              <tr class="align-top">
                <td class="px-3 py-3 whitespace-nowrap text-light-outline">{{ optional($log->created_at)->format('d M Y, H:i') ?? '-' }}</td>
                <td class="px-3 py-3 text-light-on-surface">{{ $log->user->name ?? ('User #'.($log->user_id ?? '-')) }}</td>
                <td class="px-3 py-3"><span class="inline-flex rounded-full px-2 py-0.5 text-xs {{ $log->status==='answered' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $log->status ?? '-' }}</span></td>
                <td class="px-3 py-3 text-light-outline">{{ \Illuminate\Support\Str::limit($log->pesan_user, 90) }}</td>
                <td class="px-3 py-3 text-light-outline">{{ \Illuminate\Support\Str::limit($log->balasan_bot, 110) }}</td>
              </tr>
            @empty
              <tr><td colspan="5" class="px-3 py-10 text-center text-light-outline">Belum ada log percakapan keuangan.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </main>
</div>

{{-- Modal FAQ --}}
<div id="kb-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 p-4 backdrop-blur-[2px]">
  <div class="w-full max-w-2xl rounded-lg border border-slate-200 bg-white p-4 shadow-xl">
    <div class="flex items-start justify-between gap-4 border-b border-slate-200 pb-4">
      <div><p class="font-label text-[11px] uppercase tracking-[0.08em] text-emerald-700">Basis Pengetahuan</p><h3 id="kb-title" class="mt-1 font-headline text-[16px] font-semibold text-slate-900">Tambah FAQ Keuangan</h3></div>
      <button type="button" onclick="closeKbModal()" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100">✕</button>
    </div>
    <form id="kb-form" method="POST" action="{{ route('admin.chatbot.keuangan.knowledge.store') }}" class="mt-5 space-y-4">
      @csrf
      <input type="hidden" name="_method" id="kb-method" value="POST">
      <div><label class="block font-label text-[11px] text-slate-700">Pertanyaan / Judul FAQ</label><input type="text" name="pertanyaan" id="kb-q" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm"></div>
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div><label class="block font-label text-[11px] text-slate-700">Kategori</label><input type="text" name="kategori" id="kb-kategori" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm" placeholder="Tagihan / Status / Riwayat"></div>
        <div><label class="block font-label text-[11px] text-slate-700">Target Audiens</label><input type="text" name="target_audience" id="kb-target" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm" placeholder="pembayaran_siswa"></div>
        <div><label class="block font-label text-[11px] text-slate-700">Prioritas (0-100)</label><input type="number" name="prioritas" id="kb-prioritas" value="0" min="0" max="100" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm"></div>
      </div>
      <div><label class="block font-label text-[11px] text-slate-700">Kata Kunci (pisahkan koma)</label><input type="text" name="kata_kunci" id="kb-keywords" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm" placeholder="tagihan, spp, bulan ini"></div>
      <div><label class="block font-label text-[11px] text-slate-700">Jawaban</label><textarea name="jawaban" id="kb-answer" rows="4" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm"></textarea></div>
      <input type="hidden" name="active" value="0">
      <label class="inline-flex items-center gap-2 text-sm text-slate-700"><input type="checkbox" name="active" id="kb-active" value="1" checked class="rounded border-slate-300 text-emerald-600"> Aktif</label>
      <div class="flex justify-end gap-3 border-t border-slate-200 pt-4"><button type="button" onclick="closeKbModal()" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm">Batal</button><button type="submit" class="rounded-lg bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">Simpan FAQ</button></div>
    </form>
  </div>
</div>

<div id="toast" class="pointer-events-none fixed right-4 bottom-4 z-50 hidden rounded-lg bg-emerald-950 px-3 py-2 font-label text-[12px] text-white shadow-lg"></div>

<script>
  let botActive = {{ $config->status_aktif ? 'true' : 'false' }};
  const botName = @json($config->nama_bot);
  let botWelcome = @json($config->pesan_sambutan);
  let botFallback = @json($config->pesan_fallback);
  let botRedirect = @json($config->pesan_pengalihan);

  function showToast(msg) { if (window.AdminUI && typeof window.AdminUI.toast === 'function') { window.AdminUI.toast(msg); return; } const t = document.getElementById('toast'); t.textContent = msg; t.classList.remove('hidden'); setTimeout(() => t.classList.add('hidden'), 2400); }

  function saveConfig(e) {
    e.preventDefault();
    const form = document.getElementById('config-form');
    const formData = new FormData(form);
    fetch("{{ route('admin.chatbot.keuangan.update') }}", { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }, body: formData })
    .then(res => res.json()).then(data => {
      if(data.success) { botWelcome = document.getElementById('cfg-welcome').value; botFallback = document.getElementById('cfg-fallback').value; botRedirect = document.getElementById('cfg-redirect').value; showToast(data.message); document.getElementById('info-name').textContent = document.getElementById('cfg-name').value; resetPreview(); }
    }).catch(() => showToast('Gagal menyimpan pengaturan.'));
  }

  function toggleBotStatus() {
    fetch("{{ route('admin.chatbot.keuangan.toggle') }}", { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json', 'Accept': 'application/json' } })
    .then(res => res.json()).then(data => {
      if(data.success) {
        botActive = data.active;
        const pill = document.getElementById('status-pill');
        pill.textContent = botActive ? 'Aktif' : 'Nonaktif';
        pill.className = `inline-flex rounded-full ${botActive ? 'bg-success-surface text-on-success-surface' : 'bg-light-error-container text-light-on-error-container'} px-3 py-0.5 font-label text-[11px]`;
        document.getElementById('btn-toggle-text').textContent = botActive ? 'Nonaktifkan Layanan' : 'Aktifkan Layanan';
        document.getElementById('cfg-active').value = botActive ? '1' : '0';
        showToast(data.message); resetPreview();
      }
    }).catch(() => showToast('Gagal mengubah status.'));
  }

  function appendBubble(sender, text, meta = '') {
    const box = document.getElementById('chat-messages');
    const isUser = sender === 'user';
    const el = document.createElement('div');
    el.className = `flex ${isUser ? 'justify-end' : 'justify-start'}`;
    el.innerHTML = `<div class="max-w-[85%] rounded-lg px-3.5 py-2.5 text-body-sm ${isUser ? 'bg-light-primary text-light-on-primary' : 'border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface'}"><p style="white-space:pre-line">${escapeHtml(text)}</p>${meta ? `<p class="mt-1 font-label text-[11px] ${isUser ? 'text-emerald-100' : 'text-light-outline'}">${meta}</p>` : ''}</div>`;
    box.appendChild(el); box.scrollTop = box.scrollHeight;
  }
  function escapeHtml(str){ return String(str).replace(/[&<>"]/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[s])); }
  function resetPreview() { document.getElementById('chat-messages').innerHTML = ''; if (!botActive) { appendBubble('bot', 'Chatbot keuangan sedang dinonaktifkan sementara. Silakan hubungi petugas sekolah.', 'Pratinjau'); return; } appendBubble('bot', botWelcome, 'Pratinjau'); }
  function quickAsk(text) { document.getElementById('preview-input').value = text; sendPreview(new Event('submit')); }
  function sendPreview(e) {
    e.preventDefault();
    const input = document.getElementById('preview-input'); const text = (input.value || '').trim(); if (!text) return;
    appendBubble('user', text); input.value = '';
    appendBubble('bot', 'Memproses...', 'Pratinjau');
    fetch("{{ route('admin.chatbot.keuangan.simulate') }}", { method:'POST', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Content-Type':'application/json','Accept':'application/json'}, body: JSON.stringify({message:text}) })
      .then(r=>r.json()).then(d=>{ const box = document.getElementById('chat-messages'); box.lastElementChild?.remove(); appendBubble('bot', d.reply || botFallback, (d.status ? `Simulasi • ${d.status}` : 'Pratinjau')); })
      .catch(()=>{ const box = document.getElementById('chat-messages'); box.lastElementChild?.remove(); appendBubble('bot', botFallback + ' ' + botRedirect, 'Pratinjau'); });
  }

  const kbModal = document.getElementById('kb-modal');
  const kbForm = document.getElementById('kb-form');
  function openKbModal(){ kbForm.reset(); kbForm.action = @json(route('admin.chatbot.keuangan.knowledge.store')); document.getElementById('kb-method').value='POST'; document.getElementById('kb-title').textContent='Tambah FAQ Keuangan'; document.getElementById('kb-target').value='pembayaran_siswa'; document.getElementById('kb-active').checked=true; kbModal.classList.remove('hidden'); kbModal.classList.add('flex'); }
  function openKbEdit(btn){ const item = JSON.parse(btn.dataset.item); kbForm.action = @json(route('admin.chatbot.keuangan.knowledge.update', ['knowledge'=>'__ID__'])).replace('__ID__', item.id); document.getElementById('kb-method').value='PUT'; document.getElementById('kb-title').textContent='Edit FAQ Keuangan'; document.getElementById('kb-q').value=item.pertanyaan||''; document.getElementById('kb-kategori').value=item.kategori||''; document.getElementById('kb-target').value=item.target_audience||'pembayaran_siswa'; document.getElementById('kb-prioritas').value=item.prioritas||0; document.getElementById('kb-keywords').value=item.kata_kunci||''; document.getElementById('kb-answer').value=item.jawaban||''; document.getElementById('kb-active').checked=!!item.active; kbModal.classList.remove('hidden'); kbModal.classList.add('flex'); }
  function closeKbModal(){ kbModal.classList.add('hidden'); kbModal.classList.remove('flex'); }
  kbModal.addEventListener('click', function(e){ if(e.target===kbModal) closeKbModal(); });

  document.addEventListener('DOMContentLoaded', resetPreview);
</script>
@endsection
