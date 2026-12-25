<?php

namespace Tests\Feature;

use App\Models\TeachingMaterial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicTeachingMaterialTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['filesystems.uploads_disk' => 'public']);
        Storage::fake('public');
    }

    private function makeMaterial(array $overrides = []): TeachingMaterial
    {
        $program = \App\Models\StudyProgram::firstOrCreate(
            ['code' => 'PEND-INF'],
            [
                'name' => 'Pendidikan Informatika', 'degree' => 'S1',
                'accreditation' => 'Unggul', 'faculty' => 'Fakultas Teknologi',
                'summary' => 'Ringkasan', 'description' => 'Deskripsi', 'is_active' => true,
            ],
        );

        $path = 'teaching-materials/contoh.pdf';
        Storage::disk('public')->put($path, '%PDF-1.4 test');

        return TeachingMaterial::create(array_merge([
            'study_program_id' => $program->id,
            'title' => 'RPS Algoritma',
            'course_name' => 'Algoritma dan Pemrograman',
            'course_code' => 'INF101',
            'author_name' => 'Dr. Rina',
            'material_type' => 'rps',
            'academic_year' => '2026/2027',
            'semester' => 'ganjil',
            'description' => 'Deskripsi perangkat ajar.',
            'file_path' => $path,
            'file_name' => 'rps-algoritma.pdf',
            'file_mime' => 'application/pdf',
            'file_size' => 1024,
            'status' => 'published',
            'published_at' => now(),
        ], $overrides));
    }

    public function test_index_only_lists_published_materials_and_supports_filters(): void
    {
        $this->makeMaterial(['title' => 'RPS Algoritma Terbit']);
        $this->makeMaterial(['title' => 'Modul Ajar Rahasia', 'status' => 'draft', 'material_type' => 'modul_ajar']);
        $this->makeMaterial(['title' => 'Bahan Tayang Basis Data', 'material_type' => 'bahan_tayang', 'course_name' => 'Basis Data']);

        $response = $this->get('/perangkat-ajar');
        $response->assertOk();
        $response->assertSee('RPS Algoritma Terbit');
        $response->assertDontSee('Modul Ajar Rahasia');

        $this->get('/perangkat-ajar?q=basis')->assertOk()->assertSee('Bahan Tayang Basis Data')->assertDontSee('RPS Algoritma Terbit');
        $this->get('/perangkat-ajar?material_type=rps')->assertOk()->assertSee('RPS Algoritma Terbit')->assertDontSee('Bahan Tayang Basis Data');
        $this->get('/perangkat-ajar?study_program_id='.$this->makeMaterial()->study_program_id)
            ->assertOk()->assertSee('RPS Algoritma');
    }

    public function test_published_material_can_be_downloaded_and_increments_counter(): void
    {
        $material = $this->makeMaterial(['download_count' => 0]);

        $response = $this->get('/perangkat-ajar/'.$material->slug.'/download');

        $response->assertOk();
        $response->assertDownload('rps-algoritma.pdf');
        $this->assertDatabaseHas('teaching_materials', [
            'id' => $material->id,
            'download_count' => 1,
        ]);
    }

    public function test_draft_material_detail_and_download_return_404(): void
    {
        $material = $this->makeMaterial(['status' => 'draft']);

        $this->get('/perangkat-ajar/'.$material->slug)->assertNotFound();
        $this->get('/perangkat-ajar/'.$material->slug.'/download')->assertNotFound();
        $this->assertDatabaseHas('teaching_materials', ['id' => $material->id, 'download_count' => 0]);
    }

    public function test_download_returns_404_when_file_is_missing_from_storage(): void
    {
        $material = $this->makeMaterial();
        Storage::disk('public')->delete($material->file_path);

        $this->get('/perangkat-ajar/'.$material->slug.'/download')->assertNotFound();
    }

    public function test_detail_page_shows_published_material_information(): void
    {
        $material = $this->makeMaterial();

        $this->get('/perangkat-ajar/'.$material->slug)
            ->assertOk()
            ->assertSee('RPS Algoritma')
            ->assertSee('Algoritma dan Pemrograman')
            ->assertSee('Dr. Rina')
            ->assertSee('Unduh Perangkat Ajar');
    }
}
