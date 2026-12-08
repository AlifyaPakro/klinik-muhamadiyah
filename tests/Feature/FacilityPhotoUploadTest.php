<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FacilityPhotoUploadTest extends TestCase
{
    public function test_admin_can_add_facility_with_photo_and_photo_shows_on_fasilitas_page(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.facility.store'), [
            'nama_fasilitas' => 'Ruang Periksa Umum',
            'keterangan' => 'Ruang periksa yang bersih dan nyaman.',
            'media_gambar' => UploadedFile::fake()->image('ruang.jpg', 800, 600),
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $facility = Facility::where('nama_fasilitas', 'Ruang Periksa Umum')->firstOrFail();
        $this->assertNotEmpty($facility->media_gambar);
        Storage::disk('public')->assertExists($facility->media_gambar);

        $this->get(route('fasilitas'))
            ->assertOk()
            ->assertSee('storage/'.$facility->media_gambar, false);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('id="file_facility"', false)
            ->assertSee('storage/'.$facility->media_gambar, false);
    }

    public function test_admin_can_add_facility_without_photo(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post(route('admin.facility.store'), [
            'nama_fasilitas' => 'Ruang Tunggu',
            'keterangan' => 'Nyaman.',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('facilities', [
            'nama_fasilitas' => 'Ruang Tunggu',
            'media_gambar' => null,
        ]);
    }
}
