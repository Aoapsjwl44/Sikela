@extends('layouts.siswa.siswa')

@section('page-title', 'Pengajuan Layanan Administrasi')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 md:p-8">
    <div class="mb-6">
        <h3 class="text-lg font-bold text-slate-800">Formulir Pengajuan Layanan TU</h3>
        <p class="text-xs text-slate-500 mt-1">Pilih jenis layanan yang dibutuhkan dan lengkapi persyaratan yang diminta.</p>
    </div>

    <form action="#" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Jenis Layanan</label>
            <select class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">-- Pilih Layanan --</option>
                <option value="surat_aktif">Pengajuan Keringanan / Penundaan SPP</option>
                <option value="legalisir">Koreksi Kesalahan Nominal / Bukti Transfer</option>
                <option value="pindah">Permintaan Kuitansi Resmi / Stempel Digital</option>
                <option value="pinjam_fasilitas">Pengembalian Dana (Refund) Salah Transfer</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Keperluan / Deskripsi Detail</label>
            <textarea rows="4" placeholder="Contoh: Berapa pembayaran untuk kelas XI..." 
                      class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-emerald-500 focus:border-emerald-500"></textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Dokumen Pendukung (Opsional / Sesuai Syarat)</label>
            <input type="file" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700">
            <span class="text-[11px] text-slate-400 mt-1 block">Format: PDF, JPG, atau PNG (Maks. 2MB)</span>
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 rounded-xl transition-colors shadow-sm">
                Kirim Pengajuan Layanan
            </button>
        </div>
    </form>
</div>
@endsection