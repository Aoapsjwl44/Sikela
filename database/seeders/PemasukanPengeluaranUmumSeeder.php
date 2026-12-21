<?php

namespace Database\Seeders;

use App\Models\KasUmum;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class PemasukanPengeluaranUmumSeeder extends Seeder
{
    public function run(): void
    {
        $bendahara = User::where('role', 'bendahara')->orderBy('id')->first()
            ?? User::where('role', 'admin')->orderBy('id')->first();

        if (! $bendahara) {
            $this->command?->warn('Seeder kas umum dilewati: akun bendahara/admin belum tersedia.');

            return;
        }

        if (! Schema::hasTable('kas_umum')) {
            $this->command?->warn('Seeder kas umum dilewati: tabel kas_umum belum tersedia.');

            return;
        }

        $kodeColumn = Schema::hasColumn('kas_umum', 'kode_transaksi') ? 'kode_transaksi'
            : (Schema::hasColumn('kas_umum', 'kode_transaki') ? 'kode_transaki' : null);

        $transactions = [
            [
                'kode' => 'SEED-KU-PM-001',
                'tipe' => 'pemasukan_non_spp',
                'nominal' => 2500000,
                'keterangan' => 'Pemasukan umum: donasi komite sekolah',
                'tanggal' => '2026-12-01',
            ],
            [
                'kode' => 'SEED-KU-PM-002',
                'tipe' => 'pemasukan_non_spp',
                'nominal' => 1750000,
                'keterangan' => 'Pemasukan umum: hasil penjualan aset bekas',
                'tanggal' => '2026-12-08',
            ],
            [
                'kode' => 'SEED-KU-PG-001',
                'tipe' => 'pengeluaran',
                'nominal' => 950000,
                'keterangan' => 'Pengeluaran umum: pembelian ATK dan administrasi',
                'tanggal' => '2026-12-04',
            ],
            [
                'kode' => 'SEED-KU-PG-002',
                'tipe' => 'pengeluaran',
                'nominal' => 3200000,
                'keterangan' => 'Pengeluaran umum: perawatan fasilitas sekolah',
                'tanggal' => '2026-12-12',
            ],
        ];

        foreach ($transactions as $transaction) {
            $values = [
                'bendahara_id' => $bendahara->id,
                'tipe_transaksi' => $transaction['tipe'],
                'nominal' => $transaction['nominal'],
                'keterangan' => $transaction['keterangan'],
                'bukti_transaksi' => null,
                'tanggal_transaksi' => $transaction['tanggal'],
            ];

            if ($kodeColumn) {
                KasUmum::updateOrCreate([$kodeColumn => $transaction['kode']], $values);
            } else {
                KasUmum::updateOrCreate(
                    [
                        'bendahara_id' => $bendahara->id,
                        'tipe_transaksi' => $transaction['tipe'],
                        'keterangan' => $transaction['keterangan'],
                        'tanggal_transaksi' => $transaction['tanggal'],
                    ],
                    $values,
                );
            }
        }
    }
}
