<?php

namespace App\Http\Controllers\admin;

use App\Exports\KontakPesanExport;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\SiteSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class KontakController extends Controller
{
    private function contactDefaults(): array
    {
        return [
            'contact_email' => '',
            'contact_phone' => '',
            'contact_whatsapp' => '',
            'contact_address' => '',
            'contact_hours' => '',
            'contact_map_url' => '',
        ];
    }

    private function settingsForPage(): array
    {
        return SiteSetting::getMany($this->contactDefaults());
    }

    private function filteredQuery(Request $request): Builder
    {
        $q = trim((string) $request->query('q', ''));

        $messagesQuery = ContactMessage::query();
        if ($q !== '') {
            $messagesQuery->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('subject', 'like', "%{$q}%")
                    ->orWhere('message', 'like', "%{$q}%");
            });
        }

        return $messagesQuery->orderByDesc('created_at');
    }

    public function index(Request $request): View
    {
        $this->ensureAdmin($request);

        $settings = $this->settingsForPage();

        $q = trim((string) $request->query('q', ''));

        $messagesQuery = $this->filteredQuery($request);
        $perPageOptions = [10, 15, 25];
        $perPage = (int) $request->query('per_page', 10);
        if (! in_array($perPage, $perPageOptions, true)) {
            $perPage = 10;
        }

        $loadError = false;

        try {
            $messages = $messagesQuery->paginate($perPage)->withQueryString();

            $stats = [
                'total' => ContactMessage::count(),
                'baru' => ContactMessage::where('status', 'baru')->count(),
                'dibaca' => ContactMessage::where('status', 'dibaca')->count(),
                'ditindaklanjuti' => ContactMessage::where('status', 'ditindaklanjuti')->count(),
            ];
        } catch (\Throwable $e) {
            report($e);

            $loadError = true;
            $messages = new LengthAwarePaginator([], 0, $perPage, 1, [
                'path' => route('admin.kontak-wa.index'),
                'query' => $request->query(),
            ]);
            $stats = [
                'total' => 0,
                'baru' => 0,
                'dibaca' => 0,
                'ditindaklanjuti' => 0,
            ];
        }

        return view('pages.admin.kontak-wa.index', compact('settings', 'messages', 'stats', 'q', 'loadError', 'perPage', 'perPageOptions'));
    }

    public function exportExcel(Request $request)
    {
        $this->ensureAdmin($request);

        return Excel::download(new KontakPesanExport($this->filteredQuery($request)), 'pesan-kontak-' . now()->format('Ymd-His') . '.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $this->ensureAdmin($request);

        $items = $this->filteredQuery($request)->get();
        $pdf = Pdf::loadView('pages.admin.kontak-wa.export-pdf', [
            'items' => $items,
            'filters' => $request->only(['q']),
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('pesan-kontak-' . now()->format('Ymd-His') . '.pdf');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $this->ensureAdmin($request);
        $data = $request->validate([
            'contact_email' => ['nullable', 'email', 'max:150'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'contact_whatsapp' => ['nullable', 'string', 'max:30'],
            'contact_address' => ['nullable', 'string', 'max:500'],
            'contact_hours' => ['nullable', 'string', 'max:200'],
            'contact_map_url' => ['nullable', 'string', 'max:500'],
        ]);
        SiteSetting::setMany($data);

        return redirect()->route('admin.kontak-wa.index')->with('success', 'Informasi kontak berhasil disimpan.');
    }

    public function show(Request $request, ContactMessage $contactMessage): View
    {
        $this->ensureAdmin($request);
        if ($contactMessage->status === 'baru') {
            $contactMessage->update(['status' => 'dibaca', 'read_at' => now()]);
        }
        $settings = $this->settingsForPage();

        return view('pages.admin.kontak-wa.show', compact('contactMessage', 'settings'));
    }

    public function updateStatus(Request $request, ContactMessage $contactMessage): RedirectResponse
    {
        $this->ensureAdmin($request);
        $data = $request->validate([
            'status' => ['required', 'in:baru,dibaca,ditindaklanjuti,diarsipkan'],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);
        if ($data['status'] === 'ditindaklanjuti' && ! $contactMessage->handled_at) {
            $data['handled_at'] = now();
        }
        if ($data['status'] === 'dibaca' && ! $contactMessage->read_at) {
            $data['read_at'] = now();
        }
        $contactMessage->update($data);

        return redirect()->route('admin.kontak-wa.show', $contactMessage)->with('success', 'Status pesan berhasil diperbarui.');
    }

    public function destroy(Request $request, ContactMessage $contactMessage): RedirectResponse
    {
        $this->ensureAdmin($request);
        $contactMessage->delete();

        return redirect()->route('admin.kontak-wa.index')->with('success', 'Pesan kontak berhasil dihapus.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $this->ensureAdmin($request);
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct'],
        ]);

        $ids = collect($validated['ids'])->map(fn ($id) => (int) $id)->unique()->values();
        $deleted = ContactMessage::whereIn('id', $ids)->delete();

        return redirect()->route('admin.kontak-wa.index')->with('success', $deleted . ' pesan kontak berhasil dihapus.');
    }

    private function ensureAdmin(Request $request): void
    {
        $user = $request->user();
        abort_unless($user && $user->role === 'admin', 403);
    }
}