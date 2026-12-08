<?php

namespace Tests\Feature\Admin;

use App\Models\Gallery;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.galleries.index'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_create_gallery_with_image(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->post(route('admin.galleries.store'), [
                'title' => 'Pengadaan Laptop',
                'description' => 'Dokumentasi pengadaan perangkat komputer.',
                'image' => UploadedFile::fake()->create('foto.jpg', 100, 'image/jpeg'),
            ])
            ->assertRedirect(route('admin.galleries.index'));

        $gallery = Gallery::firstWhere('title', 'Pengadaan Laptop');

        $this->assertNotNull($gallery);
        Storage::disk('public')->assertExists($gallery->image);
    }

    public function test_title_and_image_are_required(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.galleries.store'), [])
            ->assertSessionHasErrors(['title', 'image']);
    }

    public function test_create_and_edit_pages_show_the_two_column_sections(): void
    {
        $this->withoutVite();
        $admin = User::factory()->create();

        $gallery = Gallery::create(['title' => 'Galeri Lama', 'image' => 'galleries/foto.jpg']);

        $this->actingAs($admin)
            ->get(route('admin.galleries.create'))
            ->assertOk()
            ->assertSee('Informasi Galeri')
            ->assertSee('Simpan');

        $this->actingAs($admin)
            ->get(route('admin.galleries.edit', $gallery))
            ->assertOk()
            ->assertSee('Galeri Lama');
    }

    public function test_admin_can_delete_gallery_and_its_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('galleries/foto.jpg', 'dummy');

        $gallery = Gallery::create([
            'title' => 'Galeri Lama',
            'image' => 'galleries/foto.jpg',
        ]);

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.galleries.destroy', $gallery))
            ->assertRedirect(route('admin.galleries.index'));

        $this->assertModelMissing($gallery);
        Storage::disk('public')->assertMissing('galleries/foto.jpg');
    }
}
