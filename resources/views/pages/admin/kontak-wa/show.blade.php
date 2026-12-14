@extends('layouts.admin.admin')

@section('title', 'Detail Pesan Kontak - SIKELA')

@section('content')
<main class="flex-1 space-y-6 px-4 py-6 pb-24 sm:px-6 lg:px-8">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-label-sm text-light-outline">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
                <span>/</span><a href="{{ route('admin.kontak-wa.index') }}" class="hover:text-light-primary">Kontak & Pesan Masuk</a>
                <span>/</span><span class="text-light-primary">Detail Pesan</span>
            </nav>
            <h2 class="mt-1 font-headline text-headline-md tracking-tight text-light-on-surface">Detail Pesan Kontak</h2>
            <p class="mt-1 font-body text-body-sm text-light-outline">Tinjau pesan dan perbarui status tindak lanjut.</p>
        </div>
        <a href="{{ route('admin.kontak-wa.index') }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 font-label text-label-md text-slate-700 hover:bg-slate-50">Kembali</a>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 font-body text-body-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 font-body text-body-sm text-rose-800">
            <ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
        <article class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/40 xl:col-span-8">
            <div class="flex flex-wrap items-center gap-2">
                @php
                    $badge = match($contactMessage->status) {
                        'baru' => 'bg-amber-50 text-amber-700 ring-amber-200',
                        'dibaca' => 'bg-sky-50 text-sky-700 ring-sky-200',
                        'ditindaklanjuti' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                        'diarsipkan' => 'bg-slate-100 text-slate-600 ring-slate-200',
                        default => 'bg-slate-100 text-slate-600 ring-slate-200',
                    };
                @endphp
                <span class="inline-flex rounded-full px-2.5 py-1 font-label text-label-sm ring-1 {{ $badge }}">{{ $contactMessage->status_label }}</span>
                <span class="text-sm text-slate-500">Diterima {{ $contactMessage->created_at?->format('d M Y, H:i') }}</span>
            </div>

            <p class="mt-4 font-label text-label-sm uppercase tracking-[0.06em] text-slate-500">Subjek</p>
            <h1 class="mt-1 font-headline text-headline-sm text-slate-900">{{ $contactMessage->subject }}</h1>

            <div class="mt-6 rounded-xl bg-slate-50 p-5 ring-1 ring-slate-200">
                <p class="font-label text-label-sm uppercase tracking-[0.06em] text-slate-500">Isi Pesan</p>
                <div class="mt-3 whitespace-pre-line font-body text-[15px] leading-7 text-slate-700">{{ $contactMessage->message }}</div>
            </div>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="mailto:{{ $contactMessage->email }}?subject={{ rawurlencode('Re: ' . $contactMessage->subject) }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 font-label text-label-sm text-slate-700 hover:bg-slate-50">Balas via Email</a>
                @if($contactMessage->phone)
                    @php
                        $wa = preg_replace('/[^0-9]/', '', $contactMessage->phone);
                        if (str_starts_with($wa, '0')) {
                            $wa = '62' . substr($wa, 1);
                        }
                    @endphp
                    <a href="https://wa.me/{{ $wa }}" target="_blank" class="inline-flex items-center rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2.5 font-label text-label-sm text-emerald-800 hover:bg-emerald-100">Hubungi via WhatsApp</a>
                @endif
            </div>
        </article>

        <aside class="space-y-6 xl:col-span-4">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/40">
                <h3 class="font-headline text-title-md text-slate-900">Pengirim</h3>
                <dl class="mt-4 space-y-3 font-body text-body-sm">
                    <div><dt class="text-slate-500">Nama</dt><dd class="mt-0.5 font-medium text-slate-800">{{ $contactMessage->name }}</dd></div>
                    <div><dt class="text-slate-500">Email</dt><dd class="mt-0.5 font-medium text-slate-800">{{ $contactMessage->email }}</dd></div>
                    <div><dt class="text-slate-500">Telepon/WhatsApp</dt><dd class="mt-0.5 font-medium text-slate-800">{{ $contactMessage->phone ?: '-' }}</dd></div>
                </dl>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/40">
                <h3 class="font-headline text-title-md text-slate-900">Tindak Lanjut</h3>
                <form method="POST" action="{{ route('admin.kontak-wa.status', $contactMessage) }}" class="mt-4 space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block font-label text-label-sm text-slate-700">Status</label>
                        <select name="status" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                            <option value="baru" {{ $contactMessage->status==='baru' ? 'selected' : '' }}>Baru</option>
                            <option value="dibaca" {{ $contactMessage->status==='dibaca' ? 'selected' : '' }}>Sudah dibaca</option>
                            <option value="ditindaklanjuti" {{ $contactMessage->status==='ditindaklanjuti' ? 'selected' : '' }}>Ditindaklanjuti</option>
                            <option value="diarsipkan" {{ $contactMessage->status==='diarsipkan' ? 'selected' : '' }}>Diarsipkan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-label text-label-sm text-slate-700">Catatan Admin (internal)</label>
                        <textarea name="admin_note" rows="4" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-body-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15" placeholder="Catatan tindak lanjut...">{{ old('admin_note', $contactMessage->admin_note) }}</textarea>
                    </div>
                    <button type="submit" class="w-full rounded-lg bg-emerald-700 px-4 py-2.5 font-label text-label-md text-white hover:bg-emerald-800">Simpan Status</button>
                </form>
            </div>
        </aside>
    </div>
</main>
@endsection
