<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\View\View;

class PublicAnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::where('status', 'published')
            ->orderByDesc('is_pinned')->orderByDesc('published_at')
            ->paginate(9)->withQueryString();

        return view('public.announcements.index', compact('announcements'));
    }

    public function show(string $slug): View
    {
        $announcement = Announcement::where('slug', $slug)->where('status', 'published')->firstOrFail();

        return view('public.announcements.show', compact('announcement'));
    }
}
