<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    private function landingDefaults(): array
    {
        return [
            'site_name' => '',
            'site_tagline' => '',
            'hero_title' => '',
            'hero_description' => '',
            'hero_cta_label' => '',
            'hero_cta_url' => '',
            'hero_secondary_label' => '',
            'hero_secondary_url' => '',
            'about_title' => '',
            'about_description' => '',
            'feature_1_title' => '',
            'feature_1_desc' => '',
            'feature_2_title' => '',
            'feature_2_desc' => '',
            'feature_3_title' => '',
            'feature_3_desc' => '',
            'feature_4_title' => '',
            'feature_4_desc' => '',
            'footer_note' => '',
        ];
    }

    public function index(Request $request): View
    {
        $this->ensureAdmin($request);
        $settings = SiteSetting::getMany($this->landingDefaults());

        return view('pages.admin.landing-page.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $this->ensureAdmin($request);

        $rules = [
            'site_name' => ['nullable', 'string', 'max:100'],
            'site_tagline' => ['nullable', 'string', 'max:180'],
            'hero_title' => ['nullable', 'string', 'max:180'],
            'hero_description' => ['nullable', 'string', 'max:1000'],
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
        ];

        $validated = $request->validate($rules);

        // Partial update: hanya simpan field yang memang dikirim form,
        // sehingga field yang tidak disentuh/tidak dikirim tidak menimpa nilai lama.
        $data = [];
        foreach (array_keys($rules) as $key) {
            if ($request->exists($key)) {
                $data[$key] = $validated[$key] ?? '';
            }
        }

        if (! empty($data)) {
            SiteSetting::setMany($data);
        }

        return redirect()->route('admin.landing-page.index')->with('success', 'Konten landing page berhasil disimpan.');
    }

    private function ensureAdmin(Request $request): void
    {
        $user = $request->user();
        abort_unless($user && $user->role === 'admin', 403);
    }
}