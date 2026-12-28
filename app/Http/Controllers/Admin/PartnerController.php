<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Support\SlugHelper;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PartnerController extends Controller
{
    public function index(): View
    {
        $partners = Partner::query()
            ->withCount('internships')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.partners.index', compact('partners'));
    }

    public function create(): View
    {
        return view('admin.partners.create', ['partner' => new Partner(['is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePartner($request);
        $validated['slug'] = SlugHelper::unique(Partner::class, $validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('partners', 'public');
            $validated['logo_path'] = 'storage/'.$path;
        }

        unset($validated['logo']);

        Partner::query()->create($validated);

        return redirect()
            ->route('admin.partners.index')
            ->with('status', 'Mitra industri berhasil ditambahkan.');
    }

    public function edit(Partner $partner): View
    {
        return view('admin.partners.edit', compact('partner'));
    }

    public function update(Request $request, Partner $partner): RedirectResponse
    {
        $validated = $this->validatePartner($request);
        $validated['slug'] = SlugHelper::unique(Partner::class, $validated['name'], $partner->id);
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('logo')) {
            $this->deleteStoredLogo($partner->logo_path);
            $path = $request->file('logo')->store('partners', 'public');
            $validated['logo_path'] = 'storage/'.$path;
        } elseif ($request->boolean('remove_logo')) {
            $this->deleteStoredLogo($partner->logo_path);
            $validated['logo_path'] = null;
        }

        unset($validated['logo'], $validated['remove_logo']);

        $partner->update($validated);

        return redirect()
            ->route('admin.partners.index')
            ->with('status', 'Data mitra industri berhasil diperbarui.');
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        if ($partner->internships()->exists()) {
            return redirect()
                ->route('admin.partners.index')
                ->with('error', 'Mitra ini tidak dapat dihapus karena masih memiliki lowongan magang.');
        }

        try {
            $logoPath = $partner->logo_path;
            $partner->delete();
            $this->deleteStoredLogo($logoPath);
        } catch (QueryException) {
            return redirect()
                ->route('admin.partners.index')
                ->with('error', 'Mitra ini tidak dapat dihapus karena masih terkait dengan data lowongan.');
        }

        return redirect()
            ->route('admin.partners.index')
            ->with('status', 'Mitra industri berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePartner(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sector' => ['required', 'string', 'max:255'],
            'website' => ['nullable', 'url:http,https', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string', 'max:2000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            'remove_logo' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama mitra wajib diisi.',
            'sector.required' => 'Bidang usaha wajib diisi.',
            'website.url' => 'Situs web harus diawali http:// atau https://.',
            'logo.image' => 'File logo harus berupa gambar.',
            'logo.mimes' => 'Format logo harus JPG, PNG, atau WebP.',
            'logo.max' => 'Ukuran logo maksimal 1 MB.',
        ]);
    }

    private function deleteStoredLogo(?string $logoPath): void
    {
        if ($logoPath && str_starts_with($logoPath, 'storage/')) {
            Storage::disk('public')->delete(substr($logoPath, strlen('storage/')));
        }
    }
}
