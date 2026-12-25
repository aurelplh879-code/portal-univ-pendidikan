<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudyProgramRequest;
use App\Models\StudyProgram;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $programs = StudyProgram::query()->latest('id')->paginate(10)->withQueryString();

        return view('admin.study-programs.index', compact('programs'));
    }

    public function create(): View
    {
        return view('admin.study-programs.form', ['program' => new StudyProgram]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);
        $data['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('study-programs', config('filesystems.uploads_disk', 'public'));
        }

        StudyProgram::create($data);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil dibuat.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.form', ['program' => $studyProgram]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);
        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }

        if ($request->hasFile('image')) {
            $newPath = $request->file('image')->store('study-programs', config('filesystems.uploads_disk', 'public'));
            Media::delete($studyProgram->image_path);
            $data['image_path'] = $newPath;
        }

        $studyProgram->update($data);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        Media::delete($studyProgram->image_path);
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi dihapus.');
    }
}
