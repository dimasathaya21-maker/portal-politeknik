<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Issue;
use App\Models\Journal;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'journals' => Journal::query()->count(),
            'issues' => Issue::query()->count(),
            'news' => News::query()->count(),
            'announcements' => Announcement::query()->count(),
            'study_programs' => StudyProgram::query()->count(),
            'facilities' => Facility::query()->count(),
        ];

        $recentIssues = Issue::query()
            ->with('journal')
            ->orderByDesc('published_at')
            ->orderByDesc('year')
            ->orderByDesc('volume')
            ->orderByDesc('number')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentIssues'));
    }
}
