<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ChatbotKnowledge;
use App\Models\ChatbotLog;

class DashboardChatbotController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->get('periode', '7d');

        // Mengambil total seluruh data karena kolom active belum ada di migration Anda
        $aktifKb = ChatbotKnowledge::count();
        $inactiveKb = 0;

        // Mengambil log aktivitas chatbot terbaru
        $logs = ChatbotLog::latest()->take(5)->get()->map(function($log) {
            return [
                'aktor' => $log->user_id ? 'User ID: ' . $log->user_id : 'Sistem',
                'aksi' => 'Mengirim pesan dengan konteks: ' . $log->konteks,
                'waktu' => $log->created_at->format('d M Y, H:i') . ' WIB'
            ];
        });

        $aktifFaqs = 5; 
        $pendingUnans = 3;

        $metrics = $this->ambilDataMetrik($periode);

        return view('pages.admin.chatbot_ringkas.index', compact(
            'aktifFaqs', 'aktifKb', 'inactiveKb', 'pendingUnans', 'logs', 'metrics', 'periode'
        ));
    }

    private function ambilDataMetrik($periode)
    {
        $preset = [
            'today' => ['conv' => 48, 'q' => 112, 'ans' => 106, 'unans' => 6, 'labels' => ['08:00', '10:00', '12:00', '14:00', '16:00'], 'cData' => [8, 12, 10, 11, 7], 'qData' => [18, 28, 24, 26, 16], 'aData' => [17, 26, 23, 25, 15], 'uData' => [1, 2, 1, 1, 1]],
            '7d'    => ['conv' => 326, 'q' => 697, 'ans' => 674, 'unans' => 23, 'labels' => ['28 Nov', '29 Nov', '30 Nov', '01 Des', '02 Des', '03 Des', '04 Des'], 'cData' => [38, 41, 45, 52, 49, 53, 48], 'qData' => [82, 88, 96, 114, 102, 103, 112], 'aData' => [79, 85, 93, 110, 99, 102, 106], 'uData' => [3, 3, 3, 4, 3, 1, 6]],
            '30d'   => ['conv' => 1240, 'q' => 2680, 'ans' => 2594, 'unans' => 86, 'labels' => ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'], 'cData' => [270, 310, 325, 335], 'qData' => [590, 665, 705, 720], 'aData' => [568, 642, 685, 699], 'uData' => [22, 23, 20, 21]]
        ];
        return $preset[$periode] ?? $preset['7d'];
    }
}