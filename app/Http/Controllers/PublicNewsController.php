<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicNewsController extends Controller
{
    public function index(Request $request): View
    {
        $query = News::query()->where('status', 'published');

        if ($search = trim((string) $request->input('q'))) {
            $query->whereRaw('LOWER(title) LIKE ?', ['%'.mb_strtolower($search).'%']);
        }

        $news = $query->orderByDesc('published_at')->latest('id')->paginate(9)->withQueryString();

        return view('public.news.index', compact('news'));
    }

    public function show(string $slug): View
    {
        $news = News::where('slug', $slug)->where('status', 'published')->firstOrFail();
        $related = News::where('status', 'published')->where('id', '!=', $news->id)
            ->orderByDesc('published_at')->limit(3)->get();

        return view('public.news.show', compact('news', 'related'));
    }
}
