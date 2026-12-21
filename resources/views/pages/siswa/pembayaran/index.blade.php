@extends('layouts.siswa.siswa') {{-- Sesuaikan layout utama siswa yang kamu pake --}}

@section('content')
<div class="w-full px-4 py-6">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Riwayat & Kuitansi Pembayaran</h1>
            <p class="text-sm text-gray-600">Daftar seluruh transaksi pembayaran SPP dan unduh bukti kuitansi resmi.</p>
        </div>
        <a href="{{ route('siswa.tagihan.bayar') }}" class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-green-700">
            + Bayar Tagihan
        </a>
    </div>

    <!-- Tabel Riwayat & Kuitansi -->
    <div class="overflow-x-auto rounded-xl bg-white shadow-md">
        <table class="w-full min-w-[760px] border-collapse text-left text-sm text-gray-600">
            <thead class="bg-gray-50 text-xs uppercase text-gray-700">
                <tr>
                    <th class="px-6 py-4">Tahun Ajaran</th>
                    <th class="px-6 py-4">Nominal</th>
                    <th class="px-6 py-4">Metode</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Tanggal Bayar</th>
                    <th class="px-6 py-4 text-center">Aksi / Kuitansi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($riwayats as $item)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium text-gray-900">
                        {{ $item->tahunAjaran->tahun ?? ('Tingkat '.($item->tingkat_saat_bayar ?? '-')) }}
                    </td>
                    <td class="px-6 py-4 font-semibold text-green-600">
                        Rp {{ number_format($item->nominal_bayar ?? $item->nominal ?? 0, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 uppercase">
                        {{ $item->metode_pembayaran }}
                    </td>
                    <td class="px-6 py-4">
                        @if($item->status == 'lunas' || $item->status == 'terverifikasi')
                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">Lunas / Valid</span>
                        @elseif(in_array(strtolower((string) $item->status), ['pending', 'menunggu', 'menunggu_verifikasi'], true))
                            <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">Menunggu Verifikasi</span>
                        @else
                            <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">Ditolak</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        {{ $item->tanggal_bayar ? \Carbon\Carbon::parse($item->tanggal_bayar)->format('d M Y') : '-' }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($item->status == 'lunas' || $item->status == 'terverifikasi')
                            <a href="{{ route('siswa.pembayaran.kuitansi.pdf', $item->id) }}" class="inline-flex items-center gap-1 rounded bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-600 hover:bg-blue-100">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                Kuitansi PDF
                            </a>
                        @else
                            <span class="text-xs text-gray-400">Belum tersedia</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                        Belum ada riwayat pembayaran atau transaksi yang tercatat.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection