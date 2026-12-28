<?php

namespace App\Http\Controllers;

use App\Models\Internship;
use App\Models\Partner;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class InternshipController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'partner' => ['nullable', 'string', 'max:120'],
        ]);

        $search = trim((string) ($validated['q'] ?? ''));
        $selectedPartner = trim((string) ($validated['partner'] ?? ''));

        $internships = Internship::query()
            ->active()
            ->with('partner')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $needle = '%'.mb_strtolower($search).'%';
                $query->where(function (Builder $sub) use ($needle): void {
                    $sub->whereRaw('LOWER(title) LIKE ?', [$needle])
                        ->orWhereRaw('LOWER(location) LIKE ?', [$needle])
                        ->orWhereRaw('LOWER(description) LIKE ?', [$needle])
                        ->orWhereHas('partner', fn (Builder $partnerQuery) => $partnerQuery->whereRaw('LOWER(name) LIKE ?', [$needle]));
                });
            })
            ->when($selectedPartner !== '', function (Builder $query) use ($selectedPartner): void {
                $query->whereHas('partner', fn (Builder $partnerQuery) => $partnerQuery->where('slug', $selectedPartner));
            })
            ->orderBy('deadline')
            ->get();

        $partners = Partner::query()
            ->active()
            ->whereHas('activeInternships')
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        return view('internships.index', compact(
            'internships',
            'partners',
            'search',
            'selectedPartner',
        ));
    }

    public function show(string $slug): View
    {
        $internship = Internship::query()
            ->active()
            ->with('partner')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('internships.show', compact('internship'));
    }
}
