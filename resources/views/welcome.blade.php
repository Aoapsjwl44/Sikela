<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ !empty($landing['site_name']) ? $landing['site_name'] : $schoolData['name'] }} - Profil & Informasi Sekolah</title>
    @vite(['resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        emerald: {
                            50: '#ECFDF5',
                            100: '#D1FAE5',
                            500: '#10B981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065F46',
                            900: '#064E3B',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-emerald-600 selection:text-white">

    <!-- Navbar Minimalis -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200/80">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <!-- Identitas Sekolah -->
            <a href="{{ route('landing.home') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-lg bg-emerald-600 flex items-center justify-center text-white">
                    <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                </div>
                <div>
                    <span class="font-display font-bold text-base sm:text-lg text-slate-900 tracking-tight block leading-none">
                        @if(!empty($landing['site_name']))
                            {{ $landing['site_name'] }}
                        @else
                            Si <span class="text-emerald-600">kela</span>
                        @endif
                    </span>
                    <span class="text-[11px] text-slate-500 font-medium">{{ !empty($landing['site_tagline']) ? $landing['site_tagline'] : 'SMK Nurul Islam Cianjur' }}</span>
                </div>
            </a>

            <!-- Navigasi Ringkas -->
            <nav class="hidden sm:flex items-center gap-7 text-sm font-medium text-slate-600">
                <a href="#profil" class="hover:text-emerald-700 transition-colors">Profil Sekolah</a>
                <a href="#program" class="hover:text-emerald-700 transition-colors">Program Kejuruan</a>
                <a href="#kontak" class="hover:text-emerald-700 transition-colors">Kontak</a>
            </nav>

            <!-- Tombol Login & Menu Mobile -->
            <div class="flex items-center gap-2">
                <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-medium transition-colors flex items-center gap-1.5">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    <span>Login</span>
                </a>
                <button id="mobile-menu-btn" aria-label="Buka Menu" class="sm:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
            </div>
        </div>

        <!-- Menu Mobile -->
        <div id="mobile-menu" class="hidden sm:hidden bg-white border-b border-slate-200 px-4 py-3 space-y-2">
            <a href="#profil" class="block py-2 text-sm font-medium text-slate-700 hover:text-emerald-700">Profil Sekolah</a>
            <a href="#program" class="block py-2 text-sm font-medium text-slate-700 hover:text-emerald-700">Program Belajar</a>
            <a href="#kontak" class="block py-2 text-sm font-medium text-slate-700 hover:text-emerald-700">Kontak</a>
        </div>
    </header>

    <main>
        <!-- 1. Hero Section -->
        <section class="bg-white border-b border-slate-200/80 py-14 sm:py-20">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 text-center">
                <p class="text-xs sm:text-sm font-semibold text-emerald-700 mb-3">
                    NPSN: {{ $schoolData['npsn'] }} &bull; {{ $schoolData['accreditation'] }}
                </p>

                <h1 class="font-display text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight max-w-3xl mx-auto leading-tight mb-5">
                    {{ !empty($landing['hero_title']) ? $landing['hero_title'] : 'Belajar Nyaman, Tumbuh Berprestasi di SMK Nurul Islam Cianjur' }}
                </h1>

                <p class="text-slate-600 text-base sm:text-lg max-w-2xl mx-auto leading-relaxed mb-8">
                    {{ !empty($landing['hero_description']) ? $landing['hero_description'] : 'Sekolah menengah kejuruan di Kota Cianjur yang mengedepankan pembinaan karakter, penguasaan sains, dan kesiapan melanjutkan ke perguruan tinggi negeri maupun kedinasan.' }}
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-3 mb-12">
                    <a href="{{ !empty($landing['hero_cta_url']) ? $landing['hero_cta_url'] : '#profil' }}" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm transition-colors">
                        {{ !empty($landing['hero_cta_label']) ? $landing['hero_cta_label'] : 'Lihat Profil Sekolah' }}
                    </a>
                    <a href="{{ !empty($landing['hero_secondary_url']) ? $landing['hero_secondary_url'] : '#kontak' }}" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-slate-100 hover:bg-slate-200/80 text-slate-700 font-semibold text-sm transition-colors">
                        {{ !empty($landing['hero_secondary_label']) ? $landing['hero_secondary_label'] : 'Lokasi & Kontak' }}
                    </a>
                </div>

                <!-- Info Ringkas Sekolah -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-w-[656px] mx-auto text-left">
                    <div class="min-h-[88px] p-4 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                            <i data-lucide="award" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="font-display font-bold text-slate-900 text-base">Akreditasi A</p>
                            <p class="text-xs text-slate-600">BAN-SM/SK/2023</p>
                        </div>
                    </div>

                    <div class="min-h-[88px] p-4 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                            <i data-lucide="book-open" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="font-display font-bold text-slate-900 text-base">Kurikulum Merdeka</p>
                            <p class="text-xs text-slate-600">Kelas Reguler & Bilingual</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. Profil & Visi Misi Singkat -->
        <section id="profil" class="py-14 sm:py-20">
            <div class="max-w-5xl mx-auto px-4 sm:px-6">
                <div class="grid md:grid-cols-2 gap-8 lg:gap-12 items-stretch">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-emerald-700 mb-2">Sekilas Profil</p>
                        <h2 class="font-display text-2xl sm:text-3xl font-bold text-slate-900 mb-4">
                            {{ !empty($landing['about_title']) ? $landing['about_title'] : 'Tentang ' . (!empty($landing['site_name']) ? $landing['site_name'] : $schoolData['name']) }}
                        </h2>
                        <p class="text-slate-600 text-sm sm:text-base leading-relaxed mb-4">
                            {{ !empty($landing['about_description']) ? $landing['about_description'] : 'SMK Nurul Islam Affandiyah (dikenal sebagai SMK Nurul Islam Cianjur) berdiri secara resmi mulai tahun pelajaran 1999/2000 (SK pendirian 21 Oktober 1999) di bawah naungan Yayasan Nurul Islam Affandiyah, berlokasi di Jl. Raya Cianjur-Bandung Km. 09, Selajambe, Kecamatan Sukaluyu, Kabupaten Cianjur, Jawa Barat.' }}
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-6 sm:p-7 border border-slate-200/90">
                        <div class="mb-5 pb-5 border-b border-slate-100">
                            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Visi Sekolah</span>
                            <p class="font-display font-semibold text-slate-900 text-base sm:text-lg mt-1">
                                "Terwujudnya peserta didik yang beriman dan bertakwa kepada Allah SWT,
                                Tergalinya potensi peserta didik agar lebih cerdas dan memiliki kompetensi sesuai bidang keahliannya,
                                Menjadi lembaga pendidikan dan pelatihan yang profesional serta mandiri."
                            </p>
                        </div>

                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Misi Sekolah</span>
                            <ul class="mt-3 space-y-2.5 text-sm text-slate-600">
                                <li class="flex items-start gap-2.5">
                                    <i data-lucide="check" class="w-4 h-4 text-emerald-700 shrink-0 mt-0.5"></i>
                                    <span>Mewujudkan peserta didik yang beriman dan bertaqwa kepada Allah SWT.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <i data-lucide="check" class="w-4 h-4 text-emerald-700 shrink-0 mt-0.5"></i>
                                    <span>Membekali peserta didik agar mampu berkompetisi di dunia kerja berdasarkan bidang keahliannya.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <i data-lucide="check" class="w-4 h-4 text-emerald-700 shrink-0 mt-0.5"></i>
                                    <span>Mempersiapkan peserta didik dengan ilmu pengetahuan, teknologi, seni, dan budaya yang mampu menghadapi tantangan pada dunia kerja.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <i data-lucide="check" class="w-4 h-4 text-emerald-700 shrink-0 mt-0.5"></i>
                                    <span>Membekali peserta didik dengan ilmu pengetahuan untuk mewujudkan pendidikan pada jenjang yang lebih tinggi.</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. Program Belajar (Dinamis dari Controller / Route) -->
        <section id="program" class="py-14 sm:py-20 bg-white border-y border-slate-200/80">
            <div class="max-w-5xl mx-auto px-4 sm:px-6">
                <div class="max-w-xl mx-auto mb-10 text-center">
                    <h2 class="font-display text-2xl sm:text-3xl font-bold text-slate-900">
                        Program Kejuruan
                    </h2>
                </div>

                <div class="grid sm:grid-cols-3 gap-6">
                    @foreach ($programs as $program)
                        <div class="h-full p-6 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col">
                            <div class="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center mb-4">
                                <i data-lucide="{{ $program['icon'] ?? 'layers' }}" class="w-5 h-5"></i>
                            </div>
                            <h3 class="font-display font-bold text-lg text-slate-900 mb-2">{{ $program['title'] }}</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                {{ $program['description'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- 4. Hubungi Kami / Kontak -->
        <section id="kontak" class="py-14 sm:py-20">
            <div class="max-w-5xl mx-auto px-4 sm:px-6">
                <div class="bg-emerald-900 rounded-3xl p-6 sm:p-10 text-white shadow-sm">
                    <div class="max-w-3xl mx-auto text-center">
                        <div>
                            <span class="inline-block px-3 py-1 rounded-full bg-emerald-800 text-emerald-200 text-xs font-semibold mb-3">
                                Layanan Informasi Sekolah
                            </span>
                            <h2 class="font-display text-2xl sm:text-3xl font-bold mb-3">
                                Hubungi Kami
                            </h2>
                            <p class="text-emerald-100/90 text-sm sm:text-base leading-relaxed mb-6">
                                Punya pertanyaan seputar profil sekolah, program akademik, atau agenda kunjungan? Silakan hubungi sekretariat kami melalui kontak di bawah ini.
                            </p>

                            <div class="grid sm:grid-cols-2 gap-5 text-left text-sm text-emerald-100">
                                <div class="flex items-start gap-3">
                                    <i data-lucide="map-pin" class="w-5 h-5 text-emerald-400 shrink-0 mt-0.5"></i>
                                    <div>
                                        <p class="font-semibold text-white">Alamat Sekolah</p>
                                        <p class="text-emerald-100/85">{{ !empty($contactSettings['contact_address']) ? $contactSettings['contact_address'] : $schoolData['address'] }}</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <i data-lucide="phone" class="w-5 h-5 text-emerald-400 shrink-0 mt-0.5"></i>
                                    <div>
                                        <p class="font-semibold text-white">Telepon & WhatsApp</p>
                                        <p class="text-emerald-100/85">
                                            @php
                                                $phoneText = !empty($contactSettings['contact_phone']) ? $contactSettings['contact_phone'] : $schoolData['phone'];
                                                $wa = !empty($contactSettings['contact_whatsapp']) ? $contactSettings['contact_whatsapp'] : '';
                                            @endphp
                                            {{ $phoneText }}@if($wa)<span class="text-emerald-200/80"> / WA: {{ $wa }}</span>@endif
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <i data-lucide="mail" class="w-5 h-5 text-emerald-400 shrink-0 mt-0.5"></i>
                                    <div>
                                        <p class="font-semibold text-white">Email Resmi</p>
                                        <p class="text-emerald-100/85">{{ !empty($contactSettings['contact_email']) ? $contactSettings['contact_email'] : $schoolData['email'] }}</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <i data-lucide="clock" class="w-5 h-5 text-emerald-400 shrink-0 mt-0.5"></i>
                                    <div>
                                        <p class="font-semibold text-white">Jam Operasional</p>
                                        <p class="text-emerald-100/85">{{ !empty($contactSettings['contact_hours']) ? $contactSettings['contact_hours'] : $schoolData['hours'] }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-8 border-t border-emerald-800/60 pt-6 text-left">
                                <h3 class="font-display text-lg font-semibold text-white">Kirim Pesan</h3>
                                <p class="mt-1 text-sm text-emerald-100/85">Sampaikan pertanyaan atau pesan Anda. Pesan akan masuk ke admin sekolah.</p>

                                @if(session('contact_success'))
                                    <div class="mt-4 rounded-xl border border-emerald-400/30 bg-emerald-800/40 px-4 py-3 text-sm text-emerald-50">
                                        {{ session('contact_success') }}
                                    </div>
                                @endif
                                @if(isset($errors) && $errors->any())
                                    <div class="mt-4 rounded-xl border border-red-300/30 bg-red-900/20 px-4 py-3 text-sm text-red-100">
                                        <ul class="list-disc pl-5 space-y-1">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('contact.store') }}" class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    @csrf
                                    <div>
                                        <label for="contact_name" class="block text-xs font-medium text-emerald-100">Nama <span class="text-red-200">*</span></label>
                                        <input id="contact_name" type="text" name="name" value="{{ old('name') }}" required maxlength="120" class="mt-1.5 w-full rounded-lg border border-emerald-700/60 bg-emerald-950/30 px-3 py-2 text-sm text-white placeholder:text-emerald-200/40 focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-400/20" placeholder="Nama Anda">
                                    </div>
                                    <div>
                                        <label for="contact_email" class="block text-xs font-medium text-emerald-100">Email <span class="text-red-200">*</span></label>
                                        <input id="contact_email" type="email" name="email" value="{{ old('email') }}" required maxlength="150" class="mt-1.5 w-full rounded-lg border border-emerald-700/60 bg-emerald-950/30 px-3 py-2 text-sm text-white placeholder:text-emerald-200/40 focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-400/20" placeholder="email@contoh.com">
                                    </div>
                                    <div>
                                        <label for="contact_phone" class="block text-xs font-medium text-emerald-100">No. Telepon/WhatsApp (opsional)</label>
                                        <input id="contact_phone" type="text" name="phone" value="{{ old('phone') }}" maxlength="30" class="mt-1.5 w-full rounded-lg border border-emerald-700/60 bg-emerald-950/30 px-3 py-2 text-sm text-white placeholder:text-emerald-200/40 focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-400/20" placeholder="08xxxxxxxxxx">
                                    </div>
                                    <div>
                                        <label for="contact_subject" class="block text-xs font-medium text-emerald-100">Subjek <span class="text-red-200">*</span></label>
                                        <input id="contact_subject" type="text" name="subject" value="{{ old('subject') }}" required maxlength="180" class="mt-1.5 w-full rounded-lg border border-emerald-700/60 bg-emerald-950/30 px-3 py-2 text-sm text-white placeholder:text-emerald-200/40 focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-400/20" placeholder="Subjek pesan">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label for="contact_message" class="block text-xs font-medium text-emerald-100">Pesan <span class="text-red-200">*</span></label>
                                        <textarea id="contact_message" name="message" rows="4" required maxlength="2000" class="mt-1.5 w-full rounded-lg border border-emerald-700/60 bg-emerald-950/30 px-3 py-2 text-sm text-white placeholder:text-emerald-200/40 focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-400/20" placeholder="Tulis pesan Anda...">{{ old('message') }}</textarea>
                                    </div>
                                    <div class="sm:col-span-2 flex items-center justify-between gap-3">
                                        <p class="text-[11px] text-emerald-200/70">* Wajib diisi.</p>
                                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2 text-sm font-semibold text-emerald-900 hover:bg-emerald-50 transition-colors">Kirim Pesan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer Singkat -->
    <footer class="bg-white border-t border-slate-200 py-6">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} {{ !empty($landing['footer_note']) ? $landing['footer_note'] : 'Tata Usaha ' . (!empty($landing['site_name']) ? $landing['site_name'] : $schoolData['name']) . '.' }}</p>
        </div>
    </footer>

    <script>
        function initLucideIcons() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        }
        window.addEventListener('DOMContentLoaded', initLucideIcons);
        initLucideIcons();

        const menuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        if (menuBtn && mobileMenu) {
            menuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });

            mobileMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => mobileMenu.classList.add('hidden'));
            });
        }
    </script>
    @include('chatbot-landing')
</body>
</html>