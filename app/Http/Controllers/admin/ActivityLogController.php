<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    private const CATEGORIES = [
        'pengguna' => 'Aktivitas Pengguna',
        'keuangan' => 'Aktivitas Keuangan',
        'data_master' => 'Aktivitas Data Master',
        'chatbot' => 'Aktivitas Chatbot',
    ];

    public function index(Request $request)
    {
        $activities = $this->filteredQuery($request)->paginate(15)->withQueryString();
        $stats = $this->stats();
        $chart = $this->activityChart();

        return view('pages.admin.aktivitas.index', compact('activities', 'stats', 'chart'));
    }

    public function pengguna(Request $request)
    {
        return $this->categoryPage($request, 'pengguna', 'pages.admin.aktivitas.pengguna.index');
    }

    public function keuangan(Request $request)
    {
        return $this->categoryPage($request, 'keuangan', 'pages.admin.aktivitas.keuangan.index');
    }

    public function dataMaster(Request $request)
    {
        return $this->categoryPage($request, 'data_master', 'pages.admin.aktivitas.master.index');
    }

    public function chatbot(Request $request)
    {
        return $this->categoryPage($request, 'chatbot', 'pages.admin.aktivitas.chatbot.index');
    }

    public function show(ActivityLog $activity)
    {
        $activity->load('user');

        return response()->json([
            'id' => $activity->id,
            'user' => $activity->user?->name ?? 'Sistem',
            'username' => $activity->user?->username,
            'email' => $activity->user?->email,
            'category' => self::CATEGORIES[$activity->category] ?? ucfirst(str_replace('_', ' ', $activity->category)),
            'action' => $activity->action,
            'description' => $activity->description,
            'subject_type' => $activity->subject_type,
            'subject_id' => $activity->subject_id,
            'metadata' => $activity->metadata,
            'ip_address' => $activity->ip_address,
            'created_at' => $activity->created_at?->translatedFormat('d M Y, H:i:s'),
        ]);
    }

    private function categoryPage(Request $request, string $category, string $view)
    {
        $query = $this->filteredQuery($request)->where('category', $category);
        $activities = $query->paginate(15)->withQueryString();
        $stats = $this->categoryStats($category);

        return view($view, [
            'activities' => $activities,
            'stats' => $stats,
            'category' => $category,
            'categories' => self::CATEGORIES,
        ]);
    }

    private function filteredQuery(Request $request): Builder
    {
        $query = ActivityLog::query()->with('user');

        if ($request->filled('q')) {
            $q = trim((string) $request->q);
            $query->where(function (Builder $sub) use ($q) {
                $sub->where('description', 'like', "%{$q}%")
                    ->orWhere('action', 'like', "%{$q}%")
                    ->orWhereHas('user', function (Builder $user) use ($q) {
                        $user->where('name', 'like', "%{$q}%")
                            ->orWhere('username', 'like', "%{$q}%")
                            ->orWhere('email', 'like', "%{$q}%");
                    });
            });
        }

        if ($request->filled('category') && array_key_exists($request->category, self::CATEGORIES)) {
            $query->where('category', $request->category);
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        return $request->input('sort') === 'oldest'
            ? $query->oldest('created_at')->oldest('id')
            : $query->latest('created_at')->latest('id');
    }

    private function stats(): array
    {
        $today = Carbon::today();

        $stats = [
            'total' => ActivityLog::count(),
            'today' => ActivityLog::whereDate('created_at', $today)->count(),
        ];

        foreach (array_keys(self::CATEGORIES) as $category) {
            $stats[$category] = ActivityLog::where('category', $category)->count();
        }

        return $stats;
    }

    private function categoryStats(string $category): array
    {
        $base = ActivityLog::where('category', $category);

        return [
            'total' => (clone $base)->count(),
            'today' => (clone $base)->whereDate('created_at', Carbon::today())->count(),
            'create' => (clone $base)->where('action', 'create')->count(),
            'update' => (clone $base)->where('action', 'update')->count(),
            'delete' => (clone $base)->where('action', 'delete')->count(),
        ];
    }

    private function activityChart(): array
    {
        $labels = [];
        $totals = [];

        foreach (range(6, 0) as $offset) {
            $date = Carbon::today()->subDays($offset);
            $labels[] = $date->translatedFormat('d M');
            $totals[] = ActivityLog::whereDate('created_at', $date)->count();
        }

        $categoryTotals = [];
        foreach (self::CATEGORIES as $key => $label) {
            $categoryTotals[$key] = [
                'label' => $label,
                'total' => ActivityLog::where('category', $key)->count(),
            ];
        }

        return ['labels' => $labels, 'totals' => $totals, 'categories' => $categoryTotals];
    }
}
