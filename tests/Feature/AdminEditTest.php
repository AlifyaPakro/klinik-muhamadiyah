<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminEditTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    public function test_admin_can_edit_facility_and_replace_photo(): void
    {
        $facility = Facility::create([
            'id_fasilitas' => (string) Str::uuid(),
            'nama_fasilitas' => 'Ruang Lama',
            'keterangan' => 'Lama.',
            'media_gambar' => UploadedFile::fake()->image('old.jpg')->store('facilities', 'public'),
            'is_active' => true,
        ]);
        $oldPath = $facility->media_gambar;

        $this->actingAs($this->admin)->put(route('admin.facility.update', $facility->id_fasilitas), [
            'nama_fasilitas' => 'Ruang Baru',
            'keterangan' => 'Baru.',
            'media_gambar' => UploadedFile::fake()->image('new.jpg', 800, 600),
        ])->assertSessionHas('success');

        $facility->refresh();
        $this->assertSame('Ruang Baru', $facility->nama_fasilitas);
        $this->assertNotSame($oldPath, $facility->media_gambar);
        Storage::disk('public')->assertExists($facility->media_gambar);
        Storage::disk('public')->assertMissing($oldPath);
    }

    public function test_admin_can_edit_facility_without_replacing_photo(): void
    {
        $facility = Facility::create([
            'id_fasilitas' => (string) Str::uuid(),
            'nama_fasilitas' => 'Ruang Lama',
            'keterangan' => 'Lama.',
            'media_gambar' => 'facilities/keep.jpg',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)->put(route('admin.facility.update', $facility->id_fasilitas), [
            'nama_fasilitas' => 'Ruang Revisi',
            'keterangan' => 'Revisi.',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('facilities', [
            'id_fasilitas' => $facility->id_fasilitas,
            'nama_fasilitas' => 'Ruang Revisi',
            'media_gambar' => 'facilities/keep.jpg',
        ]);
    }

    public function test_admin_can_edit_doctor_and_schedule(): void
    {
        $doctor = Doctor::create([
            'id_dokter' => (string) Str::uuid(),
            'nama_lengkap' => 'dr. Lama',
            'spesialisasi' => 'Umum',
            'foto_profil' => UploadedFile::fake()->image('old.jpg')->store('doctors', 'public'),
            'status_aktif' => true,
        ]);
        DoctorSchedule::create([
            'id_jadwal' => (string) Str::uuid(),
            'id_dokter' => $doctor->id_dokter,
            'hari' => 'senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
        ]);
        $oldPhoto = $doctor->foto_profil;

        $this->actingAs($this->admin)->put(route('admin.doctor.update', $doctor->id_dokter), [
            'nama_lengkap' => 'dr. Baru, Sp.PD',
            'spesialisasi' => 'Penyakit Dalam',
            'foto_profil' => UploadedFile::fake()->image('new.jpg', 400, 400),
            'hari' => 'rabu',
            'jam_mulai' => '13:00',
            'jam_selesai' => '16:00',
        ])->assertSessionHas('success');

        $doctor->refresh();
        $this->assertSame('dr. Baru, Sp.PD', $doctor->nama_lengkap);
        $this->assertSame('Penyakit Dalam', $doctor->spesialisasi);
        Storage::disk('public')->assertExists($doctor->foto_profil);
        Storage::disk('public')->assertMissing($oldPhoto);
        $this->assertDatabaseHas('doctor_schedules', [
            'id_dokter' => $doctor->id_dokter,
            'hari' => 'rabu',
            'jam_mulai' => '13:00',
            'jam_selesai' => '16:00',
        ]);
        $this->assertSame(1, $doctor->schedules()->count());
    }

    public function test_dashboard_shows_edit_actions(): void
    {
        $doctor = Doctor::create([
            'id_dokter' => (string) Str::uuid(),
            'nama_lengkap' => 'dr. Uji',
            'spesialisasi' => 'Umum',
            'status_aktif' => true,
        ]);
        $facility = Facility::create([
            'id_fasilitas' => (string) Str::uuid(),
            'nama_fasilitas' => 'Ruang Uji',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.doctor.update', $doctor->id_dokter), false)
            ->assertSee(route('admin.facility.update', $facility->id_fasilitas), false)
            ->assertSee('Simpan Perubahan');
    }
}
