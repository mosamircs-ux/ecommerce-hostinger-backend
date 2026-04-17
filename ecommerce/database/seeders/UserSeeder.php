<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@ecommerce.test',
            'password' => Hash::make('password'),
        ]);

        // Manually link role (assuming model_has_roles table structure)
        $adminRole = Role::where('name', 'admin')->first();
        DB::table('model_has_roles')->insert([
            'role_id' => $adminRole->id,
            'model_type' => User::class,
            'model_id' => $admin->id,
        ]);

        // Create Regular Customers
        User::factory(10)->create()->each(function ($user) {
            $customerRole = Role::where('name', 'customer')->first();
            DB::table('model_has_roles')->insert([
                'role_id' => $customerRole->id,
                'model_type' => User::class,
                'model_id' => $user->id,
            ]);
        });

        // Create Sellers
        User::factory(5)->create()->each(function ($user) {
            $sellerRole = Role::where('name', 'seller')->first();
            DB::table('model_has_roles')->insert([
                'role_id' => $sellerRole->id,
                'model_type' => User::class,
                'model_id' => $user->id,
            ]);
        });
    }
}
