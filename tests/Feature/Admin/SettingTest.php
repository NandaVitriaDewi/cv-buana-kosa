<?php

namespace Tests\Feature\Admin;

use App\Models\Sector;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.settings.index', 'home'))
            ->assertRedirect(route('login'));
    }

    public function test_page_menu_redirects_to_its_first_section(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.settings.index', 'home'))
            ->assertRedirect(route('admin.settings.edit', ['home', 'hero']));

        $this->actingAs($admin)
            ->get(route('admin.settings.index', 'about'))
            ->assertRedirect(route('admin.settings.edit', ['about', 'hero']));
    }

    public function test_home_edit_page_shows_a_tab_for_every_section(): void
    {
        $this->withoutVite();

        $this->actingAs(User::factory()->create())
            ->get(route('admin.settings.edit', ['home', 'hero']))
            ->assertOk()
            ->assertSee('Halaman Beranda')
            ->assertSee('1. Hero')
            ->assertSee('2. Keunggulan')
            ->assertSee('8. Panel Ajakan')
            ->assertSee('Teks Badge')
            ->assertSee('Foto Latar');
    }

    public function test_about_edit_page_shows_a_tab_for_every_section(): void
    {
        $this->withoutVite();

        $this->actingAs(User::factory()->create())
            ->get(route('admin.settings.edit', ['about', 'mission']))
            ->assertOk()
            ->assertSee('Halaman Tentang Kami')
            ->assertSee('2. Misi Kami')
            ->assertSee('3. Visi Kami')
            ->assertSee('Sejarah & Dedikasi')
            ->assertSee('Misi 1');
    }

    public function test_home_about_section_lists_points_before_button_text(): void
    {
        $this->withoutVite();

        $this->actingAs(User::factory()->create())
            ->get(route('admin.settings.edit', ['home', 'about']))
            ->assertOk()
            ->assertSeeInOrder(['Daftar Poin', 'Poin 1', 'Poin 4', 'Teks Tombol', 'Foto Kolase', 'Foto 1']);
    }

    public function test_navbar_menu_redirects_to_brand_tab_and_shows_both_tabs(): void
    {
        $this->withoutVite();
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.settings.index', 'navbar'))
            ->assertRedirect(route('admin.settings.edit', ['navbar', 'brand']));

        $this->actingAs($admin)
            ->get(route('admin.settings.edit', ['navbar', 'brand']))
            ->assertOk()
            ->assertSee('1. Identitas')
            ->assertSee('2. Menu Navigasi')
            ->assertSee('Nama Perusahaan')
            ->assertSee('Logo');
    }

    public function test_admin_can_update_navbar_and_website_shows_it(): void
    {
        $this->withoutVite();
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->put(route('admin.settings.update', ['navbar', 'brand']), ['name' => 'PT Contoh Baru', 'tagline' => ''])
            ->assertRedirect(route('admin.settings.edit', ['navbar', 'brand']));

        $this->actingAs($admin)
            ->put(route('admin.settings.update', ['navbar', 'menu']), [
                'label_home' => 'Beranda Baru',
                'label_about' => 'Profil Baru',
                'label_services' => 'Produk Baru',
                'label_gallery' => 'Foto Baru',
                'label_contact' => 'Hubungi Baru',
            ]);

        $this->get(route('home'))
            ->assertSee('PT Contoh Baru')
            ->assertSee('Beranda Baru')
            ->assertSee('Profil Baru')
            ->assertSee('Produk Baru')
            ->assertSee('Foto Baru')
            ->assertSee('Hubungi Baru');
    }

    public function test_footer_menu_redirects_to_profile_tab_and_shows_five_tabs(): void
    {
        $this->withoutVite();
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.settings.index', 'footer'))
            ->assertRedirect(route('admin.settings.edit', ['footer', 'profile']));

        $this->actingAs($admin)
            ->get(route('admin.settings.edit', ['footer', 'profile']))
            ->assertOk()
            ->assertSee('1. Profil Perusahaan')
            ->assertSee('2. Navigasi')
            ->assertSee('3. Kantor Pusat')
            ->assertSee('4. Baris Bawah')
            ->assertSee('Logo Footer')
            ->assertSee('Paragraf Profil');
    }

    public function test_admin_can_update_office_and_website_shows_it(): void
    {
        $this->withoutVite();

        $this->actingAs(User::factory()->create())
            ->put(route('admin.settings.update', ['footer', 'office']), [
                'title' => 'Kantor Utama',
                'address' => 'Jl. Contoh Baru No. 1, Denpasar',
                'phone' => '081234567890',
                'whatsapp' => '081234567890',
                'email' => 'halo@contoh.test',
                'hours' => 'Setiap hari 09.00 - 18.00',
                'hours_note' => '',
            ])
            ->assertRedirect(route('admin.settings.edit', ['footer', 'office']));

        $this->get(route('home'))
            ->assertSee('Kantor Utama')
            ->assertSee('Jl. Contoh Baru No. 1, Denpasar')
            ->assertSee('halo@contoh.test');

        $this->get(route('inquiries.create'))
            ->assertSee('https://wa.me/6281234567890', false);
    }

    public function test_office_contact_fields_are_validated(): void
    {
        $this->actingAs(User::factory()->create())
            ->put(route('admin.settings.update', ['footer', 'office']), [
                'title' => 'Kantor Pusat',
                'address' => 'Alamat',
                'phone' => 'abc',
                'whatsapp' => '081234567890',
                'email' => 'bukan-email',
                'hours' => 'Setiap hari',
            ])
            ->assertSessionHasErrors(['phone', 'email']);
    }

    public function test_footer_copyright_uses_current_year_and_company_name(): void
    {
        $this->withoutVite();

        $this->get(route('home'))
            ->assertSee('© '.now()->year.' CV. Buana Kosa', false);
    }

    public function test_services_gallery_and_contact_pages_have_their_tabs(): void
    {
        $this->withoutVite();
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.settings.edit', ['services', 'hero']))
            ->assertOk()
            ->assertSee('1. Hero')
            ->assertSee('2. Daftar Layanan')
            ->assertSee('3. Panel Ajakan')
            ->assertSee('4. Halaman Detail Layanan');

        $this->actingAs($admin)
            ->get(route('admin.settings.edit', ['gallery', 'hero']))
            ->assertOk()
            ->assertSee('2. Galeri Foto')
            ->assertSee('3. Banner Ajakan');

        $this->actingAs($admin)
            ->get(route('admin.settings.edit', ['contact', 'hero']))
            ->assertOk()
            ->assertSee('2. Informasi Kontak')
            ->assertSee('3. Formulir Penawaran')
            ->assertSee('4. Banner Ajakan');
    }

    public function test_admin_can_update_services_and_gallery_hero_and_website_shows_it(): void
    {
        $this->withoutVite();
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->put(route('admin.settings.update', ['services', 'hero']), [
                'badge' => '', 'title' => 'Judul Layanan Baru', 'description' => 'Deskripsi layanan baru.',
            ])
            ->assertRedirect(route('admin.settings.edit', ['services', 'hero']));

        $this->actingAs($admin)
            ->put(route('admin.settings.update', ['gallery', 'hero']), [
                'badge' => '', 'title' => 'Judul Galeri Baru', 'description' => 'Deskripsi galeri baru.',
            ])
            ->assertRedirect(route('admin.settings.edit', ['gallery', 'hero']));

        $this->get(route('sectors.index'))->assertSee('Judul Layanan Baru');
        $this->get(route('galleries.index'))->assertSee('Judul Galeri Baru');
    }

    public function test_service_detail_texts_come_from_settings(): void
    {
        $this->withoutVite();

        Sector::create([
            'title' => 'Layanan Uji',
            'slug' => 'layanan-uji',
            'summary' => 'Ringkasan.',
            'coverage' => 'Satu poin cakupan',
            'image' => 'sectors/foto.jpg',
        ]);

        $defaults = collect(config('site.pages.services.sections.detail.fields'))
            ->map(fn (array $field): string => $field['default'])
            ->all();

        $this->actingAs(User::factory()->create())
            ->put(route('admin.settings.update', ['services', 'detail']), [
                ...$defaults,
                'breadcrumb' => '',
                'benefits_kicker' => 'Kenapa Kami',
                'benefits_title' => 'Alasan Memilih {layanan}',
                'scope_title' => 'Ruang Lingkup',
                'quote_button' => 'Chat Sekarang',
                'whatsapp_message' => 'Halo, tertarik {layanan}.',
            ]);

        $this->get(route('sectors.show', 'layanan-uji'))
            ->assertSee('Kenapa Kami')
            ->assertSee('Alasan Memilih Layanan Uji')
            ->assertSee('Ruang Lingkup')
            ->assertSee('Chat Sekarang')
            ->assertSee(rawurlencode('Halo, tertarik Layanan Uji.'), false);
    }

    public function test_contact_page_texts_and_success_message_come_from_settings(): void
    {
        $this->withoutVite();
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->put(route('admin.settings.update', ['contact', 'form']), [
                ...$this->contactFormDefaults(),
                'kicker' => 'FORM BARU',
                'title' => 'Judul Formulir Baru',
                'description' => 'Keterangan formulir baru.',
                'button' => 'Kirim Sekarang',
                'note' => 'Catatan baru.',
                'success_message' => 'Pesan sudah masuk, terima kasih banyak.',
            ]);

        $this->get(route('inquiries.create'))
            ->assertSee('Judul Formulir Baru')
            ->assertSee('Kirim Sekarang');

        $this->post(route('inquiries.store'), $this->inquiryData())
            ->assertSessionHas('success', 'Pesan sudah masuk, terima kasih banyak.');
    }

    public function test_whatsapp_message_template_comes_from_settings(): void
    {
        $this->actingAs(User::factory()->create())
            ->put(route('admin.settings.update', ['contact', 'form']), [
                ...$this->contactFormDefaults(),
                'wa_template' => 'Halo, saya {nama} butuh {subjek}.',
            ]);

        $response = $this->post(route('inquiries.store'), $this->inquiryData());

        $response->assertRedirectContains('https://wa.me/');
        $this->assertStringEndsWith(
            rawurlencode('Halo, saya RSUD Batur butuh Pengadaan alat lab.'),
            $response->headers->get('Location'),
        );
    }

    public function test_default_texts_of_the_three_pages_are_unchanged(): void
    {
        $this->withoutVite();

        $this->get(route('sectors.index'))->assertSee('Daftar Sektor Pengadaan Komersial');
        $this->get(route('galleries.index'))->assertSee('Galeri Produk', false);
        $this->get(route('inquiries.create'))
            ->assertSee('Kirim Permintaan Penawaran')
            ->assertSee('Buka di Maps');
    }

    public function test_unknown_page_and_section_return_404(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->get('/admin/tidak-ada')->assertNotFound();
        $this->actingAs($admin)->get(route('admin.settings.edit', ['home', 'tidak_ada']))->assertNotFound();
    }

    public function test_required_fields_are_validated(): void
    {
        $this->actingAs(User::factory()->create())
            ->put(route('admin.settings.update', ['home', 'hero']), [])
            ->assertSessionHasErrors(['title', 'description', 'button_services', 'button_contact']);
    }

    public function test_admin_can_update_home_hero_and_website_shows_it(): void
    {
        $this->withoutVite();

        $this->actingAs(User::factory()->create())
            ->put(route('admin.settings.update', ['home', 'hero']), $this->heroData(['title' => 'Judul Baru Perusahaan']))
            ->assertRedirect(route('admin.settings.edit', ['home', 'hero']));

        $this->assertDatabaseHas('settings', ['key' => 'home.hero.title', 'value' => 'Judul Baru Perusahaan']);

        $this->get(route('home'))->assertSee('Judul Baru Perusahaan');
    }

    public function test_admin_can_update_about_hero_and_website_shows_it(): void
    {
        $this->withoutVite();

        $this->actingAs(User::factory()->create())
            ->put(route('admin.settings.update', ['about', 'hero']), [
                'badge' => '',
                'title' => 'Judul Tentang Baru',
                'description' => 'Deskripsi tentang baru.',
            ])
            ->assertRedirect(route('admin.settings.edit', ['about', 'hero']));

        $this->get(route('about'))
            ->assertSee('Judul Tentang Baru')
            ->assertDontSee('Profil Perusahaan'); // badge sengaja dikosongkan
    }

    public function test_admin_can_upload_image_and_reset_section(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->put(route('admin.settings.update', ['home', 'hero']), [
                ...$this->heroData(),
                'image' => UploadedFile::fake()->create('bg.jpg', 100, 'image/jpeg'),
            ]);

        $path = Setting::firstWhere('key', 'home.hero.image')->value;
        Storage::disk('public')->assertExists($path);

        $this->actingAs($admin)
            ->delete(route('admin.settings.reset', ['home', 'hero']))
            ->assertRedirect(route('admin.settings.edit', ['home', 'hero']));

        $this->assertDatabaseMissing('settings', ['key' => 'home.hero.title']);
        Storage::disk('public')->assertMissing($path);
    }

    private function contactFormDefaults(): array
    {
        return collect(config('site.pages.contact.sections.form.fields'))
            ->map(fn (array $field): string => $field['default'])
            ->all();
    }

    private function inquiryData(): array
    {
        return [
            'name' => 'RSUD Batur',
            'email' => 'pengadaan@rsudbatur.test',
            'phone' => '081234567890',
            'subject' => 'Pengadaan alat lab',
            'message' => 'Kami membutuhkan 10 unit mikroskop untuk laboratorium.',
        ];
    }

    private function heroData(array $overrides = []): array
    {
        return [
            'badge' => 'Badge Uji',
            'title' => 'Judul Uji',
            'description' => 'Deskripsi uji.',
            'button_services' => 'Tombol Satu',
            'button_contact' => 'Tombol Dua',
            ...$overrides,
        ];
    }
}
