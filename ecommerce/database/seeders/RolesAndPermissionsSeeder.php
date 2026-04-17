<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Define permissions
        $permissions = [
            'manage-products',
            'manage-orders',
            'manage-users',
            'view-reports',
            'manage-settings',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Define roles and assign permissions
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->permissions()->sync(Permission::all());

        $manager = Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'web']);
        $manager->permissions()->sync(Permission::whereIn('name', ['manage-products', 'manage-orders'])->get());

        Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);
        
        $seller = Role::firstOrCreate(['name' => 'seller', 'guard_name' => 'web']);
        $seller->permissions()->sync(Permission::whereIn('name', ['manage-products', 'manage-orders'])->get());
    }
}
