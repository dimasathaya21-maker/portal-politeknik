<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $latestNews = News::query()
            ->published()
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $latestAnnouncements = Announcement::query()
            ->published()
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $studyPrograms = StudyProgram::query()
            ->active()
            ->limit(4)
            ->get();

        $facilities = Facility::query()
            ->active()
            ->limit(4)
            ->get();

        $studyProgramCount = StudyProgram::query()->active()->count();
        $facilityCount = Facility::query()->active()->count();
        $newsCount = News::query()->published()->count();

        return view('home', compact(
            'latestNews',
            'latestAnnouncements',
            'studyPrograms',
            'facilities',
            'studyProgramCount',
            'facilityCount',
            'newsCount',
        ));
    }
}
