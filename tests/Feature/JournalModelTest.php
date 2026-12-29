<?php

namespace Tests\Feature;

use App\Models\Issue;
use App\Models\Journal;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JournalModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_create_three_journals_with_two_issues_each_and_are_idempotent(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $journals = Journal::query()->with('issues')->get();

        $this->assertCount(3, $journals);
        $this->assertSame(6, Issue::query()->count());

        foreach ($journals as $journal) {
            $this->assertCount(2, $journal->issues);
        }
    }

    public function test_journal_and_issue_relationships_work(): void
    {
        $this->seed(DatabaseSeeder::class);

        $journal = Journal::query()
            ->where('slug', 'jurnal-teknologi-terapan-nusantara')
            ->firstOrFail();

        $this->assertCount(2, $journal->issues);

        $issue = $journal->issues->first();

        $this->assertNotNull($issue);
        $this->assertTrue($issue->journal->is($journal));
    }

    public function test_journal_with_issues_cannot_be_deleted(): void
    {
        $this->seed(DatabaseSeeder::class);

        $journal = Journal::query()->firstOrFail();

        $this->expectException(QueryException::class);
        $journal->delete();
    }
}
