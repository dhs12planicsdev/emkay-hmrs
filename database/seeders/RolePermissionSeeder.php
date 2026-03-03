<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $allPermissions = Permission::all();

        $viewPermissions = Permission::where('name', 'like', '% View')->get();

        $superAdmin = Role::where('name', 'Super Admin')->first();
        if ($superAdmin) {
            $superAdmin->syncPermissions($allPermissions);
        }

        $admin = Role::where('name', 'Admin')->first();
        if ($admin) {
            $admin->syncPermissions($allPermissions);
        }

        $otherRoles = Role::whereNotIn('name', ['Super Admin', 'Admin'])->get();

        foreach ($otherRoles as $role) {
            $role->syncPermissions($viewPermissions);
        }

        $this->command->info('Role permissions assignment completed!');
    }
}
