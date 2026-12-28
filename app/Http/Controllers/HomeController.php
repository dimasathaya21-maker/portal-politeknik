<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Internship;
use App\Models\News;
use App\Models\Partner;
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

        $partners = Partner::query()
            ->active()
            ->orderBy('name')
            ->limit(4)
            ->get();

        $latestInternships = Internship::query()
            ->active()
            ->with('partner')
            ->orderBy('deadline')
            ->limit(3)
            ->get();

        $activePartnerCount = Partner::query()->active()->count();

        return view('home', compact(
            'latestNews',
            'latestAnnouncements',
            'studyPrograms',
            'facilities',
            'partners',
            'latestInternships',
            'activePartnerCount',
        ));
    }
}
