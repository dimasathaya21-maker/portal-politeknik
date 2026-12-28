<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Internship;
use App\Models\News;
use App\Models\Partner;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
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
            ->assertSee('Lab Otomasi & Robotika')
            ->assertSee('PT Teknologi Nusantara Tbk')
            ->assertSee('Frontend Engineer Intern');
    }

    public function test_partners_page_only_shows_active_partners(): void
    {
        $response = $this->get(route('partners.index'));

        $response->assertOk()
            ->assertSee('PT Teknologi Nusantara Tbk')
            ->assertSee('Studio Kreatif Aksara')
            ->assertDontSee('PT Arsip Mitra Nonaktif');
    }

    public function test_internships_page_enforces_prd_visibility_rules(): void
    {
        $response = $this->get(route('internships.index'));

        $response->assertOk()
            ->assertSee('Frontend Engineer Intern')
            ->assertSee('Teknisi Otomasi PLC')
            ->assertDontSee('Analis Rantai Pasok (Ditutup)')
            ->assertDontSee('Staff Sistem Gudang (Draf)')
            ->assertDontSee('Asisten Riset Pasar (Mitra Nonaktif)');
    }

    public function test_internships_search_and_partner_filter(): void
    {
        $searchResponse = $this->get(route('internships.index', ['q' => 'plc']));
        $searchResponse->assertOk()
            ->assertSee('Teknisi Otomasi PLC')
            ->assertDontSee('Frontend Engineer Intern');

        $filterResponse = $this->get(route('internships.index', ['partner' => 'pt-teknologi-nusantara-tbk']));
        $filterResponse->assertOk()
            ->assertSee('Frontend Engineer Intern')
            ->assertSee('Cloud Infrastructure Intern')
            ->assertDontSee('Teknisi Otomasi PLC');
    }

    public function test_internship_detail_page_and_hidden_entries_return_404(): void
    {
        $active = Internship::query()->where('slug', 'frontend-engineer-intern')->firstOrFail();

        $this->get(route('internships.show', $active->slug))
            ->assertOk()
            ->assertSee('Frontend Engineer Intern')
            ->assertSee('Deskripsi Pekerjaan')
            ->assertSee('Syarat Pendaftaran')
            ->assertSee($active->apply_url);

        $this->get(route('internships.show', 'staff-sistem-gudang-draf'))
            ->assertNotFound();

        $this->get(route('internships.show', 'analis-rantai-pasok-ditutup'))
            ->assertNotFound();

        $this->get(route('internships.show', 'asisten-riset-pasar-mitra-nonaktif'))
            ->assertNotFound();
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

    public function test_partner_with_internships_cannot_be_deleted(): void
    {
        $partner = Partner::query()->where('slug', 'pt-teknologi-nusantara-tbk')->firstOrFail();

        $this->expectException(QueryException::class);
        $partner->delete();
    }
}
