<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'study_programs' => StudyProgram::count(),
            'news' => News::count(),
            'announcements' => Announcement::count(),
            'facilities' => Facility::count(),
            'materials' => TeachingMaterial::count(),
            'downloads' => (int) TeachingMaterial::sum('download_count'),
        ];
        $topMaterials = TeachingMaterial::with('studyProgram')
            ->orderByDesc('download_count')->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'topMaterials'));
    }
}
