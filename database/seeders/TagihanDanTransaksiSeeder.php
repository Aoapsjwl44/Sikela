<?php

namespace Database\Seeders;

use App\Models\JenisTagihan;
use App\Models\KasUmum;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\TransaksiSpp;
use App\Models\TunggakanSiswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

class TagihanDanTransaksiSeeder extends Seeder
{
    public function run(): void
    {
        $tahunAjaran = TahunAjaran::where('is_active', true)->first() ?? TahunAjaran::orderByDesc('id')->first();

        // Ambil user yang SUDAH ada (tanpa create/firstOrCreate)
        $bendahara = User::where('role', 'bendahara')->orderBy('id')->first()
            ?? User::where('role', 'admin')->orderBy('id')->first();

        $petugasList = User::where('role', 'petugas_keuangan')->orderBy('id')->get()->values();
        $petugas1 = $petugasList->get(0); // Kelas X
        $petugas2 = $petugasList->get(1) ?? $petugas1; // Kelas XI
        $petugas3 = $petugasList->get(2) ?? $petugas2 ?? $petugas1; // Kelas XII
        $petugasFallback = $petugas1 ?? $bendahara;

        if (! $tahunAjaran || ! $bendahara) {
            return;
        }

        $spp = JenisTagihan::updateOrCreate(
            ['nama_tagihan' => 'SPP Tahunan'],
            [
                'deskripsi' => 'Pembayaran SPP rutin tahunan per tahun ajaran.',
                'nominal' => 3000000,
                'periode' => 'tahunan',
                'tanggal_mulai' => '2026-07-01',
                'batas_waktu' => '2027-06-30',
                'target_sasaran' => 'Semua Kelas',
                'is_aktif' => true,
            ]
        );

        // Nonaktifkan/rapikan nama lama jika ada (tanpa hapus paksa agar aman untuk data historis).
        JenisTagihan::where('nama_tagihan', 'SPP Bulanan')
            ->where('id', '!=', $spp->id)
            ->update([
                'nama_tagihan' => 'SPP Bulanan (Arsip)',
                'periode' => 'bulanan',
                'is_aktif' => false,
                'deskripsi' => 'Arsip skema lama (bulanan), tidak digunakan lagi.',
            ]);

        $kegiatan = JenisTagihan::updateOrCreate(
            ['nama_tagihan' => 'Uang Kegiatan Semester'],
            [
                'deskripsi' => 'Biaya kegiatan sekolah per semester.',
                'nominal' => 150000,
                'periode' => 'sekali_bayar',
                'tanggal_mulai' => '2026-07-01',
                'batas_waktu' => '2026-12-31',
                'target_sasaran' => 'Semua Kelas',
                'is_aktif' => true,
            ]
        );

        $praktikum = JenisTagihan::updateOrCreate(
            ['nama_tagihan' => 'Uang Praktikum'],
            [
                'deskripsi' => 'Biaya praktik/lab per semester.',
                'nominal' => 100000,
                'periode' => 'sekali_bayar',
                'tanggal_mulai' => '2026-07-01',
                'batas_waktu' => '2026-12-31',
                'target_sasaran' => 'Kelas XI & XII',
                'is_aktif' => true,
            ]
        );

        $siswas = Siswa::with(['kelas', 'tingkat'])->orderBy('id')->get();
        if ($siswas->isEmpty()) {
            return;
        }

        // Transaksi SPP TAHUNAN: sebagian siswa lunas, sisanya belum (untuk data tunggakan realistis).
        foreach ($siswas as $index => $siswa) {
            $tingkatNama = $this->resolveTingkatNama($siswa);
            $petugas = $this->petugasForTingkat($tingkatNama, $petugas1, $petugas2, $petugas3, $petugasFallback);
            if (! $petugas) {
                continue;
            }

            $nominal = (float) ($siswa->kelas?->nominal ?? $spp->nominal ?? 0);
            $isLunas = ($index % 4) !== 0; // ~75% lunas, ~25% menunggak

            if ($isLunas) {
                $tanggal = Carbon::create(2026, 7, 10)->addDays(($index % 45));
                $this->upsertTransaksiSpp($siswa, $tahunAjaran, $petugas, [
                    'tingkat_saat_bayar' => $tingkatNama,
                    'nominal_bayar' => $nominal,
                    'metode_pembayaran' => ($index % 3 === 0) ? 'transfer' : 'tunai',
                    'catatan' => 'Pembayaran SPP tahunan tahun ajaran ' . $tahunAjaran->tahun,
                    'tanggal_bayar' => $tanggal,
                    'status' => 'lunas',
                ], 'TRX');
            } else {
                // Pastikan idempoten saat rerun: jika sebelumnya ada transaksi contoh, hapus agar tetap jadi tunggakan.
                TransaksiSpp::where('siswa_id', $siswa->id)
                    ->where('tahun_ajaran_id', $tahunAjaran->id)
                    ->delete();
            }

            $sudahDibayarSpp = $isLunas ? $nominal : 0;
            $sisaSpp = max(0, $nominal - $sudahDibayarSpp);
            TunggakanSiswa::updateOrCreate(
                ['nisn_siswa' => $siswa->NISN, 'jenis_tagihan_id' => $spp->id],
                [
                    'nama_siswa' => $siswa->nama_lengkap,
                    'tingkat' => $tingkatNama,
                    'total_tagihan' => $nominal,
                    'sudah_dibayar' => $sudahDibayarSpp,
                    'sisa_tunggakan' => $sisaSpp,
                    'status_lunas' => $sisaSpp <= 0 ? 'Lunas' : 'Belum Lunas',
                ]
            );

            // Sebagian siswa punya tunggakan kegiatan (variasi)
            if ($index % 3 === 0) {
                $totalKegiatan = (float) $kegiatan->nominal;
                $dibayarKegiatan = ($index % 6 === 0) ? $totalKegiatan : 0;
                $sisaKegiatan = $totalKegiatan - $dibayarKegiatan;
                TunggakanSiswa::updateOrCreate(
                    ['nisn_siswa' => $siswa->NISN, 'jenis_tagihan_id' => $kegiatan->id],
                    [
                        'nama_siswa' => $siswa->nama_lengkap,
                        'tingkat' => $tingkatNama,
                        'total_tagihan' => $totalKegiatan,
                        'sudah_dibayar' => $dibayarKegiatan,
                        'sisa_tunggakan' => $sisaKegiatan,
                        'status_lunas' => $sisaKegiatan <= 0 ? 'Lunas' : 'Belum Lunas',
                    ]
                );
            }

            // Kelas XI/XII: sebagian punya tunggakan praktikum
            if (in_array($tingkatNama, ['XI', 'XII'], true) && $index % 2 === 0) {
                $totalPraktikum = (float) $praktikum->nominal;
                $dibayarPraktikum = ($index % 4 === 0) ? $totalPraktikum : 0;
                $sisaPraktikum = $totalPraktikum - $dibayarPraktikum;
                TunggakanSiswa::updateOrCreate(
                    ['nisn_siswa' => $siswa->NISN, 'jenis_tagihan_id' => $praktikum->id],
                    [
                        'nama_siswa' => $siswa->nama_lengkap,
                        'tingkat' => $tingkatNama,
                        'total_tagihan' => $totalPraktikum,
                        'sudah_dibayar' => $dibayarPraktikum,
                        'sisa_tunggakan' => $sisaPraktikum,
                        'status_lunas' => $sisaPraktikum <= 0 ? 'Lunas' : 'Belum Lunas',
                    ]
                );
            }
        }

        // Skenario simulasi carry-over tunggakan: 2025/2026 -> 2026/2027
        $tahunSebelumnya = TahunAjaran::where('tahun', '2025/2026')->first();
        if ($tahunSebelumnya) {
            $kelasXPplg1Prev = \App\Models\Kelas::query()
                ->where('tahun_ajaran_id', $tahunSebelumnya->id)
                ->where('tingkat_kelas', 'X')
                ->where('nama_kelas', 'PPLG 1')
                ->first();

            $siswaContoh = Siswa::with(['kelas', 'tingkat'])
                ->when($kelasXPplg1Prev, fn ($q) => $q->where('kelas_id', $kelasXPplg1Prev->id))
                ->whereHas('kelas', fn ($q) => $q->where('nama_kelas', 'PPLG 1')->where('tingkat_kelas', 'X'))
                ->orderBy('id')
                ->first();

            if (! $siswaContoh) {
                $siswaContoh = Siswa::with(['kelas', 'tingkat'])
                    ->whereHas('kelas', fn ($q) => $q->where('nama_kelas', 'PPLG 1')->where('tingkat_kelas', 'X'))
                    ->orderBy('id')
                    ->first();
            }

            if ($siswaContoh && $kelasXPplg1Prev) {
                $nominalContoh = (float) ($kelasXPplg1Prev->nominal ?: 2700000);
                $dibayarContoh = 1000000.0;
                $sisaContoh = max(0, $nominalContoh - $dibayarContoh);
                $petugasContoh = $this->petugasForTingkat('X', $petugas1, $petugas2, $petugas3, $petugasFallback) ?? $petugasFallback;

                if ($petugasContoh) {
                    $this->upsertTransaksiSpp($siswaContoh, $tahunSebelumnya, $petugasContoh, [
                        'tingkat_saat_bayar' => 'X',
                        'nominal_bayar' => $dibayarContoh,
                        'metode_pembayaran' => 'tunai',
                        'catatan' => 'Pembayaran sebagian SPP tahunan 2025/2026 (simulasi carry-over).',
                        'tanggal_bayar' => Carbon::create(2026, 1, 15),
                        'status' => 'menunggu_verifikasi',
                    ], 'TRX25');
                }

                TunggakanSiswa::updateOrCreate(
                    ['nisn_siswa' => $siswaContoh->NISN, 'jenis_tagihan_id' => $spp->id],
                    [
                        'nama_siswa' => $siswaContoh->nama_lengkap,
                        'tingkat' => 'X',
                        'total_tagihan' => $nominalContoh,
                        'sudah_dibayar' => $dibayarContoh,
                        'sisa_tunggakan' => $sisaContoh,
                        'status_lunas' => $sisaContoh <= 0 ? 'Lunas' : 'Belum Lunas',
                    ]
                );

                // Riwayat tahun sebelumnya agar carry-over tampil saat tahun 2026/2027 dipilih.
                \App\Models\RiwayatKelas::updateOrCreate(
                    ['siswa_id' => $siswaContoh->id, 'tahun_ajaran_id' => $tahunSebelumnya->id],
                    [
                        'kelas_asal_id' => $kelasXPplg1Prev->id,
                        'kelas_tujuan_id' => $kelasXPplg1Prev->id,
                        'tingkat_id' => $siswaContoh->tingkat_id,
                        'jenis' => 'pindah_kelas',
                        'status_akhir' => $siswaContoh->status,
                        'keterangan' => 'Riwayat tahun ajaran 2025/2026 untuk simulasi tunggakan carry-over.',
                        'tanggal_proses' => $tahunSebelumnya->tanggal_mulai?->toDateString() ?? '2025-07-14',
                    ]
                );

                // Pastikan data tahun aktif (2026/2027) tetap ada sebagai tagihan tahun berjalan.
                if ($tahunAjaran && (int) $tahunAjaran->id !== (int) $tahunSebelumnya->id) {
                    $nominalAktif = (float) ($siswaContoh->kelas?->nominal ?? $spp->nominal ?? 0);
                    $petugasAktif = $this->petugasForTingkat('X', $petugas1, $petugas2, $petugas3, $petugasFallback) ?? $petugasFallback;
                    // Biarkan contoh siswa ini tetap menjadi tunggakan/parsial di tahun aktif juga? Tidak.
                    // Untuk contoh carry-over, pastikan tahun aktif tetap terdata normal (tagihan tahun aktif),
                    // sehingga sisa tahun sebelumnya tampil sebagai carry-over saat 2026/2027 dipilih.
                    if ($petugasAktif && $nominalAktif > 0) {
                        // Tidak membuat pembayaran lunas otomatis; biarkan logika utama seeder menentukan status tahun aktif.
                    }
                }
            }
        }

        // Kas umum (moderat) - hanya jika tabel/kolom siap; bendahara_id diambil dari user bendahara yang sudah ada
        if (Schema::hasTable('kas_umum')) {
            $kodeColumn = Schema::hasColumn('kas_umum', 'kode_transaksi') ? 'kode_transaksi'
                : (Schema::hasColumn('kas_umum', 'kode_transaki') ? 'kode_transaki' : null);
            $entries = [
                ['kode' => 'KM-20260701-001', 'tipe' => 'pemasukan_non_spp', 'nominal' => 1500000, 'ket' => 'Donasi komite sekolah', 'tgl' => '2026-07-01'],
                ['kode' => 'KM-20260715-002', 'tipe' => 'pemasukan_non_spp', 'nominal' => 750000, 'ket' => 'Penjualan seragam bekas layak pakai', 'tgl' => '2026-07-15'],
                ['kode' => 'KK-20260805-001', 'tipe' => 'pengeluaran', 'nominal' => 500000, 'ket' => 'Pembelian ATK administrasi', 'tgl' => '2026-08-05'],
                ['kode' => 'KK-20260910-002', 'tipe' => 'pengeluaran', 'nominal' => 1200000, 'ket' => 'Perawatan sarana kelas', 'tgl' => '2026-09-10'],
                ['kode' => 'KM-20261001-003', 'tipe' => 'pemasukan_non_spp', 'nominal' => 2000000, 'ket' => 'Dana kegiatan sponsor', 'tgl' => '2026-10-01'],
                ['kode' => 'KK-20261103-003', 'tipe' => 'pengeluaran', 'nominal' => 850000, 'ket' => 'Konsumsi kegiatan sekolah', 'tgl' => '2026-11-03'],
            ];

            foreach ($entries as $entry) {
                $attrs = [
                    'bendahara_id' => $bendahara->id,
                    'tipe_transaksi' => $entry['tipe'],
                    'nominal' => $entry['nominal'],
                    'keterangan' => $entry['ket'],
                    'bukti_transaksi' => null,
                    'tanggal_transaksi' => $entry['tgl'],
                ];
                if ($kodeColumn) {
                    KasUmum::updateOrCreate([$kodeColumn => $entry['kode']], $attrs);
                } else {
                    KasUmum::create($attrs);
                }
            }
        }
    }

    /**
     * Simpan transaksi SPP tahunan secara idempoten.
     * - Kunci utama bisnis: siswa_id + tahun_ajaran_id.
     * - kode_transaksi/nomor_kuitansi deterministik.
     */
    private function upsertTransaksiSpp(Siswa $siswa, TahunAjaran $tahunAjaran, User $petugas, array $payload, string $prefix): void
    {
        $tanggal = $payload['tanggal_bayar'] instanceof Carbon ? $payload['tanggal_bayar'] : Carbon::parse($payload['tanggal_bayar']);

        $kodeTransaksi = $prefix . '-TA' . $tahunAjaran->id . '-' . $tanggal->format('Ymd') . '-' . str_pad((string) $siswa->id, 4, '0', STR_PAD_LEFT);
        $nomorKuitansi = 'KUI-' . $prefix . '-TA' . $tahunAjaran->id . '-' . $tanggal->format('Ymd') . '-' . str_pad((string) $siswa->id, 4, '0', STR_PAD_LEFT);

        $attributes = [
            'siswa_id' => $siswa->id,
            'tahun_ajaran_id' => $tahunAjaran->id,
        ];

        $values = [
            'petugas_id' => $petugas->id,
            'tingkat_saat_bayar' => $payload['tingkat_saat_bayar'] ?? $this->resolveTingkatNama($siswa),
            'nominal_bayar' => $payload['nominal_bayar'],
            'metode_pembayaran' => $payload['metode_pembayaran'] ?? 'tunai',
            'catatan' => $payload['catatan'] ?? null,
            'tanggal_bayar' => $tanggal,
        ];

        if (Schema::hasColumn('transaksi_spp', 'status')) {
            $values['status'] = $payload['status'] ?? 'lunas';
        }

        if (Schema::hasColumn('transaksi_spp', 'kode_transaksi')) {
            $existingByKode = TransaksiSpp::where('kode_transaksi', $kodeTransaksi)->first();
            if ($existingByKode) {
                $existingByKode->fill($attributes + $values);
                if (Schema::hasColumn('transaksi_spp', 'nomor_kuitansi')) {
                    $this->ensureUniqueNomorKuitansi($existingByKode, $nomorKuitansi);
                    $existingByKode->nomor_kuitansi = $nomorKuitansi;
                }
                $existingByKode->kode_transaksi = $kodeTransaksi;
                $existingByKode->save();
                return;
            }
            $values['kode_transaksi'] = $kodeTransaksi;
        }

        $existing = TransaksiSpp::where($attributes)->first();
        if ($existing) {
            if (Schema::hasColumn('transaksi_spp', 'kode_transaksi')) {
                $kodeBentrok = TransaksiSpp::where('kode_transaksi', $kodeTransaksi)->where('id', '!=', $existing->id)->exists();
                $existing->kode_transaksi = $kodeBentrok ? ($kodeTransaksi . '-' . $existing->id) : $kodeTransaksi;
            }
            if (Schema::hasColumn('transaksi_spp', 'nomor_kuitansi')) {
                $kuitansi = $nomorKuitansi;
                $kuitansiBentrok = TransaksiSpp::where('nomor_kuitansi', $kuitansi)->where('id', '!=', $existing->id)->exists();
                $existing->nomor_kuitansi = $kuitansiBentrok ? ($kuitansi . '-' . $existing->id) : $kuitansi;
            }
            $existing->fill($values);
            $existing->save();
            return;
        }

        if (Schema::hasColumn('transaksi_spp', 'kode_transaksi') && TransaksiSpp::where('kode_transaksi', $kodeTransaksi)->exists()) {
            $kodeTransaksi = $kodeTransaksi . '-' . $siswa->id;
            $values['kode_transaksi'] = $kodeTransaksi;
        }
        if (Schema::hasColumn('transaksi_spp', 'nomor_kuitansi')) {
            $kuitansi = $nomorKuitansi;
            if (TransaksiSpp::where('nomor_kuitansi', $kuitansi)->exists()) {
                $kuitansi = $kuitansi . '-' . $siswa->id;
            }
            $values['nomor_kuitansi'] = $kuitansi;
        }

        TransaksiSpp::create($attributes + $values);
    }

    private function ensureUniqueNomorKuitansi(TransaksiSpp $row, string $nomorKuitansi): void
    {
        $conflict = TransaksiSpp::where('nomor_kuitansi', $nomorKuitansi)->where('id', '!=', $row->id)->exists();
        if ($conflict) {
            $row->nomor_kuitansi = $row->nomor_kuitansi ?: ($nomorKuitansi . '-' . $row->id);
        }
    }

    private function resolveTingkatNama(Siswa $siswa): string
    {
        $nama = (string) ($siswa->tingkat->nama_tingkat ?? $siswa->kelas->tingkat_kelas ?? 'X');
        $upper = strtoupper(trim($nama));
        if (str_contains($upper, 'XII') || str_contains($upper, '12')) return 'XII';
        if (str_contains($upper, 'XI') || str_contains($upper, '11')) return 'XI';
        return 'X';
    }

    private function petugasForTingkat(string $tingkat, ?User $p1, ?User $p2, ?User $p3, ?User $fallback): ?User
    {
        return match (strtoupper(trim($tingkat))) {
            'XII', '12' => $p3 ?? $p2 ?? $p1 ?? $fallback,
            'XI', '11' => $p2 ?? $p1 ?? $fallback,
            default => $p1 ?? $fallback, // X
        };
    }
}
