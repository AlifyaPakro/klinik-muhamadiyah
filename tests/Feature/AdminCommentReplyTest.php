<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminCommentReplyTest extends TestCase
{
    public function test_dashboard_comment_detail_shows_full_comment_and_mailto_reply(): void
    {
        $comment = Comment::create([
            'id_komentar' => (string) Str::uuid(),
            'nama_lengkap' => 'Budi Santoso',
            'email' => 'budi.santoso@example.com',
            'isi_komentar' => 'Pelayanan sangat ramah dan cepat, dokter menjelaskan dengan sabar, ruangan bersih, antrian tidak lama dan obatnya manjur.',
            'rating' => 5,
        ]);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('budi.santoso@example.com')
            ->assertSee('Pelayanan sangat ramah dan cepat, dokter menjelaskan dengan sabar, ruangan bersih, antrian tidak lama dan obatnya manjur.')
            ->assertSee('mailto:budi.santoso@example.com', false)
            ->assertSee('Balas via Email');
    }
}
