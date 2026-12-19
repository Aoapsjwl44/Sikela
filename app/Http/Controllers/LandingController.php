<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    /**
     * Menampilkan halaman utama profil sekolah.
     */
    public function index()
    {
        // Data profil sekolah yang dikirim ke Blade view
        $schoolData = [
            'name'          => 'SMKS Nurul Islam Cianjur',
            'npsn'          => '20203728',
            'accreditation' => 'Terakreditasi A (Unggul)',
            'address'       => 'Jl. Raya Cianjur–Bandung Km. 09, Selajambe, Kecamatan Sukaluyu, Kabupaten Cianjur, Jawa Barat.',
            'phone'         => '(022) 8765-4321 / 0812-3456-7890',
            'email'         => 'info@smaknis.sch.id',
            'hours'         => 'Senin – Jumat: 07.00 – 15.30 WIB',
        ];

        // Daftar program belajar & pembinaan
        $programs = [
            [
                'icon'        => 'code-2',
                'title'       => 'PPLG (Pengembangan Perangkat Lunak & Gim)',
                'description' => 'Kurikulum berbasis project untuk pengembangan aplikasi, website, dan gim, serta pengenalan teknologi AI dan IoT.',
            ],
            [
                'icon'        => 'network',
                'title'       => 'TJKT (Teknik Jaringan Komputer & Telekomunikasi)',
                'description' => 'Pembelajaran tentang jaringan komputer, keamanan siber, dan pengelolaan sistem telekomunikasi, termasuk praktik langsung di laboratorium.',
            ],
            [
                'icon'        => 'wrench',
                'title'       => 'TO (Teknik Otomotif)',
                'description' => 'Program pembelajaran otomotif yang mencakup perawatan kendaraan, diagnostik, dan teknologi kendaraan listrik, dengan kesempatan mengikuti kompetisi otomotif tingkat nasional.',
            ],
            [
                'icon'        => 'palette',
                'title'       => 'DKV (Desain Komunikasi Visual)',
                'description' => 'Kurikulum kreatif yang menggabungkan seni, desain grafis, dan multimedia, dengan fokus pada pengembangan portofolio dan partisipasi dalam lomba desain tingkat nasional.',
            ],
            [
                'icon'        => 'calculator',
                'title'       => 'AKL (Akuntansi & Keuangan Lembaga)',
                'description' => 'Program pembelajaran akuntansi dan keuangan yang mencakup pelaporan keuangan, perpajakan, dan manajemen keuangan lembaga, dengan kesempatan mengikuti kompetisi akuntansi tingkat nasional.',
            ],
            [
                'icon'        => 'briefcase',
                'title'       => 'MPLB (Manajemen Perkantoran & Layanan Bisnis)',
                'description' => 'Program pembelajaran manajemen perkantoran dan layanan bisnis yang mencakup administrasi, komunikasi, dan pengelolaan layanan bisnis, dengan kesempatan mengikuti kompetisi manajemen tingkat nasional.',
            ],
        ];

        // Konten landing page dari pengaturan admin (sumber sama dengan form admin).
        $landing = SiteSetting::getMany([
            'site_name' => '',
            'site_tagline' => '',
            'hero_title' => '',
            'hero_description' => '',
            'hero_cta_label' => '',
            'hero_cta_url' => '',
            'hero_secondary_label' => '',
            'hero_secondary_url' => '',
            'about_title' => '',
            'about_description' => '',
            'feature_1_title' => '',
            'feature_1_desc' => '',
            'feature_2_title' => '',
            'feature_2_desc' => '',
            'feature_3_title' => '',
            'feature_3_desc' => '',
            'feature_4_title' => '',
            'feature_4_desc' => '',
            'footer_note' => '',
        ]);

        // Informasi kontak dari pengaturan admin (sumber sama dengan menu Kontak admin).
        $contactSettings = SiteSetting::getMany([
            'contact_email' => '',
            'contact_phone' => '',
            'contact_whatsapp' => '',
            'contact_address' => '',
            'contact_hours' => '',
            'contact_map_url' => '',
        ]);


        // Petakan 4 fitur dari admin ke 4 kartu program pertama (layout tetap sama).
        for ($i = 1; $i <= 4; $i++) {
            $idx = $i - 1;
            if (isset($programs[$idx])) {
                if (!empty($landing['feature_' . $i . '_title'])) {
                    $programs[$idx]['title'] = $landing['feature_' . $i . '_title'];
                }
                if (!empty($landing['feature_' . $i . '_desc'])) {
                    $programs[$idx]['description'] = $landing['feature_' . $i . '_desc'];
                }
            }
        }

        return view('welcome', compact('schoolData', 'programs', 'landing', 'contactSettings'));
    }

    /**
     * Method home() untuk route landing.home (/).
     */
    public function home()
    {
        return $this->index();
    }

    /**
     * Method contact() untuk route contact (/kontak).
     */
    public function contact()
    {
        return $this->index();
    }

    /**
     * Menyimpan pesan dari form Hubungi Kami ke database.
     */
    public function storeContact(Request $request)
    {
        // Validasi input dari form (selaras dengan kolom contact_messages & form publik).
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'baru',
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
        ]);

        return redirect()
            ->to(route('landing.home') . '#kontak')
            ->with('contact_success', 'Terima kasih! Pesan Anda telah diterima oleh sekretariat sekolah.');
    }
}