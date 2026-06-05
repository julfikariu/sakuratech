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

        $user = User::firstOrCreate(
            ['email' => 'superadmin@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('12345678'),
            ]
        );

        $this->call([
			RolesTableSeeder::class,
			PermissionsTableSeeder::class,
			AllPermissionsToAdminSeeder::class,
            // TicketSeeder::class,
            PortfolioSeeder::class,
        ]);

        // Assign Super Admin role to the first user
        $user->assignRole('Super Admin');
    }
}
