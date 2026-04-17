<?php

namespace Database\Seeders;

use App\Models\Seller;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SellerSeeder extends Seeder
{
    public function run(): void
    {
        // Get users with seller role
        $sellerRole = DB::table('roles')->where('name', 'seller')->first();
        $userIds = DB::table('model_has_roles')
            ->where('role_id', $sellerRole->id)
            ->pluck('model_id');

        $users = User::whereIn('id', $userIds)->get();

        foreach ($users as $user) {
            Seller::factory()->create([
                'user_id' => $user->id,
            ]);
        }
    }
}
