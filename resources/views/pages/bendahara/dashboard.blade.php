@extends('layouts.bendahara.bendahara')

@section('title', 'Dashboard Bendahara')

@section('content')
<div class="space-y-6">

    <!-- Banner Saldo Utama -->
    <div class="bg-gradient-to-r from-emerald-900 via-emerald-800 to-emerald-950 rounded-2xl p-6 text-white shadow-lg border border-emerald-700 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-amber-200">
                Saldo Kas Berdasarkan Pencatatan
            </p>
            <h3 class="text-3xl md:text-4xl font-bold mt-2 tracking-tight">Rp {{ number_format($saldoKas ?? 0, 0, ',', '.') }}</h3>
            <p class="text-emerald-200 text-xs mt-1">Diperbarui otomatis per {{ now()->format('d M Y, H:i') }} WIB</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('bendahara.transaksi.pemasukan') }}" class="bg-amber-300 hover:bg-amber-200 text-emerald-950 font-bold text-sm px-4 py-2.5 rounded-xl shadow transition flex items-center">
                <i class="fas fa-plus-circle mr-2"></i> Catat Pemasukan
            </a>
            <a href="{{ route('bendahara.transaksi.pengeluaran') }}" class="bg-emerald-800 hover:bg-emerald-700 text-white border border-emerald-600 font-semibold text-sm px-4 py-2.5 rounded-xl transition flex items-center">
                <i class="fas fa-minus-circle mr-2 text-amber-200"></i> Catat Pengeluaran
            </a>
        </div>
    </div>

    <!-- Grid 4 Kartu Utama (Dengan Lift Hover Effect) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-stretch">
        <!-- Total Pemasukan -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between h-full transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
            <div class="flex justify-between items-start gap-3">
                <div class="min-w-0">
                    <p class="text-xs font-medium text-slate-500 leading-snug min-h-[2rem] flex items-center">Pemasukan Periode Berjalan</p>
                    <h4 class="text-xl font-bold text-emerald-900 mt-1 tabular-nums">Rp {{ number_format($totalPemasukan ?? 0, 0, ',', '.') }}</h4>
                </div>
                <div class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                    <i class="fas fa-arrow-trend-up"></i>
                </div>
            </div>
            <p class="text-xs text-emerald-600 mt-3 pt-2 border-t border-slate-100 font-medium leading-snug min-h-[2.25rem] flex items-center"><i class="fas fa-check-circle mr-1.5 shrink-0"></i><span>Pemasukan non-SPP tahun ajaran {{ $selectedTahunAjaran?->tahun ?? '-' }}</span></p>
        </div>

        <!-- Total Pengeluaran -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between h-full transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
            <div class="flex justify-between items-start gap-3">
                <div class="min-w-0">
                    <p class="text-xs font-medium text-slate-500 leading-snug min-h-[2rem] flex items-center">Pengeluaran Periode Berjalan</p>
                    <h4 class="text-xl font-bold text-slate-800 mt-1 tabular-nums">Rp {{ number_format($totalPengeluaran ?? 0, 0, ',', '.') }}</h4>
                </div>
                <div class="w-10 h-10 shrink-0 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                    <i class="fas fa-arrow-trend-down"></i>
                </div>
            </div>
            <p class="text-xs text-slate-500 mt-3 pt-2 border-t border-slate-100 leading-snug min-h-[2.25rem] flex items-center">Pengeluaran kas umum tahun ajaran {{ $selectedTahunAjaran?->tahun ?? '-' }}</p>
        </div>

        <!-- Total Tagihan Siswa (Terkoneksi ke Tunggakan) -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between h-full transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
            <div class="flex justify-between items-start gap-3">
                <div class="min-w-0">
                    <p class="text-xs font-medium text-slate-500 leading-snug min-h-[2rem] flex items-center">Total Tagihan Siswa</p>
                    <h4 class="text-xl font-bold text-slate-800 mt-1 tabular-nums">Rp {{ number_format($totalTagihanSiswa ?? 0, 0, ',', '.') }}</h4>
                </div>
                <div class="w-10 h-10 shrink-0 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i class="fas fa-file-invoice"></i>
                </div>
            </div>
            <p class="text-xs text-amber-700 mt-3 pt-2 border-t border-slate-100 font-medium leading-snug min-h-[2.25rem] flex items-center">Akumulasi sisa tunggakan siswa</p>
        </div>

        <!-- Pembayaran Diterima -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between h-full transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
            <div class="flex justify-between items-start gap-3">
                <div class="min-w-0">
                    <p class="text-xs font-medium text-slate-500 leading-snug min-h-[2rem] flex items-center">Pembayaran Diterima</p>
                    <h4 class="text-xl font-bold text-emerald-700 mt-1 tabular-nums">Rp {{ number_format($pembayaranDiterima ?? 0, 0, ',', '.') }}</h4>
                </div>
                <div class="w-10 h-10 shrink-0 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center">
                    <i class="fas fa-hand-holding-dollar"></i>
                </div>
            </div>
            <p class="text-xs text-emerald-700 mt-3 pt-2 border-t border-slate-100 font-medium leading-snug min-h-[2.25rem] flex items-center">Akumulasi transaksi pembayaran SPP</p>
        </div>
    </div>

    <!-- Grafik & Pengajuan Anggaran -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Area Grafik Garis (Line Chart) dengan Dropdown Loop 10 Tahun -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6">
                <div>
                    <h4 class="font-bold text-emerald-950">Grafik Pemasukan & Pengeluaran</h4>
                    <p class="text-xs text-slate-500">Perbandingan arus kas per tahun</p>
                </div>
                <div class="flex items-center gap-3">
                    <!-- Keterangan Warna -->
                    <div class="flex items-center gap-3 text-xs font-medium text-slate-600">
                        <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-emerald-600 inline-block"></span> Pemasukan</span>
                        <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-rose-500 inline-block"></span> Pengeluaran</span>
                    </div>
                    <!-- Dropdown Pilihan Tahun Ajaran -->
                    <form method="GET" action="{{ route('bendahara.dashboard') }}" id="formTahunGrafik">
                        <select name="tahun_ajaran_id" onchange="document.getElementById('formTahunGrafik').submit()" class="text-xs border-slate-300 rounded-xl text-slate-600 focus:ring-emerald-500 px-3 py-1.5">
                            @foreach($tahunAjarans as $ta)
                                <option value="{{ $ta->id }}" @selected((string) $selectedTahunAjaranId === (string) $ta->id)>
                                    {{ $ta->tahun }}{{ $ta->is_active ? ' (Aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>

            @php
                $chartMaxValue = max(array_merge(
                    array_column($chartData, 'pemasukan'),
                    array_column($chartData, 'pengeluaran')
                ));
                $chartMax = max(5000000, ceil($chartMaxValue / 5000000) * 5000000);
                $chartLeft = 68;
                $chartRight = 748;
                $chartTop = 18;
                $chartBottom = 246;
                $chartPoints = [];

                foreach ($chartData as $index => $month) {
                    $x = $chartLeft + ($chartRight - $chartLeft) * $index / 11;
                    $chartPoints[] = [
                        'x' => $x,
                        'pemasukanY' => $chartBottom - ($month['pemasukan'] / $chartMax) * ($chartBottom - $chartTop),
                        'pengeluaranY' => $chartBottom - ($month['pengeluaran'] / $chartMax) * ($chartBottom - $chartTop),
                    ];
                }

                $pemasukanPath = implode(' ', array_map(
                    fn ($point) => sprintf('%.2f,%.2f', $point['x'], $point['pemasukanY']),
                    $chartPoints
                ));
                $pengeluaranPath = implode(' ', array_map(
                    fn ($point) => sprintf('%.2f,%.2f', $point['x'], $point['pengeluaranY']),
                    $chartPoints
                ));
                $pemasukanAreaPath = "M {$chartLeft},{$chartBottom} L {$pemasukanPath} L {$chartRight},{$chartBottom} Z";
            @endphp

            <div class="mt-5 overflow-x-auto rounded-xl border border-slate-100">
                <svg class="block h-72 w-full" style="min-width: 700px" viewBox="0 0 760 300" role="img" aria-label="Grafik pemasukan dan pengeluaran tahun ajaran {{ $selectedTahunAjaran?->tahun ?? '-' }}">
                    @for ($tick = 4; $tick >= 0; $tick--)
                        @php
                            $tickY = $chartTop + ($chartBottom - $chartTop) * (4 - $tick) / 4;
                            $tickValue = $chartMax * $tick / 4;
                            $tickLabel = $tickValue >= 1000000
                                ? 'Rp ' . number_format($tickValue / 1000000, 1, ',', '.') . ' jt'
                                : 'Rp ' . number_format($tickValue, 0, ',', '.');
                        @endphp
                        <line x1="{{ $chartLeft }}" y1="{{ $tickY }}" x2="{{ $chartRight }}" y2="{{ $tickY }}" stroke="#e2e8f0" stroke-width="1" />
                        <text x="{{ $chartLeft - 10 }}" y="{{ $tickY + 4 }}" text-anchor="end" fill="#94a3b8" font-size="11">{{ $tickLabel }}</text>
                    @endfor

                    <path d="{{ $pemasukanAreaPath }}" fill="#059669" fill-opacity="0.08" />
                    <polyline points="{{ $pemasukanPath }}" fill="none" stroke="#059669" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                    <polyline points="{{ $pengeluaranPath }}" fill="none" stroke="#f43f5e" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />

                    @foreach ($chartData as $index => $month)
                        @php $point = $chartPoints[$index]; @endphp
                        <circle cx="{{ $point['x'] }}" cy="{{ $point['pemasukanY'] }}" r="3.5" fill="white" stroke="#059669" stroke-width="2">
                            <title>{{ $month['bulan'] }}: pemasukan Rp {{ number_format($month['pemasukan'], 0, ',', '.') }}</title>
                        </circle>
                        <circle cx="{{ $point['x'] }}" cy="{{ $point['pengeluaranY'] }}" r="3.5" fill="white" stroke="#f43f5e" stroke-width="2">
                            <title>{{ $month['bulan'] }}: pengeluaran Rp {{ number_format($month['pengeluaran'], 0, ',', '.') }}</title>
                        </circle>
                        <text x="{{ $point['x'] }}" y="270" text-anchor="middle" fill="#64748b" font-size="11">{{ $month['bulan'] }}</text>
                    @endforeach
                </svg>
            </div>
        </div>

        <!-- Pemeriksaan Anggaran -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-center mb-4">
                    <h4 class="font-bold text-emerald-950">Pemeriksaan Anggaran</h4>
                    <span class="bg-amber-100 text-amber-800 text-xs font-bold px-2 py-0.5 rounded-lg">Pending</span>
                </div>
                <div class="space-y-3">
                    @forelse($anggaranPending ?? [] as $anggaran)
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="flex justify-between text-xs font-semibold text-emerald-900">
                            <span>{{ $anggaran->judul_kegiatan }}</span>
                            <span class="text-amber-700">Rp {{ number_format($anggaran->nominal, 0, ',', '.') }}</span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1">Diajukan: {{ $anggaran->pemohon }}</p>
                    </div>
                    @empty
                    <p class="text-xs text-slate-400 text-center py-4">Tidak ada pengajuan anggaran pending.</p>
                    @endforelse
                </div>
            </div>
            <a href="{{ route('bendahara.anggaran.index') }}" class="mt-4 w-full text-center block bg-emerald-900 hover:bg-emerald-800 text-amber-200 text-xs font-semibold py-2.5 rounded-xl transition">
                Tindak Lanjuti Pengajuan &rarr;
            </a>
        </div>
    </div>

    <!-- Tabel Transaksi Terbaru -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex justify-between items-center">
            <h4 class="font-bold text-emerald-950">Daftar Transaksi Terbaru</h4>
            <a href="{{ route('bendahara.transaksi.pemasukan') }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-900">Lihat Semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                        <th class="py-3 px-4">Kode / Waktu</th>
                        <th class="py-3 px-4">Keterangan</th>
                        <th class="py-3 px-4">Tipe Transaksi</th>
                        <th class="py-3 px-4">Nominal</th>
                        <th class="py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transaksiTerbaru ?? [] as $trx)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3 px-4 font-mono text-xs text-slate-500">{{ $trx->kode_transaksi ?? 'TRX-001' }}<br>{{ \Carbon\Carbon::parse($trx->tanggal_transaksi ?? now())->format('d M Y') }}</td>
                        <td class="py-3 px-4 font-medium text-slate-800">{{ $trx->keterangan ?? 'Pembayaran SPP' }}</td>
                        <td class="py-3 px-4 text-xs capitalize">{{ str_replace('_', ' ', $trx->tipe_transaksi ?? 'pemasukan') }}</td>
                        <td class="py-3 px-4 font-bold {{ ($trx->tipe_transaksi ?? '') == 'pengeluaran' ? 'text-rose-600' : 'text-emerald-700' }}">
                            {{ ($trx->tipe_transaksi ?? '') == 'pengeluaran' ? '-' : '+' }} Rp {{ number_format($trx->nominal ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-4"><span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-800">Tercatat</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-6 text-center text-xs text-slate-400">Belum ada transaksi tercatat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection