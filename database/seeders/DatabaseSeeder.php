<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);

        // Create admin only if not exists
        if (! User::where('email', 'admin@library.com')->exists()) {
            $admin = User::create([
                'name' => 'Admin User',
                'email' => 'admin@library.com',
                'password' => bcrypt('password'),
            ]);
            $admin->assignRole('admin');
        }

        // Optional: Create test user (only if needed)
        if (! User::where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }
    }
}