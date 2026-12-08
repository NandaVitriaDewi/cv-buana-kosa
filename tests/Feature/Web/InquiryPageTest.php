<?php

namespace Tests\Feature\Web;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InquiryPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_page_loads(): void
    {
        $this->withoutVite();

        $this->get(route('inquiries.create'))
            ->assertOk()
            ->assertSee('Informasi Kontak');
    }

    public function test_required_fields_are_validated(): void
    {
        $this->post(route('inquiries.store'), [])
            ->assertSessionHasErrors(['name', 'email', 'phone', 'subject', 'message']);

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_filled_honeypot_is_rejected(): void
    {
        $this->post(route('inquiries.store'), [...$this->validData(), 'company_url' => 'spam.test'])
            ->assertSessionHasErrors('company_url');

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_submission_is_saved_then_visitor_is_sent_straight_to_whatsapp(): void
    {
        $response = $this->post(route('inquiries.store'), $this->validData());

        $this->assertDatabaseHas('inquiries', ['email' => 'pengadaan@rsudbatur.test']);

        $response->assertRedirectContains('https://wa.me/6285100821243?text=')
            ->assertSessionHas('success');

        parse_str((string) parse_url($response->headers->get('Location'), PHP_URL_QUERY), $query);

        $this->assertStringContainsString('RSUD Batur', $query['text']);
        $this->assertStringContainsString('Pengadaan alat lab', $query['text']);
        $this->assertStringContainsString('10 unit mikroskop', $query['text']);
    }

    public function test_whatsapp_number_comes_from_the_footer_office_setting(): void
    {
        Setting::create(['key' => 'footer.office.whatsapp', 'value' => '081234500099']);

        $this->post(route('inquiries.store'), $this->validData())
            ->assertRedirectContains('https://wa.me/6281234500099?text=');
    }

    public function test_invalid_submission_is_not_saved_and_does_not_leave_the_site(): void
    {
        $this->post(route('inquiries.store'), [...$this->validData(), 'email' => 'bukan-email'])
            ->assertSessionHasErrors('email')
            ->assertRedirectContains('/');

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_long_messages_are_trimmed_in_the_whatsapp_text(): void
    {
        $response = $this->post(route('inquiries.store'), [...$this->validData(), 'message' => str_repeat('a', 1500)]);

        parse_str((string) parse_url($response->headers->get('Location'), PHP_URL_QUERY), $query);

        $this->assertStringNotContainsString(str_repeat('a', 600), $query['text']);
    }

    private function validData(): array
    {
        return [
            'name' => 'RSUD Batur',
            'email' => 'pengadaan@rsudbatur.test',
            'phone' => '081234567890',
            'subject' => 'Pengadaan alat lab',
            'message' => 'Kami membutuhkan 10 unit mikroskop untuk laboratorium.',
        ];
    }
}
