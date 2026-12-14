<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengumumanController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensureSiswa($request);

        $q = trim((string) $request->query('q', ''));
        $kategori = (string) $request->query('kategori', '');

        $query = Pengumuman::query()
            ->with('creator')
            ->forAudience('siswa')
            ->published();

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('ringkasan', 'like', "%{$q}%")
                    ->orWhere('isi', 'like', "%{$q}%");
            });
        }
        if ($kategori !== '') {
            $query->where('kategori', $kategori);
        }

        $pengumuman = $query
            ->orderByDesc('is_pinned')
            ->orderByDesc('tanggal_terbit')
            ->orderByDesc('created_at')
            ->paginate(8)
            ->withQueryString();

        $pinned = Pengumuman::query()
            ->forAudience('siswa')
            ->published()
            ->where('is_pinned', true)
            ->orderByDesc('tanggal_terbit')
            ->limit(2)
            ->get();

        $kategoriOptions = Pengumuman::query()
            ->forAudience('siswa')
            ->published()
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('pages.siswa.pengumuman.index', compact('pengumuman', 'pinned', 'kategoriOptions', 'q', 'kategori'));
    }

    public function show(Request $request, Pengumuman $pengumuman): View
    {
        $this->ensureSiswa($request);

        $isAllowed = in_array($pengumuman->target_audiens, ['semua', 'siswa'], true) && $pengumuman->is_visible_to_public;
        abort_unless($isAllowed, 404);

        $pengumuman->load('creator');

        $lainnya = Pengumuman::query()
            ->forAudience('siswa')
            ->published()
            ->where('id', '!=', $pengumuman->id)
            ->orderByDesc('tanggal_terbit')
            ->limit(4)
            ->get();

        return view('pages.siswa.pengumuman.show', compact('pengumuman', 'lainnya'));
    }

    private function ensureSiswa(Request $request): void
    {
        $user = $request->user();
        abort_unless($user, 403);
        // izinkan admin juga melihat? tidak perlu; tapi jangan blokir kalau role siswa.
        // Sistem ini memakai role siswa/admin.
        abort_unless(in_array($user->role, ['siswa', 'admin'], true), 403);
    }
}
