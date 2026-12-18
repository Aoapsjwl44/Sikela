<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\ChatbotKnowledge;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ChatbotKeuanganController extends Controller
{
    public function index()
    {
        $knowledges = collect();
        $kbCount = 0;

        if (Schema::hasTable('chatbot_knowledge')) {
            $knowledges = ChatbotKnowledge::forBot('keuangan')
                ->orderByDesc('active')->orderByDesc('prioritas')->orderByDesc('id')->get();
            $kbCount = $knowledges->where('active', true)->count();
        }

        return view('pages.admin.chatbot_keuangan.index', compact('knowledges', 'kbCount'));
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
