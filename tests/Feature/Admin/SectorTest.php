<?php

namespace Tests\Feature\Admin;

use App\Models\Sector;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SectorTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.sectors.index'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_create_sector_with_unique_slug(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.sectors.store'), $this->validData())
            ->assertRedirect(route('admin.sectors.index'));

        $this->actingAs($admin)
            ->post(route('admin.sectors.store'), $this->validData());

        $this->assertDatabaseHas('sectors', ['slug' => 'alat-tulis-kantor']);
        $this->assertDatabaseHas('sectors', ['slug' => 'alat-tulis-kantor-2']);
    }

    public function test_required_fields_are_validated(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.sectors.store'), [])
            ->assertSessionHasErrors(['title', 'summary', 'image', 'sort_order', 'is_active']);
    }

    public function test_admin_can_delete_sector_and_its_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('sectors/foto.jpg', 'dummy');

        $sector = Sector::create([
            'title' => 'Layanan Lama',
            'slug' => 'layanan-lama',
            'summary' => 'Ringkasan.',
            'image' => 'sectors/foto.jpg',
        ]);

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.sectors.destroy', $sector))
            ->assertRedirect(route('admin.sectors.index'));

        $this->assertModelMissing($sector);
        Storage::disk('public')->assertMissing('sectors/foto.jpg');
    }

    public function test_create_and_edit_pages_show_the_two_column_sections(): void
    {
        $this->withoutVite();
        $admin = User::factory()->create();

        $sector = Sector::create([
            'title' => 'Layanan Lama',
            'slug' => 'layanan-lama',
            'summary' => 'Ringkasan.',
            'image' => 'sectors/foto.jpg',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.sectors.create'))
            ->assertOk()
            ->assertSee('Informasi Layanan')
            ->assertSee('Pengaturan Tampil')
            ->assertSee('Simpan');

        $this->actingAs($admin)
            ->get(route('admin.sectors.edit', $sector))
            ->assertOk()
            ->assertSee('Informasi Layanan')
            ->assertSee('Layanan Lama');
    }

    private function validData(): array
    {
        return [
            'title' => 'Alat Tulis Kantor',
            'summary' => 'Penyediaan kebutuhan alat tulis kantor.',
            'sort_order' => 0,
            'is_active' => 1,
            'image' => UploadedFile::fake()->create('foto.jpg', 100, 'image/jpeg'),
        ];
    }
}
