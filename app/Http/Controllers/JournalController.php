<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\Journal;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim((string) ($validated['q'] ?? ''));

        $journals = Journal::query()
            ->withCount('issues')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $needle = '%'.mb_strtolower($search).'%';
                $query->where(function (Builder $sub) use ($needle): void {
                    $sub->whereRaw('LOWER(name) LIKE ?', [$needle])
                        ->orWhereRaw('LOWER(COALESCE(issn, \'\')) LIKE ?', [$needle])
                        ->orWhereRaw('LOWER(description) LIKE ?', [$needle]);
                });
            })
            ->orderBy('name')
            ->get();

        return view('journals.index', compact('journals', 'search'));
    }

    public function show(string $slug): View
    {
        $journal = Journal::query()
            ->withCount('issues')
            ->where('slug', $slug)
            ->firstOrFail();

        $issues = $journal->issues()
            ->orderByDesc('published_at')
            ->orderByDesc('year')
            ->orderByDesc('volume')
            ->orderByDesc('number')
            ->get();

        return view('journals.show', compact('journal', 'issues'));
    }

    public function showIssue(string $slug, Issue $issue): View
    {
        $journal = Journal::query()
            ->where('slug', $slug)
            ->firstOrFail();

        abort_if($issue->journal_id !== $journal->id, 404);

        $otherIssues = $journal->issues()
            ->where('id', '!=', $issue->id)
            ->orderByDesc('published_at')
            ->orderByDesc('year')
            ->orderByDesc('volume')
            ->orderByDesc('number')
            ->limit(4)
            ->get();

        return view('journals.issue', compact('journal', 'issue', 'otherIssues'));
    }
}
