<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $account = config('admin.account');

        if (blank($account['email']) || blank($account['password'])) {
            $this->command?->error('Isi ADMIN_EMAIL dan ADMIN_PASSWORD di file .env terlebih dahulu.');

            return;
        }

        User::updateOrCreate(
            ['email' => $account['email']],
            ['name' => $account['name'], 'password' => Hash::make($account['password'])],
        );
    }
}
