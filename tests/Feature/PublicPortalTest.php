<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_return_200(): void
    {
        $program = StudyProgram::create([
            'code' => 'PGSD', 'name' => 'Pendidikan Guru Sekolah Dasar', 'degree' => 'S1',
            'accreditation' => 'Unggul', 'faculty' => 'Fakultas Ilmu Pendidikan',
            'summary' => 'Ringkasan', 'description' => 'Deskripsi', 'is_active' => true,
        ]);
        $news = News::create([
            'title' => 'Berita Pembuka', 'excerpt' => 'Ringkasan berita',
            'content' => 'Isi berita lengkap', 'status' => 'published', 'published_at' => now(),
        ]);
        $announcement = Announcement::create([
            'title' => 'Pengumuman Pembuka', 'content' => 'Isi pengumuman',
            'is_pinned' => true, 'status' => 'published', 'published_at' => now(),
        ]);
        Facility::create([
            'name' => 'Perpustakaan', 'category' => 'perpustakaan', 'location' => 'Gedung B',
            'capacity' => 100, 'description' => 'Perpustakaan kampus', 'is_featured' => true,
        ]);
        TeachingMaterial::create([
            'study_program_id' => $program->id, 'title' => 'RPS Media', 'course_name' => 'Media',
            'author_name' => 'Dosen', 'material_type' => 'rps', 'academic_year' => '2026/2027',
            'semester' => 'ganjil', 'description' => 'Deskripsi', 'file_path' => 'teaching-materials/x.pdf',
            'file_name' => 'x.pdf', 'file_mime' => 'application/pdf', 'file_size' => 100,
            'status' => 'published', 'published_at' => now(),
        ]);

        $this->get('/')->assertOk()->assertSee('Berita Pembuka');
        $this->get('/profil')->assertOk();
        $this->get('/program-studi')->assertOk()->assertSee('Pendidikan Guru Sekolah Dasar');
        $this->get('/program-studi/'.$program->slug)->assertOk()->assertSee('RPS Media');
        $this->get('/fasilitas')->assertOk()->assertSee('Perpustakaan');
        $this->get('/berita')->assertOk()->assertSee('Berita Pembuka');
        $this->get('/pengumuman')->assertOk()->assertSee('Pengumuman Pembuka');
        $this->get('/pengumuman/'.$announcement->slug)->assertOk()->assertSee('Isi pengumuman');
        $this->get('/berita/'.$news->slug)->assertOk()->assertSee('Isi berita lengkap');
    }

    public function test_news_detail_displays_content_by_unique_slug(): void
    {
        News::create([
            'title' => 'Judul Kembar', 'excerpt' => 'Ringkasan pertama',
            'content' => 'Konten pertama', 'status' => 'published', 'published_at' => now()->subDay(),
        ]);
        $second = News::create([
            'title' => 'Judul Kembar', 'excerpt' => 'Ringkasan kedua',
            'content' => 'Konten kedua', 'status' => 'published', 'published_at' => now(),
        ]);

        $this->assertSame('judul-kembar-2', $second->slug);

        $this->get('/berita/judul-kembar')->assertOk()->assertSee('Konten pertama');
        $this->get('/berita/'.$second->slug)->assertOk()->assertSee('Konten kedua');
    }

    public function test_news_listing_is_paginated(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            News::create([
                'title' => sprintf('Berita Uji Nomor %02d', $i),
                'excerpt' => 'Ringkasan '.$i,
                'content' => 'Konten '.$i,
                'status' => 'published',
                'published_at' => now()->subMinutes($i),
            ]);
        }

        $response = $this->get('/berita');
        $response->assertOk();
        $response->assertSee('Berita Uji Nomor 01');
        $response->assertDontSee('Berita Uji Nomor 12');

        $this->get('/berita?page=2')->assertOk()->assertSee('Berita Uji Nomor 12');
    }

    public function test_draft_news_and_announcements_are_hidden_from_public(): void
    {
        $news = News::create([
            'title' => 'Berita Draft', 'excerpt' => 'x', 'content' => 'y', 'status' => 'draft',
        ]);
        $announcement = Announcement::create([
            'title' => 'Pengumuman Draft', 'content' => 'y', 'status' => 'draft',
        ]);

        $this->get('/berita')->assertOk()->assertDontSee('Berita Draft');
        $this->get('/berita/'.$news->slug)->assertNotFound();
        $this->get('/pengumuman')->assertOk()->assertDontSee('Pengumuman Draft');
        $this->get('/pengumuman/'.$announcement->slug)->assertNotFound();
    }
}
