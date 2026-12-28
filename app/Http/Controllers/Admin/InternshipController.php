<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Internship;
use App\Models\Partner;
use App\Support\SlugHelper;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InternshipController extends Controller
{
    public function index(): View
    {
        $internships = Internship::query()
            ->with('partner')
            ->orderByDesc('deadline')
            ->paginate(10);

        return view('admin.internships.index', compact('internships'));
    }

    public function create(): View
    {
        $partners = Partner::query()->orderBy('name')->get(['id', 'name', 'is_active']);

        return view('admin.internships.create', [
            'internship' => new Internship(['quota' => 1, 'is_published' => true]),
            'partners' => $partners,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateInternship($request);
        $validated['slug'] = SlugHelper::unique(Internship::class, $validated['title']);
        $validated['is_published'] = $request->boolean('is_published');

        Internship::query()->create($validated);

        return redirect()
            ->route('admin.internships.index')
            ->with('status', 'Lowongan magang berhasil ditambahkan.');
    }

    public function edit(Internship $internship): View
    {
        $partners = Partner::query()->orderBy('name')->get(['id', 'name', 'is_active']);

        return view('admin.internships.edit', compact('internship', 'partners'));
    }

    public function update(Request $request, Internship $internship): RedirectResponse
    {
        $validated = $this->validateInternship($request);
        $validated['slug'] = SlugHelper::unique(Internship::class, $validated['title'], $internship->id);
        $validated['is_published'] = $request->boolean('is_published');

        $internship->update($validated);

        return redirect()
            ->route('admin.internships.index')
            ->with('status', 'Lowongan magang berhasil diperbarui.');
    }

    public function destroy(Internship $internship): RedirectResponse
    {
        $internship->delete();

        return redirect()
            ->route('admin.internships.index')
            ->with('status', 'Lowongan magang berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateInternship(Request $request): array
    {
        return $request->validate([
            'partner_id' => ['required', 'integer', 'exists:partners,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'requirements' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'quota' => ['required', 'integer', 'min:1', 'max:1000'],
            'deadline' => ['required', 'date'],
            'apply_url' => ['nullable', 'url:http,https', 'max:500'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'partner_id.required' => 'Mitra industri wajib dipilih.',
            'partner_id.exists' => 'Mitra industri tidak ditemukan.',
            'title.required' => 'Judul posisi magang wajib diisi.',
            'description.required' => 'Deskripsi pekerjaan wajib diisi.',
            'requirements.required' => 'Syarat pendaftaran wajib diisi.',
            'location.required' => 'Lokasi penempatan wajib diisi.',
            'quota.required' => 'Kuota wajib diisi.',
            'quota.integer' => 'Kuota harus berupa angka bulat.',
            'quota.min' => 'Kuota minimal 1 mahasiswa.',
            'deadline.required' => 'Batas daftar wajib diisi.',
            'deadline.date' => 'Format batas daftar tidak valid.',
            'apply_url.url' => 'Tautan daftar harus diawali http:// atau https://.',
        ]);
    }
}
