<?php

namespace Tests\Feature\Web;

use App\Models\Gallery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GalleryPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_gallery_page_lists_galleries(): void
    {
        $this->withoutVite();

        Gallery::create(['title' => 'Pengadaan Laptop', 'image' => 'galleries/foto.jpg']);

        $this->get(route('galleries.index'))
            ->assertOk()
            ->assertSee('Pengadaan Laptop');
    }

    public function test_public_gallery_page_shows_empty_state(): void
    {
        $this->withoutVite();

        $this->get(route('galleries.index'))
            ->assertOk()
            ->assertSee('Belum ada dokumentasi');
    }
}
