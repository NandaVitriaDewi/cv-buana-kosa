<?php

namespace Tests\Feature\Web;

use App\Models\Gallery;
use App\Models\Sector;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_featured_sectors_and_galleries(): void
    {
        $this->withoutVite();

        Sector::create([
            'title' => 'Layanan Unggulan',
            'slug' => 'layanan-unggulan',
            'summary' => 'Ringkasan layanan.',
            'image' => 'sectors/foto.jpg',
        ]);
        Gallery::create(['title' => 'Foto Proyek', 'image' => 'galleries/foto.jpg']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Layanan Unggulan')
            ->assertSee('Foto Proyek');
    }

    public function test_home_page_loads_without_any_data(): void
    {
        $this->withoutVite();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Untuk Kebutuhan Bisnis Anda');
    }
}
