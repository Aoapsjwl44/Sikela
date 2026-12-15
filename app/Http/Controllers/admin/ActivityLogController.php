<?php

namespace App\Http\Controllers\admin;

use App\Exports\ActivityLogExport;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ActivityLogController extends Controller
{
    private const CATEGORY_PAGES = [
        ActivityLog::CATEGORY_PENGGUNA => [
            'title' => 'Aktivitas Pengguna',
            'subtitle' => 'Riwayat penambahan, perubahan, dan penghapusan akun pengguna.',
            'breadcrumb' => 'Pengguna',
            'index_route' => 'admin.aktivitas.pengguna',
            'export_excel_route' => 'admin.aktivitas.pengguna.export.excel',
            'export_pdf_route' => 'admin.aktivitas.pengguna.export.pdf',
        ],
        ActivityLog::CATEGORY_KEUANGAN => [
            'title' => 'Aktivitas Keuangan',
            'subtitle' => 'Riwayat perubahan dan transaksi pada modul keuangan.',
            'breadcrumb' => 'Keuangan',
            'index_route' => 'admin.aktivitas.keuangan',
            'export_excel_route' => 'admin.aktivitas.keuangan.export.excel',
            'export_pdf_route' => 'admin.aktivitas.keuangan.export.pdf',
        ],
        ActivityLog::CATEGORY_DATA_MASTER => [
            'title' => 'Aktivitas Data Master',
            'subtitle' => 'Riwayat penambahan, perubahan, dan penghapusan data master.',
            'breadcrumb' => 'Data Master',
            'index_route' => 'admin.aktivitas.master',
            'export_excel_route' => 'admin.aktivitas.master.export.excel',
            'export_pdf_route' => 'admin.aktivitas.master.export.pdf',
        ],
        ActivityLog::CATEGORY_CHATBOT => [
            'title' => 'Aktivitas Chatbot',
            'subtitle' => 'Riwayat perubahan pengaturan dan pengetahuan chatbot.',
            'breadcrumb' => 'Chatbot',
            'index_route' => 'admin.aktivitas.chatbot',
            'export_excel_route' => 'admin.aktivitas.chatbot.export.excel',
            'export_pdf_route' => 'admin.aktivitas.chatbot.export.pdf',
        ],
    ];


    public function pengguna(Request $request): View
    {
        return $this->categoryPage($request, ActivityLog::CATEGORY_PENGGUNA);
    }

    public function keuangan(Request $request): View
    {
        return $this->categoryPage($request, ActivityLog::CATEGORY_KEUANGAN);
    }

    public function dataMaster(Request $request): View
    {
        return $this->categoryPage($request, ActivityLog::CATEGORY_DATA_MASTER);
    }

    public function chatbot(Request $request): View
    {
        return $this->categoryPage($request, ActivityLog::CATEGORY_CHATBOT);
    }

    public function show(ActivityLog $activity): JsonResponse
    {
        $activity->loadMissing('user');

        return response()->json([
            'user' => $activity->user?->name ?? 'Sistem',
            'created_at' => $activity->created_at?->translatedFormat('d M Y, H:i:s') ?? '-',
            'category' => $activity->categoryLabel(),
            'action' => $activity->actionLabel(),
            'description' => $activity->description,
            'subject_type' => $activity->subject_type,
            'subject_id' => $activity->subject_id,
            'ip_address' => $activity->ip_address,
            'metadata' => $activity->metadata,
        ]);
    }


    public function exportPenggunaExcel(Request $request): BinaryFileResponse
    {
        return $this->downloadExcel($this->categoryQuery($request, ActivityLog::CATEGORY_PENGGUNA), 'log-aktivitas-pengguna');
    }

    public function exportPenggunaPdf(Request $request)
    {
        return $this->downloadPdf($request, $this->categoryQuery($request, ActivityLog::CATEGORY_PENGGUNA), 'Log Aktivitas Pengguna', 'log-aktivitas-pengguna');
    }

    public function exportKeuanganExcel(Request $request): BinaryFileResponse
    {
        return $this->downloadExcel($this->categoryQuery($request, ActivityLog::CATEGORY_KEUANGAN), 'log-aktivitas-keuangan');
    }

    public function exportKeuanganPdf(Request $request)
    {
        return $this->downloadPdf($request, $this->categoryQuery($request, ActivityLog::CATEGORY_KEUANGAN), 'Log Aktivitas Keuangan', 'log-aktivitas-keuangan');
    }

    public function exportMasterExcel(Request $request): BinaryFileResponse
    {
        return $this->downloadExcel($this->categoryQuery($request, ActivityLog::CATEGORY_DATA_MASTER), 'log-aktivitas-data-master');
    }

    public function exportMasterPdf(Request $request)
    {
        return $this->downloadPdf($request, $this->categoryQuery($request, ActivityLog::CATEGORY_DATA_MASTER), 'Log Aktivitas Data Master', 'log-aktivitas-data-master');
    }

    public function exportChatbotExcel(Request $request): BinaryFileResponse
    {
        return $this->downloadExcel($this->categoryQuery($request, ActivityLog::CATEGORY_CHATBOT), 'log-aktivitas-chatbot');
    }

    public function exportChatbotPdf(Request $request)
    {
        return $this->downloadPdf($request, $this->categoryQuery($request, ActivityLog::CATEGORY_CHATBOT), 'Log Aktivitas Chatbot', 'log-aktivitas-chatbot');
    }

    private function categoryPage(Request $request, string $category): View
    {
        return view('pages.admin.aktivitas.category', [
            'activities' => $this->categoryQuery($request, $category)->paginate(15)->withQueryString(),
            'stats' => $this->categoryStats($category),
            'page' => self::CATEGORY_PAGES[$category],
            'filters' => $this->filters($request),
        ]);
    }

    private function filteredQuery(Request $request): Builder
    {
        $filters = $this->filters($request);
        $query = ActivityLog::query()->with('user');

        if ($filters['q'] !== '') {
            $search = $filters['q'];
            $query->where(function (Builder $builder) use ($search) {
                $builder->where('description', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%")
                    ->orWhereHas('user', function (Builder $userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($filters['category'] !== '' && array_key_exists($filters['category'], ActivityLog::CATEGORY_LABELS)) {
            $query->where('category', $filters['category']);
        }

        if (in_array($filters['action'], [ActivityLog::ACTION_CREATE, ActivityLog::ACTION_UPDATE, ActivityLog::ACTION_DELETE], true)) {
            $query->where('action', $filters['action']);
        }

        if ($filters['start_date'] !== null) {
            $query->whereDate('created_at', '>=', $filters['start_date']->toDateString());
        }

        if ($filters['end_date'] !== null) {
            $query->whereDate('created_at', '<=', $filters['end_date']->toDateString());
        }

        return $filters['sort'] === 'oldest'
            ? $query->oldest('created_at')->oldest('id')
            : $query->latest('created_at')->latest('id');
    }

    private function categoryQuery(Request $request, string $category): Builder
    {
        return $this->filteredQuery($request)->where('category', $category);
    }

    private function filters(Request $request): array
    {
        $category = (string) $request->query('category', '');
        $action = (string) $request->query('action', '');

        return [
            'q' => trim((string) $request->query('q', '')),
            'category' => array_key_exists($category, ActivityLog::CATEGORY_LABELS) ? $category : '',
            'action' => in_array($action, [ActivityLog::ACTION_CREATE, ActivityLog::ACTION_UPDATE, ActivityLog::ACTION_DELETE], true) ? $action : '',
            'start_date' => $this->parseDate($request->query('start_date')),
            'end_date' => $this->parseDate($request->query('end_date')),
            'sort' => $request->query('sort') === 'oldest' ? 'oldest' : 'newest',
        ];
    }

    private function parseDate(mixed $value): ?Carbon
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', $value)->startOfDay();
        } catch (\Throwable) {
            return null;
        }
    }


    private function categoryStats(string $category): array
    {
        $baseQuery = ActivityLog::query()->where('category', $category);
        $today = now()->toDateString();

        return [
            'total' => (clone $baseQuery)->count(),
            'today' => (clone $baseQuery)->whereDate('created_at', $today)->count(),
            'create' => (clone $baseQuery)->where('action', ActivityLog::ACTION_CREATE)->count(),
            'update' => (clone $baseQuery)->where('action', ActivityLog::ACTION_UPDATE)->count(),
            'delete' => (clone $baseQuery)->where('action', ActivityLog::ACTION_DELETE)->count(),
        ];
    }


    private function downloadExcel(Builder $query, string $filename): BinaryFileResponse
    {
        return Excel::download(new ActivityLogExport($query), $filename . '-' . now()->format('Ymd-His') . '.xlsx');
    }

    private function downloadPdf(Request $request, Builder $query, string $title, string $filename)
    {
        $items = $query->get();

        $pdf = Pdf::loadView('pages.admin.aktivitas.export-pdf', [
            'items' => $items,
            'filters' => $this->filters($request),
            'title' => $title,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download($filename . '-' . now()->format('Ymd-His') . '.pdf');
    }
}
