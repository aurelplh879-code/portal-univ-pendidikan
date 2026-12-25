<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use Illuminate\View\View;

class PublicStudyProgramController extends Controller
{
    public function index(): View
    {
        $programs = StudyProgram::where('is_active', true)->orderBy('name')->paginate(9)->withQueryString();

        return view('public.study-programs.index', compact('programs'));
    }

    public function show(string $slug): View
    {
        $program = StudyProgram::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $materials = $program->teachingMaterials()
            ->where('status', 'published')->latest('published_at')->paginate(6)->withQueryString();

        return view('public.study-programs.show', compact('program', 'materials'));
    }
}
