<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            UserSeeder::class,
            SellerSeeder::class,
            CategorySeeder::class,
            BrandSeeder::class,
            ProductSeeder::class,
            ReviewSeeder::class,
            CouponSeeder::class,
            PaymentMethodSeeder::class,
            OrderSeeder::class,
            PaymentSeeder::class,
            AddressSeeder::class,
            WishlistSeeder::class,
        ]);
    }
}
