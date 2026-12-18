<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\ChatbotLandingController;
use App\Http\Controllers\Controller;
use App\Models\ChatbotKnowledge;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ChatbotUmumController extends Controller
{
    public function index()
    {
        $knowledges = collect();
        $kbCount = 0;

        if (Schema::hasTable('chatbot_knowledge')) {
            $this->ensureDefaultUmumKnowledge();

            $knowledges = ChatbotKnowledge::forBot('umum')
                ->orderByDesc('active')
                ->orderByDesc('prioritas')
                ->orderByDesc('id')
                ->get();
            $kbCount = $knowledges->where('active', true)->count();
        }

        return view('pages.admin.chatbot_umum.index', compact('knowledges', 'kbCount'));
    }

    public function storeKnowledge(Request $request)
    {
        $data = $request->validate($this->knowledgeRules());
        $data['bot_type'] = 'umum';
        $data['target_audience'] = filled($data['target_audience'] ?? null) ? $data['target_audience'] : 'umum';
        $data['active'] = $request->boolean('active', true);
        $data['prioritas'] = $data['prioritas'] ?? 0;
        $knowledge = ChatbotKnowledge::create($data);
        app(ActivityLogService::class)->record('chatbot', 'create', 'Menambahkan FAQ chatbot informasi umum: '.$knowledge->pertanyaan.'.', $knowledge, ['kategori' => $knowledge->kategori, 'active' => (bool) $knowledge->active], $request);

        return redirect()->route('admin.chatbot.umum')->with('success', 'FAQ/basis pengetahuan umum berhasil ditambahkan.');
    }

    public function updateKnowledge(Request $request, ChatbotKnowledge $knowledge)
    {
        abort_unless(ChatbotKnowledge::forBot('umum')->whereKey($knowledge->getKey())->exists(), 404);

        $data = $request->validate($this->knowledgeRules());
        $data['bot_type'] = 'umum';
        $data['target_audience'] = filled($data['target_audience'] ?? null) ? $data['target_audience'] : 'umum';
        $data['active'] = $request->boolean('active', false);
        $data['prioritas'] = $data['prioritas'] ?? 0;
        $knowledge->update($data);

        app(ActivityLogService::class)->record('chatbot', 'update', 'Memperbarui FAQ chatbot informasi umum: '.$knowledge->pertanyaan.'.', $knowledge, ['kategori' => $knowledge->kategori, 'active' => (bool) $knowledge->active], $request);

        return redirect()->route('admin.chatbot.umum')->with('success', 'FAQ/basis pengetahuan umum berhasil diperbarui.');
    }

    public function destroyKnowledge(Request $request, ChatbotKnowledge $knowledge)
    {
        abort_unless(ChatbotKnowledge::forBot('umum')->whereKey($knowledge->getKey())->exists(), 404);

        $question = $knowledge->pertanyaan;
        $knowledge->delete();
        app(ActivityLogService::class)->record('chatbot', 'delete', 'Menghapus FAQ chatbot informasi umum: '.$question.'.', null, ['pertanyaan' => $question], $request);

        return redirect()->route('admin.chatbot.umum')->with('success', 'FAQ/basis pengetahuan umum berhasil dihapus.');
    }

    private function ensureDefaultUmumKnowledge(): void
    {
        if (ChatbotKnowledge::forBot('umum')->exists()) {
            return;
        }

        // Ambil FAQ bawaan landing (tanpa mengubah isi/struktur sumbernya) agar daftar CRUD admin
        // dan data umum punya basis awal yang sama dengan FAQ landing yang sudah ada.
        $defaults = collect(app(ChatbotLandingController::class)->faqItems())
            ->filter(fn ($item) => is_array($item) && filled($item['question'] ?? null) && filled($item['answer'] ?? null))
            ->values();

        foreach ($defaults as $index => $item) {
            $keywords = collect($item['keywords'] ?? [])
                ->filter(fn ($k) => filled($k))
                ->map(fn ($k) => trim((string) $k))
                ->unique()
                ->values()
                ->implode(', ');

            ChatbotKnowledge::create([
                'bot_type' => 'umum',
                'target_audience' => 'umum',
                'kategori' => 'FAQ Landing',
                'kata_kunci' => $keywords !== '' ? $keywords : (string) $item['question'],
                'pertanyaan' => (string) $item['question'],
                'jawaban' => (string) $item['answer'],
                'active' => true,
                'prioritas' => max(0, 100 - ($index * 10)),
            ]);
        }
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
