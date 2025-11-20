<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user if not exists
        User::firstOrCreate([
            'email' => 'admin@jobportal.com'
        ], [
            'name' => 'Administrator',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create regular user for testing
        User::firstOrCreate([
            'email' => 'user@jobportal.com'
        ], [
            'name' => 'John Doe',
            'password' => Hash::make('user123'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        echo "Admin user created: admin@jobportal.com / admin123\n";
        echo "Test user created: user@jobportal.com / user123\n";
    }
}
