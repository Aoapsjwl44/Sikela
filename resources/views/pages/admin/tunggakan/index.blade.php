@extends('layouts.admin.admin')





@section('title', 'Data Tunggakan - SIKELA')





@section('content')


<div class="space-y-4 pb-4">


    <div class="flex flex-wrap items-start justify-between gap-4">


        <div>


            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-[11px] text-light-outline">


                <a href="{{ route('admin.dashboard') }}" class="hover:text-light-primary">Dashboard</a>


                <span>/</span><span>Monitoring Keuangan</span><span>/</span><span class="text-light-primary">Data Tunggakan</span>


            </nav>


            <h2 class="mt-1 font-headline text-[20px] font-semibold leading-7 tracking-tight text-light-on-surface">Data Tunggakan</h2>
            @php $taAktifTunggakan = \App\Models\TahunAjaran::active(); @endphp
            @if($taAktifTunggakan)
                <div class="mt-2"><span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 font-label text-[11px] text-emerald-700 ring-1 ring-emerald-200"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Tahun Ajaran Aktif: {{ $taAktifTunggakan->tahun }}</span></div>
            @endif


            <p class="mt-1 font-body text-[12px] text-light-outline">Monitoring indikasi tunggakan SPP tahunan per siswa aktif berdasarkan transaksi lunas/menunggu verifikasi pada tahun ajaran terpilih.</p>


        </div>


        <div class="flex flex-wrap items-center gap-2">
            @php
                $exportQuery = $exportQuery ?? array_filter([
                    'q' => $filters['q'] ?? null,
                    'tahun_ajaran_id' => $filters['tahun_ajaran_id'] ?? null,
                    'kelas_id' => $filters['kelas_id'] ?? null,
                    'status' => $filters['status'] ?? null,
                ], fn ($v) => $v !== null && $v !== '');
            @endphp
            <a href="{{ route('admin.tunggakan.export.excel', $exportQuery ?? []) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg class="h-4 w-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 12L12 16.5m0 0L16.5 12M12 16.5V3"/></svg>
                <span>Export Excel</span>
            </a>
            <a href="{{ route('admin.tunggakan.export.pdf', $exportQuery ?? []) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[12px] text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                <span>Export PDF</span>
            </a>
        </div>

    </div>





    <section class="grid grid-cols-1 gap-4 md:grid-cols-3">


        <article class="rounded-xl border border-amber-200/70 bg-amber-50/50 p-5 shadow-sm shadow-amber-100/40">
            <p class="font-label text-[12px] text-amber-800/80">Estimasi Nominal Tunggakan</p>
            <p class="mt-2 font-headline text-[16px] font-semibold tracking-tight text-amber-950 tabular-nums">Rp {{ number_format($totalNominal, 0, ',', '.') }}</p>
            <p class="mt-1.5 font-body text-[12px] text-amber-800/70">Nominal acuan dari tarif SPP tahunan kelas siswa.</p>
        </article>
        <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
            <p class="font-label text-[12px] text-light-outline">Jumlah Tunggakan</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">{{ number_format($jumlahTunggakan) }}</p>
            <p class="mt-1.5 font-body text-[12px] text-light-outline">Siswa aktif yang belum tercatat lunas/verifikasi untuk tahun ajaran terpilih.</p>
        </article>
        <article class="rounded-lg border border-light-outline-variant bg-white p-4 shadow-sm shadow-slate-200/40">
            <p class="font-label text-[12px] text-light-outline">Siswa Memiliki Tunggakan</p>
            <p class="mt-2 font-headline text-[22px] font-semibold leading-7 tracking-tight text-light-on-surface tabular-nums">{{ number_format($jumlahSiswaMenunggak) }}</p>
            <p class="mt-1.5 font-body text-[12px] text-light-outline">Siswa aktif dengan SPP tahunan belum tercatat bayar.</p>
        </article>


    </section>





    <section class="rounded-lg border border-light-outline-variant bg-white shadow-sm shadow-slate-200/40">


        <div class="border-b border-light-outline-variant px-4 py-3">


            <div class="flex flex-wrap items-start justify-between gap-3">


                <div>


                    <h3 class="font-headline text-[18px] font-semibold text-light-on-surface">Daftar Indikasi Tunggakan</h3>


                    <p class="mt-0.5 font-body text-[12px] text-light-outline">Cari siswa berdasarkan nama, NIS, atau NISN.</p>


                </div>


                <div class="rounded-lg bg-slate-50 px-3 py-2 font-label text-[11px] text-light-outline ring-1 ring-slate-200">{{ $total }} data</div>


            </div>





            <form method="GET" action="{{ route('admin.tunggakan.index') }}" class="mt-4 grid grid-cols-1 gap-2 sm:grid-cols-2 xl:grid-cols-5">
                <div class="xl:col-span-2">
                    <label class="block font-label text-[11px] text-light-outline">Cari Siswa</label>
                    <div class="relative mt-1">
                        <span class="pointer-events-none absolute left-3 top-1/2 flex -translate-y-1/2 items-center text-slate-400"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></span>
                        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" data-live-search="1" placeholder="Cari nama / NIS / NISN..." autocomplete="off" class="w-full rounded-lg border border-slate-300 py-2 pl-9 pr-3 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                    </div>
                </div>
                <div>
                    <label class="block font-label text-[11px] text-light-outline">Tahun Ajaran</label>
                    <select name="tahun_ajaran_id" data-live-filter="1" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        <option value="">Semua Tahun Ajaran</option>
                        @foreach($tahunAjarans as $ta)
                            <option value="{{ $ta->id }}" {{ (string) ($filters['tahun_ajaran_id'] ?? '') === (string) $ta->id ? 'selected' : '' }}>{{ $ta->tahun }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-label text-[11px] text-light-outline">Kelas / Status</label>
                    <div class="mt-1 grid grid-cols-2 gap-2">
                        <select name="kelas_id" data-live-filter="1" class="w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                            <option value="">Semua Kelas</option>
                            @foreach($kelasList as $kelas)
                                <option value="{{ $kelas->id }}" {{ (string) ($filters['kelas_id'] ?? '') === (string) $kelas->id ? 'selected' : '' }}>{{ $kelas->nama_kelas }}</option>
                            @endforeach
                        </select>
                        <select name="status" data-live-filter="1" class="w-full rounded-lg border border-slate-300 px-3 py-2 font-body text-[12px] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                            <option value="belum_lunas" {{ ($filters['status'] ?? 'belum_lunas') === 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                            <option value="lunas" {{ ($filters['status'] ?? '') === 'lunas' ? 'selected' : '' }}>Lunas</option>
                            <option value="semua" {{ ($filters['status'] ?? '') === 'semua' ? 'selected' : '' }}>Semua</option>
                        </select>
                    </div>
                </div>
                <div class="flex items-end">
                    <a href="{{ route('admin.tunggakan.index') }}" class="inline-flex w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 font-label text-[12px] text-slate-700 hover:bg-slate-50">Reset</a>
                </div>
            </form>

        </div>





        <div class="overflow-x-auto">


            <table class="w-full min-w-[920px] border-collapse text-left">


                <thead>


                    <tr class="border-b border-light-outline-variant bg-slate-50/80 font-label text-[11px] uppercase tracking-[0.06em] text-light-outline">
                        <th class="px-3 py-2.5">Siswa</th>
                        <th class="px-3 py-2.5">Kelas</th>
                        <th class="px-3 py-2.5">Tingkat</th>
                        <th class="px-3 py-2.5">Periode</th>
                        <th class="px-3 py-2.5">Tahun Ajaran</th>
                        <th class="px-3 py-2.5 text-right">Nominal SPP</th>
                        <th class="px-3 py-2.5">Status</th>
                    </tr>


                </thead>


                <tbody class="divide-y divide-light-outline-variant font-body text-[12px]">


                    @forelse($items as $row)
                        @php
                            $isLunas = ($row['status'] ?? '') === 'Lunas';
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3">
                                <p class="font-medium text-light-on-surface">{{ $row['nama'] ?? $row['siswa']->nama_lengkap ?? '-' }}</p>
                                <p class="mt-0.5 text-xs text-light-outline">NIS {{ $row['nis'] ?? $row['siswa']->NIS ?? '-' }} &bull; NISN {{ $row['nisn'] ?? $row['siswa']->NISN ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-3 text-light-on-surface">{{ $row['kelas'] }}</td>
                            <td class="px-4 py-3 text-light-on-surface"><span class="inline-flex rounded-md bg-slate-100 px-2.5 py-1 font-label text-[11px] text-slate-700 ring-1 ring-slate-200">{{ $row['tingkat'] ?? '-' }}</span></td>
                            <td class="px-4 py-3 text-light-on-surface">{{ $row['periode'] ?? 'Tahunan' }}</td>
                            <td class="px-4 py-3 text-light-outline">{{ $row['tahun_ajaran'] ?? '-' }}</td>
                            <td class="px-4 py-3 text-right font-mono text-[12px] tabular-nums text-light-on-surface">
                                @if($isLunas)
                                    <span class="text-slate-400">Rp 0</span>
                                @else
                                    Rp {{ number_format((float) ($row['nominal'] ?? 0), 0, ',', '.') }}
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($isLunas)
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 font-label text-[11px] text-emerald-700 ring-1 ring-emerald-200">Lunas</span>
                                @else
                                    <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-1 font-label text-[11px] text-amber-700 ring-1 ring-amber-200">Belum lunas</span>
                                @endif
                            </td>
                        </tr>
                    @empty


                        <tr>


                            <td colspan="7" class="px-4 py-10 text-center">


                                <p class="font-label text-[13px] text-light-on-surface">Tidak ada indikasi tunggakan ditemukan</p>
                                <p class="mt-1 font-body text-[12px] text-light-outline">Semua siswa aktif sudah memiliki transaksi lunas/menunggu verifikasi, atau kata kunci tidak cocok dengan data yang tersedia.</p>

                            </td>


                        </tr>


                    @endforelse


                </tbody>


            </table>


        </div>





        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-light-outline-variant px-4 py-3">
            <p class="font-body text-[12px] text-light-outline">Menampilkan {{ $items->count() }} dari {{ $total }} data (halaman {{ $page }} / {{ $lastPage }}).</p>
            <div class="flex items-center gap-2">
                @php $q = request()->only(['q','tahun_ajaran_id','kelas_id','status']); @endphp
                <a href="{{ route('admin.tunggakan.index', array_merge($q, ['page' => max(1, $page-1)])) }}" class="rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[11px] text-slate-700 hover:bg-slate-50 {{ $page <= 1 ? 'pointer-events-none opacity-50' : '' }}">Sebelumnya</a>
                <a href="{{ route('admin.tunggakan.index', array_merge($q, ['page' => min($lastPage, $page+1)])) }}" class="rounded-lg border border-slate-300 bg-white px-3 py-2 font-label text-[11px] text-slate-700 hover:bg-slate-50 {{ $page >= $lastPage ? 'pointer-events-none opacity-50' : '' }}">Berikutnya</a>
            </div>
        </div>
    </section>





        <section class="rounded-xl border border-slate-200 bg-slate-50/70 p-5">
        <h3 class="font-label text-[13px] text-light-on-surface">Cara pembacaan data</h3>
        <ul class="mt-2 space-y-1 font-body text-[12px] text-light-outline">
            <li>- Tunggakan dihitung dari <span class="font-medium text-slate-700">siswa berstatus Aktif</span> yang belum memiliki transaksi SPP (status <span class="font-medium text-slate-700">lunas</span> atau <span class="font-medium text-slate-700">menunggu verifikasi</span>) untuk tahun ajaran yang dipilih.</li>
            <li>- Nominal menggunakan acuan <span class="font-medium text-slate-700">nominal SPP tahunan</span> dari data kelas siswa.</li>
            <li>- Jika filter tahun ajaran kosong, sistem menggunakan tahun ajaran aktif sebagai acuan.</li>
        </ul>
    </section>


</div>


@endsection


