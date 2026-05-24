<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name'        => 'Super Admin',
                'guard_name'  => 'web',
                'description' => 'Full unrestricted access to everything',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Admin',
                'guard_name'  => 'web',
                'description' => 'Full access to everything',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Manager',
                'guard_name'  => 'web',
                'description' => 'Can manage projects, tasks, and team',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Staff/Employee',
                'guard_name'  => 'web',
                'description' => 'Access to their assigned data',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Client',
                'guard_name'  => 'web',
                'description' => 'Can manage their own data',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(
                ['name' => $role['name'], 'guard_name' => $role['guard_name']],
                $role
            );
        }
    }
}
