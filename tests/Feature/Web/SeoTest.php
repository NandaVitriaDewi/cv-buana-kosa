<?php

namespace Tests\Feature\Web;

use App\Models\Sector;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_has_seo_meta_and_structured_data(): void
    {
        $this->withoutVite();

        $response = $this->get(route('home'))
            ->assertOk()
            ->assertSee('<title>Beranda | CV. Buana Kosa</title>', false)
            ->assertSee('name="description"', false)
            ->assertSee('rel="canonical" href="'.url('/').'"', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('property="og:description"', false)
            ->assertSee('type="application/ld+json"', false)
            ->assertSee('"@type":"LocalBusiness"', false);

        preg_match('/<meta name="description" content="([^"]*)"/', (string) $response->getContent(), $matches);
        $description = html_entity_decode($matches[1] ?? '', ENT_QUOTES);

        $this->assertStringContainsString('Penyedia pengadaan terpercaya', $description);
        $this->assertLessThanOrEqual(160, mb_strlen($description));
    }

    public function test_sector_detail_uses_sector_summary_for_meta_description(): void
    {
        $this->withoutVite();

        Sector::create([
            'title' => 'Pengadaan Laboratorium',
            'slug' => 'pengadaan-laboratorium',
            'summary' => 'Ringkasan khusus pengadaan laboratorium.',
            'image' => 'sectors/lab.jpg',
        ]);

        $this->get(route('sectors.show', 'pengadaan-laboratorium'))
            ->assertOk()
            ->assertSee('<title>Pengadaan Laboratorium | CV. Buana Kosa</title>', false)
            ->assertSee('name="description" content="Ringkasan khusus pengadaan laboratorium."', false)
            ->assertSee('rel="canonical" href="'.route('sectors.show', 'pengadaan-laboratorium').'"', false);
    }

    public function test_sitemap_xml_lists_public_pages_and_active_sectors(): void
    {
        Sector::create([
            'title' => 'Layanan Aktif',
            'slug' => 'layanan-aktif',
            'summary' => 'Ringkasan layanan.',
            'image' => 'sectors/aktif.jpg',
            'is_active' => true,
        ]);
        Sector::create([
            'title' => 'Layanan Nonaktif',
            'slug' => 'layanan-nonaktif',
            'summary' => 'Ringkasan layanan.',
            'image' => 'sectors/nonaktif.jpg',
            'is_active' => false,
        ]);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee('<urlset', false)
            ->assertSee(url('/tentang-kami'), false)
            ->assertSee(url('/layanan/layanan-aktif'), false)
            ->assertDontSee('layanan-nonaktif');
    }

    public function test_robots_txt_points_to_sitemap(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('User-agent: *', false)
            ->assertSee('Sitemap: '.url('/sitemap.xml'), false);
    }
}
