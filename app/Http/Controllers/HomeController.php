<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\SiteSetting;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::pluck('value', 'key');
        $programs = StudyProgram::where('is_active', true)->orderBy('name')->limit(4)->get();
        $materials = TeachingMaterial::with('studyProgram')
            ->where('status', 'published')
            ->orderByDesc('download_count')->latest('id')->limit(3)->get();
        $news = News::where('status', 'published')->orderByDesc('published_at')->limit(3)->get();
        $announcements = Announcement::where('status', 'published')
            ->orderByDesc('is_pinned')->orderByDesc('published_at')->limit(4)->get();
        $facilities = Facility::orderByDesc('is_featured')->orderBy('name')->limit(3)->get();

        $stats = [
            'programs' => StudyProgram::where('is_active', true)->count(),
            'materials' => TeachingMaterial::where('status', 'published')->count(),
            'downloads' => (int) TeachingMaterial::sum('download_count'),
        ];

        return view('home', compact('settings', 'programs', 'materials', 'news', 'announcements', 'facilities', 'stats'));
    }

    public function profile(): View
    {
        return view('profil', [
            'settings' => SiteSetting::pluck('value', 'key'),
            'stats' => [
                'programs' => StudyProgram::where('is_active', true)->count(),
                'materials' => TeachingMaterial::where('status', 'published')->count(),
                'downloads' => (int) TeachingMaterial::sum('download_count'),
                'facilities' => Facility::count(),
            ],
        ]);
    }
}
