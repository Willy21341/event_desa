<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create super admin user
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@example.com',
            'user_id' => '0', // Super Admin ID
            'password' => bcrypt('0'), // Password as requested
            'role' => 'super_admin',
        ]);

        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'user_id' => '1', // Admin ID as requested
            'password' => bcrypt('1'), // Password as requested
            'role' => 'admin',
        ]);

        // Create regular user
        User::create([
            'name' => 'User',
            'email' => 'user@example.com',
            'user_id' => '2', // User ID as requested
            'password' => bcrypt('2'), // Password as requested
            'role' => 'user',
        ]);

        // Run the seeders
        $this->call([
            EventSeeder::class,
            TicketSeeder::class,
        ]);
    }
}
