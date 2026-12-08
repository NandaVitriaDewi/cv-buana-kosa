<?php

namespace Tests\Feature\Web;

use App\Models\Sector;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SectorPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_list_shows_only_active_sectors(): void
    {
        $this->withoutVite();

        $this->makeSector('Layanan Aktif', 'layanan-aktif', true);
        $this->makeSector('Layanan Tersembunyi', 'layanan-tersembunyi', false);

        $this->get(route('sectors.index'))
            ->assertOk()
            ->assertSee('Layanan Aktif')
            ->assertDontSee('Layanan Tersembunyi');
    }

    public function test_detail_page_is_found_by_slug(): void
    {
        $this->withoutVite();

        $this->makeSector('Layanan Aktif', 'layanan-aktif', true);

        $this->get(route('sectors.show', 'layanan-aktif'))
            ->assertOk()
            ->assertSee('Layanan Aktif');
    }

    public function test_inactive_sector_detail_returns_404(): void
    {
        $this->withoutVite();

        $this->makeSector('Layanan Tersembunyi', 'layanan-tersembunyi', false);

        $this->get(route('sectors.show', 'layanan-tersembunyi'))
            ->assertNotFound();
    }

    public function test_detail_page_shows_coverage_benefits_and_related_services(): void
    {
        $this->withoutVite();

        Sector::create([
            'title' => 'Layanan Utama',
            'slug' => 'layanan-utama',
            'summary' => 'Ringkasan utama.',
            'description' => 'Deskripsi lengkap layanan utama.',
            'coverage' => "Cakupan Satu\nCakupan Dua",
            'image' => 'sectors/a.jpg',
        ]);
        Sector::create([
            'title' => 'Layanan Pendamping',
            'slug' => 'layanan-pendamping',
            'summary' => 'Ringkasan pendamping.',
            'image' => 'sectors/b.jpg',
        ]);

        $this->get(route('sectors.show', 'layanan-utama'))
            ->assertOk()
            ->assertSee('Cakupan Satu')
            ->assertSee('Cakupan Dua')
            ->assertSee('Mengapa Memilih CV. Buana Kosa')
            ->assertSee('Lebih dari Sekadar Layanan Utama')
            ->assertSee('Jaminan Produk Resmi')
            ->assertSee('Layanan Lainnya')
            ->assertSee('Layanan Pendamping')
            ->assertSee('Deskripsi lengkap layanan utama.')
            ->assertSee('Tanya via WhatsApp');
    }

    public function test_detail_page_hides_coverage_and_related_when_empty(): void
    {
        $this->withoutVite();

        $this->makeSector('Layanan Tunggal', 'layanan-tunggal', true);

        $this->get(route('sectors.show', 'layanan-tunggal'))
            ->assertOk()
            ->assertDontSee('Cakupan KBLI')
            ->assertDontSee('Layanan Lainnya');
    }

    private function makeSector(string $title, string $slug, bool $isActive): Sector
    {
        return Sector::create([
            'title' => $title,
            'slug' => $slug,
            'summary' => 'Ringkasan layanan.',
            'image' => 'sectors/foto.jpg',
            'is_active' => $isActive,
        ]);
    }
}
