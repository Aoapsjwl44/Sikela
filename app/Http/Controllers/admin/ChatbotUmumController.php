<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\PengaturanChatbotUmum;
use App\Models\ChatbotKnowledge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ChatbotUmumController extends Controller
{
    public function index()
    {
        // Mengambil atau membuat data konfigurasi default khusus Informasi Umum
        $config = PengaturanChatbotUmum::firstOrCreate(
            ['jenis_bot' => 'umum'],
            [
                'nama_bot' => 'SIKELA Asisten Sekolah',
                'deskripsi' => 'Membantu informasi profil sekolah, tahun ajaran, dan panduan SIKELA.',
                'pesan_sambutan' => 'Halo! Saya Asisten Informasi Umum SIKELA. Ada yang ingin ditanyakan tentang sekolah atau cara penggunaan aplikasi?',
                'pesan_fallback' => 'Maaf, informasi tersebut belum tersedia di basis pengetahuan kami. Silakan hubungi Tata Usaha sekolah.',
                'pesan_pengalihan' => 'Hubungi Tata Usaha Sekolah di (021) 555-0192 atau loket administrasi.',
                'maks_panjang_jawaban' => 450,
                'status_aktif' => true,
            ]
        );

        $kbCount = 0;
        if (Schema::hasTable('chatbot_knowledge')) {
            $kbCount = ChatbotKnowledge::where('active', true)->count();
        }
        $faqCount = 3; // Sesuaikan dengan data FAQ Anda

        return view('pages.admin.chatbot_umum.index', compact('config', 'faqCount', 'kbCount'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_bot' => 'required|string|max:255',
            'deskripsi' => 'required|string|max:500',
            'pesan_sambutan' => 'required|string|max:1000',
            'pesan_fallback' => 'required|string|max:1000',
            'pesan_pengalihan' => 'required|string|max:500',
            'maks_panjang_jawaban' => 'required|integer|min:100|max:1500',
            'status_aktif' => 'required|boolean',
        ]);

        $config = PengaturanChatbotUmum::where('jenis_bot', 'umum')->firstOrFail();
        $config->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan Chatbot Informasi Umum berhasil disimpan.',
            'updated_at' => $config->updated_at->translatedFormat('d M Y, H:i'),
        ]);
    }

    public function toggleStatus()
    {
        $config = PengaturanChatbotUmum::where('jenis_bot', 'umum')->firstOrFail();
        $config->status_aktif = !$config->status_aktif;
        $config->save();

        return response()->json([
            'success' => true,
            'active' => $config->status_aktif,
            'message' => $config->status_aktif 
                ? 'Chatbot Informasi Umum berhasil diaktifkan.' 
                : 'Chatbot Informasi Umum berhasil dinonaktifkan.',
        ]);
    }
}