<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingController extends Controller
{
    public static function defaults(): array
    {
        return [
            'site_name' => 'SIKELA',
            'site_tagline' => 'Sistem Informasi Keuangan Sekolah',
            'hero_title' => 'Kelola Keuangan Sekolah Lebih Tertib dan Transparan',
            'hero_description' => 'SIKELA membantu sekolah mengelola data siswa, tagihan, pembayaran, laporan, dan komunikasi dalam satu sistem yang rapi.',
            'hero_cta_label' => 'Masuk',
            'hero_cta_url' => '/login',
            'hero_secondary_label' => 'Hubungi Kami',
            'hero_secondary_url' => '/kontak',
            'about_title' => 'Tentang SIKELA',
            'about_description' => 'SIKELA dirancang untuk mendukung pengelolaan administrasi dan keuangan sekolah secara terstruktur.',
            'feature_1_title' => 'Data Master',
            'feature_1_desc' => 'Kelola data siswa, guru, kelas, dan tahun ajaran.',
            'feature_2_title' => 'Pembayaran SPP',
            'feature_2_desc' => 'Pantau tagihan dan transaksi pembayaran dengan jelas.',
            'feature_3_title' => 'Laporan',
            'feature_3_desc' => 'Hasilkan laporan keuangan dan tunggakan yang siap diekspor.',
            'feature_4_title' => 'Notifikasi',
            'feature_4_desc' => 'Sampaikan pengumuman dan informasi penting kepada pengguna.',
            'footer_note' => '© ' . date('Y') . ' SIKELA. Seluruh hak cipta dilindungi.',
        ];
    }

    public function home(): View
    {
        $settings = SiteSetting::getMany(self::defaults());
        if (view()->exists('landing.home')) {
            return view('landing.home', compact('settings'));
        }

        return view('welcome', compact('settings'));
    }

    public function contact(): View
    {
        $settings = SiteSetting::getMany(self::defaults());
        if (view()->exists('landing.contact')) {
            return view('landing.contact', compact('settings'));
        }

        return view('welcome', compact('settings'));
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'subject' => $validated['subject'] ?? null,
            'message' => $validated['message'],
            'status' => 'baru',
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 500),
        ]);

        return back()->with('success', 'Pesan Anda berhasil dikirim.');
    }
}
