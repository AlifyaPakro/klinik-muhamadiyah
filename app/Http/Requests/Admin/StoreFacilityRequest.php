<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreFacilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'nama_fasilitas' => ['required', 'string', 'max:120'],
            'keterangan' => ['nullable', 'string'],
            'media_gambar' => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_fasilitas.required' => 'Nama fasilitas wajib diisi.',
            'nama_fasilitas.max' => 'Nama fasilitas maksimal 120 karakter.',
            'media_gambar.image' => 'File media harus berupa gambar.',
            'media_gambar.max' => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}
