
@extends('layouts.petugas_keuangan.petugas_keuangan')

@section('title', 'Input Pembayaran SPP')
@section('page-title', 'Input Pembayaran SPP')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex items-center gap-4 rounded-2xl border border-emerald-100 bg-gradient-to-r from-emerald-50 via-white to-teal-50 p-5 shadow-sm">
        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-950 via-emerald-800 to-teal-700 text-emerald-200 shadow-lg shadow-emerald-900/20 ring-1 ring-emerald-700/20">
            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v5h5M9 13h7M9 17h7" />
            </svg>
        </div>
        <div>
            <p class="text-xs font-extrabold tracking-[0.2em] text-emerald-700">TRANSAKSI KEUANGAN</p>
            <h1 class="mt-1 text-2xl font-bold text-emerald-950">
                Input Pembayaran SPP
            </h1>
            <p class="mt-1 text-sm text-gray-600">
                Catat pembayaran siswa sesuai tingkat yang menjadi tanggung jawab Anda.
            </p>
        </div>
    </div>

    {{-- INFORMASI TINGKAT --}}
    <div class="bg-green-50 border border-green-200 rounded-xl p-5
                flex flex-col sm:flex-row sm:items-center
                sm:justify-between gap-3">

        <div>
            <p class="text-sm text-green-700">
                Tingkat yang Anda Kelola
            </p>
            <h2 class="text-2xl font-bold text-green-900 mt-1">
                Kelas {{ $tingkat }}
            </h2>
            <p class="text-xs text-green-700 mt-1">
                Anda hanya dapat menginput pembayaran siswa pada tingkat ini.
            </p>
        </div>

        @if ($tingkat === 'Belum ditentukan')
            <p class="mt-3 text-sm text-red-700">
                Akun petugas belum ditetapkan tingkat kelasnya. Hubungi administrator.
            </p>
        @endif

        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-950 via-emerald-800 to-teal-700 text-emerald-200 shadow-md shadow-emerald-900/20 ring-1 ring-emerald-700/20">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 21h16M6 21V8l6-4 6 4v13M9 21v-6h6v6M9 10h.01M15 10h.01" />
            </svg>
        </div>
    </div>

    {{-- FORM PEMBAYARAN --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-6">
            <h2 class="text-lg font-bold text-gray-800">
                Formulir Pembayaran
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Lengkapi informasi pembayaran siswa.
            </p>
        </div>

        <form action="{{ route('petugas-keuangan.pembayaran.store') }}"
              method="POST">

            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- TINGKAT --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Tingkat Kelas
                    </label>
                    <input type="text"
                           value="Kelas {{ $tingkat }}"
                           readonly
                           class="w-full border border-gray-200 bg-gray-100
                                  rounded-lg px-4 py-3 text-gray-600">
                </div>

                {{-- JURUSAN --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Jurusan
                    </label>
                    <select id="jurusan_id" name="jurusan_id" required
                            class="w-full border border-gray-200 rounded-lg
                                   px-4 py-3 outline-none focus:ring-2
                                   focus:ring-green-500">
                        <option value="">Pilih jurusan terlebih dahulu</option>
                        @foreach ($jurusanOptions as $jurusan)
                            <option value="{{ $jurusan->id }}" @selected((string) old('jurusan_id') === (string) $jurusan->id)>
                                {{ $jurusan->nama_jurusan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- PENCARIAN SISWA --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Cari Nama / NIS Siswa
                    </label>
                    <input type="search" id="cari_siswa" autocomplete="off"
                           placeholder="Ketik nama atau NIS siswa..."
                           class="w-full border border-gray-200 rounded-lg
                                  px-4 py-3 outline-none focus:ring-2
                                  focus:ring-green-500">
                    <p class="mt-1 text-xs text-gray-500">Daftar siswa mengikuti jurusan yang dipilih.</p>
                </div>

                {{-- SISWA --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Pilih Siswa
                    </label>
                    <select id="siswa_id" name="siswa_id" required
                            class="w-full border border-gray-200 rounded-lg
                                   px-4 py-3 outline-none focus:ring-2
                                   focus:ring-green-500">
                        <option value="">Pilih jurusan terlebih dahulu</option>
                        @forelse($siswas as $siswa)
                            <option value="{{ $siswa->id }}" data-jurusan="{{ $siswa->jurusan_id }}"
                                data-cari="{{ mb_strtolower($siswa->nama_lengkap.' '.$siswa->NIS) }}"
                                @selected(old('siswa_id') == $siswa->id)>
                                {{ $siswa->nama_lengkap }} - NIS {{ $siswa->NIS }}
                                ({{ $siswa->nama_kelas }}{{ $siswa->nama_jurusan ? ' · '.$siswa->nama_jurusan : '' }})
                            </option>
                        @empty
                            <option value="" disabled>Tidak ada siswa aktif pada tingkat ini</option>
                        @endforelse
                    </select>
                </div>

                {{-- PERIODE (TAHUNAN) --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Periode Pembayaran
                    </label>
                    <input type="text" value="SPP Tahunan (per Tahun Ajaran)" disabled
                           class="w-full border border-gray-200 rounded-lg px-4 py-3 bg-gray-50 text-gray-600">
                    <p class="mt-1 text-xs text-gray-500">SPP dibayarkan per tahun ajaran.</p>
                </div>

                {{-- TAHUN --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Tahun Pembayaran
                    </label>
                    @if ($tahunAjaranAktif)
                        <input type="hidden" name="tahun_ajaran_id"
                               value="{{ $tahunAjaranAktif->id }}">
                        <input type="text" value="{{ $tahunAjaranAktif->tahun }}"
                               readonly
                               class="w-full border border-gray-200 bg-gray-100
                                       rounded-lg px-4 py-3 text-gray-600">
                    @else
                        <input type="text" value="Belum ada tahun ajaran aktif"
                               readonly
                               class="w-full border border-red-200 bg-red-50
                                       rounded-lg px-4 py-3 text-red-700">
                    @endif
                </div>

                {{-- TANGGAL --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Tanggal Pembayaran
                    </label>
                    <input type="date" name="tanggal"
                           value="{{ old('tanggal', date('Y-m-d')) }}"
                           required
                           class="w-full border border-gray-200 rounded-lg
                                  px-4 py-3 outline-none focus:ring-2
                                  focus:ring-green-500">
                </div>

                {{-- JUMLAH --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Jumlah Pembayaran
                    </label>
                    <input type="number" name="jumlah"
                           min="1" value="{{ old('jumlah') }}"
                           placeholder="Contoh: 250000"
                           required
                           class="w-full border border-gray-200 rounded-lg
                                  px-4 py-3 outline-none focus:ring-2
                                  focus:ring-green-500">
                </div>

                {{-- METODE --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Metode Pembayaran
                    </label>
                    <select name="metode_pembayaran" required
                            class="w-full border border-gray-200 rounded-lg
                                   px-4 py-3 outline-none focus:ring-2
                                   focus:ring-green-500">

                        <option value="">Pilih metode</option>
                        <option value="tunai" @selected(old('metode_pembayaran') === 'tunai')>Tunai</option>
                        <option value="transfer" @selected(old('metode_pembayaran') === 'transfer')>Transfer</option>

                    </select>
                </div>

                {{-- KETERANGAN --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Keterangan
                    </label>
                    <input type="text" name="keterangan"
                           value="{{ old('keterangan') }}"
                           placeholder="Keterangan tambahan (opsional)"
                           class="w-full border border-gray-200 rounded-lg
                                  px-4 py-3 outline-none focus:ring-2
                                  focus:ring-green-500">
                </div>

            </div>

            {{-- INFORMASI --}}
            <div class="mt-6 bg-yellow-50 border border-yellow-200
                        rounded-lg p-4">

                <p class="text-sm font-semibold text-yellow-800">
                    Informasi Pembayaran
                </p>

                <p class="text-xs text-yellow-700 mt-1">
                    Pastikan jurusan, nama siswa, tanggal, dan nominal
                    sudah benar sebelum menyimpan transaksi.
                </p>

            </div>

            {{-- BUTTON --}}
            <div class="flex flex-col sm:flex-row justify-end gap-3 mt-6">

                <a href="{{ route('petugas-keuangan.dashboard') }}"
                   class="px-5 py-3 rounded-lg border border-gray-300
                          text-gray-600 text-sm font-semibold text-center
                          hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                        class="px-5 py-3 rounded-lg bg-amber-400
                               text-amber-950 text-sm font-semibold
                               hover:bg-amber-500 transition">
                    Simpan Pembayaran
                </button>

            </div>

        </form>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const jurusanSelect = document.getElementById('jurusan_id');
        const searchInput = document.getElementById('cari_siswa');
        const siswaSelect = document.getElementById('siswa_id');
        const allStudentOptions = Array.from(siswaSelect.options)
            .filter((option) => option.dataset.jurusan);
        const oldStudentId = @json(old('siswa_id'));

        const refreshStudents = () => {
            const selectedMajor = jurusanSelect.value;
            const searchTerm = searchInput.value.trim().toLocaleLowerCase();
            const matchingStudents = allStudentOptions.filter((option) => {
                const matchesMajor = selectedMajor && option.dataset.jurusan === selectedMajor;
                const matchesSearch = !searchTerm || option.dataset.cari.includes(searchTerm);

                return matchesMajor && matchesSearch;
            });
            const selectedStudent = siswaSelect.value;

            siswaSelect.replaceChildren(new Option(
                !selectedMajor ? 'Pilih jurusan terlebih dahulu' :
                    (matchingStudents.length ? 'Pilih siswa' : 'Siswa tidak ditemukan'),
                ''
            ));

            matchingStudents.forEach((option) => {
                siswaSelect.add(option.cloneNode(true));
            });

            const studentToRestore = selectedStudent || oldStudentId;
            if (studentToRestore && matchingStudents.some((option) => option.value === String(studentToRestore))) {
                siswaSelect.value = String(studentToRestore);
            }
        };

        jurusanSelect.addEventListener('change', () => {
            siswaSelect.value = '';
            refreshStudents();
        });
        searchInput.addEventListener('input', refreshStudents);
        refreshStudents();
    });
</script>

@endsection
