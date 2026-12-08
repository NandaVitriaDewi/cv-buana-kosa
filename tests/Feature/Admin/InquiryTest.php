<?php

namespace Tests\Feature\Admin;

use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InquiryTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.inquiries.index'))
            ->assertRedirect(route('login'));
    }

    public function test_index_lists_inquiries(): void
    {
        $this->withoutVite();

        Inquiry::factory()->create(['name' => 'RSUD Batur']);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.inquiries.index'))
            ->assertOk()
            ->assertSee('RSUD Batur');
    }

    public function test_viewing_an_inquiry_marks_it_as_read(): void
    {
        $this->withoutVite();

        $inquiry = Inquiry::factory()->create();

        $this->actingAs(User::factory()->create())
            ->get(route('admin.inquiries.show', $inquiry))
            ->assertOk();

        $this->assertNotNull($inquiry->fresh()->read_at);
    }
    
    
    public function test_detail_page_shows_the_message_the_sender_and_the_actions(): void
    {
        $this->withoutVite();

        $inquiry = Inquiry::factory()->create([
            'name' => 'RSUD Batur',
            'subject' => 'Pengadaan alat lab',
            'message' => 'Butuh 10 mikroskop.',
            'phone' => '081234567890',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.inquiries.show', $inquiry))
            ->assertOk()
            ->assertSee('Pengadaan alat lab')
            ->assertSee('Butuh 10 mikroskop.')
            ->assertSee('Pengirim') // Ini ada di kotak kanan
            ->assertSee('Balas via WhatsApp') // Tombolnya ada di bawah pesan
            ->assertSee('https://wa.me/6281234567890', false);
    }

    public function test_admin_can_delete_inquiry(): void
    {
        $inquiry = Inquiry::factory()->create();

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.inquiries.destroy', $inquiry))
            ->assertRedirect(route('admin.inquiries.index'));

        $this->assertModelMissing($inquiry);
    }
}
