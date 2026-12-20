@extends('layouts.admin.admin')

@section('title', 'Jenis Pembayaran & Tarif - SIKELA')

@section('content')
<div class="space-y-4 pb-4">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div class="min-w-0 flex-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>
                <span>/</span><span>Monitoring Keuangan</span><span>/</span><span class="text-light-primary">Jenis Pembayaran &amp; Tarif</span>
            </nav>
            <h2 class="mt-1 font-headline text-[20px] font-semibold leading-7 tracking-tight text-light-on-surface">Jenis Pembayaran &amp; Tarif</h2>
            <p class="mt-1 font-body text-[12px] text-light-outline">Acuan tarif SPP tahunan per tingkat berdasarkan jurusan.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 lg:shrink-0">
            @php $taQuery = array_filter(['tahun_ajaran_id' => $selectedTahunAjaranId ?? null], fn($v) => $v !== null && $v !== ''); @endphp
            <form method="GET" action="{{ route('admin.jenis-pembayaran.index') }}" class="flex items-center gap-2" style="margin:0;">
                <select id="jenis-ta" name="tahun_ajaran_id" onchange="this.form.submit()" class="h-10 rounded-lg border border-slate-300 bg-white px-3 py-0 pr-8 font-body text-[12px] leading-normal text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                    @foreach(($tahunAjarans ?? collect()) as $ta)
                        <option value="{{ $ta->id }}" @selected((string) ($selectedTahunAjaranId ?? '') === (string) $ta->id)>{{ $ta->tahun }}{{ $ta->is_active ? ' (Aktif)' : '' }}</option>
                    @endforeach
                </select>
            </form>
            <a href="{{ route('admin.jenis-pembayaran.export.excel', $taQuery) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg class="h-4 w-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 12L12 16.5m0 0L16.5 12M12 16.5V3"/></svg>
                <span>Export Excel</span>
            </a>
            <a href="{{ route('admin.jenis-pembayaran.export.pdf', $taQuery) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                <span>Export PDF</span>
            </a>
        </div>
    </div>

    <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
            <p class="font-label text-[12px] text-light-outline">Jenis Pembayaran Aktif</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">{{ $jenisTagihanAktif->count() }}</p>
            <p class="mt-1.5 font-body text-[12px] text-light-outline">Jenis tagihan aktif di sistem.</p>
        </article>
        <article class="rounded-lg border border-emerald-200/70 bg-emerald-50/40 p-4 shadow-sm shadow-emerald-100/40">
            <p class="font-label text-[12px] text-emerald-800/80">Kelompok Tarif (Tingkat × Jurusan)</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-emerald-950 tabular-nums">{{ $tarifRows->count() }}</p>
            <p class="mt-1.5 font-body text-[12px] text-emerald-800/70">Dari {{ (int) ($totalRombel ?? 0) }} rombel pada tahun ajaran terpilih.</p>
        </article>
        <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
            <p class="font-label text-[12px] text-light-outline">Total Siswa Aktif</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">{{ $totalSiswaAktif }}</p>
            <p class="mt-1.5 font-body text-[12px] text-light-outline">Akumulasi siswa aktif pada kelompok tarif.</p>
        </article>
    </section>

    <section class="rounded-lg border border-light-outline-variant bg-white shadow-sm shadow-slate-200/40">
        <div class="border-b border-light-outline-variant px-4 py-3">
            <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Tarif SPP per Tingkat Berdasarkan Jurusan</h3>
            <p class="mt-0.5 font-body text-[12px] text-light-outline">Satu nominal berlaku untuk semua rombel pada tingkat dan jurusan yang sama.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[920px] border-collapse text-left">
                <thead>
                    <tr class="border-b border-light-outline-variant bg-slate-50/80 font-label text-[11px] uppercase tracking-[0.06em] text-light-outline">
                        <th class="px-3 py-2.5">Tingkat</th>
                        <th class="px-3 py-2.5">Jurusan</th>
                        <th class="px-3 py-2.5">Rombel</th>
                        <th class="px-3 py-2.5">Jenis Pembayaran</th>
                        <th class="px-3 py-2.5 text-right">Nominal SPP (Tahunan)</th>
                        <th class="px-3 py-2.5 text-right">Siswa Aktif</th>
                        <th class="px-3 py-2.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant font-body text-[12px]">
                    @forelse($tarifRows as $r)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-4 py-3"><span class="inline-flex rounded-md bg-slate-100 px-2.5 py-1 font-label text-[11px] text-slate-700 ring-1 ring-slate-200">{{ $r->tingkat_kelas }}</span></td>
                        <td class="px-4 py-3">
                            <p class="font-medium text-light-on-surface">{{ $r->jurusan_kode }}</p>
                            <p class="mt-0.5 text-[11px] text-light-outline">{{ $r->jurusan_nama }}</p>
                        </td>
                        <td class="px-4 py-3 text-light-outline">{{ implode(', ', $r->rombel_list ?? []) ?: '-' }}</td>
                        <td class="px-4 py-3 text-light-on-surface">SPP Tahunan</td>
                        <td class="px-4 py-3 text-right font-mono text-[12px] tabular-nums text-light-on-surface">Rp {{ number_format((float) ($r->nominal ?? 0), 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right tabular-nums text-light-outline">{{ (int) ($r->siswa_aktif_count ?? 0) }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end">
                                <button type="button" onclick='openTarifModal({!! json_encode(["tahun_ajaran_id"=>$r->tahun_ajaran_id,"tingkat_kelas"=>$r->tingkat_kelas,"jurusan_id"=>$r->jurusan_id,"jurusan_kode"=>$r->jurusan_kode,"jurusan_nama"=>$r->jurusan_nama,"nominal"=>(float)($r->nominal ?? 0)]) !!})'
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-700" title="Atur Nominal">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" /></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center">
                            <p class="font-label text-[13px] text-light-on-surface">Belum ada data tarif.</p>
                            <p class="mt-1 font-body text-[12px] text-light-outline">Pastikan data jurusan dan kelas/rombel sudah tersedia untuk tahun ajaran ini.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="rounded-lg border border-light-outline-variant bg-white shadow-sm shadow-slate-200/40">
        <div class="border-b border-light-outline-variant px-4 py-3">
            <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Daftar Jenis Tagihan Aktif</h3>
            <p class="mt-0.5 font-body text-[12px] text-light-outline">Jenis pembayaran/tagihan aktif sesuai master.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] border-collapse text-left">
                <thead>
                    <tr class="border-b border-light-outline-variant bg-slate-50/80 font-label text-[11px] uppercase tracking-[0.06em] text-light-outline">
                        <th class="px-3 py-2.5">Jenis Pembayaran</th>
                        <th class="px-3 py-2.5">Periode</th>
                        <th class="px-3 py-2.5">Target Sasaran</th>
                        <th class="px-3 py-2.5 text-right">Nominal Acuan</th>
                        <th class="px-3 py-2.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant font-body text-[12px]">
                    @forelse($jenisTagihanAktif as $j)
                    @php
                        $periodeLabel = match($j->periode) {
                            'bulanan' => 'Bulanan',
                            'tahunan' => 'Tahunan',
                            'sekali_bayar' => 'Sekali bayar',
                            'berulang' => 'Berulang',
                            default => ucfirst((string) $j->periode),
                        };
                    @endphp
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-4 py-3 font-medium text-light-on-surface">{{ $j->nama_tagihan }}</td>
                        <td class="px-4 py-3 text-light-outline">{{ $periodeLabel }}</td>
                        <td class="px-4 py-3 text-light-outline">{{ $j->target_sasaran ?: 'Semua Kelas' }}</td>
                        <td class="px-4 py-3 text-right font-mono text-[12px] tabular-nums text-light-on-surface">Rp {{ number_format((float) $j->nominal, 0, ',', '.') }}</td>
                        <td class="px-4 py-3"><span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 font-label text-[11px] text-emerald-700 ring-1 ring-emerald-200"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Aktif</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center font-body text-[12px] text-light-outline">Belum ada jenis tagihan aktif.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<div id="modal-tarif" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 p-4 backdrop-blur-[2px]">
    <div class="w-full max-w-md rounded-lg border border-slate-200 bg-white p-4 shadow-xl shadow-slate-900/10">
        <div class="flex items-start justify-between gap-4 border-b border-slate-200 pb-4">
            <div>
                <p class="font-label text-[11px] uppercase tracking-[0.08em] text-emerald-700">Tarif SPP per Tingkat</p>
                <h3 id="modal-tarif-title" class="mt-1 font-headline text-[16px] font-semibold text-light-on-surface">Atur Nominal SPP</h3>
                <p class="mt-1 font-body text-[12px] text-light-outline">Nominal ini berlaku untuk semua rombel pada tingkat dan jurusan yang sama.</p>
            </div>
            <button type="button" onclick="closeTarifModal()" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
        <form id="form-tarif" method="POST" action="{{ route('admin.jenis-pembayaran.tarif.update') }}" class="mt-4 space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="tahun_ajaran_id" id="tarif-tahun-ajaran-id" value="{{ $selectedTahunAjaranId }}">
            <input type="hidden" name="tingkat_kelas" id="tarif-tingkat-kelas" value="">
            <input type="hidden" name="jurusan_id" id="tarif-jurusan-id" value="">
            <div>
                <label for="tarif-nominal" class="block font-label text-[12px] text-slate-700">Nominal SPP Tahunan (Rp) <span class="text-red-500">*</span></label>
                <input type="number" min="0" step="1" name="nominal" id="tarif-nominal" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15" placeholder="Contoh: 3000000">
            </div>
            <div class="flex justify-end gap-2 border-t border-slate-200 pt-4">
                <button type="button" onclick="closeTarifModal()" class="rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 hover:bg-slate-50">Batal</button>
                <button type="submit" class="rounded-lg bg-emerald-700 px-3 py-2 font-label text-[12px] text-white shadow-sm shadow-emerald-900/10 hover:bg-emerald-800">Simpan Nominal</button>
            </div>
        </form>
    </div>
</div>

<script>
function openTarifModal(row) {
    const modal = document.getElementById('modal-tarif');
    document.getElementById('tarif-tahun-ajaran-id').value = row.tahun_ajaran_id || '';
    document.getElementById('tarif-tingkat-kelas').value = row.tingkat_kelas || '';
    document.getElementById('tarif-jurusan-id').value = row.jurusan_id || '';
    document.getElementById('tarif-nominal').value = Number(row.nominal || 0);
    document.getElementById('modal-tarif-title').textContent = 'Atur Nominal - Tingkat ' + (row.tingkat_kelas || '-') + ' ' + (row.jurusan_kode || '-');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function closeTarifModal() {
    const modal = document.getElementById('modal-tarif');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('modal-tarif');
    if (modal) modal.addEventListener('click', function (e) { if (e.target === modal) closeTarifModal(); });
});
</script>
@endsection
