<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewsRequest;
use App\Models\News;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $query = News::query()->with('user');

        if ($search = trim((string) $request->input('q'))) {
            $query->whereRaw('LOWER(title) LIKE ?', ['%'.mb_strtolower($search).'%']);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $news = $query->latest('id')->paginate(10)->withQueryString();

        return view('admin.news.index', compact('news'));
    }

    public function create(): View
    {
        return view('admin.news.form', ['news' => new News]);
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['thumbnail']);
        $data['user_id'] = $request->user()->id;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $request->file('thumbnail')->store('news', config('filesystems.uploads_disk', 'public'));
        }
        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        News::create($data);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dibuat.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.form', compact('news'));
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->validated();
        unset($data['thumbnail']);

        if ($request->hasFile('thumbnail')) {
            $newPath = $request->file('thumbnail')->store('news', config('filesystems.uploads_disk', 'public'));
            Media::delete($news->thumbnail_path);
            $data['thumbnail_path'] = $newPath;
        }
        if ($data['status'] === 'published' && empty($data['published_at']) && ! $news->published_at) {
            $data['published_at'] = now();
        }

        $news->update($data);

        return redirect()->route('admin.news.index')->with('success', 'Berita diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        Media::delete($news->thumbnail_path);
        $news->delete();

        return redirect()->route('admin.news.index')->with('success', 'Berita dihapus.');
    }
}
