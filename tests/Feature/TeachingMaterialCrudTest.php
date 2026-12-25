<?php

namespace Tests\Feature;

use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeachingMaterialCrudTest extends TestCase
{
    use RefreshDatabase;

    private StudyProgram $program;

    protected function setUp(): void
    {
        parent::setUp();
        config(['filesystems.uploads_disk' => 'public']);
        Storage::fake('public');

        $this->program = StudyProgram::create([
            'code' => 'PEND-INF',
            'name' => 'Pendidikan Informatika',
            'degree' => 'S1',
            'accreditation' => 'Unggul',
            'faculty' => 'Fakultas Teknologi',
            'summary' => 'Ringkasan prodi',
            'description' => 'Deskripsi prodi',
            'is_active' => true,
        ]);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'study_program_id' => $this->program->id,
            'title' => 'RPS Algoritma dan Pemrograman',
            'course_name' => 'Algoritma dan Pemrograman',
            'course_code' => 'INF101',
            'author_name' => 'Dr. Rina Wijaya',
            'material_type' => 'rps',
            'academic_year' => '2026/2027',
            'semester' => 'ganjil',
            'description' => 'Rencana pembelajaran semester.',
            'status' => 'published',
        ], $overrides);
    }

    public function test_editor_can_create_update_and_delete_material_with_file(): void
    {
        $editor = User::factory()->editor()->create();
        $this->actingAs($editor);

        $file = UploadedFile::fake()->create('rps-algoritma.pdf', 500, 'application/pdf');
        $this->post('/admin/teaching-materials', $this->payload(['file' => $file]))
            ->assertRedirect(route('admin.teaching-materials.index'));

        $material = TeachingMaterial::firstOrFail();
        $this->assertSame('rps-algoritma.pdf', $material->file_name);
        $this->assertSame('application/pdf', $material->file_mime);
        $this->assertSame('published', $material->status);
        $this->assertNotNull($material->published_at);
        Storage::disk('public')->assertExists($material->file_path);

        $oldPath = $material->file_path;
        $newFile = UploadedFile::fake()->create('modul-basis-data.docx', 300, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');
        $this->put('/admin/teaching-materials/'.$material->id, $this->payload([
            'title' => 'Modul Ajar Basis Data',
            'material_type' => 'modul_ajar',
            'semester' => 'genap',
            'file' => $newFile,
        ]))->assertRedirect(route('admin.teaching-materials.index'));

        $material->refresh();
        $this->assertSame('Modul Ajar Basis Data', $material->title);
        $this->assertSame('modul-basis-data.docx', $material->file_name);
        $this->assertSame('modul-ajar-basis-data', $material->slug);
        Storage::disk('public')->assertExists($material->file_path);
        Storage::disk('public')->assertMissing($oldPath);

        $finalPath = $material->file_path;
        $this->delete('/admin/teaching-materials/'.$material->id)
            ->assertRedirect(route('admin.teaching-materials.index'));
        $this->assertDatabaseMissing('teaching_materials', ['id' => $material->id]);
        Storage::disk('public')->assertMissing($finalPath);
    }

    public function test_admin_can_create_material_and_duplicate_titles_get_unique_slugs(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        foreach (['RPS Yang Sama', 'RPS Yang Sama'] as $i => $title) {
            $file = UploadedFile::fake()->create('rps-'.$i.'.pdf', 100, 'application/pdf');
            $this->post('/admin/teaching-materials', $this->payload(['title' => $title, 'file' => $file]))
                ->assertRedirect(route('admin.teaching-materials.index'));
        }

        $slugs = TeachingMaterial::orderBy('id')->pluck('slug')->all();
        $this->assertCount(2, $slugs);
        $this->assertSame('rps-yang-sama', $slugs[0]);
        $this->assertSame('rps-yang-sama-2', $slugs[1]);
    }

    public function test_invalid_file_and_missing_required_fields_are_rejected(): void
    {
        $editor = User::factory()->editor()->create();
        $this->actingAs($editor);

        $badFile = UploadedFile::fake()->create('virus.exe', 10, 'application/x-msdownload');
        $this->post('/admin/teaching-materials', $this->payload(['file' => $badFile]))
            ->assertSessionHasErrors('file');

        $phpFile = UploadedFile::fake()->create('shell.php', 10, 'application/x-php');
        $this->post('/admin/teaching-materials', $this->payload(['file' => $phpFile]))
            ->assertSessionHasErrors('file');

        $this->post('/admin/teaching-materials', ['file' => UploadedFile::fake()->create('kosong.pdf', 10, 'application/pdf')])
            ->assertSessionHasErrors(['title', 'study_program_id', 'course_name', 'author_name', 'material_type', 'semester', 'description', 'status']);

        $this->post('/admin/teaching-materials', $this->payload(['material_type' => 'tidak-valid', 'semester' => 'libur']))
            ->assertSessionHasErrors(['material_type', 'semester']);

        $this->assertDatabaseCount('teaching_materials', 0);
    }

    public function test_file_size_limit_rejects_files_over_4_mb(): void
    {
        $editor = User::factory()->editor()->create();
        $this->actingAs($editor);

        $tooBig = UploadedFile::fake()->create('besar.pdf', 4200, 'application/pdf');
        $this->post('/admin/teaching-materials', $this->payload(['file' => $tooBig]))
            ->assertSessionHasErrors('file');
        $this->assertDatabaseCount('teaching_materials', 0);

        $allowed = UploadedFile::fake()->create('pas.pdf', 3994, 'application/pdf');
        $this->post('/admin/teaching-materials', $this->payload(['file' => $allowed]))
            ->assertRedirect(route('admin.teaching-materials.index'));
        $this->assertDatabaseCount('teaching_materials', 1);
    }

    public function test_material_index_is_paginated_and_searchable(): void
    {
        $editor = User::factory()->editor()->create();
        $this->actingAs($editor);

        for ($i = 1; $i <= 12; $i++) {
            TeachingMaterial::create([
                'study_program_id' => $this->program->id,
                'title' => sprintf('Bahan Ajar Nomor %02d', $i),
                'course_name' => 'Mata Kuliah '.$i,
                'author_name' => 'Dosen '.$i,
                'material_type' => 'rps',
                'academic_year' => '2026/2027',
                'semester' => 'ganjil',
                'description' => 'Deskripsi',
                'file_path' => 'teaching-materials/file-'.$i.'.pdf',
                'file_name' => 'file-'.$i.'.pdf',
                'file_mime' => 'application/pdf',
                'file_size' => 1024,
                'status' => 'published',
            ]);
        }

        $this->get('/admin/teaching-materials')->assertOk()->assertSee('Bahan Ajar Nomor 12');
        $this->get('/admin/teaching-materials?q=Nomor+03')->assertOk()->assertSee('Bahan Ajar Nomor 03');
    }

    public function test_editor_update_without_file_keeps_existing_file(): void
    {
        $editor = User::factory()->editor()->create();
        $this->actingAs($editor);

        $file = UploadedFile::fake()->create('awal.pdf', 100, 'application/pdf');
        $this->post('/admin/teaching-materials', $this->payload(['file' => $file]))->assertRedirect();
        $material = TeachingMaterial::firstOrFail();
        $path = $material->file_path;

        $this->put('/admin/teaching-materials/'.$material->id, $this->payload(['title' => 'Judul Diperbarui']))
            ->assertRedirect(route('admin.teaching-materials.index'));

        $material->refresh();
        $this->assertSame('Judul Diperbarui', $material->title);
        $this->assertSame($path, $material->file_path);
        Storage::disk('public')->assertExists($path);
    }
}
