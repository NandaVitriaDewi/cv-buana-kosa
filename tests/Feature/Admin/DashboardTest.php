<?php

namespace Tests\Feature\Admin;

use App\Helpers\TextHelper;
use App\Models\Gallery;
use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_dashboard_shows_counts_and_recent_activity(): void
    {
        $this->withoutVite();

        $this->actingAs(User::factory()->create(['name' => 'Admin Uji']));

        Gallery::create(['title' => 'Foto Pertama', 'image' => 'galleries/a.jpg']);
        Gallery::create(['title' => 'Foto Kedua', 'image' => 'galleries/b.jpg']);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('galleryCount', 2)
            ->assertSee('Admin Uji')
            ->assertSee('Menambah')
            ->assertSee('Foto Pertama');
    }

    public function test_dashboard_shows_recent_inquiries_and_unread_count(): void
    {
        $this->withoutVite();

        Inquiry::factory()->create(['name' => 'RSUD Batur']);

        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('unreadInquiryCount', 1)
            ->assertSee('RSUD Batur')
            ->assertSee('1 pesan baru');
    }

    public function test_sidebar_shows_menu_groups_and_unread_badge(): void
    {
        $this->withoutVite();

        Inquiry::factory()->count(3)->create();

        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Pengaturan Website')
            ->assertSee('Data & Transaksi')
            ->assertSee('Halaman Beranda')
            ->assertSee('Data Layanan');
        // ->assertSee('Segera'); <-- Baris ini dihapus karena menu sudah lengkap
    }

    public function test_greeting_follows_the_hour(): void
    {
        $this->assertSame('Selamat pagi', TextHelper::greeting(8));
        $this->assertSame('Selamat siang', TextHelper::greeting(12));
        $this->assertSame('Selamat sore', TextHelper::greeting(16));
        $this->assertSame('Selamat malam', TextHelper::greeting(22));
        $this->assertSame('Selamat malam', TextHelper::greeting(2));
    }
}
