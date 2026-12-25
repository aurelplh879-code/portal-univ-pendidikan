<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTeachingMaterialRequest;
use App\Http\Requests\UpdateTeachingMaterialRequest;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class TeachingMaterialController extends Controller
{
    public function index(Request $request): View
    {
        $query = TeachingMaterial::query()->with('studyProgram');

        if ($search = trim((string) $request->input('q'))) {
            $needle = '%'.mb_strtolower($search).'%';
            $query->where(function ($sub) use ($needle): void {
                $sub->whereRaw('LOWER(title) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(course_name) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(author_name) LIKE ?', [$needle]);
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }
        if ($request->filled('material_type')) {
            $query->where('material_type', $request->string('material_type')->toString());
        }

        $materials = $query->latest('id')->paginate(10)->withQueryString();

        return view('admin.teaching-materials.index', compact('materials'));
    }

    public function create(): View
    {
        return view('admin.teaching-materials.form', [
            'material' => new TeachingMaterial,
            'programs' => StudyProgram::orderBy('name')->get(),
        ]);
    }

    public function store(StoreTeachingMaterialRequest $request): RedirectResponse
    {
        $data = Arr::except($request->validated(), ['file']);
        $file = $request->file('file');
        $data['file_path'] = $file->store('teaching-materials', config('filesystems.uploads_disk', 'public'));
        $data['file_name'] = $file->getClientOriginalName();
        $data['file_mime'] = $file->getMimeType() ?: $file->getClientMimeType();
        $data['file_size'] = $file->getSize() ?: 0;
        $data['user_id'] = $request->user()->id;

        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        TeachingMaterial::create($data);

        return redirect()->route('admin.teaching-materials.index')->with('success', 'Perangkat ajar berhasil dibuat.');
    }

    public function edit(TeachingMaterial $teachingMaterial): View
    {
        return view('admin.teaching-materials.form', [
            'material' => $teachingMaterial,
            'programs' => StudyProgram::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateTeachingMaterialRequest $request, TeachingMaterial $teachingMaterial): RedirectResponse
    {
        $data = Arr::except($request->validated(), ['file']);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $oldPath = $teachingMaterial->file_path;
            $data['file_path'] = $file->store('teaching-materials', config('filesystems.uploads_disk', 'public'));
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_mime'] = $file->getMimeType() ?: $file->getClientMimeType();
            $data['file_size'] = $file->getSize() ?: 0;
            Media::delete($oldPath);
        }

        if ($data['status'] === 'published' && empty($data['published_at']) && ! $teachingMaterial->published_at) {
            $data['published_at'] = now();
        }

        $teachingMaterial->update($data);

        return redirect()->route('admin.teaching-materials.index')->with('success', 'Perangkat ajar diperbarui.');
    }

    public function destroy(TeachingMaterial $teachingMaterial): RedirectResponse
    {
        Media::delete($teachingMaterial->file_path);
        $teachingMaterial->delete();

        return redirect()->route('admin.teaching-materials.index')->with('success', 'Perangkat ajar dihapus.');
    }
}
