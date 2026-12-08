<?php

namespace Tests\Feature\Web;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_page_shows_default_content(): void
    {
        $this->withoutVite();

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('MISI KAMI')
            ->assertSee('VISI KAMI')
            ->assertSee('Dedikasi');
    }
}
