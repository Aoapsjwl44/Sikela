@extends('layouts.admin.admin')

@section('title', 'Konten Landing Page - SIKELA')

@section('content')
<main class="flex-1 space-y-5 px-4 py-4 pb-16 sm:px-5 lg:px-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div class="min-w-0 flex-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
                <span>/</span><span class="text-light-primary">Konten Landing Page</span>
            </nav>
            <h2 class="mt-1 font-headline text-[20px] font-semibold leading-7 tracking-tight text-light-on-surface">Konten Landing Page</h2>
            <p class="mt-1 font-body text-[12px] text-light-outline">Atur teks utama yang tampil di halaman publik SIKELA. Gunakan kalimat yang jelas dan sesuai fungsi aplikasi.</p>
        </div>
        <a href="{{ url('/') }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 hover:bg-slate-50">
            <span>Lihat Halaman Publik</span>
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
        </a>
    </div>

    <form method="POST" action="{{ route('admin.landing-page.update') }}" class="space-y-4">
        @csrf
        @method('PUT')

        <section class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm shadow-slate-200/40">
            <div class="border-b border-slate-200 pb-4">
                <h3 class="font-headline text-[18px] font-semibold text-slate-900">Identitas & Hero</h3>
                <p class="mt-1 font-body text-[12px] text-slate-500">Bagian pertama yang dilihat pengunjung di halaman beranda.</p>
            </div>
            <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="block font-label text-[12px] text-slate-700">Nama Situs</label>
                    <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name']) }}" maxlength="100" placeholder="Contoh: SIKELA" class="mt-1.5 flex h-10 w-full items-center rounded-lg border border-slate-300 px-3 py-0 font-body text-[12px] leading-normal focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                </div>
                <div>
                    <label class="block font-label text-[12px] text-slate-700">Tagline</label>
                    <input type="text" name="site_tagline" value="{{ old('site_tagline', $settings['site_tagline']) }}" maxlength="180" placeholder="Contoh: Sistem Informasi Keuangan & Layanan Sekolah" class="mt-1.5 flex h-10 w-full items-center rounded-lg border border-slate-300 px-3 py-0 font-body text-[12px] leading-normal focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                </div>
                <div class="md:col-span-2">
                    <label class="block font-label text-[12px] text-slate-700">Judul Hero</label>
                    <input type="text" name="hero_title" value="{{ old('hero_title', $settings['hero_title']) }}" maxlength="180" placeholder="Contoh: Belajar Nyaman, Tumbuh Berprestasi" class="mt-1.5 flex h-10 w-full items-center rounded-lg border border-slate-300 px-3 py-0 font-body text-[12px] leading-normal focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                </div>
                <div class="md:col-span-2">
                    <label class="block font-label text-[12px] text-slate-700">Deskripsi Hero</label>
                    <textarea name="hero_description" rows="3" maxlength="1000" placeholder="Tulis deskripsi singkat yang tampil di bagian utama landing page..." class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-[12px] leading-normal focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">{{ old('hero_description', $settings['hero_description']) }}</textarea>
                </div>
                <div>
                    <label class="block font-label text-[12px] text-slate-700">Label Tombol Utama</label>
                    <input type="text" name="hero_cta_label" value="{{ old('hero_cta_label', $settings['hero_cta_label']) }}" maxlength="60" placeholder="Contoh: Lihat Profil Sekolah" class="mt-1.5 flex h-10 w-full items-center rounded-lg border border-slate-300 px-3 py-0 font-body text-[12px] leading-normal focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                </div>
                <div>
                    <label class="block font-label text-[12px] text-slate-700">URL Tombol Utama</label>
                    <input type="text" name="hero_cta_url" value="{{ old('hero_cta_url', $settings['hero_cta_url']) }}" maxlength="255" class="mt-1.5 flex h-10 w-full items-center rounded-lg border border-slate-300 px-3 py-0 font-body text-[12px] leading-normal focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15" placeholder="Contoh: #profil atau /login">
                </div>
                <div>
                    <label class="block font-label text-[12px] text-slate-700">Label Tombol Sekunder</label>
                    <input type="text" name="hero_secondary_label" value="{{ old('hero_secondary_label', $settings['hero_secondary_label']) }}" maxlength="60" placeholder="Contoh: Lokasi & Kontak" class="mt-1.5 flex h-10 w-full items-center rounded-lg border border-slate-300 px-3 py-0 font-body text-[12px] leading-normal focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                </div>
                <div>
                    <label class="block font-label text-[12px] text-slate-700">URL Tombol Sekunder</label>
                    <input type="text" name="hero_secondary_url" value="{{ old('hero_secondary_url', $settings['hero_secondary_url']) }}" maxlength="255" class="mt-1.5 flex h-10 w-full items-center rounded-lg border border-slate-300 px-3 py-0 font-body text-[12px] leading-normal focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15" placeholder="Contoh: #kontak">
                </div>
            </div>
        </section>

        <section class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm shadow-slate-200/40">
            <div class="border-b border-slate-200 pb-4">
                <h3 class="font-headline text-[18px] font-semibold text-slate-900">Bagian Fitur</h3>
                <p class="mt-1 font-body text-[12px] text-slate-500">Empat fitur utama yang ditampilkan di landing page. Isi sesuai fungsi nyata aplikasi.</p>
            </div>
            <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-2">
                @for($i=1;$i<=4;$i++)
                <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4">
                    <p class="font-label text-[11px] uppercase tracking-wide text-slate-500">Fitur {{ $i }}</p>
                    <div class="mt-3 space-y-3">
                        <div>
                            <label class="block font-label text-[11px] text-slate-700">Judul</label>
                            <input type="text" name="feature_{{ $i }}_title" value="{{ old('feature_'.$i.'_title', $settings['feature_'.$i.'_title']) }}" maxlength="100" placeholder="Contoh: Pembayaran SPP Online" class="mt-1 flex h-10 w-full items-center rounded-lg border border-slate-300 px-3 py-0 font-body text-[12px] leading-normal focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        </div>
                        <div>
                            <label class="block font-label text-[11px] text-slate-700">Deskripsi</label>
                            <textarea name="feature_{{ $i }}_desc" rows="2" maxlength="300" placeholder="Jelaskan singkat manfaat fitur ini..." class="mt-1 flex h-10 w-full items-center rounded-lg border border-slate-300 px-3 py-0 font-body text-[12px] leading-normal focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">{{ old('feature_'.$i.'_desc', $settings['feature_'.$i.'_desc']) }}</textarea>
                        </div>
                    </div>
                </div>
                @endfor
            </div>
        </section>

        <section class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm shadow-slate-200/40">
            <div class="border-b border-slate-200 pb-4">
                <h3 class="font-headline text-[18px] font-semibold text-slate-900">Alur & Penutup</h3>
                <p class="mt-1 font-body text-[12px] text-slate-500">Penjelasan singkat manfaat/alur dan catatan footer.</p>
            </div>
            <div class="mt-5 grid grid-cols-1 gap-4">
                <div>
                    <label class="block font-label text-[12px] text-slate-700">Judul Bagian Alur/Keunggulan</label>
                    <input type="text" name="about_title" value="{{ old('about_title', $settings['about_title']) }}" maxlength="180" placeholder="Contoh: Tentang SMKS Nurul Islam Cianjur" class="mt-1.5 flex h-10 w-full items-center rounded-lg border border-slate-300 px-3 py-0 font-body text-[12px] leading-normal focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                </div>
                <div>
                    <label class="block font-label text-[12px] text-slate-700">Deskripsi Bagian Alur/Keunggulan</label>
                    <textarea name="about_description" rows="3" maxlength="1500" placeholder="Tulis deskripsi singkat tentang sekolah/alur/keunggulan..." class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2.5 font-body text-[12px] leading-normal focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">{{ old('about_description', $settings['about_description']) }}</textarea>
                </div>
                <div>
                    <label class="block font-label text-[12px] text-slate-700">Catatan Footer</label>
                    <input type="text" name="footer_note" value="{{ old('footer_note', $settings['footer_note']) }}" maxlength="300" placeholder="Contoh: Sistem Informasi Keuangan & Layanan Sekolah" class="mt-1.5 flex h-10 w-full items-center rounded-lg border border-slate-300 px-3 py-0 font-body text-[12px] leading-normal focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                </div>
            </div>
        </section>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ url('/') }}" target="_blank" class="inline-flex h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 font-label text-[12px] leading-none text-slate-700 hover:bg-slate-50">Pratinjau</a>
            <button type="submit" class="rounded-lg bg-emerald-700 px-5 py-2.5 font-label text-[12px] text-white hover:bg-emerald-800">Simpan Perubahan</button>
        </div>
    </form>
</main>
@endsection