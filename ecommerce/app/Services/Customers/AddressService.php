<?php

namespace App\Services\Customers;

use App\Models\Address;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AddressService
{
    public function createAddress(User $user, array $data)
    {
        return DB::transaction(function () use ($user, $data) {
            if (!empty($data['is_default'])) {
                $user->addresses()->where('type', $data['type'] ?? 'shipping')->update(['is_default' => false]);
            }

            return $user->addresses()->create($data);
        });
    }

    public function updateAddress(Address $address, array $data)
    {
        return DB::transaction(function () use ($address, $data) {
            if (!empty($data['is_default'])) {
                $address->user->addresses()
                    ->where('type', $data['type'] ?? $address->type)
                    ->update(['is_default' => false]);
            }

            $address->update($data);
            return $address;
        });
    }

    public function deleteAddress(Address $address)
    {
        return $address->delete();
    }
}
