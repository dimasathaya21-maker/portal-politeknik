<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Issue;
use App\Models\Journal;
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

        $journals = Journal::query()
            ->withCount('issues')
            ->orderBy('name')
            ->limit(3)
            ->get();

        $latestIssues = Issue::query()
            ->with('journal')
            ->orderByDesc('published_at')
            ->orderByDesc('year')
            ->orderByDesc('volume')
            ->orderByDesc('number')
            ->limit(3)
            ->get();

        $studyProgramCount = StudyProgram::query()->active()->count();
        $journalCount = Journal::query()->count();
        $issueCount = Issue::query()->count();

        return view('home', compact(
            'latestNews',
            'latestAnnouncements',
            'studyPrograms',
            'facilities',
            'journals',
            'latestIssues',
            'studyProgramCount',
            'journalCount',
            'issueCount',
        ));
    }
}
