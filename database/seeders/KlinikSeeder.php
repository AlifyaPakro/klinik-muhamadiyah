<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\{User, Poster, Doctor, DoctorSchedule, Facility, Comment};
use Illuminate\Support\Facades\Hash;

class KlinikSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = Str::uuid();
        User::create([
            'id' => $adminId,
            'nama_lengkap' => 'Admin Klinik',
            'username' => 'admin',
            'email' => 'admin@klinik.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        for ($i = 1; $i <= 5; $i++) {
            $docId = Str::uuid();
            Doctor::create(['id_dokter' => $docId, 'nama_lengkap' => "dr. Spesialis $i", 'spesialisasi' => 'Umum', 'status_aktif' => true]);
            DoctorSchedule::create(['id_jadwal' => Str::uuid(), 'id_dokter' => $docId, 'hari' => 'senin', 'jam_mulai' => '08:00', 'jam_selesai' => '12:00']);
            Poster::create(['id_poster' => Str::uuid(), 'id' => $adminId, 'judul' => "Poster $i", 'file_gambar' => 'default.jpg']);
            Facility::create(['id_fasilitas' => Str::uuid(), 'nama_fasilitas' => "Fasilitas $i", 'keterangan' => 'Deskripsi fasilitas.']);
            Comment::create(['id_komentar' => Str::uuid(), 'nama_lengkap' => "Pasien $i", 'email' => "pasien$i@mail.com", 'isi_komentar' => 'Sangat puas!', 'rating' => 5]);
        }
    }
}
