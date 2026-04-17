<?php

namespace App\Services\Wishlist;

use App\Models\User;
use App\Models\Wishlist;

class WishlistService
{
    public function getWishlist(User $user)
    {
        return $user->wishlistProducts()->with(['translations', 'images'])->get();
    }

    public function addToWishlist(User $user, int $productId)
    {
        return Wishlist::firstOrCreate([
            'user_id' => $user->id,
            'product_id' => $productId,
        ]);
    }

    public function removeFromWishlist(User $user, int $productId)
    {
        return Wishlist::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->delete();
    }
}
