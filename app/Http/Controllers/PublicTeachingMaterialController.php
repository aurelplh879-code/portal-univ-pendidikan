<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicTeachingMaterialController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'study_program_id', 'material_type', 'semester', 'academic_year']);
        $query = TeachingMaterial::query()->with('studyProgram')->where('status', 'published');

        if ($search = trim((string) ($filters['q'] ?? ''))) {
            $needle = '%'.mb_strtolower($search).'%';
            $query->where(function ($sub) use ($needle): void {
                $sub->whereRaw('LOWER(title) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(course_name) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(author_name) LIKE ?', [$needle]);
            });
        }

        if (! empty($filters['study_program_id'])) {
            $query->where('study_program_id', $filters['study_program_id']);
        }
        if (! empty($filters['material_type'])) {
            $query->where('material_type', $filters['material_type']);
        }
        if (! empty($filters['semester'])) {
            $query->where('semester', $filters['semester']);
        }
        if (! empty($filters['academic_year'])) {
            $query->where('academic_year', $filters['academic_year']);
        }

        $materials = $query->orderByDesc('published_at')->latest('id')->paginate(9)->withQueryString();
        $programs = StudyProgram::where('is_active', true)->orderBy('name')->get();
        $academicYears = TeachingMaterial::where('status', 'published')
            ->whereNotNull('academic_year')->distinct()->orderByDesc('academic_year')->pluck('academic_year');

        return view('public.materials.index', compact('materials', 'programs', 'academicYears', 'filters'));
    }

    public function show(string $slug): View
    {
        $material = TeachingMaterial::with('studyProgram')
            ->where('slug', $slug)->where('status', 'published')->firstOrFail();

        $related = TeachingMaterial::with('studyProgram')
            ->where('status', 'published')
            ->where('study_program_id', $material->study_program_id)
            ->where('id', '!=', $material->id)
            ->orderByDesc('download_count')->limit(3)->get();

        return view('public.materials.show', compact('material', 'related'));
    }

    public function download(string $slug): StreamedResponse
    {
        $material = TeachingMaterial::where('slug', $slug)->where('status', 'published')->firstOrFail();
        $disk = Storage::disk(config('filesystems.uploads_disk', 'public'));

        if (! $material->file_path || ! $disk->exists($material->file_path)) {
            abort(404);
        }

        $material->increment('download_count');

        return $disk->download($material->file_path, $material->file_name ?: basename($material->file_path));
    }
}
