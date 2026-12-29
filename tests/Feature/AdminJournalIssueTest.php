<?php

namespace Tests\Feature;

use App\Models\Issue;
use App\Models\Journal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminJournalIssueTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_journal_or_issue_routes(): void
    {
        $journal = Journal::query()->create([
            'name' => 'Jurnal Uji',
            'slug' => 'jurnal-uji',
            'description' => 'Deskripsi uji.',
        ]);

        $issue = $journal->issues()->create([
            'volume' => 1,
            'number' => 1,
            'year' => 2026,
            'title' => 'Edisi Pertama',
        ]);

        $this->get(route('admin.journals.index'))->assertRedirect(route('login'));
        $this->get(route('admin.journals.create'))->assertRedirect(route('login'));
        $this->post(route('admin.journals.store'), [])->assertRedirect(route('login'));
        $this->get(route('admin.journals.edit', $journal))->assertRedirect(route('login'));
        $this->put(route('admin.journals.update', $journal), [])->assertRedirect(route('login'));
        $this->delete(route('admin.journals.destroy', $journal))->assertRedirect(route('login'));

        $this->get(route('admin.issues.index'))->assertRedirect(route('login'));
        $this->get(route('admin.issues.create'))->assertRedirect(route('login'));
        $this->post(route('admin.issues.store'), [])->assertRedirect(route('login'));
        $this->get(route('admin.issues.edit', $issue))->assertRedirect(route('login'));
        $this->put(route('admin.issues.update', $issue), [])->assertRedirect(route('login'));
        $this->delete(route('admin.issues.destroy', $issue))->assertRedirect(route('login'));
    }

    public function test_admin_dashboard_shows_journal_and_issue_stats_and_menu(): void
    {
        $admin = User::factory()->create();
        $journal = Journal::query()->create([
            'name' => 'Jurnal Energi Terapan',
            'slug' => 'jurnal-energi-terapan',
            'issn' => '2999-0001',
            'description' => 'Deskripsi jurnal energi.',
        ]);
        $journal->issues()->create([
            'volume' => 1,
            'number' => 1,
            'year' => 2026,
            'title' => 'Edisi Perdana Energi',
            'published_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Jurnal Ilmiah')
            ->assertSee('Edisi Terbit')
            ->assertSee('Jumlah Jurnal')
            ->assertSee('Edisi Perdana Energi');
    }

    public function test_admin_can_crud_journals_with_cover_image_and_validation(): void
    {
        Storage::fake('public');
        config(['filesystems.media_disk' => 'local']);

        $admin = User::factory()->create();

        // Reject non-image cover_image
        $this->actingAs($admin)
            ->post(route('admin.journals.store'), [
                'name' => 'Jurnal Tidak Valid',
                'description' => 'Deskripsi.',
                'cover_image' => UploadedFile::fake()->create('bukan-gambar.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('cover_image');

        // Create valid journal with real 1x1 PNG image
        $pngBytes = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='
        );
        $cover = UploadedFile::fake()->createWithContent('cover.png', $pngBytes);

        $this->actingAs($admin)
            ->post(route('admin.journals.store'), [
                'name' => 'Jurnal Manufaktur Cerdas',
                'issn' => '2999-1234',
                'description' => 'Publikasi riset manufaktur dan otomasi.',
                'cover_image' => $cover,
            ])
            ->assertRedirect(route('admin.journals.index'))
            ->assertSessionHas('status');

        $journal = Journal::query()->where('slug', 'jurnal-manufaktur-cerdas')->firstOrFail();
        $this->assertNotNull($journal->cover_image);
        $this->assertStringStartsWith('storage/journals/', $journal->cover_image);
        Storage::disk('public')->assertExists(substr($journal->cover_image, strlen('storage/')));

        // Visible on public page
        $this->get(route('journals.index'))
            ->assertOk()
            ->assertSee('Jurnal Manufaktur Cerdas');

        // Update journal and remove cover image
        $this->actingAs($admin)
            ->put(route('admin.journals.update', $journal), [
                'name' => 'Jurnal Manufaktur Modern',
                'issn' => '2999-5678',
                'description' => 'Deskripsi yang diperbarui.',
                'remove_cover_image' => '1',
            ])
            ->assertRedirect(route('admin.journals.index'))
            ->assertSessionHas('status');

        $journal->refresh();
        $this->assertSame('Jurnal Manufaktur Modern', $journal->name);
        $this->assertSame('jurnal-manufaktur-modern', $journal->slug);
        $this->assertNull($journal->cover_image);

        // Delete succeeds when journal has no issues
        $this->actingAs($admin)
            ->delete(route('admin.journals.destroy', $journal))
            ->assertRedirect(route('admin.journals.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('journals', ['id' => $journal->id]);
    }

    public function test_admin_cannot_delete_journal_that_still_has_issues(): void
    {
        $admin = User::factory()->create();
        $journal = Journal::query()->create([
            'name' => 'Jurnal Berisi Edisi',
            'slug' => 'jurnal-berisi-edisi',
            'description' => 'Deskripsi.',
        ]);
        $journal->issues()->create([
            'volume' => 1,
            'number' => 1,
            'year' => 2026,
            'title' => 'Edisi Terkait',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.journals.destroy', $journal))
            ->assertRedirect(route('admin.journals.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('journals', ['id' => $journal->id]);
    }

    public function test_admin_can_crud_issues_with_url_and_uniqueness_validation(): void
    {
        $admin = User::factory()->create();
        $journal = Journal::query()->create([
            'name' => 'Jurnal Riset Komputasi',
            'slug' => 'jurnal-riset-komputasi',
            'issn' => '2888-0011',
            'description' => 'Fokus pada komputasi terapan.',
        ]);

        // Reject invalid file_url
        $this->actingAs($admin)
            ->post(route('admin.issues.store'), [
                'journal_id' => $journal->id,
                'volume' => 1,
                'number' => 1,
                'year' => 2026,
                'title' => 'Edisi Tidak Valid',
                'file_url' => 'bukan-url-valid',
            ])
            ->assertSessionHasErrors('file_url');

        // Reject javascript: URL
        $this->actingAs($admin)
            ->post(route('admin.issues.store'), [
                'journal_id' => $journal->id,
                'volume' => 1,
                'number' => 1,
                'year' => 2026,
                'title' => 'Edisi Skrip',
                'file_url' => 'javascript:alert(1)',
            ])
            ->assertSessionHasErrors('file_url');

        // Create valid issue
        $this->actingAs($admin)
            ->post(route('admin.issues.store'), [
                'journal_id' => $journal->id,
                'volume' => 1,
                'number' => 1,
                'year' => 2026,
                'title' => 'Keamanan Sistem Informasi Kampus',
                'file_url' => 'https://contoh.ac.id/jurnal/edisi-1.pdf',
                'published_at' => '2026-06-01T10:00',
            ])
            ->assertRedirect(route('admin.issues.index'))
            ->assertSessionHas('status');

        $issue = Issue::query()->where('journal_id', $journal->id)->firstOrFail();

        // Reject duplicate (journal_id, volume, number, year)
        $this->actingAs($admin)
            ->post(route('admin.issues.store'), [
                'journal_id' => $journal->id,
                'volume' => 1,
                'number' => 1,
                'year' => 2026,
                'title' => 'Duplikat',
            ])
            ->assertSessionHasErrors('volume');

        // Visible on public journal detail & issue detail pages
        $this->get(route('journals.show', $journal->slug))
            ->assertOk()
            ->assertSee('Keamanan Sistem Informasi Kampus');

        $this->get(route('journals.issues.show', [$journal->slug, $issue]))
            ->assertOk()
            ->assertSee('https://contoh.ac.id/jurnal/edisi-1.pdf');

        // Update issue
        $this->actingAs($admin)
            ->put(route('admin.issues.update', $issue), [
                'journal_id' => $journal->id,
                'volume' => 1,
                'number' => 2,
                'year' => 2026,
                'title' => 'Keamanan Aplikasi Web Modern',
                'file_url' => 'https://contoh.ac.id/jurnal/edisi-2.pdf',
                'published_at' => '2026-12-01T10:00',
            ])
            ->assertRedirect(route('admin.issues.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('issues', [
            'id' => $issue->id,
            'number' => 2,
            'title' => 'Keamanan Aplikasi Web Modern',
        ]);

        // Delete issue
        $this->actingAs($admin)
            ->delete(route('admin.issues.destroy', $issue))
            ->assertRedirect(route('admin.issues.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('issues', ['id' => $issue->id]);
    }
}
