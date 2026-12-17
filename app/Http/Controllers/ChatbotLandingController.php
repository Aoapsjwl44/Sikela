<?php

namespace App\Http\Controllers;

use App\Models\ChatbotLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ChatbotLandingController extends Controller
{
    public function ask(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:300'],
        ]);

$pesan = mb_strtolower(trim($validated['message']));


$kataKasar = [
    'anjing', 'anjir', 'asu', 'bangsat', 'bajingan',
    'goblok', 'tolol', 'bego', 'brengsek', 'kampret',
    'kontol', 'memek', 'ngentot', 'jancok', 'sialan', 'babi',
];

// Kalau sudah kena ban, tolak pesan berikutnya juga.
if ($request->session()->get('landing_chatbot_banned', false)) {
    return response()->json([
        'matched' => false,
        'question' => null,
        'answer' => 'Chatbot tidak dapat digunakan karena sudah 3 kali menerima kata kasar.',
        'ended' => true,
    ]);
}

$adaKataKasar = false;

foreach ($kataKasar as $kata) {
    $pola = '/(?<!\p{L})' . preg_quote($kata, '/') . '(?!\p{L})/u';

    if (preg_match($pola, $pesan)) {
        $adaKataKasar = true;
        break;
    }
}

if ($adaKataKasar) {
    $jumlahPelanggaran = $request->session()->increment('landing_chatbot_rude_count');

    if ($jumlahPelanggaran >= 3) {
        $request->session()->put('landing_chatbot_banned', true);

        return response()->json([
            'matched' => false,
            'question' => null,
            'answer' => 'Chatbot dinonaktifkan karena sudah 3 kali menerima kata kasar.',
            'ended' => true,
        ]);
    }

    return response()->json([
        'matched' => false,
        'question' => null,
        'answer' => 'Mohon gunakan bahasa yang sopan. Jika menggunakan kata kasar 3 kali, chatbot akan dinonaktifkan.',
        'ended' => false,
    ]);
}

$faqs = $this->faqItems();
        

        $bestMatch = null;
        $highestScore = 0;

        foreach ($faqs as $faq) {
            $score = 0;

            foreach ($faq['keywords'] as $keyword) {
                $kw = mb_strtolower(trim($keyword));
                if ($kw !== '' && str_contains($pesan, $kw)) {
                    $score += mb_strlen($kw);
                }
            }

            if ($score > $highestScore) {
                $highestScore = $score;
                $bestMatch = $faq;
            }
        }

        $matched = $bestMatch !== null && $highestScore > 0;
        $jawaban = $matched
            ? $bestMatch['answer']
            : 'Maaf, kata kunci tersebut belum ada di daftar FAQ umum kami. Silakan pilih pertanyaan cepat atau hubungi layanan sekolah.';

        // Simpan log ke tabel chatbot_logs jika tabelnya sudah ada
        if (Schema::hasTable('chatbot_logs')) {
            $logData = [
                'pesan_user' => $validated['message'],
                'balasan_bot'    => $jawaban,
                'konteks' => 'landing_page',
            ];

            if (Schema::hasColumn('chatbot_logs', 'user_id')) {
                $logData['user_id'] = null;
            }

            ChatbotLog::create($logData);
        }

        return response()->json([
            'matched'  => $matched,
            'question' => $matched ? $bestMatch['question'] : null,
            'answer'   => $jawaban,
        ]);
    }

    public function faqItems(): array
    {
        return [
            [
                'question' => 'Bagaimana cara login ke sistem?',
                'keywords' => ['login', 'masuk', 'akun', 'password', 'sandi', 'lupa'],
                'answer'   => 'Masuk melalui halaman Login menggunakan email dan password yang sudah terdaftar. Jika belum punya akun atau lupa password, hubungi admin atau bagian TU.',
            ],
            [
                'question' => 'Bagaimana cara cek tagihan & pembayaran?',
                'keywords' => ['tagihan', 'bayar', 'spp', 'pembayaran', 'tunggakan'],
                'answer'   => 'Login ke akun siswa terlebih dahulu, lalu buka menu Tagihan untuk melihat rincian tagihan dan mengikuti alur pembayaran yang tersedia.',
            ],
            [
                'question' => 'Di mana melihat pengumuman terbaru?',
                'keywords' => ['pengumuman', 'info', 'informasi', 'jadwal', 'kegiatan'],
                'answer'   => 'Informasi dan pengumuman resmi dapat diakses melalui menu Pengumuman setelah masuk ke akun atau bagian informasi resmi sekolah.',
            ],
            [
                'question' => 'Bagaimana cara menghubungi kontak bantuan?',
                'keywords' => ['kontak', 'bantuan', 'wa', 'whatsapp', 'admin', 'cs'],
                'answer'   => 'Silakan gunakan informasi kontak resmi atau layanan pesan bantuan yang tersedia di bagian kontak pada halaman ini.',
            ],
        ];
    }
}