<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PengumumanRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user && $user->role === 'admin';
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_pinned' => $this->boolean('is_pinned'),
            'judul' => is_string($this->judul) ? trim($this->judul) : $this->judul,
            'ringkasan' => is_string($this->ringkasan) ? trim($this->ringkasan) : $this->ringkasan,
        ]);
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'isi' => ['required', 'string'],
            'kategori' => ['required', 'string', 'max:50'],
            'prioritas' => ['required', Rule::in(['normal', 'penting', 'mendesak'])],
            'target_audiens' => ['required', Rule::in(['semua', 'admin', 'siswa'])],
            'status' => ['required', Rule::in(['draft', 'terbit', 'terjadwal', 'arsip'])],
            'is_pinned' => ['nullable', 'boolean'],
            'tanggal_terbit' => ['nullable', 'date'],
            'tanggal_berakhir' => ['nullable', 'date', 'after_or_equal:tanggal_terbit'],
            'lampiran' => ['nullable', 'file', 'max:5120', 'mimes:pdf,jpg,jpeg,png,webp,doc,docx,xls,xlsx'],
            'hapus_lampiran' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal_berakhir.after_or_equal' => 'Tanggal berakhir harus sama dengan atau setelah tanggal terbit.',
            'lampiran.max' => 'Ukuran lampiran maksimal 5 MB.',
        ];
    }
}
