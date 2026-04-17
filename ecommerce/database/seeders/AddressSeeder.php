<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Seeder;

class AddressSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            Address::factory()->count(2)->create([
                'user_id' => $user->id,
            ]);
            
            // Set one as default
            $user->addresses()->first()->update(['is_default' => true]);
        }
    }
}
