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
        // User::factory(10)->create();

        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@gmail.com',
            'password' => bcrypt('12345678'),
        ]);

        $this->call([
            ContactSeeder::class,
			RolesTableSeeder::class,
			PermissionsTableSeeder::class,
			AllPermissionsToAdminSeeder::class,
            TicketSeeder::class,
        ]);
    }
}
