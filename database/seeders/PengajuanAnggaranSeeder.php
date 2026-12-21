<?php

namespace Database\Seeders;

use App\Models\PengajuanDana;
use App\Models\User;
use App\Notifications\BendaharaNotification;
use Illuminate\Database\Seeder;

class PengajuanAnggaranSeeder extends Seeder
{
    public function run(): void
    {
        $bendahara = User::where('role', 'bendahara')->orderBy('id')->first();
        $admins = User::where('role', 'admin')->orderBy('id')->get();

        if (! $bendahara || $admins->isEmpty()) {
            $this->command?->warn('Seeder anggaran dilewati: akun bendahara atau admin belum tersedia.');

            return;
        }

        $approver = $admins->first();
        $pengajuans = [
            [
                'kode' => 'ANG-SEED-PENDING-001',
                'judul' => 'Pengadaan Peralatan Laboratorium',
                'rincian' => 'Pengadaan mikroskop dan perlengkapan laboratorium untuk kegiatan praktik siswa.',
                'nominal' => 12500000,
                'status' => 'pending',
                'catatan' => null,
            ],
            [
                'kode' => 'ANG-SEED-APPROVED-001',
                'judul' => 'Renovasi Ruang Kelas',
                'rincian' => 'Perbaikan cat dinding, pintu, dan pencahayaan pada dua ruang kelas.',
                'nominal' => 8750000,
                'status' => 'disetujui',
                'catatan' => null,
            ],
            [
                'kode' => 'ANG-SEED-REJECTED-001',
                'judul' => 'Kegiatan Studi Lapangan',
                'rincian' => 'Dana transportasi dan konsumsi kegiatan studi lapangan siswa.',
                'nominal' => 15000000,
                'status' => 'ditolak',
                'catatan' => 'Nominal perlu disesuaikan dengan anggaran tahunan yang tersedia.',
            ],
        ];

        foreach ($pengajuans as $index => $pengajuan) {
            PengajuanDana::updateOrCreate(
                ['kode_pengajuan' => $pengajuan['kode']],
                [
                    'bendahara_id' => $bendahara->id,
                    'judul_pengajuan' => $pengajuan['judul'],
                    'rincian_pengajuan' => $pengajuan['rincian'],
                    'nominal_pengajuan' => $pengajuan['nominal'],
                    'status_pengajuan' => $pengajuan['status'],
                    'disetujui_oleh' => $pengajuan['status'] === 'pending' ? null : $approver->id,
                    'catatan_pengajuan' => $pengajuan['catatan'],
                    'tanggal_pengajuan' => now()->subDays(3 - $index)->toDateString(),
                ],
            );
        }

        $pending = PengajuanDana::where('kode_pengajuan', 'ANG-SEED-PENDING-001')->firstOrFail();

        foreach ($admins as $admin) {
            $admin->notifications()
                ->where('type', BendaharaNotification::class)
                ->get()
                ->filter(function ($notification) use ($pending): bool {
                    $pesan = data_get($notification->data, 'pesan', '');

                    return str_contains((string) $pesan, $pending->kode_pengajuan);
                })
                ->each->delete();

            $admin->notify(new BendaharaNotification(
                'Pengajuan anggaran baru',
                "Pengajuan {$pending->kode_pengajuan} ({$pending->judul_pengajuan}) menunggu persetujuan.",
                'pengajuan_anggaran',
            ));
        }
    }
}
