<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\ChatbotLog;
use App\Services\ChatbotService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatbotController extends Controller
{
    public function __construct(private ChatbotService $chatbotService)
    {
    }

    public function getKnowledge()
    {
        return response()->json($this->chatbotService->getQuickQuestions(ChatbotService::TYPE_KEUANGAN));
    }

    public function storeLog(Request $request)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);
        $userMessage = trim($validated['message']);

        if ($this->containsProfanity($userMessage)) {
            $reply = 'Percakapan ini dihentikan karena pesan mengandung kata yang tidak pantas. Silakan hubungi Bendahara/TU sekolah untuk bantuan lebih lanjut.';
            try {
                ChatbotLog::create([
                    'user_id' => Auth::id(),
                    'bot_type' => ChatbotService::TYPE_KEUANGAN,
                    'pesan_user' => $userMessage,
                    'balasan_bot' => $reply,
                    'konteks' => 'pembayaran_siswa',
                    'status' => 'failed',
                    'waktu_respon' => 0,
                    'metadata' => ['reason' => 'profanity'],
                ]);
            } catch (\Throwable $e) {
                // jangan gagalkan respons chat
            }
            return response()->json([
                'reply' => $reply,
                'ended' => true,
                'handoff' => true,
            ]);
        }

        $result = $this->chatbotService->respond(ChatbotService::TYPE_KEUANGAN, $userMessage, Auth::user(), false);

        return response()->json([
            'reply' => $result['reply'],
            'ended' => false,
            'handoff' => $result['handoff'],
        ]);
    }

    private function containsProfanity(string $text): bool
    {
        $normalized = $this->normalize($text);
        $badWords = ['anjing','bangsat','babi','kontol','memek','tolol','goblok','bajingan','brengsek','tai'];
        foreach ($badWords as $badWord) {
            if (preg_match('/\b' . preg_quote($badWord, '/') . '\b/u', $normalized)) {
                return true;
            }
        }
        return false;
    }

<<<<<<< Updated upstream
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

=======
>>>>>>> Stashed changes
    private function normalize(string $text): string
    {
        $text = mb_strtolower($text);
        $text = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $text);
        return trim(preg_replace('/\s+/', ' ', (string) $text));
    }
}
