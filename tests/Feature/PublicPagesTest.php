<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\News;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_home_page_displays_seeded_content(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Politeknik Nusantara')
            ->assertSee('Sambutan Direktur')
            ->assertSee('Rekayasa Perangkat Lunak')
            ->assertSee('Lab Otomasi & Robotika');
    }

    public function test_news_and_announcement_pages(): void
    {
        $article = News::query()->firstOrFail();
        $announcement = Announcement::query()->firstOrFail();

        $this->get(route('news.index'))
            ->assertOk()
            ->assertSee($article->title);

        $this->get(route('news.show', $article->slug))
            ->assertOk()
            ->assertSee($article->title);

        $this->get(route('announcements.index'))
            ->assertOk()
            ->assertSee($announcement->title);

        $this->get(route('announcements.show', $announcement->slug))
            ->assertOk()
            ->assertSee($announcement->title);
    }
}
