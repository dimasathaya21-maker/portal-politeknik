<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Contracts\View\View;

class PartnerController extends Controller
{
    public function index(): View
    {
        $partners = Partner::query()
            ->active()
            ->withCount('activeInternships')
            ->orderBy('name')
            ->get();

        return view('partners.index', compact('partners'));
    }
}
