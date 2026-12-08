<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_admin_from_config(): void
    {
        config(['admin.account' => ['name' => 'Pengelola', 'email' => 'pengelola@contoh.test', 'password' => 'rahasia-panjang-123']]);

        $this->seed(AdminUserSeeder::class);

        $user = User::firstWhere('email', 'pengelola@contoh.test');

        $this->assertNotNull($user);
        $this->assertSame('Pengelola', $user->name);
        $this->assertTrue(Hash::check('rahasia-panjang-123', $user->password));
    }

    public function test_seeder_does_nothing_without_credentials(): void
    {
        config(['admin.account' => ['name' => 'Admin', 'email' => null, 'password' => null]]);

        $this->seed(AdminUserSeeder::class);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_running_seeder_again_replaces_the_password(): void
    {
        config(['admin.account' => ['name' => 'Admin', 'email' => 'admin@contoh.test', 'password' => 'password-lama-12345']]);
        $this->seed(AdminUserSeeder::class);

        config(['admin.account' => ['name' => 'Admin', 'email' => 'admin@contoh.test', 'password' => 'password-baru-67890']]);
        $this->seed(AdminUserSeeder::class);

        $this->assertDatabaseCount('users', 1);
        $this->assertTrue(Hash::check('password-baru-67890', User::first()->password));
    }
}
