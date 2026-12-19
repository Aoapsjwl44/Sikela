<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use App\Models\Pengumuman;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class KontenPublikSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        // Pengaturan landing page & kontak (secukupnya / data awal)
        $settings = [
            'site_name' => 'SMKS Nurul Islam Cianjur',
            'site_tagline' => 'Sistem Informasi Keuangan & Layanan Sekolah',
            'hero_title' => 'Kelola Keuangan Sekolah Lebih Rapi dan Transparan',
            'hero_description' => 'SIKELA membantu sekolah mengelola pembayaran, tunggakan, dan layanan informasi secara terintegrasi untuk admin, bendahara, petugas keuangan, dan siswa.',
            'hero_cta_label' => 'Masuk ke Sistem',
            'hero_cta_url' => '/login',
            'hero_secondary_label' => 'Hubungi Sekolah',
            'hero_secondary_url' => '#kontak',
            'about_title' => 'Tentang SIKELA',
            'about_description' => 'SIKELA adalah sistem informasi keuangan sekolah yang mendukung pencatatan transaksi, monitoring tunggakan, serta komunikasi informasi sekolah secara terpusat.',
            'feature_1_title' => 'Pembayaran Tercatat',
            'feature_1_desc' => 'Riwayat pembayaran siswa tersimpan rapi dan mudah ditelusuri.',
            'feature_2_title' => 'Monitoring Tunggakan',
            'feature_2_desc' => 'Pantau tunggakan siswa secara cepat berdasarkan kelas dan status.',
            'feature_3_title' => 'Laporan Keuangan',
            'feature_3_desc' => 'Ringkasan pemasukan dan pengeluaran tersedia untuk kebutuhan laporan.',
            'feature_4_title' => 'Layanan Informasi',
            'feature_4_desc' => 'Pengumuman dan kontak sekolah tersaji dalam satu sistem.',
            'footer_note' => '© ' . date('Y') . ' SMKS Nurul Islam Cianjur. All rights reserved.',
            'contact_email' => 'info@smknuris.sch.id',
            'contact_phone' => '(0263) 123456',
            'contact_whatsapp' => '0812-3456-7890',
            'contact_address' => 'Jl. Raya Cianjur–Bandung Km. 09, Selajambe, Sukaluyu, Cianjur, Jawa Barat.',
            'contact_hours' => 'Senin – Jumat: 07.00 – 15.30 WIB',
            'contact_map_url' => 'https://maps.google.com/?q=SMK+Nurul+Islam+Cianjur',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::query()->firstOrCreate(['key' => $key], ['value' => $value]);
        }

        // Pengumuman (secukupnya)
        $announcements = [
            [
                'judul' => 'Informasi Pembayaran SPP Bulan Ini',
                'ringkasan' => 'Batas pembayaran SPP dilakukan setiap tanggal 10.',
                'isi' => "Diberitahukan kepada seluruh siswa/orang tua wali bahwa pembayaran SPP dilakukan paling lambat tanggal 10 setiap bulan.\n\nSilakan lakukan pembayaran melalui petugas keuangan sekolah dan simpan bukti pembayaran.",
                'kategori' => 'Keuangan',
                'prioritas' => 'penting',
                'target_audiens' => 'siswa',
                'status' => 'terbit',
                'is_pinned' => true,
                'tanggal_terbit' => Carbon::now()->subDays(2),
            ],
            [
                'judul' => 'Jadwal Rekap Administrasi Kelas XII',
                'ringkasan' => 'Rekap administrasi untuk kelas XII akan dilaksanakan pekan ini.',
                'isi' => "Kepada siswa kelas XII, harap memastikan seluruh administrasi pembayaran telah dilunasi sebelum rekap akhir semester.\n\nHubungi petugas keuangan jika ada ketidaksesuaian data.",
                'kategori' => 'Akademik',
                'prioritas' => 'normal',
                'target_audiens' => 'siswa',
                'status' => 'terbit',
                'is_pinned' => false,
                'tanggal_terbit' => Carbon::now()->subDay(),
            ],
            [
                'judul' => 'Pemeliharaan Sistem SIKELA',
                'ringkasan' => 'Sistem akan mengalami pemeliharaan singkat pada akhir pekan.',
                'isi' => "Akan dilakukan pemeliharaan sistem untuk peningkatan layanan. Selama pemeliharaan, akses dapat terganggu sementara.\n\nTerima kasih atas pengertiannya.",
                'kategori' => 'Sistem',
                'prioritas' => 'normal',
                'target_audiens' => 'semua',
                'status' => 'terbit',
                'is_pinned' => false,
                'tanggal_terbit' => Carbon::now()->subHours(6),
            ],
        ];

        foreach ($announcements as $item) {
            Pengumuman::updateOrCreate(
                ['judul' => $item['judul']],
                $item + [
                    'slug' => Pengumuman::makeUniqueSlug($item['judul']),
                    'created_by' => $admin?->id,
                    'updated_by' => $admin?->id,
                ]
            );
        }

        // Pesan kontak masuk (secukupnya)
        $messages = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso.wali@gmail.com',
                'phone' => '081234560001',
                'subject' => 'Konfirmasi pembayaran SPP',
                'message' => 'Selamat pagi, saya ingin mengonfirmasi apakah pembayaran SPP anak saya bulan Januari sudah tercatat.',
                'status' => 'baru',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Seeder',
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti.aminah.wali@gmail.com',
                'phone' => '081234560002',
                'subject' => 'Informasi rincian tunggakan',
                'message' => 'Mohon informasi rincian tunggakan pembayaran untuk anak saya. Terima kasih.',
                'status' => 'dibaca',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Seeder',
                'read_at' => Carbon::now()->subDay(),
            ],
            [
                'name' => 'Rina Wati',
                'email' => 'rina.wati.wali@gmail.com',
                'phone' => '081234560003',
                'subject' => 'Perbaikan data siswa',
                'message' => 'Nama wali pada data anak saya perlu diperbaiki. Bagaimana prosedurnya?',
                'status' => 'ditindaklanjuti',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Seeder',
                'read_at' => Carbon::now()->subDays(2),
                'handled_at' => Carbon::now()->subDay(),
                'admin_note' => 'Sudah dikonfirmasi ke admin data master.',
            ],
        ];

        foreach ($messages as $msg) {
            ContactMessage::firstOrCreate(
                ['email' => $msg['email'], 'subject' => $msg['subject']],
                $msg
            );
        }
    }
}
