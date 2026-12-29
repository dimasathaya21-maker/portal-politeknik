<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Support\MediaStorage;
use App\Support\SlugHelper;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(): View
    {
        $newsItems = News::query()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.news.index', compact('newsItems'));
    }

    public function create(): View
    {
        return view('admin.news.create', [
            'article' => new News([
                'published_at' => now(),
                'is_published' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateNews($request);
        $validated['slug'] = SlugHelper::unique(News::class, $validated['title']);
        $validated['is_published'] = $request->boolean('is_published');
        $validated['published_at'] = $validated['published_at'] ?: now();

        if ($request->hasFile('image')) {
            $validated['image_path'] = MediaStorage::upload($request->file('image'), 'news');
        }

        unset($validated['image']);

        News::query()->create($validated);

        return redirect()
            ->route('admin.news.index')
            ->with('status', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.edit', ['article' => $news]);
    }

    public function update(Request $request, News $news): RedirectResponse
    {
        $validated = $this->validateNews($request);
        $validated['slug'] = SlugHelper::unique(News::class, $validated['title'], $news->id);
        $validated['is_published'] = $request->boolean('is_published');
        $validated['published_at'] = $validated['published_at'] ?: $news->published_at ?? now();

        if ($request->hasFile('image')) {
            MediaStorage::delete($news->image_path);
            $validated['image_path'] = MediaStorage::upload($request->file('image'), 'news');
        } elseif ($request->boolean('remove_image')) {
            MediaStorage::delete($news->image_path);
            $validated['image_path'] = null;
        }

        unset($validated['image'], $validated['remove_image']);

        $news->update($validated);

        return redirect()
            ->route('admin.news.index')
            ->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $imagePath = $news->image_path;
        $news->delete();
        MediaStorage::delete($imagePath);

        return redirect()
            ->route('admin.news.index')
            ->with('status', 'Berita berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateNews(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'author' => ['nullable', 'string', 'max:150'],
            'published_at' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul berita wajib diisi.',
            'content.required' => 'Isi berita wajib diisi.',
            'image.image' => 'File gambar harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }
}
