<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\LandingController;
use App\Models\ContactMessage;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class KontakController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensureAdmin($request);

        $settings = SiteSetting::getMany(LandingController::defaults());

        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $messagesQuery = ContactMessage::query();
        if ($q !== '') {
            $messagesQuery->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('subject', 'like', "%{$q}%")
                    ->orWhere('message', 'like', "%{$q}%");
            });
        }
        if ($status !== '') {
            $messagesQuery->where('status', $status);
        }

        $loadError = false;

        try {
            $messages = $messagesQuery->orderByDesc('created_at')->paginate(10)->withQueryString();

            $stats = [
                'total' => ContactMessage::count(),
                'baru' => ContactMessage::where('status', 'baru')->count(),
                'dibaca' => ContactMessage::where('status', 'dibaca')->count(),
                'ditindaklanjuti' => ContactMessage::where('status', 'ditindaklanjuti')->count(),
            ];
        } catch (\Throwable $e) {
            report($e);

            $loadError = true;
            $messages = new LengthAwarePaginator([], 0, 10, 1, [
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

        return view('pages.admin.kontak-wa.index', compact('settings', 'messages', 'stats', 'q', 'status', 'loadError'));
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
        $settings = SiteSetting::getMany(LandingController::defaults());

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

    private function ensureAdmin(Request $request): void
    {
        $user = $request->user();
        abort_unless($user && $user->role === 'admin', 403);
    }
}
