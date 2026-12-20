<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\PengajuanDana;
use App\Models\User;
use App\Notifications\BendaharaNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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

        $anggarans = PengajuanDana::with('bendahara')->latest()->get();
        return view('pages.bendahara.anggaran.index', compact('anggarans'));
    }

    public function notifications(): JsonResponse
    {
        $user = Auth::user();
        $count = $user->unreadNotifications()
            ->where('data->kategori', 'pengajuan_anggaran')
            ->count();
        $items = $user->unreadNotifications()
            ->where('data->kategori', 'pengajuan_anggaran')
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn ($notification) => [
                'judul' => $notification->data['judul'] ?? 'Status pengajuan anggaran',
                'pesan' => $notification->data['pesan'] ?? '',
                'waktu' => $notification->created_at?->diffForHumans(),
                'url' => route('bendahara.anggaran.index', ['notification' => $notification->id]),
            ])
            ->values();

        return response()->json(compact('count', 'items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_pengajuan' => ['required', 'string', 'max:150'],
            'nominal_pengajuan' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:9999999999999.99'],
            'rincian_pengajuan' => ['required', 'string'],
        ]);

        DB::transaction(function () use ($validated) {
            $anggaran = PengajuanDana::create([
                'kode_pengajuan' => 'ANG-' . now()->format('Ymd') . '-' . Str::upper(Str::random(16)),
                'bendahara_id' => Auth::id(),
                'judul_pengajuan' => $validated['judul_pengajuan'],
                'rincian_pengajuan' => $validated['rincian_pengajuan'],
                'nominal_pengajuan' => $validated['nominal_pengajuan'],
                'status_pengajuan' => 'pending',
                'tanggal_pengajuan' => now(),
            ]);

            User::query()->where('role', 'admin')->get()->each(function (User $admin) use ($anggaran) {
                $admin->notify(new BendaharaNotification(
                    'Pengajuan anggaran baru',
                    "Pengajuan {$anggaran->kode_pengajuan} ({$anggaran->judul_pengajuan}) menunggu persetujuan.",
                    'pengajuan_anggaran',
                ));
            });
        });

        return redirect()->route('bendahara.anggaran.index')->with('success', 'Pengajuan anggaran berhasil dibuat dan dikirim ke Admin.');
    }

}