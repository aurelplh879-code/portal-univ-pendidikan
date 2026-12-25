<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FacilityRequest;
use App\Models\Facility;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        $facilities = Facility::query()->latest('id')->paginate(10)->withQueryString();

        return view('admin.facilities.index', compact('facilities'));
    }

    public function create(): View
    {
        return view('admin.facilities.form', ['facility' => new Facility]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('facilities', config('filesystems.uploads_disk', 'public'));
        }

        Facility::create($data);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil dibuat.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.form', compact('facility'));
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $newPath = $request->file('image')->store('facilities', config('filesystems.uploads_disk', 'public'));
            Media::delete($facility->image_path);
            $data['image_path'] = $newPath;
        }

        $facility->update($data);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        Media::delete($facility->image_path);
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas dihapus.');
    }
}
