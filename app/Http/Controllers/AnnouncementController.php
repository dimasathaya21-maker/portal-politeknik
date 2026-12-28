<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Contracts\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::query()
            ->published()
            ->orderByDesc('published_at')
            ->paginate(10);

        return view('announcements.index', compact('announcements'));
    }

    public function show(string $slug): View
    {
        $announcement = Announcement::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $otherAnnouncements = Announcement::query()
            ->published()
            ->where('id', '!=', $announcement->id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('announcements.show', compact('announcement', 'otherAnnouncements'));
    }
}
