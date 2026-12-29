<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Journal;
use App\Support\MediaStorage;
use App\Support\SlugHelper;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    public function index(): View
    {
        $journals = Journal::query()
            ->withCount('issues')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.journals.index', compact('journals'));
    }

    public function create(): View
    {
        return view('admin.journals.create', [
            'journal' => new Journal,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateJournal($request);
        $validated['slug'] = SlugHelper::unique(Journal::class, $validated['name']);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = MediaStorage::upload($request->file('cover_image'), 'journals');
        } else {
            unset($validated['cover_image']);
        }

        unset($validated['remove_cover_image']);

        Journal::query()->create($validated);

        return redirect()
            ->route('admin.journals.index')
            ->with('status', 'Jurnal berhasil ditambahkan.');
    }

    public function edit(Journal $journal): View
    {
        return view('admin.journals.edit', compact('journal'));
    }

    public function update(Request $request, Journal $journal): RedirectResponse
    {
        $validated = $this->validateJournal($request);
        $validated['slug'] = SlugHelper::unique(Journal::class, $validated['name'], $journal->id);

        if ($request->hasFile('cover_image')) {
            MediaStorage::delete($journal->cover_image);
            $validated['cover_image'] = MediaStorage::upload($request->file('cover_image'), 'journals');
        } elseif ($request->boolean('remove_cover_image')) {
            MediaStorage::delete($journal->cover_image);
            $validated['cover_image'] = null;
        } else {
            unset($validated['cover_image']);
        }

        unset($validated['remove_cover_image']);

        $journal->update($validated);

        return redirect()
            ->route('admin.journals.index')
            ->with('status', 'Jurnal berhasil diperbarui.');
    }

    public function destroy(Journal $journal): RedirectResponse
    {
        if ($journal->issues()->exists()) {
            return redirect()
                ->route('admin.journals.index')
                ->with('error', 'Jurnal tidak dapat dihapus karena masih memiliki edisi terbit. Hapus edisi terkait terlebih dahulu.');
        }

        $coverImage = $journal->cover_image;
        $journal->delete();
        MediaStorage::delete($coverImage);

        return redirect()
            ->route('admin.journals.index')
            ->with('status', 'Jurnal berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateJournal(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'issn' => ['nullable', 'string', 'max:30'],
            'description' => ['required', 'string', 'max:4000'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_cover_image' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama jurnal wajib diisi.',
            'name.max' => 'Nama jurnal maksimal 255 karakter.',
            'issn.max' => 'ISSN maksimal 30 karakter.',
            'description.required' => 'Deskripsi jurnal wajib diisi.',
            'description.max' => 'Deskripsi jurnal maksimal 4000 karakter.',
            'cover_image.image' => 'Sampul jurnal harus berupa gambar.',
            'cover_image.mimes' => 'Format sampul jurnal harus JPG, PNG, atau WebP.',
            'cover_image.max' => 'Ukuran sampul jurnal maksimal 2 MB.',
        ]);
    }
}
