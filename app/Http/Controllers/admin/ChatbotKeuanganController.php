<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\ChatbotKnowledge;
use App\Models\ChatbotLog;
use App\Models\PengaturanChatbotUmum;
use App\Services\ActivityLogService;
use App\Services\ChatbotService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ChatbotKeuanganController extends Controller
{
    public function __construct(private ChatbotService $chatbotService) {}

    public function index()
    {
        $config = PengaturanChatbotUmum::firstOrCreate(
            ['jenis_bot' => 'keuangan'],
            [
                'nama_bot' => 'SIKELA Asisten Keuangan',
                'deskripsi' => 'Membantu siswa/ortu terkait tagihan SPP, status pembayaran, dan riwayat transaksi.',
                'pesan_sambutan' => 'Halo! Saya Asisten Keuangan SIKELA. Tanyakan tagihan SPP, status pembayaran, atau riwayat transaksi Anda.',
                'pesan_fallback' => 'Maaf, pertanyaan keuangan tersebut belum bisa dijawab otomatis. Silakan hubungi Bendahara/TU untuk bantuan lebih lanjut.',
                'pesan_pengalihan' => 'Hubungi Bendahara Sekolah melalui kanal resmi sekolah untuk konfirmasi data pembayaran.',
                'maks_panjang_jawaban' => 450,
                'status_aktif' => true,
            ]
        );

        $knowledges = collect();
        $kbCount = 0;
        $logCount = 0;
        $recentLogs = collect();

        if (Schema::hasTable('chatbot_knowledge')) {
            $knowledges = ChatbotKnowledge::forBot('keuangan')
                ->orderByDesc('active')->orderByDesc('prioritas')->orderByDesc('id')->get();
            $kbCount = $knowledges->where('active', true)->count();
        }

        if (Schema::hasTable('chatbot_logs')) {
            $logCount = ChatbotLog::where(function ($q) {
                $q->where('bot_type', 'keuangan')->orWhere('konteks', 'pembayaran_siswa');
            })->count();
            $recentLogs = ChatbotLog::with('user')->where(function ($q) {
                $q->where('bot_type', 'keuangan')->orWhere('konteks', 'pembayaran_siswa');
            })->latest()->take(8)->get();
        }

        return view('pages.admin.chatbot_keuangan.index', compact('config', 'knowledges', 'kbCount', 'logCount', 'recentLogs'));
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

        $config = PengaturanChatbotUmum::where('jenis_bot', 'keuangan')->firstOrFail();
        $config->update($validated);

        app(ActivityLogService::class)->record('chatbot', 'update', 'Memperbarui pengaturan chatbot keuangan.', $config, ['status_aktif' => (bool) $config->status_aktif], $request);

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan Chatbot Keuangan berhasil disimpan.',
            'updated_at' => $config->updated_at->translatedFormat('d M Y, H:i'),
        ]);
    }

    public function toggleStatus(Request $request)
    {
        $config = PengaturanChatbotUmum::where('jenis_bot', 'keuangan')->firstOrFail();
        $config->status_aktif = ! $config->status_aktif;
        $config->save();
        app(ActivityLogService::class)->record('chatbot', 'update', 'Mengubah status chatbot keuangan menjadi '.($config->status_aktif ? 'aktif' : 'nonaktif').'.', $config, ['status_aktif' => (bool) $config->status_aktif], $request);

        return response()->json([
            'success' => true,
            'active' => $config->status_aktif,
            'message' => $config->status_aktif ? 'Chatbot Keuangan berhasil diaktifkan.' : 'Chatbot Keuangan berhasil dinonaktifkan.',
        ]);
    }

    public function storeKnowledge(Request $request)
    {
        $data = $request->validate($this->knowledgeRules());
        $data['bot_type'] = 'keuangan';
        $data['target_audience'] = filled($data['target_audience'] ?? null) ? $data['target_audience'] : 'pembayaran_siswa';
        $data['active'] = $request->boolean('active', true);
        $data['prioritas'] = $data['prioritas'] ?? 0;
        $knowledge = ChatbotKnowledge::create($data);
        app(ActivityLogService::class)->record('chatbot', 'create', 'Menambahkan FAQ chatbot keuangan: '.$knowledge->pertanyaan.'.', $knowledge, ['kategori' => $knowledge->kategori, 'active' => (bool) $knowledge->active], $request);

        return redirect()->route('admin.chatbot.keuangan')->with('success', 'FAQ/aturan keuangan berhasil ditambahkan.');
    }

    public function updateKnowledge(Request $request, ChatbotKnowledge $knowledge)
    {
        abort_unless(ChatbotKnowledge::forBot('keuangan')->whereKey($knowledge->getKey())->exists(), 404);

        $data = $request->validate($this->knowledgeRules());
        $data['bot_type'] = 'keuangan';
        $data['target_audience'] = filled($data['target_audience'] ?? null) ? $data['target_audience'] : 'pembayaran_siswa';
        $data['active'] = $request->boolean('active', false);
        $data['prioritas'] = $data['prioritas'] ?? 0;
        $knowledge->update($data);

        app(ActivityLogService::class)->record('chatbot', 'update', 'Memperbarui FAQ chatbot keuangan: '.$knowledge->pertanyaan.'.', $knowledge, ['kategori' => $knowledge->kategori, 'active' => (bool) $knowledge->active], $request);

        return redirect()->route('admin.chatbot.keuangan')->with('success', 'FAQ/aturan keuangan berhasil diperbarui.');
    }

    public function destroyKnowledge(Request $request, ChatbotKnowledge $knowledge)
    {
        abort_unless(ChatbotKnowledge::forBot('keuangan')->whereKey($knowledge->getKey())->exists(), 404);

        $question = $knowledge->pertanyaan;
        $knowledge->delete();
        app(ActivityLogService::class)->record('chatbot', 'delete', 'Menghapus FAQ chatbot keuangan: '.$question.'.', null, ['pertanyaan' => $question], $request);

        return redirect()->route('admin.chatbot.keuangan')->with('success', 'FAQ/aturan keuangan berhasil dihapus.');
    }

    public function simulate(Request $request)
    {
        $data = $request->validate(['message' => 'required|string|max:1000']);
        $result = $this->chatbotService->respond('keuangan', $data['message'], $request->user(), true);

        return response()->json($result);
    }

    private function knowledgeRules(): array
    {
        return [
            'kategori' => 'nullable|string|max:60',
            'target_audience' => 'nullable|string|max:60',
            'pertanyaan' => 'required|string|max:255',
            'kata_kunci' => 'required|string|max:500',
            'jawaban' => 'required|string|max:2000',
            'prioritas' => 'nullable|integer|min:0|max:100',
            'active' => 'nullable|boolean',
        ];
    }
}
