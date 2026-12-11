@extends('layouts.admin.admin') 

@section('title', 'Chatbot Informasi Umum — SIKELA v2.0')

@section('content')
<main class="flex-1 space-y-6 px-4 py-6 pb-20 sm:px-6 lg:px-8">
    <!-- Header Konten -->
    <div class="flex flex-wrap items-start justify-between gap-4">
      <div>
        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-label-sm text-light-outline">
          <span class="text-light-primary">Chatbot Informasi Umum</span>
        </nav>
        <div class="mt-1 flex flex-wrap items-center gap-3">
          <h2 class="font-headline text-headline-md text-light-on-surface">Chatbot Informasi Umum</h2>
          <span id="status-pill" class="inline-flex rounded-full {{ $config->active ? 'bg-success-surface text-on-success-surface' : 'bg-light-error-container text-light-on-error-container' }} px-3 py-0.5 font-label text-label-sm">
              {{ $config->active ? 'Aktif' : 'Nonaktif' }}
          </span>
        </div>
        <p class="mt-0.5 font-body text-body-sm text-light-outline">Kelola layanan chatbot untuk memberikan informasi umum mengenai sekolah dan penggunaan aplikasi SIKELA.</p>
      </div>
      <div class="flex flex-wrap items-center gap-2.5">
        <button type="button" id="btn-toggle-status" onclick="toggleBotStatus()" class="inline-flex items-center gap-2 rounded-md border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2 font-label text-label-md text-light-on-surface hover:bg-light-surface-container-low">
          <span class="material-symbols-outlined text-[18px]">power_settings_new</span>
          <span id="btn-toggle-text">{{ $config->active ? 'Nonaktifkan Layanan' : 'Aktifkan Layanan' }}</span>
        </button>
        <a href="#preview-area" class="inline-flex items-center gap-2 rounded-md bg-light-primary px-4 py-2 font-label text-label-md text-light-on-primary hover:bg-emerald-800">
          <span class="material-symbols-outlined text-[18px]">chat</span>
          <span>Lihat Pratinjau Chatbot</span>
        </a>
      </div>
    </div>

    <!-- Informasi Layanan -->
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-4">
        <p class="font-label text-label-sm text-light-outline">Nama Chatbot</p>
        <p id="info-name" class="mt-1.5 font-headline text-headline-sm text-light-on-surface">{{ $config->name }}</p>
        <p class="mt-1 font-body text-body-sm text-light-outline">Akses pengunjung publik (non-login)</p>
      </article>
      <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-4">
        <p class="font-label text-label-sm text-light-outline">Sumber Informasi</p>
        <p class="mt-1.5 font-headline text-headline-sm text-light-on-surface">FAQ &amp; Basis Pengetahuan</p>
        <p class="mt-1 font-body text-body-sm text-light-outline">Tanpa akses data keuangan pribadi</p>
      </article>
      <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-4">
        <p class="font-label text-label-sm text-light-outline">FAQ &amp; Pengetahuan Aktif</p>
        <p id="info-counts" class="mt-1.5 font-headline text-headline-sm text-light-primary tabular-nums">{{ $faqCount }} FAQ • {{ $kbCount }} Dokumen</p>
        <p class="mt-1 font-body text-body-sm text-light-outline">Khusus kategori informasi umum</p>
      </article>
      <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-4">
        <p class="font-label text-label-sm text-light-outline">Terakhir Diperbarui</p>
        <p id="info-updated" class="mt-1.5 font-mono text-mono-sm text-light-on-surface">{{ $config->updated_at->format('d M Y, H:i') }} WIB</p>
        <p class="mt-1 font-body text-body-sm text-light-outline">Tersimpan di database</p>
      </article>
    </section>

    <!-- Pengaturan & Pratinjau -->
    <section class="grid grid-cols-1 gap-6 xl:grid-cols-12">
      <!-- Form Pengaturan -->
      <form id="config-form" onsubmit="saveConfig(event)" class="space-y-4 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 xl:col-span-6">
        @csrf
        @method('PUT')
        <div class="border-b border-light-outline-variant pb-3">
          <h3 class="font-headline text-headline-sm text-light-on-surface">Pengaturan Chatbot Informasi Umum</h3>
          <p class="font-body text-body-sm text-light-outline">Perubahan disimpan terpisah dan tidak memengaruhi sistem lain.</p>
        </div>
        <div>
          <label class="block font-label text-label-md text-light-on-surface">Nama Chatbot</label>
          <input type="text" id="cfg-name" name="name" value="{{ $config->name }}" required class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm focus:border-light-primary focus:outline-none">
        </div>
        <div>
          <label class="block font-label text-label-md text-light-on-surface">Deskripsi Singkat</label>
          <input type="text" id="cfg-desc" name="desc" value="{{ $config->desc }}" required class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm focus:border-light-primary focus:outline-none">
        </div>
        <div>
          <label class="block font-label text-label-md text-light-on-surface">Pesan Sambutan</label>
          <textarea id="cfg-welcome" name="welcome" rows="2" required class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm focus:border-light-primary focus:outline-none">{{ $config->welcome }}</textarea>
        </div>
        <div>
          <label class="block font-label text-label-md text-light-on-surface">Pesan Ketika Pertanyaan Tidak Ditemukan</label>
          <textarea id="cfg-fallback" name="fallback" rows="2" required class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm focus:border-light-primary focus:outline-none">{{ $config->fallback }}</textarea>
        </div>
        <div>
          <label class="block font-label text-label-md text-light-on-surface">Pesan Pengalihan ke Petugas Sekolah</label>
          <input type="text" id="cfg-redirect" name="redirect_msg" value="{{ $config->redirect_msg }}" required class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm focus:border-light-primary focus:outline-none">
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label class="block font-label text-label-md text-light-on-surface">Batas Panjang Jawaban (karakter)</label>
            <input type="number" id="cfg-maxlen" name="max_len" value="{{ $config->max_len }}" min="100" max="1500" class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-mono text-mono-sm focus:border-light-primary focus:outline-none">
          </div>
          <div>
            <label class="block font-label text-label-md text-light-on-surface">Status Layanan</label>
            <select id="cfg-active" name="active" class="mt-1 w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm focus:border-light-primary focus:outline-none">
              <option value="1" {{ $config->active ? 'selected' : '' }}>Aktif</option>
              <option value="0" {{ !$config->active ? 'selected' : '' }}>Nonaktif (Sementara Tidak Tersedia)</option>
            </select>
          </div>
        </div>
        <div class="flex justify-end border-t border-light-outline-variant pt-4">
          <button type="submit" class="rounded-md bg-light-primary px-5 py-2 font-label text-label-md text-light-on-primary hover:bg-emerald-800">Simpan Pengaturan</button>
        </div>
      </form>

      <!-- Pratinjau Chatbot -->
      <div id="preview-area" class="flex flex-col rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5 xl:col-span-6">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-light-outline-variant pb-3">
          <div>
            <h3 class="font-headline text-headline-sm text-light-on-surface">Pratinjau Percakapan (Lingkungan Uji)</h3>
            <p class="font-body text-body-sm text-light-outline">Menguji respons chatbot secara real-time.</p>
          </div>
          <button type="button" onclick="resetPreview()" class="rounded-md border border-light-outline-variant bg-light-surface-container-low px-3 py-1.5 font-label text-label-sm text-light-on-surface hover:bg-light-surface-container">Hapus Percakapan</button>
        </div>

        <div class="mt-3 flex flex-wrap gap-1.5">
          <button type="button" onclick="quickAsk('Di mana alamat dan jam operasional sekolah?')" class="rounded-full border border-light-outline-variant bg-light-surface-container-low px-2.5 py-1 font-label text-label-sm text-light-on-surface hover:border-light-primary">Alamat sekolah?</button>
          <button type="button" onclick="quickAsk('Cara bayar SPP lewat bank bagaimana?')" class="rounded-full border border-light-outline-variant bg-light-surface-container-low px-2.5 py-1 font-label text-label-sm text-light-on-surface hover:border-light-primary">Cara bayar SPP?</button>
        </div>

        <div id="chat-messages" class="mt-3 flex-1 space-y-3 overflow-y-auto rounded-md border border-light-outline-variant bg-light-surface p-4" style="min-height: 280px; max-height: 360px;"></div>

        <form onsubmit="sendPreview(event)" class="mt-3 flex gap-2">
          <input type="text" id="preview-input" placeholder="Ketik pertanyaan umum untuk diuji..." class="flex-1 rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-sm focus:border-light-primary focus:outline-none">
          <button type="submit" class="inline-flex items-center gap-1.5 rounded-md bg-light-primary px-4 py-2 font-label text-label-md text-light-on-primary hover:bg-emerald-800">
            <span class="material-symbols-outlined text-[18px]">send</span><span>Kirim</span>
          </button>
        </form>
      </div>
    </section>
</main>

<div id="toast" class="pointer-events-none fixed right-4 bottom-4 z-50 hidden rounded-lg bg-emerald-950 px-4 py-2.5 font-label text-label-md text-white shadow-lg"></div>

<script>
  let botActive = {{ $config->active ? 'true' : 'false' }};
  const botName = "{{ $config->name }}";
  const botWelcome = "{{ $config->welcome }}";
  const botFallback = "{{ $config->fallback }}";
  const botRedirect = "{{ $config->redirect_msg }}";

  function showToast(msg) {
    const t = document.getElementById('toast');
    t.textContent = msg; t.classList.remove('hidden');
    setTimeout(() => t.classList.add('hidden'), 2400);
  }

  function saveConfig(e) {
    e.preventDefault();
    const form = document.getElementById('config-form');
    const formData = new FormData(form);

    fetch("{{ route('admin.chatbot_umum.update') }}", {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Accept': 'application/json'
      },
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if(data.success) {
        showToast(data.message);
        document.getElementById('info-name').textContent = document.getElementById('cfg-name').value;
        document.getElementById('info-updated').textContent = data.updated_at + ' WIB';
        resetPreview();
      }
    }).catch(err => console.error(err));
  }

  function toggleBotStatus() {
    fetch("{{ route('admin.chatbot_umum.toggle') }}", {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      }
    })
    .then(res => res.json())
    .then(data => {
      if(data.success) {
        botActive = data.active;
        const pill = document.getElementById('status-pill');
        pill.textContent = botActive ? 'Aktif' : 'Nonaktif';
        pill.className = `inline-flex rounded-full ${botActive ? 'bg-success-surface text-on-success-surface' : 'bg-light-error-container text-light-on-error-container'} px-3 py-0.5 font-label text-label-sm`;
        document.getElementById('btn-toggle-text').textContent = botActive ? 'Nonaktifkan Layanan' : 'Aktifkan Layanan';
        document.getElementById('cfg-active').value = botActive ? '1' : '0';
        showToast(data.message);
        resetPreview();
      }
    });
  }

  function appendBubble(sender, text, meta = '') {
    const box = document.getElementById('chat-messages');
    const isUser = sender === 'user';
    const el = document.createElement('div');
    el.className = `flex ${isUser ? 'justify-end' : 'justify-start'}`;
    el.innerHTML = `
      <div class="max-w-[85%] rounded-lg px-3.5 py-2.5 text-body-sm ${isUser ? 'bg-light-primary text-light-on-primary' : 'border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface'}">
        <p>${text}</p>
        ${meta ? `<p class="mt-1 font-label text-label-sm ${isUser ? 'text-emerald-100' : 'text-light-outline'}">${meta}</p>` : ''}
      </div>
    `;
    box.appendChild(el);
    box.scrollTop = box.scrollHeight;
  }

  function resetPreview() {
    document.getElementById('chat-messages').innerHTML = '';
    if (!botActive) {
      appendBubble('bot', 'Layanan Chatbot Informasi Umum sementara tidak tersedia karena sedang dinonaktifkan.', 'Status: Nonaktif');
    } else {
      appendBubble('bot', botWelcome, botName);
    }
  }

  function quickAsk(text) {
    document.getElementById('preview-input').value = text;
    sendPreview(new Event('submit'));
  }

  function sendPreview(e) {
    e.preventDefault();
    const input = document.getElementById('preview-input');
    const q = input.value.trim();
    if (!q) return;
    input.value = '';
    appendBubble('user', q);

    if (!botActive) {
      appendBubble('bot', 'Layanan sementara tidak tersedia. ' + botRedirect, 'Layanan Nonaktif');
      return;
    }

    setTimeout(() => {
      const ql = q.toLowerCase();
      if (ql.includes('alamat')) {
        appendBubble('bot', 'Sekolah beralamat di Jl. Pendidikan No. 45. Layanan Tata Usaha buka Senin–Jumat pukul 07.30–14.30 WIB.', 'Sumber: FAQ');
      } else if (ql.includes('spp') || ql.includes('bayar')) {
        appendBubble('bot', 'Masuk ke menu Tagihan Anda, pilih nomor tagihan, lalu transfer sesuai nominal ke Virtual Account Bank.', 'Sumber: FAQ');
      } else {
        appendBubble('bot', `${botFallback} ${botRedirect}`, 'Jawaban Tidak Ditemukan');
      }
    }, 400);
  }

  resetPreview();
</script>
@endsection