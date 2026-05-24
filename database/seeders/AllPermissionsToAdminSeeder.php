<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AllPermissionsToAdminSeeder extends Seeder
{
    public function run()
    {
        // Get all permissions
        $permissions = Permission::all();

        if ($permissions->isEmpty()) {
            $this->command->warn("No permissions found!");
            return;
        }

        // Assign all permissions to Super Admin
        $superAdmin = Role::where('name', 'Super Admin')->first();
        if ($superAdmin) {
            $superAdmin->syncPermissions($permissions);
            $this->command->info("All permissions assigned to Super Admin role successfully!");
        } else {
            $this->command->warn("Super Admin role not found!");
        }

        // Assign all permissions to Admin
        $admin = Role::where('name', 'Admin')->first();
        if ($admin) {
            $admin->syncPermissions($permissions);
            $this->command->info("All permissions assigned to Admin role successfully!");
        } else {
            $this->command->warn("Admin role not found!");
        }
    }
}
