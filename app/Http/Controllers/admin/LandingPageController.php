<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\LandingController;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensureAdmin($request);
        $settings = SiteSetting::getMany(LandingController::defaults());

        return view('pages.admin.landing-page.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $this->ensureAdmin($request);
        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:100'],
            'site_tagline' => ['nullable', 'string', 'max:180'],
            'hero_title' => ['required', 'string', 'max:180'],
            'hero_description' => ['required', 'string', 'max:1000'],
            'hero_cta_label' => ['nullable', 'string', 'max:60'],
            'hero_cta_url' => ['nullable', 'string', 'max:255'],
            'hero_secondary_label' => ['nullable', 'string', 'max:60'],
            'hero_secondary_url' => ['nullable', 'string', 'max:255'],
            'about_title' => ['nullable', 'string', 'max:180'],
            'about_description' => ['nullable', 'string', 'max:1500'],
            'feature_1_title' => ['nullable', 'string', 'max:100'],
            'feature_1_desc' => ['nullable', 'string', 'max:300'],
            'feature_2_title' => ['nullable', 'string', 'max:100'],
            'feature_2_desc' => ['nullable', 'string', 'max:300'],
            'feature_3_title' => ['nullable', 'string', 'max:100'],
            'feature_3_desc' => ['nullable', 'string', 'max:300'],
            'feature_4_title' => ['nullable', 'string', 'max:100'],
            'feature_4_desc' => ['nullable', 'string', 'max:300'],
            'footer_note' => ['nullable', 'string', 'max:300'],
        ]);
        SiteSetting::setMany($data);

        return redirect()->route('admin.landing-page.index')->with('success', 'Konten landing page berhasil disimpan.');
    }

    private function ensureAdmin(Request $request): void
    {
        $user = $request->user();
        abort_unless($user && $user->role === 'admin', 403);
    }
}
