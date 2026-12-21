
@extends('layouts.petugas_keuangan.petugas_keuangan')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h2 class="text-2xl font-bold text-gray-800">
            Profil Saya
        </h2>
        <p class="text-sm text-gray-500 mt-1">
            Kelola informasi pribadi dan keamanan akun Anda.
        </p>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    {{-- Profil utama --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="h-32 bg-gradient-to-r from-emerald-600 to-teal-500"></div>

        <div class="px-6 pb-6">

            <div class="flex flex-col sm:flex-row sm:items-end gap-4 -mt-12">

                <div class="w-24 h-24 rounded-2xl bg-emerald-100 border-4 border-white flex items-center justify-center shadow-sm">
                    <i data-lucide="user-round" class="w-12 h-12 text-emerald-700"></i>
                </div>

                <div class="pb-2">
                    <h3 class="text-xl font-bold text-gray-800">
                        {{ $user->name }}
                    </h3>

                    <p class="text-sm text-gray-500">
                        Petugas Keuangan
                    </p>
                </div>

                <div class="sm:ml-auto pb-2">
                    <span class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-700 px-3 py-2 rounded-full text-xs font-semibold">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        Akun Aktif
                    </span>
                </div>

            </div>

        </div>
    </div>

    {{-- Informasi pribadi --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">

        <div class="p-5 border-b border-gray-100">
            <h3 class="font-bold text-gray-800">
                Informasi Pribadi
            </h3>
            <p class="text-sm text-gray-500 mt-1">
                Informasi dasar akun petugas keuangan.
            </p>
        </div>

        <form action="{{ route('petugas-keuangan.profil.update') }}" method="POST" class="p-5 space-y-5">

            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none"
                        required>

                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none"
                        required>

                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="flex justify-end">
                <button type="submit"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl font-medium transition">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

    {{-- Informasi penugasan --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">

        <div class="p-5 border-b border-gray-100">
            <h3 class="font-bold text-gray-800">
                Informasi Penugasan
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                Informasi peran dan tingkat kelas yang menjadi tanggung jawab Anda.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 p-5 md:grid-cols-2">

            <div class="flex items-center gap-4 rounded-xl border border-gray-100 bg-gray-50 p-4">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                    <i data-lucide="briefcase-business" class="h-5 w-5"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Role / Jabatan</p>
                    <p class="mt-1 font-semibold text-gray-800">Petugas Keuangan</p>
                </div>
            </div>

            <div class="flex items-center gap-4 rounded-xl border border-gray-100 bg-gray-50 p-4">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                    <i data-lucide="graduation-cap" class="h-5 w-5"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Tingkat yang Ditangani</p>
                    <p class="mt-1 font-semibold text-gray-800">
                        {{ $user->tingkat?->nama_tingkat ?? ($user->tingkat_id ? 'Tingkat tidak ditemukan' : 'Belum ditentukan') }}
                    </p>
                </div>
            </div>

        </div>

        <div class="px-5 pb-5">
            <p class="text-xs text-gray-500">
                Informasi penugasan hanya dapat diubah oleh administrator.
            </p>
        </div>

    </div>

    {{-- Ubah password --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">

        <div class="p-5 border-b border-gray-100">
            <h3 class="font-bold text-gray-800">
                Keamanan Akun
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                Ubah password untuk menjaga keamanan akun Anda.
            </p>
        </div>

        <form action="{{ route('petugas-keuangan.profil.password') }}"
              method="POST"
              class="p-5 space-y-5">

            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Password Lama
                </label>

                <input
                    type="password"
                    name="password_lama"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none"
                    required>

                @error('password_lama')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Password Baru
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none"
                        required>

                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Konfirmasi Password Baru
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none"
                        required>
                </div>

            </div>

            <div class="flex justify-end">
                <button type="submit"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl font-medium transition">
                    Ubah Password
                </button>
            </div>

        </form>

    </div>

</div>

@endsection
