<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name'    => preg_replace('/\s+/u', ' ', trim((string) $this->input('name'))),
            'email'   => trim((string) $this->input('email')),
            'message' => trim((string) $this->input('message')),
        ]);
    }

    // Saat validasi gagal, kembali ke section contact (bukan ke atas halaman)
    protected function getRedirectUrl(): string
    {
        return route('home').'#contact';
    }

    public function rules(): array
    {
        return [
            'name'    => ['required', 'string', 'max:80'],
            'email'   => ['required', 'email:rfc', 'max:120'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            'website' => ['nullable', 'string', 'max:255'], // honeypot
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'    => 'Nama wajib diisi.',
            'name.max'         => 'Nama maksimal 80 karakter.',
            'email.required'   => 'Email wajib diisi.',
            'email.email'      => 'Format email belum benar.',
            'message.required' => 'Pesan wajib diisi.',
            'message.min'      => 'Pesan minimal 10 karakter.',
            'message.max'      => 'Pesan maksimal 2000 karakter.',
        ];
    }
}