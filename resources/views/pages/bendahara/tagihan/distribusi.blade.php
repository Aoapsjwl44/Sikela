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
                        @foreach($tingkatOptions as $tingkat)
                            <option value="{{ $tingkat->nama_tingkat }}">{{ $tingkat->nama_tingkat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Jurusan</label>
                    <select name="jurusan" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500">
                        <option value="semua">Semua Jurusan</option>
                        @foreach($jurusanOptions as $jurusan)
                            <option value="{{ $jurusan->id }}">{{ $jurusan->kode_jurusan }} - {{ $jurusan->nama_jurusan }}</option>
                        @endforeach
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
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Siswa</label>
                    <select id="siswa_id" name="siswa_id" class="w-full text-sm border-slate-300 rounded-xl focus:ring-emerald-500">
                        <option value="">Pilih tingkat dan jurusan terlebih dahulu</option>
                    </select>
                    <p id="siswaFilterInfo" class="mt-1 text-[11px] text-slate-500">Daftar siswa akan mengikuti tingkat dan jurusan yang dipilih.</p>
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
            loadSiswaOptions();
        } else {
            wrapper.classList.add('hidden');
        }
    }

    function loadSiswaOptions() {
        const tingkat = document.querySelector('[name="tingkatan"]').value;
        const jurusan = document.querySelector('[name="jurusan"]').value;
        const siswaSelect = document.getElementById('siswa_id');
        const info = document.getElementById('siswaFilterInfo');

        siswaSelect.innerHTML = '<option value="">Memuat data siswa...</option>';
        siswaSelect.disabled = true;

        if (tingkat === 'semua' || jurusan === 'semua') {
            siswaSelect.innerHTML = '<option value="">Pilih tingkat dan jurusan yang spesifik</option>';
            siswaSelect.disabled = false;
            info.textContent = 'Untuk daftar siswa tertentu, pilih tingkat dan jurusan yang spesifik.';
            info.className = 'mt-1 text-[11px] text-rose-600';
            return;
        }

        const params = new URLSearchParams({
            tingkatan: tingkat,
            jurusan: jurusan,
        });

        fetch(`{{ route('bendahara.tagihan.distribusi.siswa') }}?${params.toString()}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
        })
            .then(response => {
                if (!response.ok) throw new Error('Gagal memuat data siswa.');
                return response.json();
            })
            .then(data => {
                siswaSelect.innerHTML = '<option value="">Pilih siswa</option>';
                (data.siswas || []).forEach(siswa => {
                    const option = document.createElement('option');
                    option.value = siswa.id;
                    option.textContent = `${siswa.nama_lengkap} (NIS: ${siswa.NIS})`;
                    siswaSelect.appendChild(option);
                });

                siswaSelect.disabled = false;
                if (!data.siswas || data.siswas.length === 0) {
                    siswaSelect.innerHTML = '<option value="">Tidak ada siswa pada tingkat dan jurusan ini</option>';
                }
                info.textContent = `${data.siswas?.length || 0} siswa ditemukan sesuai tingkat dan jurusan.`;
                info.className = 'mt-1 text-[11px] text-emerald-700';
            })
            .catch(() => {
                siswaSelect.innerHTML = '<option value="">Gagal memuat data siswa</option>';
                siswaSelect.disabled = false;
                info.textContent = 'Data siswa tidak dapat dimuat.';
                info.className = 'mt-1 text-[11px] text-rose-600';
            });
    }

    document.querySelector('[name="tingkatan"]')?.addEventListener('change', function () {
        if (document.querySelector('[name="metode_target"]:checked')?.value === 'tertentu') {
            loadSiswaOptions();
        }
    });
    document.querySelector('[name="jurusan"]')?.addEventListener('change', function () {
        if (document.querySelector('[name="metode_target"]:checked')?.value === 'tertentu') {
            loadSiswaOptions();
        }
    });
</script>
@endsection