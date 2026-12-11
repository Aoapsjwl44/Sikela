@extends('layouts.bendahara.bendahara')

@section('title', 'Kirim Pengumuman & Notifikasi Keuangan')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm max-w-3xl">
        <h3 class="text-lg font-bold text-emerald-950 mb-2">Form Kirim Notifikasi & Pengumuman Keuangan</h3>
        <p class="text-xs text-slate-500 mb-6">Kirim informasi penting atau syarat administrasi (seperti ketentuan ujian & dispensasi) langsung ke akun siswa/orang tua.</p>
        
        <!-- Notifikasi Sukses (Opsional dari Laravel Controller nantinya) -->
        @if(session('success'))
            <div class="mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 font-semibold">
                <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('bendahara.tagihan.distribusi.store') }}" method="POST" class="space-y-5">
            @csrf

            <!-- 1. Input Judul / Subjek Pesan -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Judul / Perihal Pengumuman</label>
                <input type="text" name="juduls" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500" placeholder="Contoh: Ketentuan Pembayaran Administrasi & Syarat Ujian Semester" required>
            </div>

            <!-- 2. Pilih Tingkatan & Jurusan (6 Jurusan) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tingkatan Kelas</label>
                    <select name="tingkatan" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500">
                        <option value="semua">Semua Tingkatan (X, XI, XII)</option>
                        <option value="X">Kelas X</option>
                        <option value="XI">Kelas XI</option>
                        <option value="XII">Kelas XII</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Jurusan</label>
                    <select name="jurusan" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500">
                        <option value="semua">Semua Jurusan</option>
                        <option value="pplg">PPLG (Pengembangan Perangkat Lunak & GIM)</option>
                        <option value="akuntansi">Akuntansi</option>
                        <option value="dkv">DKV (Desain Komunikasi Visual)</option>
                        <option value="mplb">MPLB (Manajemen Perkantoran & Layanan Bisnis)</option>
                        <option value="tjkt">TJKT (Teknik Jaringan Komputer & Telekomunikasi)</option>
                        <option value="otomotif">Otomotif</option>
                    </select>
                </div>
            </div>

            <!-- 3. Opsi Target Sasaran (Semua vs Siswa Tertentu) -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-2">Target Penerima Pesan</label>
                <div class="flex gap-6 mb-3">
                    <label class="flex items-center text-sm cursor-pointer">
                        <input type="radio" name="metode_target" value="semua" class="text-emerald-800 focus:ring-emerald-500 mr-2" checked onclick="toggleSiswaTertentu(false)"> 
                        Semua Siswa sesuai Jurusan/Tingkatan di atas
                    </label>
                    <label class="flex items-center text-sm cursor-pointer">
                        <input type="radio" name="metode_target" value="tertentu" class="text-emerald-800 focus:ring-emerald-500 mr-2" onclick="toggleSiswaTertentu(true)"> 
                        Siswa Tertentu (Misal: Belum Lunas / Perlu Diskusi)
                    </label>
                </div>

                <!-- Input Cari Siswa Tertentu (Hidden secara default) -->
                <div id="wrapperSiswaTertentu" class="hidden p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Cari Nama / NIS Siswa</label>
                    <input type="text" name="siswa_tertentu" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500" placeholder="Ketik nama atau NIS siswa yang ingin diingatkan...">
                </div>
            </div>

            <!-- 4. Isi Pesan / Informasi Bebas (Bisa diisi ketentuan ujian, dispensasi, dll) -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Isi Pesan / Informasi Keuangan</label>
                <textarea name="pesan" rows="5" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500" placeholder="Tuliskan info lengkap, misal: Diwajibkan melunasi minimal Rp 2.000.000 untuk dapat mengikuti ujian. Bagi yang belum, orang tua / wali murid diharapkan datang ke sekolah untuk berdiskusi dengan admin/bendahara terkait jadwal dispensasi pembayaran..." required></textarea>
                <p class="text-[11px] text-slate-400 mt-1">Pesan ini akan masuk ke menu notifikasi pada portal masing-masing siswa.</p>
            </div>

            <div class="pt-4 border-t">
                <button type="submit" class="bg-emerald-900 hover:bg-emerald-800 text-amber-400 font-bold text-sm px-6 py-2.5 rounded-xl shadow transition">
                    <i class="fas fa-paper-plane mr-2"></i> Kirim Notifikasi ke Siswa
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleSiswaTertentu(show) {
        const wrapper = document.getElementById('wrapperSiswaTertentu');
        if (show) {
            wrapper.classList.remove('hidden');
        } else {
            wrapper.classList.add('hidden');
        }
    }
</script>
@endsection