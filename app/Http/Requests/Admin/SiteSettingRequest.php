<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SiteSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user && $user->role === 'admin';
    }

    public function rules(): array
    {
        return [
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
            'contact_email' => ['nullable', 'email', 'max:150'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'contact_whatsapp' => ['nullable', 'string', 'max:30'],
            'contact_address' => ['nullable', 'string', 'max:500'],
            'contact_hours' => ['nullable', 'string', 'max:200'],
            'contact_map_url' => ['nullable', 'string', 'max:500'],
            'footer_note' => ['nullable', 'string', 'max:300'],
        ];
    }
}
