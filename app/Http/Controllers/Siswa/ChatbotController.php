<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ChatbotKnowledge;
use App\Models\ChatbotLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    private const DEFAULT_KNOWLEDGE = [
        [
            'id' => 'tagihan',
            'pertanyaan' => 'Bagaimana cara melihat tagihan SPP?',
            'kata_kunci' => 'tagihan, spp, bayar, pembayaran, nominal',
            'jawaban' => 'Kamu bisa membuka menu Tagihan atau klik tombol Bayar Tagihan di Dashboard untuk melihat tagihan SPP.',
        ],
        [
            'id' => 'verifikasi',
            'pertanyaan' => 'Kenapa pembayaran saya masih menunggu verifikasi?',
            'kata_kunci' => 'verifikasi, menunggu, pembayaran, transaksi, bendahara',
            'jawaban' => 'Status Menunggu Verifikasi berarti pembayaranmu sedang diperiksa bendahara. Kamu bisa memantau statusnya di halaman Riwayat Pembayaran.',
        ],
        [
            'id' => 'pengajuan-surat',
            'pertanyaan' => 'Bagaimana cara mengajukan surat?',
            'kata_kunci' => 'surat, pengajuan, layanan, administrasi',
            'jawaban' => 'Buka menu Layanan lalu pilih Pengajuan untuk mengajukan surat. Status pengajuan bisa dipantau melalui menu Status Layanan.',
        ],
        [
            'id' => 'riwayat',
            'pertanyaan' => 'Bagaimana cara melihat riwayat pembayaran?',
            'kata_kunci' => 'riwayat, pembayaran, transaksi, lunas',
            'jawaban' => 'Buka menu Riwayat Pembayaran atau klik Lihat Semua pada bagian Riwayat Pembayaran di Dashboard.',
        ],
    ];

    // Mengambil data pengetahuan untuk tombol FAQ cepat di chatbot
    public function getKnowledge()
    {
        $defaultQuestions = collect(self::DEFAULT_KNOWLEDGE)
            ->map(fn (array $item) => [
                'id' => $item['id'],
                'pertanyaan' => $item['pertanyaan'],
            ]);

        try {
            $questions = ChatbotKnowledge::query()
                ->selectRaw('id, pertanyaaan as pertanyaan')
                ->get();

            if ($questions->isNotEmpty()) {
                return response()->json($questions);
            }
        } catch (\Throwable $exception) {
            Log::warning('Chatbot knowledge could not be loaded.', [
                'error' => $exception->getMessage(),
            ]);
        }

        return response()->json($defaultQuestions);
    }

    // Menerima pesan, mencari jawaban, dan menyimpan ke tabel chatbot_logs
    public function storeLog(Request $request)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);
        $userMessage = trim($validated['message']);

        if ($this->containsProfanity($userMessage)) {
            $botReply = 'Percakapan ini dihentikan karena pesan mengandung kata yang tidak pantas. Kamu bisa menghubungi Bendahara melalui WhatsApp untuk bantuan lebih lanjut.';

            $this->saveChatLog($userMessage, $botReply);

            return response()->json([
                'reply' => $botReply,
                'ended' => true,
                'handoff' => true,
            ]);
        }

        try {
            $knowledge = ChatbotKnowledge::query()
                ->selectRaw('pertanyaaan as pertanyaan, kata_kunci, jawaban')
                ->get()
                ->map(fn ($item) => [
                    'pertanyaan' => (string) ($item->pertanyaan ?? $item->pertanyaaan ?? ''),
                    'kata_kunci' => (string) ($item->kata_kunci ?? ''),
                    'jawaban' => (string) ($item->jawaban ?? ''),
                ])
                ->all();
        } catch (\Throwable $exception) {
            Log::warning('Chatbot knowledge could not be used for a reply.', [
                'error' => $exception->getMessage(),
            ]);
            $knowledge = [];
        }

        $knowledge = $knowledge ?: self::DEFAULT_KNOWLEDGE;
        $matchedAnswer = $this->findAnswer($userMessage, $knowledge);
        $needsHandoff = $matchedAnswer === null;
        $botReply = $matchedAnswer
            ?? 'Pertanyaanmu belum ada dalam konteks layanan chatbot ini. Silakan hubungi Bendahara melalui WhatsApp untuk bantuan lebih lanjut.';

        // Simpan riwayat chat ke tabel chatbot_logs
        $this->saveChatLog($userMessage, $botReply);

        return response()->json([
            'reply' => $botReply,
            'ended' => false,
            'handoff' => $needsHandoff,
        ]);
    }

    private function saveChatLog(string $message, string $reply): void
    {
        try {
            ChatbotLog::create([
                'user_id' => Auth::id(),
                'konteks' => 'pembayaran_siswa',
                'pesan_user' => $message,
                'balasan_bot' => $reply,
            ]);
        } catch (\Throwable $exception) {
            Log::warning('Chatbot log could not be saved.', [
                'message' => $message,
                'error' => $exception->getMessage(),
            ]);
        }
    }

    private function containsProfanity(string $message): bool
    {
        $normalized = $this->normalize($message);
        $profanities = [
            'anjing',
            'bangsat',
            'bajingan',
            'babi',
            'brengsek',
            'kontol',
            'memek',
            'ngentot',
            'tolol',
            'goblok',
            'bodoh',
            'idiot',
            'fuck',
            'shit',
            'bitch',
            'bastard',
        ];

        foreach ($profanities as $word) {
            if (preg_match('/(^|\s)' . preg_quote($word, '/') . '($|\s)/', $normalized)) {
                return true;
            }
        }

        return false;
    }

    private function findAnswer(string $message, array $knowledge): ?string
    {
        $normalizedMessage = $this->normalize($message);
        $contextRules = [
            'tagihan' => ['tagihan', 'spp', 'nominal', 'tunggakan', 'berapa bayar', 'jumlah bayar'],
            'verifikasi' => ['verifikasi', 'dicek', 'diperiksa', 'konfirmasi', 'validasi', 'belum proses'],
            'pengajuan-surat' => ['surat', 'pengajuan', 'ajukan', 'keterangan aktif', 'administrasi'],
            'riwayat' => ['riwayat', 'history', 'transaksi lama', 'pembayaran sebelumnya', 'status pembayaran'],
        ];

        foreach ($contextRules as $context => $phrases) {
            foreach ($phrases as $phrase) {
                if (str_contains($normalizedMessage, $this->normalize($phrase))) {
                    foreach ($knowledge as $item) {
                        $itemQuestion = $this->normalize($item['pertanyaan']);
                        if (str_contains($itemQuestion, $context)
                            || ($context === 'pengajuan-surat' && str_contains($itemQuestion, 'surat'))
                            || ($context === 'tagihan' && str_contains($itemQuestion, 'tagihan'))
                            || ($context === 'verifikasi' && str_contains($itemQuestion, 'verifikasi'))
                            || ($context === 'riwayat' && str_contains($itemQuestion, 'riwayat'))) {
                            return $item['jawaban'];
                        }

                        $itemKeywords = $this->normalize($item['kata_kunci'] ?? '');
                        if (str_contains($itemKeywords, $context)
                            || ($context === 'tagihan' && str_contains($itemKeywords, 'spp'))
                            || ($context === 'pengajuan-surat' && str_contains($itemKeywords, 'surat'))
                            || ($context === 'riwayat' && str_contains($itemKeywords, 'riwayat'))) {
                            return $item['jawaban'];
                        }
                    }
                }
            }
        }

        $messageTokens = explode(' ', $normalizedMessage);

        if (in_array('assalamualaikum', $messageTokens, true)
            || str_contains(' ' . $normalizedMessage . ' ', ' assalamu alaikum ')) {
            return 'Waalaikumsalam! Ada yang bisa saya bantu seputar tagihan atau layanan keuangan sekolah?';
        }

        if (array_intersect(['halo', 'hai', 'hi', 'hello'], $messageTokens)) {
            return 'Halo! Ada yang bisa saya bantu seputar tagihan atau layanan keuangan sekolah?';
        }

        $messageTokens = $this->expandTokens($this->tokens($normalizedMessage));
        $bestScore = 0;
        $bestAnswer = null;
        $isAmbiguous = false;

        foreach ($knowledge as $item) {
            $question = $this->normalize($item['pertanyaan']);
            if ($question === $normalizedMessage) {
                return $item['jawaban'];
            }

            $keywordTokens = $this->expandTokens(
                $this->tokens($this->normalize($item['kata_kunci'] ?? '') . ' ' . $question)
            );
            $score = 0;

            foreach ($keywordTokens as $token) {
                if (in_array($token, $messageTokens, true)) {
                    $score += 2;
                }
            }

            if ($score > $bestScore) {
                $bestScore = $score;
                $bestAnswer = $item['jawaban'];
                $isAmbiguous = false;
            } elseif ($score > 0 && $score === $bestScore && $item['jawaban'] !== $bestAnswer) {
                $isAmbiguous = true;
            }
        }

        return $bestScore >= 2 && !$isAmbiguous ? $bestAnswer : null;
    }

    private function normalize(string $text): string
    {
        $text = mb_strtolower($text);
        $text = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $text);

        return trim(preg_replace('/\s+/', ' ', $text));
    }

    private function expandTokens(array $tokens): array
    {
        $aliases = [
            'bayar' => ['bayar', 'bayaran', 'pembayaran', 'melunasi', 'lunas', 'tagihan'],
            'pembayaran' => ['bayar', 'bayaran', 'pembayaran', 'tagihan', 'transaksi'],
            'tagihan' => ['tagihan', 'tunggakan', 'spp', 'pembayaran'],
            'spp' => ['spp', 'tagihan', 'pembayaran'],
            'verifikasi' => ['verifikasi', 'dicek', 'diperiksa', 'konfirmasi', 'validasi'],
            'menunggu' => ['menunggu', 'belum', 'proses', 'pending'],
            'cek' => ['cek', 'lihat', 'tampilkan', 'cekstatus', 'status'],
            'lihat' => ['cek', 'lihat', 'buka', 'tampilkan', 'mana'],
            'riwayat' => ['riwayat', 'history', 'transaksi', 'pembayaran', 'lunas'],
            'surat' => ['surat', 'dokumen', 'keterangan', 'administrasi'],
            'pengajuan' => ['pengajuan', 'ajukan', 'ajukanlah', 'mengajukan', 'minta', 'permohonan'],
            'layanan' => ['layanan', 'administrasi', 'pengajuan', 'surat'],
            'proses' => ['proses', 'diproses', 'menunggu', 'pending'],
        ];

        $expanded = [];
        foreach ($tokens as $token) {
            $expanded[] = $token;
            foreach ($aliases as $key => $values) {
                if (in_array($token, $values, true)) {
                    $expanded = array_merge($expanded, $aliases[$key]);
                }
            }
        }

        return array_values(array_unique($expanded));
    }

    private function tokens(string $text): array
    {
        $stopWords = [
            'apa', 'apakah', 'bagaimana', 'berapa', 'bisa', 'buat', 'dan',
            'dari', 'di', 'dong', 'ini', 'itu', 'ke', 'kenapa', 'kok',
            'mau', 'mengapa', 'masih', 'nya', 'pada', 'saya', 'sih',
            'tolong', 'untuk', 'yang',
        ];

        return array_values(array_diff(
            array_unique(explode(' ', $text)),
            $stopWords,
            ['']
        ));
    }
}