<?php

namespace Database\Seeders;

use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Notifications\BendaharaNotification;
use Illuminate\Database\Seeder;

class DistribusiTagihanSeeder extends Seeder
{
    public function run(): void
    {
        $tahunAjaran = TahunAjaran::where('is_active', true)->first()
            ?? TahunAjaran::orderByDesc('id')->first();

        $judul = 'Distribusi Tagihan'.($tahunAjaran?->tahun ? ' Tahun Ajaran '.$tahunAjaran->tahun : '');
        $pesan = 'Tagihan sekolah telah didistribusikan. Silakan buka menu Tagihan untuk melihat rincian dan melakukan pembayaran.';

        Siswa::with('user')
            ->whereNull('deleted_at')
            ->whereNotNull('user_id')
            ->when($tahunAjaran, fn ($query) => $query->where('tahun_ajaran_id', $tahunAjaran->id))
            ->get()
            ->pluck('user')
            ->filter()
            ->unique('id')
            ->each(function ($user) use ($judul, $pesan): void {
                // Jalankan ulang seeder tanpa membuat notifikasi duplikat.
                $user->notifications()
                    ->where('type', BendaharaNotification::class)
                    ->get()
                    ->filter(fn ($notification) => data_get($notification->data, 'kategori') === 'distribusi_tagihan')
                    ->each->delete();

                $user->notify(new BendaharaNotification(
                    $judul,
                    $pesan,
                    'distribusi_tagihan',
                ));
            });
    }
}
