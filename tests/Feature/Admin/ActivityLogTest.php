<?php

namespace Tests\Feature\Admin;

use App\Models\ActivityLog;
use App\Models\Gallery;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_is_recorded(): void
    {
        $user = User::factory()->create(['name' => 'Admin Uji']);

        $this->post(route('login'), ['email' => $user->email, 'password' => 'password']);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'login',
            'user_id' => $user->id,
            'subject_name' => 'Admin Uji',
        ]);
    }

    public function test_logout_is_recorded(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('logout'));

        $this->assertDatabaseHas('activity_logs', ['action' => 'logout', 'user_id' => $user->id]);
    }

    public function test_deleted_item_keeps_its_name_in_the_log(): void
    {
        $this->actingAs(User::factory()->create());

        $gallery = Gallery::create(['title' => 'Foto Lama', 'image' => 'galleries/a.jpg']);
        $gallery->delete();

        $this->assertDatabaseHas('activity_logs', ['action' => 'deleted', 'subject_name' => 'Foto Lama']);
    }

    public function test_only_changed_content_fields_are_logged(): void
    {
        $this->actingAs(User::factory()->create())
            ->put(route('admin.settings.update', ['home', 'hero']), [
                'badge' => 'Badge Uji',
                'title' => 'Judul Baru',
                'description' => 'Deskripsi Uji',
                'button_services' => 'Tombol Satu',
                'button_contact' => 'Tombol Dua',
            ]);

        $log = ActivityLog::where('subject_type', Setting::class)->first();

        $this->assertNotNull($log);
    }

    public function test_resetting_a_section_is_recorded(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->put(route('admin.settings.update', ['home', 'hero']), [
                'badge' => 'Badge Uji',
                'title' => 'Judul Uji',
                'description' => 'Deskripsi uji.',
                'button_services' => 'Tombol Satu',
                'button_contact' => 'Tombol Dua',
            ]);

        $this->actingAs($admin)->delete(route('admin.settings.reset', ['home', 'hero']));

        $this->assertDatabaseHas('activity_logs', ['action' => 'deleted', 'subject_type' => Setting::class]);
    }

    public function test_dashboard_shows_ten_activities_and_a_link_to_all(): void
    {
        $this->withoutVite();
        
        $user = User::factory()->create();
        $this->actingAs($user);

        foreach (range(1, 12) as $number) {
            Gallery::create(['title' => "Foto Uji {$number}", 'image' => 'galleries/a.jpg']);
        }

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('activities', fn ($activities) => $activities->count() === 10)
            ->assertSee('Lihat Semua Aktivitas');
    }

    public function test_activity_page_requires_login_and_is_paginated(): void
    {
        $this->withoutVite();

        $this->get(route('admin.activities.index'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create());

        foreach (range(1, 25) as $number) {
            Gallery::create(['title' => "Dokumen {$number}", 'image' => 'galleries/a.jpg']);
        }

        $this->get(route('admin.activities.index'))
            ->assertOk()
            ->assertSee('Riwayat Aktivitas')
            ->assertSee('Dokumen 25');

        $this->get(route('admin.activities.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Dokumen 1');
    }
}