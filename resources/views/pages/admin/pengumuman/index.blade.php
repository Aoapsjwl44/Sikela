@extends('layouts.admin.admin')

@section('title', 'Pengumuman - SIKELA')

@section('content')
<div class="space-y-4 pb-4">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
                <span>/</span><span class="text-light-primary">Pengumuman</span>
            </nav>
            <h2 class="mt-1 font-headline text-[20px] font-semibold leading-7 tracking-tight text-light-on-surface">Pengumuman</h2>
            <p class="mt-1 font-body text-[12px] text-light-outline">Kelola informasi untuk warga sekolah. Atur status, jadwal tayang, target audiens, dan lampiran dari satu tempat.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.pengumuman.export.excel', request()->query()) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg class="h-4 w-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 12L12 16.5m0 0L16.5 12M12 16.5V3"/></svg>
                <span>Export Excel</span>
            </a>
            <a href="{{ route('admin.pengumuman.export.pdf', request()->query()) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                <span>Export PDF</span>
            </a>
            <button type="button" onclick="openCreateModal()" class="inline-flex items-center gap-2 rounded-lg bg-emerald-700 px-3 py-2 font-label text-[12px] text-white shadow-sm shadow-emerald-200/60 transition hover:bg-emerald-800">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                <span>Buat Pengumuman</span>
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 font-body text-[12px] text-emerald-800">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 font-body text-[12px] text-rose-800">
            <p class="font-medium">Periksa kembali input Anda.</p>
            <ul class="mt-1 list-disc pl-5">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm shadow-slate-200/40">
            <p class="font-label text-[12px] text-slate-500">Total Pengumuman</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-slate-900 tabular-nums">{{ $stats['total'] }}</p>
            <p class="mt-1.5 font-body text-[12px] text-slate-500">Semua draft, terbit, terjadwal, dan arsip.</p>
        </article>
        <article class="rounded-lg border border-emerald-200/70 bg-emerald-50/40 p-4 shadow-sm shadow-emerald-100/40">
            <p class="font-label text-[12px] text-emerald-800/80">Sedang Terbit</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-emerald-950 tabular-nums">{{ $stats['terbit'] }}</p>
            <p class="mt-1.5 font-body text-[12px] text-emerald-800/70">Tampil ke audiens sesuai target.</p>
        </article>
        <article class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm shadow-slate-200/40">
            <p class="font-label text-[12px] text-slate-500">Draft</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-slate-900 tabular-nums">{{ $stats['draft'] }}</p>
            <p class="mt-1.5 font-body text-[12px] text-slate-500">Belum dipublikasikan.</p>
        </article>
        <article class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm shadow-slate-200/40">
            <p class="font-label text-[12px] text-slate-500">Terjadwal</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-slate-900 tabular-nums">{{ $stats['terjadwal'] }}</p>
            <p class="mt-1.5 font-body text-[12px] text-slate-500">Menunggu waktu terbit.</p>
        </article>
    </section>

    <section class="rounded-lg border border-slate-200 bg-white shadow-sm shadow-slate-200/40">
        <div class="border-b border-slate-200 px-4 py-3">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h3 class="font-headline text-[18px] font-semibold text-slate-900">Daftar Pengumuman</h3>
                    <p class="mt-0.5 font-body text-[12px] text-slate-500">Cari, filter, lalu kelola pengumuman yang ada.</p>
                </div>
                <p class="font-label text-[11px] text-slate-500">{{ $pengumuman->total() }} data</p>
            </div>

            <form method="GET" action="{{ route('admin.pengumuman.index') }}" class="mt-4 grid grid-cols-1 gap-3 md:grid-cols-12">
                <div class="md:col-span-4">
                    <label class="block font-label text-[11px] text-slate-500">Cari</label>
                    <input type="text" name="q" value="{{ $q }}" placeholder="Judul atau isi pengumuman..." class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                </div>
                <div class="md:col-span-2">
                    <label class="block font-label text-[11px] text-slate-500">Status</label>
                    <select name="status" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        <option value="">Semua status</option>
                        @foreach(['terbit' => 'Terbit', 'draft' => 'Draft', 'terjadwal' => 'Terjadwal', 'arsip' => 'Arsip', 'kedaluwarsa' => 'Kedaluwarsa'] as $val => $label)
                            <option value="{{ $val }}" {{ $status === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block font-label text-[11px] text-slate-500">Kategori</label>
                    <select name="kategori" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        <option value="">Semua kategori</option>
                        @foreach($kategoriOptions as $opt)
                            <option value="{{ $opt }}" {{ $kategori === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block font-label text-[11px] text-slate-500">Prioritas</label>
                    <select name="prioritas" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        <option value="">Semua prioritas</option>
                        <option value="normal" {{ $prioritas==='normal' ? 'selected' : '' }}>Normal</option>
                        <option value="penting" {{ $prioritas==='penting' ? 'selected' : '' }}>Penting</option>
                        <option value="mendesak" {{ $prioritas==='mendesak' ? 'selected' : '' }}>Mendesak</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block font-label text-[11px] text-slate-500">Target</label>
                    <select name="target_audiens" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        <option value="">Semua target</option>
                        <option value="semua" {{ $target==='semua' ? 'selected' : '' }}>Semua pengguna</option>
                        <option value="siswa" {{ $target==='siswa' ? 'selected' : '' }}>Siswa</option>
                        <option value="admin" {{ $target==='admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
                <div class="md:col-span-12 flex items-center gap-2">
                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2.5 font-label text-[11px] text-white hover:bg-slate-800">Terapkan</button>
                    <a href="{{ route('admin.pengumuman.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 font-label text-[11px] text-slate-700 hover:bg-slate-50">Reset</a>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[980px] border-collapse text-left">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/80 font-label text-[11px] uppercase tracking-[0.06em] text-slate-500">
                        <th class="px-3 py-2.5">Pengumuman</th>
                        <th class="px-3 py-2.5">Target</th>
                        <th class="px-3 py-2.5">Status</th>
                        <th class="px-3 py-2.5">Jadwal</th>
                        <th class="px-3 py-2.5">Pembuat</th>
                        <th class="px-3 py-2.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 font-body text-[12px]">
                    @forelse($pengumuman as $item)
                        @php
                            $st = $item->effective_status;
                            $statusClass = match($st) {
                                'terbit' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                                'draft' => 'bg-slate-100 text-slate-600 ring-slate-200',
                                'terjadwal' => 'bg-amber-50 text-amber-700 ring-amber-200',
                                'arsip' => 'bg-stone-100 text-stone-600 ring-stone-200',
                                'kedaluwarsa' => 'bg-rose-50 text-rose-700 ring-rose-200',
                                default => 'bg-slate-100 text-slate-600 ring-slate-200',
                            };
                            $prioClass = match($item->prioritas) {
                                'mendesak' => 'text-rose-700 bg-rose-50 ring-rose-200',
                                'penting' => 'text-amber-700 bg-amber-50 ring-amber-200',
                                default => 'text-slate-600 bg-slate-100 ring-slate-200',
                            };
                        @endphp
                        <tr class="align-top hover:bg-slate-50/70">
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if($item->is_pinned)
                                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 font-label text-[11px] text-emerald-700 ring-1 ring-emerald-200">Disematkan</span>
                                    @endif
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 font-label text-[11px] ring-1 {{ $prioClass }}">{{ ucfirst($item->prioritas) }}</span>
                                    <span class="inline-flex items-center rounded-full bg-slate-50 px-2 py-0.5 font-label text-[11px] text-slate-600 ring-1 ring-slate-200">{{ $item->kategori }}</span>
                                </div>
                                <p class="mt-2 font-medium text-slate-900">{{ $item->judul }}</p>
                                <p class="mt-1 max-w-2xl text-slate-500">{{ \Illuminate\Support\Str::limit($item->ringkasan ?: strip_tags($item->isi), 140) }}</p>
                                @if($item->lampiran_path)
                                    <p class="mt-2 text-xs text-slate-500">Lampiran: {{ $item->lampiran_nama ?: 'Terlampir' }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full bg-slate-50 px-2.5 py-1 font-label text-[11px] text-slate-700 ring-1 ring-slate-200">{{ $item->target_audiens === 'semua' ? 'Semua pengguna' : ucfirst($item->target_audiens) }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-1 font-label text-[11px] ring-1 {{ $statusClass }}">{{ $item->status_label }}</span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-slate-600">
                                <p>Terbit: {{ $item->tanggal_terbit?->format('d M Y, H:i') ?? '-' }}</p>
                                <p class="mt-1 text-xs text-slate-500">Berakhir: {{ $item->tanggal_berakhir?->format('d M Y, H:i') ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-3 text-slate-600">
                                <p>{{ $item->creator->name ?? '-' }}</p>
                                <p class="mt-1 text-xs text-slate-500">Diperbarui {{ $item->updated_at?->format('d M Y') }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.pengumuman.show', $item) }}" class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 font-label text-[11px] text-slate-700 hover:bg-slate-50">Lihat</a>
                                    <button type="button"
                                        data-item="{{ json_encode([
                                            'id' => $item->id,
                                            'judul' => $item->judul,
                                            'ringkasan' => $item->ringkasan,
                                            'isi' => $item->isi,
                                            'kategori' => $item->kategori,
                                            'prioritas' => $item->prioritas,
                                            'target_audiens' => $item->target_audiens,
                                            'status' => $item->status,
                                            'is_pinned' => $item->is_pinned,
                                            'tanggal_terbit' => $item->tanggal_terbit?->format('Y-m-d\TH:i'),
                                            'tanggal_berakhir' => $item->tanggal_berakhir?->format('Y-m-d\TH:i'),
                                            'lampiran_nama' => $item->lampiran_nama,
                                        ]) }}"
                                        onclick="openEditModal(this)" class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 font-label text-[11px] text-slate-700 hover:bg-slate-50">Edit</button>
                                    <form method="POST" action="{{ route('admin.pengumuman.destroy', $item) }}" onsubmit="return confirm('Hapus pengumuman ini? Tindakan tidak dapat dibatalkan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center rounded-lg border border-rose-200 bg-white px-3 py-1.5 font-label text-[11px] text-rose-700 hover:bg-rose-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center">
                                <p class="font-label text-[13px] text-slate-800">Belum ada pengumuman</p>
                                <p class="mt-1 font-body text-[12px] text-slate-500">Buat pengumuman pertama untuk mulai menyampaikan informasi ke warga sekolah.</p>
                                <button type="button" onclick="openCreateModal()" class="mt-4 inline-flex items-center gap-2 rounded-lg bg-emerald-700 px-3 py-2 font-label text-[12px] text-white hover:bg-emerald-800">Buat Pengumuman</button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 px-4 py-3">
            {{ $pengumuman->links() }}
        </div>
    </section>
</div>

<div id="pengumuman-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 p-4 backdrop-blur-[2px]">
    <div class="max-h-[92vh] w-full max-w-4xl overflow-y-auto rounded-lg border border-slate-200 bg-white p-4 shadow-xl shadow-slate-900/10">
        <div class="flex items-start justify-between gap-4 border-b border-slate-200 pb-4">
            <div>
                <p class="font-label text-[11px] uppercase tracking-[0.08em] text-emerald-700">Manajemen Pengumuman</p>
                <h3 id="modal-title" class="mt-1 font-headline text-[16px] font-semibold text-slate-900">Buat Pengumuman</h3>
                <p class="mt-1 font-body text-[12px] text-slate-500">Isi informasi dengan jelas. Pengumuman terbit hanya tampil ke target audiens yang dipilih.</p>
            </div>
            <button type="button" onclick="closePengumumanModal()" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="pengumuman-form" method="POST" action="{{ route('admin.pengumuman.store') }}" enctype="multipart/form-data" class="mt-5 space-y-5">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="block font-label text-[12px] text-slate-700">Judul <span class="text-rose-600">*</span></label>
                    <input type="text" name="judul" id="f-judul" required maxlength="255" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15" placeholder="Contoh: Informasi Pembayaran SPP Bulan April">
                </div>
                <div class="md:col-span-2">
                    <label class="block font-label text-[12px] text-slate-700">Ringkasan</label>
                    <input type="text" name="ringkasan" id="f-ringkasan" maxlength="500" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15" placeholder="Ringkasan singkat yang tampil di daftar (opsional)">
                </div>
                <div class="md:col-span-2">
                    <label class="block font-label text-[12px] text-slate-700">Isi Pengumuman <span class="text-rose-600">*</span></label>
                    <textarea name="isi" id="f-isi" rows="8" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] leading-relaxed focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15" placeholder="Tulis isi pengumuman secara jelas dan lengkap..."></textarea>
                </div>
                <div>
                    <label class="block font-label text-[12px] text-slate-700">Kategori</label>
                    <input type="text" name="kategori" id="f-kategori" value="Umum" maxlength="50" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15" placeholder="Umum / Keuangan / Akademik">
                </div>
                <div>
                    <label class="block font-label text-[12px] text-slate-700">Prioritas</label>
                    <select name="prioritas" id="f-prioritas" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        <option value="normal">Normal</option>
                        <option value="penting">Penting</option>
                        <option value="mendesak">Mendesak</option>
                    </select>
                </div>
                <div>
                    <label class="block font-label text-[12px] text-slate-700">Target Audiens</label>
                    <select name="target_audiens" id="f-target" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        <option value="semua">Semua pengguna</option>
                        <option value="siswa">Siswa</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block font-label text-[12px] text-slate-700">Status</label>
                    <select name="status" id="f-status" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        <option value="draft">Draft</option>
                        <option value="terbit">Terbit</option>
                        <option value="terjadwal">Terjadwal</option>
                        <option value="arsip">Arsip</option>
                    </select>
                </div>
                <div>
                    <label class="block font-label text-[12px] text-slate-700">Tanggal Terbit</label>
                    <input type="datetime-local" name="tanggal_terbit" id="f-terbit" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                    <p class="mt-1 text-xs text-slate-500">Kosongkan saat status Terbit untuk memakai waktu sekarang.</p>
                </div>
                <div>
                    <label class="block font-label text-[12px] text-slate-700">Tanggal Berakhir (opsional)</label>
                    <input type="datetime-local" name="tanggal_berakhir" id="f-berakhir" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                </div>
                <div class="md:col-span-2">
                    <label class="block font-label text-[12px] text-slate-700">Lampiran (opsional)</label>
                    <input type="file" name="lampiran" id="f-lampiran" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.xls,.xlsx" class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-1.5 file:text-slate-700">
                    <p class="mt-1 text-xs text-slate-500">PDF/gambar/dokumen, maksimal 5 MB.</p>
                    <div id="lampiran-existing" class="mt-2 hidden rounded-lg bg-slate-50 px-3 py-2 text-sm text-slate-600 ring-1 ring-slate-200">
                        <span>Lampiran saat ini: <span id="lampiran-existing-name" class="font-medium"></span></span>
                        <label class="mt-2 inline-flex items-center gap-2 text-sm text-rose-700">
                            <input type="checkbox" name="hapus_lampiran" id="f-hapus-lampiran" value="1" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                            <span>Hapus lampiran ini</span>
                        </label>
                    </div>
                </div>
            </div>

            <label class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 font-body text-[12px] text-slate-700">
                <input type="checkbox" name="is_pinned" id="f-pinned" value="1" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                <span>Sematkan pengumuman ini di bagian atas</span>
            </label>

            <div class="flex items-center justify-end gap-3 border-t border-slate-200 pt-4">
                <button type="button" onclick="closePengumumanModal()" class="rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 hover:bg-slate-50">Batal</button>
                <button type="submit" class="rounded-lg bg-emerald-700 px-5 py-2.5 font-label text-[12px] text-white hover:bg-emerald-800">Simpan Pengumuman</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const modal = document.getElementById('pengumuman-modal');
const form = document.getElementById('pengumuman-form');
const methodInput = document.getElementById('form-method');
const modalTitle = document.getElementById('modal-title');
const storeUrl = @json(route('admin.pengumuman.store'));
const updateUrlTemplate = @json(route('admin.pengumuman.update', ['pengumuman' => '__ID__']));

function openCreateModal() {
    form.reset();
    form.action = storeUrl;
    methodInput.value = 'POST';
    modalTitle.textContent = 'Buat Pengumuman';
    document.getElementById('f-kategori').value = 'Umum';
    document.getElementById('f-prioritas').value = 'normal';
    document.getElementById('f-target').value = 'semua';
    document.getElementById('f-status').value = 'draft';
    document.getElementById('f-hapus-lampiran').checked = false;
    document.getElementById('lampiran-existing').classList.add('hidden');
    showModal();
}

function openEditModal(btn) {
    const item = JSON.parse(btn.dataset.item);
    form.reset();
    form.action = updateUrlTemplate.replace('__ID__', item.id);
    methodInput.value = 'PUT';
    modalTitle.textContent = 'Edit Pengumuman';
    document.getElementById('f-judul').value = item.judul || '';
    document.getElementById('f-ringkasan').value = item.ringkasan || '';
    document.getElementById('f-isi').value = item.isi || '';
    document.getElementById('f-kategori').value = item.kategori || 'Umum';
    document.getElementById('f-prioritas').value = item.prioritas || 'normal';
    document.getElementById('f-target').value = item.target_audiens || 'semua';
    document.getElementById('f-status').value = item.status || 'draft';
    document.getElementById('f-terbit').value = item.tanggal_terbit || '';
    document.getElementById('f-berakhir').value = item.tanggal_berakhir || '';
    document.getElementById('f-pinned').checked = !!item.is_pinned;
    document.getElementById('f-hapus-lampiran').checked = false;
    if (item.lampiran_nama) {
        document.getElementById('lampiran-existing-name').textContent = item.lampiran_nama;
        document.getElementById('lampiran-existing').classList.remove('hidden');
    } else {
        document.getElementById('lampiran-existing').classList.add('hidden');
    }
    showModal();
}

function showModal() { modal.classList.remove('hidden'); modal.classList.add('flex'); }
function closePengumumanModal() { modal.classList.add('hidden'); modal.classList.remove('flex'); }
modal.addEventListener('click', function(e){ if(e.target === modal) closePengumumanModal(); });
@if($errors->any())
    showModal();
@endif
</script>
@endpush
