<?php

namespace App\Services;

use App\Models\ChatbotKnowledge;
use App\Models\ChatbotLog;
use App\Models\PengaturanChatbotUmum;
use App\Models\Siswa;
use App\Models\TransaksiSpp;
use Illuminate\Support\Facades\Log;

class ChatbotService
{
    public const TYPE_UMUM = 'umum';
    public const TYPE_KEUANGAN = 'keuangan';

    public function getConfig(string $botType): ?PengaturanChatbotUmum
    {
        try {
            return PengaturanChatbotUmum::where('jenis_bot', $botType)->first();
        } catch (\Throwable $e) {
            Log::warning('Chatbot config load failed', ['bot_type' => $botType, 'error' => $e->getMessage()]);
            return null;
        }
    }

    public function respond(string $botType, string $message, $user = null, bool $simulate = false): array
    {
        $started = microtime(true);
        $message = trim($message);
        $config = $this->getConfig($botType);

        $fallback = $config->pesan_fallback
            ?? ($botType === self::TYPE_KEUANGAN
                ? 'Maaf, pertanyaan keuangan tersebut belum bisa dijawab otomatis. Silakan hubungi Bendahara/TU.'
                : 'Maaf, informasi tersebut belum tersedia. Silakan hubungi petugas sekolah.');
        $redirect = $config->pesan_pengalihan
            ?? ($botType === self::TYPE_KEUANGAN
                ? 'Silakan hubungi Bendahara/TU sekolah untuk bantuan lebih lanjut.'
                : 'Silakan hubungi Tata Usaha sekolah untuk bantuan lebih lanjut.');

        if ($config && !$config->status_aktif && !$simulate) {
            $reply = ($botType === self::TYPE_KEUANGAN ? 'Layanan chatbot keuangan sedang nonaktif sementara. ' : 'Layanan chatbot umum sedang nonaktif sementara. ') . $redirect;
            return $this->finalize($botType, $message, $reply, 'fallback', true, $user, $started, $simulate, ['reason' => 'inactive']);
        }

        if ($message === '') {
            $reply = $fallback . ' ' . $redirect;
            return $this->finalize($botType, $message, $reply, 'fallback', true, $user, $started, $simulate, ['reason' => 'empty']);
        }

        // Jawaban berbasis data nyata untuk keuangan (aman, hanya untuk user login + siswa terkait)
        if ($botType === self::TYPE_KEUANGAN) {
            $finance = $this->answerFinanceFromData($message, $user);
            if ($finance !== null) {
                return $this->finalize($botType, $message, $finance['reply'], $finance['status'], $finance['handoff'], $user, $started, $simulate, ['source' => 'finance_data']);
            }
        }

        // Jawaban berbasis knowledge/FAQ
        $knowledgeAnswer = $this->answerFromKnowledge($botType, $message);
        if ($knowledgeAnswer !== null) {
            return $this->finalize($botType, $message, $knowledgeAnswer, 'answered', false, $user, $started, $simulate, ['source' => 'knowledge']);
        }

        $reply = $fallback . ' ' . $redirect;
        return $this->finalize($botType, $message, $reply, 'fallback', true, $user, $started, $simulate, ['source' => 'fallback']);
    }

    public function getQuickQuestions(string $botType): array
    {
        $defaults = $botType === self::TYPE_KEUANGAN
            ? [
                ['id' => 'q-tagihan', 'pertanyaan' => 'Berapa tagihan SPP saya bulan ini?'],
                ['id' => 'q-status', 'pertanyaan' => 'Bagaimana status pembayaran terakhir saya?'],
                ['id' => 'q-riwayat', 'pertanyaan' => 'Tampilkan riwayat pembayaran saya.'],
            ]
            : [
                ['id' => 'q-umum-1', 'pertanyaan' => 'Apa itu SIKELA?'],
                ['id' => 'q-umum-2', 'pertanyaan' => 'Bagaimana cara menghubungi sekolah?'],
                ['id' => 'q-umum-3', 'pertanyaan' => 'Bagaimana alur layanan/pengajuan di aplikasi?'],
            ];

        try {
            $rows = ChatbotKnowledge::query()
                ->active()
                ->forBot($botType)
                ->orderByDesc('prioritas')
                ->orderByDesc('id')
                ->limit(6)
                ->get(['id', 'pertanyaaan', 'pertanyaan']);

            if ($rows->count() > 0) {
                return $rows->map(function ($r) {
                    return [
                        'id' => $r->id,
                        'pertanyaan' => (string) ($r->pertanyaaan ?? $r->pertanyaan ?? ''),
                    ];
                })->values()->all();
            }
        } catch (\Throwable $e) {
            Log::warning('Chatbot quick questions failed', ['bot_type' => $botType, 'error' => $e->getMessage()]);
        }

        return $defaults;
    }

    private function answerFromKnowledge(string $botType, string $message): ?string
    {
        try {
            $items = ChatbotKnowledge::query()
                ->active()
                ->forBot($botType)
                ->orderByDesc('prioritas')
                ->orderByDesc('id')
                ->get(['pertanyaaan', 'kata_kunci', 'jawaban']);
        } catch (\Throwable $e) {
            Log::warning('Chatbot knowledge query failed', ['bot_type' => $botType, 'error' => $e->getMessage()]);
            $items = collect();
        }

        if ($items->isEmpty()) {
            return null;
        }

        $normalized = $this->normalize($message);
        $tokens = $this->expandTokens(array_values(array_filter(explode(' ', $normalized))));
        $bestScore = 0;
        $bestAnswer = null;
        $ambiguous = false;

        foreach ($items as $item) {
            $keywords = collect(explode(',', (string) $item->kata_kunci))
                ->map(fn ($k) => $this->normalize($k))
                ->filter()
                ->flatMap(fn ($k) => array_merge([$k], explode(' ', $k)))
                ->filter(fn ($k) => strlen($k) >= 3)
                ->unique()
                ->values();

            $score = 0;
            foreach ($keywords as $keyword) {
                if (str_contains($normalized, $keyword)) {
                    $score += str_contains($keyword, ' ') ? 3 : 2;
                } elseif (in_array($keyword, $tokens, true)) {
                    $score += 1;
                }
            }

            // bonus kecocokan pertanyaan
            $q = $this->normalize((string) ($item->pertanyaaan ?? ''));
            if ($q !== '') {
                foreach (array_filter(explode(' ', $q)) as $qt) {
                    if (strlen($qt) >= 4 && in_array($qt, $tokens, true)) $score += 1;
                }
            }

            if ($score > $bestScore) {
                $bestScore = $score;
                $bestAnswer = (string) $item->jawaban;
                $ambiguous = false;
            } elseif ($score > 0 && $score === $bestScore && $bestAnswer !== (string) $item->jawaban) {
                $ambiguous = true;
            }
        }

        return ($bestScore >= 2 && !$ambiguous) ? $bestAnswer : null;
    }

    private function answerFinanceFromData(string $message, $user): ?array
    {
        $text = $this->normalize($message);
        $asksTagihan = $this->containsAny($text, ['tagihan', 'spp', 'tunggakan', 'belum bayar', 'bulan ini']);
        $asksStatus = $this->containsAny($text, ['status pembayaran', 'status', 'verifikasi', 'terakhir', 'lunas', 'ditolak']);
        $asksRiwayat = $this->containsAny($text, ['riwayat', 'history', 'transaksi', 'daftar pembayaran']);

        if (!$asksTagihan && !$asksStatus && !$asksRiwayat) {
            return null;
        }

        if (!$user) {
            return [
                'reply' => 'Untuk melihat data tagihan/riwayat pribadi, silakan masuk terlebih dahulu. Jika butuh bantuan umum, hubungi Bendahara/TU sekolah.',
                'status' => 'fallback',
                'handoff' => true,
            ];
        }

        $siswa = Siswa::with(['tingkat', 'kelas', 'tahunAjaran'])->where('user_id', $user->id)->first();
        if (!$siswa) {
            return [
                'reply' => 'Akun Anda belum terhubung dengan data siswa, sehingga data tagihan pribadi tidak dapat ditampilkan. Silakan hubungi admin/TU sekolah.',
                'status' => 'fallback',
                'handoff' => true,
            ];
        }

        if ($asksRiwayat) {
            $rows = TransaksiSpp::where('siswa_id', $siswa->id)->orderByDesc('tanggal_bayar')->orderByDesc('id')->limit(5)->get();
            if ($rows->isEmpty()) {
                return ['reply' => 'Belum ada riwayat transaksi SPP yang tercatat untuk akun Anda.', 'status' => 'answered', 'handoff' => false];
            }
            $lines = $rows->map(function ($t) {
                $tgl = optional($t->tanggal_bayar)->format('d M Y') ?? '-';
                $nominal = 'Rp ' . number_format((float) $t->nominal_bayar, 0, ',', '.');
                $status = $t->status ?? 'lunas';
                $bulan = $t->bulan_saat_bayar ?? '-';
                return "- {$bulan} ({$tgl}): {$nominal} [{$status}]";
            })->implode("\n");
            return ['reply' => "Riwayat pembayaran terakhir Anda:\n{$lines}", 'status' => 'answered', 'handoff' => false];
        }

        if ($asksStatus && !$asksTagihan) {
            $last = TransaksiSpp::where('siswa_id', $siswa->id)->orderByDesc('tanggal_bayar')->orderByDesc('id')->first();
            if (!$last) {
                return ['reply' => 'Belum ada transaksi pembayaran yang tercatat untuk akun Anda.', 'status' => 'answered', 'handoff' => false];
            }
            $tgl = optional($last->tanggal_bayar)->format('d M Y H:i') ?? '-';
            $nominal = 'Rp ' . number_format((float) $last->nominal_bayar, 0, ',', '.');
            $status = $last->status ?? 'lunas';
            $bulan = $last->bulan_saat_bayar ?? '-';
            return ['reply' => "Status pembayaran terakhir Anda: {$status} untuk bulan {$bulan}, nominal {$nominal}, tanggal {$tgl}.", 'status' => 'answered', 'handoff' => false];
        }

        // Tagihan / tunggakan
        $bulanList = ['januari','februari','maret','april','mei','juni','juli','agustus','september','oktober','november','desember'];
        $currentMonth = $bulanList[now()->month - 1] ?? null;
        $nominalSpp = (float) ($siswa->tingkat->nominal_spp ?? 0);
        $paidMonths = TransaksiSpp::where('siswa_id', $siswa->id)
            ->whereIn('status', ['lunas', 'menunggu_verifikasi'])
            ->pluck('bulan_saat_bayar')
            ->map(fn ($b) => strtolower((string) $b))
            ->unique()
            ->values()
            ->all();
        $unpaid = array_values(array_filter($bulanList, fn ($b) => !in_array($b, $paidMonths, true)));

        if ($currentMonth) {
            $currentPaid = in_array($currentMonth, $paidMonths, true);
            $currentText = $currentPaid
                ? "Untuk bulan ini ({$currentMonth}), sudah ada transaksi tercatat (lunas/menunggu verifikasi)."
                : "Untuk bulan ini ({$currentMonth}), belum ada transaksi lunas/menunggu verifikasi yang tercatat.";
        } else {
            $currentText = 'Bulan berjalan tidak dapat ditentukan.';
        }

        if (count($unpaid) === 0) {
            return ['reply' => $currentText . ' Tidak ada indikasi tunggakan bulanan berdasarkan data transaksi yang tercatat.', 'status' => 'answered', 'handoff' => false];
        }

        $show = array_slice($unpaid, 0, 6);
        $lebih = count($unpaid) > 6 ? ' (dan ' . (count($unpaid) - 6) . ' bulan lainnya)' : '';
        $nominalText = $nominalSpp > 0 ? ' Nominal acuan SPP: Rp ' . number_format($nominalSpp, 0, ',', '.') . ' per bulan.' : ' Nominal acuan SPP belum tersedia pada data tingkat kelas.';
        return [
            'reply' => $currentText . " Indikasi bulan belum tercatat lunas: " . implode(', ', $show) . $lebih . '.' . $nominalText,
            'status' => 'answered',
            'handoff' => false,
        ];
    }

    private function finalize(string $botType, string $message, string $reply, string $status, bool $handoff, $user, float $started, bool $simulate, array $metadata = []): array
    {
        $ms = (int) round((microtime(true) - $started) * 1000);
        if (!$simulate) {
            $this->log($botType, $message, $reply, $status, $ms, $user, $metadata);
        }
        return [
            'reply' => $reply,
            'status' => $status,
            'handoff' => $handoff,
            'bot_type' => $botType,
            'response_ms' => $ms,
        ];
    }

    private function log(string $botType, string $message, string $reply, string $status, int $ms, $user, array $metadata = []): void
    {
        try {
            ChatbotLog::create([
                'user_id' => $user?->id,
                'bot_type' => $botType,
                'pesan_user' => $message,
                'balasan_bot' => $reply,
                'konteks' => $botType === self::TYPE_KEUANGAN ? 'pembayaran_siswa' : 'informasi_umum',
                'status' => $status,
                'waktu_respon' => $ms,
                'metadata' => $metadata ?: null,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Chatbot log save failed', ['error' => $e->getMessage()]);
        }
    }

    private function containsAny(string $text, array $needles): bool
    {
        foreach ($needles as $n) {
            if ($n !== '' && str_contains($text, $n)) return true;
        }
        return false;
    }

    private function normalize(string $text): string
    {
        $text = mb_strtolower($text);
        $text = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $text);
        return trim(preg_replace('/\s+/', ' ', (string) $text));
    }

    private function expandTokens(array $tokens): array
    {
        $aliases = [
            'bayar' => ['bayar','pembayaran','tagihan','spp','lunas'],
            'tagihan' => ['tagihan','tunggakan','spp','pembayaran'],
            'spp' => ['spp','tagihan','pembayaran'],
            'status' => ['status','cek','verifikasi','konfirmasi'],
            'riwayat' => ['riwayat','history','transaksi','daftar'],
            'pengumuman' => ['pengumuman','informasi','berita'],
        ];
        $out = [];
        foreach ($tokens as $token) {
            $out[] = $token;
            foreach ($aliases[$token] ?? [] as $a) $out[] = $a;
        }
        return array_values(array_unique($out));
    }
}
