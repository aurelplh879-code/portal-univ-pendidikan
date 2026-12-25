<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditorScopeRestrictionTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_can_manage_news_and_announcements(): void
    {
        $editor = User::factory()->editor()->create();
        $this->actingAs($editor);

        $this->get('/admin/dashboard')->assertOk();
        $this->get('/admin/news')->assertOk();
        $this->get('/admin/announcements')->assertOk();
        $this->get('/admin/teaching-materials')->assertOk();

        $this->post('/admin/news', [
            'title' => 'Berita Editor', 'excerpt' => 'Ringkasan', 'content' => 'Isi berita', 'status' => 'published',
        ])->assertRedirect(route('admin.news.index'));
        $this->assertDatabaseHas('news', ['title' => 'Berita Editor', 'user_id' => $editor->id]);

        $this->post('/admin/announcements', [
            'title' => 'Pengumuman Editor', 'content' => 'Isi pengumuman', 'status' => 'published',
        ])->assertRedirect(route('admin.announcements.index'));
        $this->assertDatabaseHas('announcements', ['title' => 'Pengumuman Editor', 'user_id' => $editor->id]);
    }

    public function test_editor_is_forbidden_from_admin_only_master_data(): void
    {
        $editor = User::factory()->editor()->create();
        $this->actingAs($editor);

        $this->get('/admin/study-programs')->assertForbidden();
        $this->post('/admin/study-programs', [])->assertForbidden();
        $this->get('/admin/facilities')->assertForbidden();
        $this->post('/admin/facilities', [])->assertForbidden();
        $this->get('/admin/settings')->assertForbidden();
        $this->put('/admin/settings', [])->assertForbidden();
        $this->get('/admin/users')->assertForbidden();
    }

    public function test_admin_can_access_master_data_and_settings(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->get('/admin/study-programs')->assertOk();
        $this->get('/admin/facilities')->assertOk();
        $this->get('/admin/settings')->assertOk();
        $this->get('/admin/users')->assertOk();

        $this->post('/admin/study-programs', [
            'code' => 'PEND-MAT', 'name' => 'Pendidikan Matematika', 'degree' => 'S1',
            'accreditation' => 'Baik Sekali', 'faculty' => 'Fakultas MIPA',
            'summary' => 'Ringkasan', 'description' => 'Deskripsi', 'is_active' => '1',
        ])->assertRedirect(route('admin.study-programs.index'));
        $this->assertDatabaseHas('study_programs', ['code' => 'PEND-MAT', 'slug' => 'pendidikan-matematika']);

        $this->post('/admin/facilities', [
            'name' => 'Lab Microteaching', 'category' => 'laboratorium', 'location' => 'Gedung A',
            'capacity' => 40, 'description' => 'Laboratorium latihan mengajar', 'is_featured' => '1',
        ])->assertRedirect(route('admin.facilities.index'));
        $this->assertDatabaseHas('facilities', ['slug' => 'lab-microteaching']);
    }
}
