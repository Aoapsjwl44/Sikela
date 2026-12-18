<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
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

        return view('welcome', compact('schoolData', 'programs'));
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
        // Validasi input dari form
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'contact' => 'required|string|max:100',
            'message' => 'required|string|max:1000',
        ]);

        // Simpan pesan ke tabel contact_messages
        ContactMessage::create($validated);

        return redirect()
            ->to(route('landing.home') . '#kontak')
            ->with('contact_success', 'Terima kasih! Pesan Anda telah diterima oleh sekretariat sekolah.');
    }
}