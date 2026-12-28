<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Internship;
use App\Models\News;
use App\Models\Partner;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'partners' => Partner::query()->count(),
            'active_partners' => Partner::query()->active()->count(),
            'active_internships' => Internship::query()->active()->count(),
            'total_internships' => Internship::query()->count(),
            'news' => News::query()->count(),
            'announcements' => Announcement::query()->count(),
            'study_programs' => StudyProgram::query()->count(),
            'facilities' => Facility::query()->count(),
        ];

        $recentInternships = Internship::query()
            ->active()
            ->with('partner')
            ->orderBy('deadline')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentInternships'));
    }
}
