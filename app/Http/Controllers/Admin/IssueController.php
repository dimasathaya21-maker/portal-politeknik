<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Issue;
use App\Models\Journal;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IssueController extends Controller
{
    public function index(Request $request): View
    {
        $selectedJournalId = $request->integer('journal_id') ?: null;

        $issues = Issue::query()
            ->with('journal')
            ->when($selectedJournalId, fn ($query) => $query->where('journal_id', $selectedJournalId))
            ->orderByDesc('published_at')
            ->orderByDesc('year')
            ->orderByDesc('volume')
            ->orderByDesc('number')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $journals = Journal::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.issues.index', compact('issues', 'journals', 'selectedJournalId'));
    }

    public function create(Request $request): View
    {
        $journals = Journal::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.issues.create', [
            'issue' => new Issue([
                'journal_id' => $request->integer('journal_id') ?: null,
                'year' => (int) now()->year,
                'published_at' => now(),
            ]),
            'journals' => $journals,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateIssue($request);
        $validated['published_at'] = $validated['published_at'] ?: null;

        Issue::query()->create($validated);

        return redirect()
            ->route('admin.issues.index')
            ->with('status', 'Edisi terbit berhasil ditambahkan.');
    }

    public function edit(Issue $issue): View
    {
        $journals = Journal::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.issues.edit', compact('issue', 'journals'));
    }

    public function update(Request $request, Issue $issue): RedirectResponse
    {
        $validated = $this->validateIssue($request, $issue->id);
        $validated['published_at'] = $validated['published_at'] ?: null;

        $issue->update($validated);

        return redirect()
            ->route('admin.issues.index')
            ->with('status', 'Edisi terbit berhasil diperbarui.');
    }

    public function destroy(Issue $issue): RedirectResponse
    {
        $issue->delete();

        return redirect()
            ->route('admin.issues.index')
            ->with('status', 'Edisi terbit berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateIssue(Request $request, ?int $ignoreId = null): array
    {
        $journalId = $request->input('journal_id');
        $volume = $request->input('volume');
        $number = $request->input('number');
        $year = $request->input('year');

        return $request->validate([
            'journal_id' => ['required', 'integer', 'exists:journals,id'],
            'volume' => [
                'required',
                'integer',
                'min:1',
                'max:9999',
                Rule::unique('issues', 'volume')
                    ->where(fn ($query) => $query
                        ->where('journal_id', $journalId)
                        ->where('number', $number)
                        ->where('year', $year))
                    ->ignore($ignoreId),
            ],
            'number' => ['required', 'integer', 'min:1', 'max:999'],
            'year' => ['required', 'integer', 'min:1900', 'max:2100'],
            'title' => ['required', 'string', 'max:255'],
            'file_url' => ['nullable', 'url:http,https', 'max:255'],
            'published_at' => ['nullable', 'date'],
        ], [
            'journal_id.required' => 'Jurnal wajib dipilih.',
            'journal_id.exists' => 'Jurnal yang dipilih tidak ditemukan.',
            'volume.required' => 'Volume wajib diisi.',
            'volume.integer' => 'Volume harus berupa angka bulat.',
            'volume.min' => 'Volume minimal 1.',
            'volume.unique' => 'Kombinasi jurnal, volume, nomor, dan tahun ini sudah ada.',
            'number.required' => 'Nomor edisi wajib diisi.',
            'number.integer' => 'Nomor edisi harus berupa angka bulat.',
            'number.min' => 'Nomor edisi minimal 1.',
            'year.required' => 'Tahun terbit wajib diisi.',
            'year.integer' => 'Tahun terbit harus berupa angka bulat.',
            'year.min' => 'Tahun terbit minimal 1900.',
            'year.max' => 'Tahun terbit maksimal 2100.',
            'title.required' => 'Judul edisi wajib diisi.',
            'title.max' => 'Judul edisi maksimal 255 karakter.',
            'file_url.url' => 'URL berkas harus berupa alamat http:// atau https:// yang valid.',
            'file_url.max' => 'URL berkas maksimal 255 karakter.',
            'published_at.date' => 'Tanggal terbit tidak valid.',
        ]);
    }
}
