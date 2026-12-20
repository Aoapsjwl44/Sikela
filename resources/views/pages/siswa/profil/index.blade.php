@extends('layouts.siswa.siswa')

@section('page-title', 'Profil Siswa')

@section('content')
@php
    $dataSiswa = $siswa ?? Auth::user()?->siswa;
    $userAkun = Auth::user();

    $namaLengkap = $dataSiswa->nama_lengkap
        ?? $dataSiswa->nama
        ?? $userAkun?->name
        ?? '-';

    $kelasTampil = $dataSiswa?->kelas?->nama_kelas
        ?? $dataSiswa?->kelas?->nama
        ?? (is_string($dataSiswa?->kelas ?? null) ? $dataSiswa->kelas : null)
        ?? $userAkun?->kelas
        ?? '-';

    $nisTampil = $dataSiswa->nis
        ?? $dataSiswa->NIS
        ?? $userAkun?->nis
        ?? '-';

    $nisnTampil = $dataSiswa->nisn
        ?? $dataSiswa->NISN
        ?? $userAkun?->nisn
        ?? '-';

    $jkRaw = $dataSiswa->jenis_kelamin ?? $dataSiswa->jk ?? '-';
    $jkTampil = match (strtolower((string) $jkRaw)) {
        'l', 'laki-laki', 'laki laki', 'male' => 'Laki-laki',
        'p', 'perempuan', 'female' => 'Perempuan',
        default => $jkRaw ?: '-',
    };

    $tahunMasukTampil = $dataSiswa->tahun_masuk
        ?? $dataSiswa?->tahunAjaran?->tahun
        ?? '-';

    $namaWaliTampil = $dataSiswa->nama_wali
        ?? $dataSiswa->nama_orang_tua
        ?? '-';

    $noHpWaliTampil = $dataSiswa->no_hp_wali
        ?? $dataSiswa->no_wa_wali
        ?? $dataSiswa->no_hp_orang_tua
        ?? '-';
@endphp

<div class="space-y-6">

    <!-- Header Judul Halaman (Sesuai Gaya SIKELA) -->
    <div class="flex items-center gap-3">
        <span class="h-6 w-1.5 rounded-full bg-[#0B5D47]"></span>
        <h1 class="text-xl font-bold text-slate-800 tracking-tight">Profil Siswa</h1>
    </div>

    <!-- Card 1: Informasi Pribadi & Akademik -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <div>
                <h3 class="text-base font-bold text-slate-800">Informasi Pribadi & Akademik</h3>
                <p class="text-xs text-slate-400 mt-0.5">Data diri resmi siswa yang terdaftar di sistem sekolah.</p>
            </div>
            <span class="inline-flex px-3 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 rounded-full border border-emerald-200/50">
                {{ ucfirst($dataSiswa->status ?? 'Siswa Aktif') }}
            </span>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div>
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Nama Lengkap</span>
                    <p class="mt-1 text-sm font-bold text-slate-800">{{ $namaLengkap }}</p>
                </div>

                <div>
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Kelas Saat Ini</span>
                    <p class="mt-1 text-sm font-bold text-slate-800">{{ $kelasTampil }}</p>
                </div>

                <div>
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Nomor Induk Siswa (NIS)</span>
                    <p class="mt-1 text-sm font-bold text-slate-800">{{ $nisTampil }}</p>
                </div>

                <div>
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">NISN</span>
                    <p class="mt-1 text-sm font-bold text-slate-800">{{ $nisnTampil }}</p>
                </div>

                <div>
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Jenis Kelamin</span>
                    <p class="mt-1 text-sm font-bold text-slate-800">{{ $jkTampil }}</p>
                </div>

                <div>
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Tahun Masuk</span>
                    <p class="mt-1 text-sm font-bold text-slate-800">{{ $tahunMasukTampil }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 2: Data Orang Tua / Wali -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <div>
                <h3 class="text-base font-bold text-slate-800">Data Orang Tua / Wali</h3>
                <p class="text-xs text-slate-400 mt-0.5">Informasi penanggung jawab dan kontak darurat siswa.</p>
            </div>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Nama Wali</span>
                    <p class="mt-1 text-sm font-bold text-slate-800">{{ $namaWaliTampil }}</p>
                </div>

                <div>
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">No. HP / WhatsApp Wali</span>
                    <div class="mt-1 flex items-center gap-3">
                        <span class="text-sm font-bold text-slate-800">{{ $noHpWaliTampil }}</span>
                        @if($noHpWaliTampil !== '-')
                            <span class="inline-flex px-2.5 py-0.5 text-[10px] font-bold bg-emerald-50 text-emerald-700 rounded-full border border-emerald-200/50">
                                Aktif
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kotak Bantuan / Info Perubahan Data -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-sm">
        <div class="flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h4 class="text-sm font-bold text-slate-800">Ada kesalahan data profil?</h4>
                <p class="text-xs text-slate-500 mt-0.5">Perubahan data diri atau nomor kontak wali dapat diajukan melalui layanan administrasi sekolah.</p>
            </div>
        </div>
        <a href="{{ route('siswa.kontak.index') }}" class="px-4 py-2.5 bg-[#0B5D47] hover:bg-[#084B39] text-white text-xs font-bold rounded-xl transition-colors shadow-sm shrink-0">
            Ajukan Perubahan Data
        </a>
    </div>

</div>
@endsection