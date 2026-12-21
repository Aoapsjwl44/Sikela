<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanDana;
use App\Notifications\BendaharaNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

class AnggaranController extends Controller
{
    public function index(Request $request)
    {
        if ($notificationId = $request->query('notification')) {
            Auth::user()->unreadNotifications()
                ->whereKey($notificationId)
                ->where('data->kategori', 'pengajuan_anggaran')
                ->first()
                ?->markAsRead();
        }

        $allowedStatuses = ['pending', 'disetujui', 'ditolak'];
        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'semua');
        $status = in_array($status, $allowedStatuses, true) ? $status : 'semua';
        $perPage = (int) $request->query('per_page', 10);
        $perPage = in_array($perPage, [10, 15, 25, 50], true) ? $perPage : 10;

        $baseQuery = PengajuanDana::query()->with(['bendahara', 'approver']);

        $counts = [
            'total' => (clone $baseQuery)->count(),
            'pending' => (clone $baseQuery)->where('status_pengajuan', 'pending')->count(),
            'disetujui' => (clone $baseQuery)->where('status_pengajuan', 'disetujui')->count(),
            'ditolak' => (clone $baseQuery)->where('status_pengajuan', 'ditolak')->count(),
        ];

        $listQuery = clone $baseQuery;
        if ($status !== 'semua') {
            $listQuery->where('status_pengajuan', $status);
        }
        if ($q !== '') {
            $listQuery->where(function ($query) use ($q) {
                $query->where('kode_pengajuan', 'like', "%{$q}%")
                    ->orWhere('judul_pengajuan', 'like', "%{$q}%")
                    ->orWhere('rincian_pengajuan', 'like', "%{$q}%")
                    ->orWhereHas('bendahara', function ($userQuery) use ($q) {
                        $userQuery->where('name', 'like', "%{$q}%");
                    });
            });
        }

        $anggarans = $listQuery->latest()->paginate($perPage)->withQueryString();
        $filters = ['q' => $q, 'status' => $status, 'per_page' => $perPage];

        return view('pages.admin.anggaran.index', compact('anggarans', 'counts', 'filters'));
    }

    public function notifications(): JsonResponse
    {
        $user = Auth::user();
        $count = $user->unreadNotifications()->count();
        $items = $user->unreadNotifications()
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn ($notification) => [
                'judul' => $notification->data['judul'] ?? $notification->data['title'] ?? 'Notifikasi',
                'pesan' => $notification->data['pesan'] ?? $notification->data['message'] ?? $notification->data['body'] ?? '',
                'waktu' => $notification->created_at?->diffForHumans(),
                'url' => route('admin.notifications.open', $notification->id),
            ])
            ->values();

        return response()->json(compact('count', 'items'));
    }

    public function openNotification(string $id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        $data = $notification->data;

        $routeName = $data['route'] ?? null;
        if (is_string($routeName) && str_starts_with($routeName, 'admin.') && Route::has($routeName)) {
            $parameters = $data['route_parameters'] ?? [];

            return redirect()->route($routeName, is_array($parameters) ? $parameters : []);
        }

        $url = $data['url'] ?? null;
        if (is_string($url) && $this->isAdminDestination($url)) {
            return redirect()->to($url);
        }

        if (($data['kategori'] ?? null) === 'pengajuan_anggaran') {
            return redirect()->route('admin.anggaran.index');
        }

        return redirect()->route('admin.dashboard');
    }

    public function markAllNotificationsRead()
    {
        Auth::user()->unreadNotifications()->update(['read_at' => now()]);

        return back()->with('success', 'Semua notifikasi ditandai telah dibaca.');
    }

    public function setujui(int $id)
    {
        $processed = DB::transaction(function () use ($id) {
            $anggaran = PengajuanDana::query()->lockForUpdate()->findOrFail($id);
            if ($anggaran->status_pengajuan !== 'pending') {
                return false;
            }

            $anggaran->update([
                'status_pengajuan' => 'disetujui',
                'disetujui_oleh' => Auth::id(),
                'catatan_pengajuan' => null,
            ]);
            $this->notifyBendahara($anggaran, 'disetujui');

            return true;
        });

        if (! $processed) {
            return back()->with('error', 'Pengajuan sudah diproses.');
        }

        return back()->with('success', 'Pengajuan anggaran disetujui.');
    }

    public function tolak(Request $request, int $id)
    {
        $request->validate([
            'catatan_pengajuan' => ['nullable', 'string', 'max:2000'],
        ]);

        $processed = DB::transaction(function () use ($id, $request) {
            $anggaran = PengajuanDana::query()->lockForUpdate()->findOrFail($id);
            if ($anggaran->status_pengajuan !== 'pending') {
                return false;
            }

            $anggaran->update([
                'status_pengajuan' => 'ditolak',
                'disetujui_oleh' => Auth::id(),
                'catatan_pengajuan' => $request->catatan_pengajuan,
            ]);
            $this->notifyBendahara($anggaran, 'ditolak', $request->catatan_pengajuan);

            return true;
        });

        if (! $processed) {
            return back()->with('error', 'Pengajuan sudah diproses.');
        }

        return back()->with('success', 'Pengajuan anggaran ditolak.');
    }

    private function notifyBendahara(PengajuanDana $anggaran, string $status, ?string $catatan = null): void
    {
        $pesan = "Pengajuan {$anggaran->kode_pengajuan} ({$anggaran->judul_pengajuan}) telah {$status} oleh Admin.";
        if ($status === 'ditolak' && $catatan) {
            $pesan .= " Catatan: {$catatan}";
        }

        $anggaran->bendahara->notify(new BendaharaNotification(
            'Status pengajuan anggaran',
            $pesan,
            'pengajuan_anggaran',
        ));
    }

    private function isAdminDestination(string $url): bool
    {
        $path = parse_url($url, PHP_URL_PATH);
        $host = parse_url($url, PHP_URL_HOST);
        $allowedHosts = array_filter([
            request()->getHost(),
            parse_url(config('app.url'), PHP_URL_HOST),
        ]);

        return is_string($path)
            && ($path === '/admin' || str_starts_with($path, '/admin/'))
            && ($host === null || in_array($host, $allowedHosts, true));
    }
}
