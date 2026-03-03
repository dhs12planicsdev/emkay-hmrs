<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'User Add',
            'User View',
            'User Edit',
            'User Delete',
            'Role Add',
            'Role View',
            'Role Edit',
            'Role Delete',
        ];

        foreach($permissions as $permission){
            Permission::updateOrCreate(
                [ "name" => $permission ],
                [ "guard_name" => "web" ]
            );
        }

    }
}
