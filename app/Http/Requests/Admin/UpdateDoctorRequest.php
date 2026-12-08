<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDoctorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'nama_lengkap' => ['required', 'string', 'max:120'],
            'spesialisasi' => ['required', 'string', 'max:100'],
            'foto_profil' => ['nullable', 'image', 'max:2048'],
            'hari' => ['nullable', 'in:senin,selasa,rabu,kamis,jumat,sabtu,minggu'],
            'jam_mulai' => ['nullable', 'required_with:hari'],
            'jam_selesai' => ['nullable', 'required_with:hari'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_lengkap.required' => 'Nama lengkap dokter wajib diisi.',
            'spesialisasi.required' => 'Spesialisasi dokter wajib diisi.',
            'foto_profil.image' => 'File harus berupa gambar.',
            'foto_profil.max' => 'Ukuran foto maksimal 2MB.',
        ];
    }
}
