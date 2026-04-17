<?php

namespace App\Http\Controllers\Api\V1\Customers;

use App\Http\Controllers\Api\BaseController;
use App\Http\Requests\Customers\StoreAddressRequest;
use App\Http\Resources\Customers\AddressResource;
use App\Models\Address;
use App\Services\Customers\AddressService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends BaseController
{
    protected AddressService $addressService;

    public function __construct(AddressService $addressService)
    {
        $this->addressService = $addressService;
    }

    public function profile(): JsonResponse
    {
        $user = Auth::user()->load('addresses');
        return $this->success([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'addresses' => AddressResource::collection($user->addresses),
        ]);
    }

    public function listAddresses(): JsonResponse
    {
        $addresses = Auth::user()->addresses;
        return $this->success(AddressResource::collection($addresses));
    }

    public function storeAddress(StoreAddressRequest $request): JsonResponse
    {
        $address = $this->addressService->createAddress(Auth::user(), $request->validated());
        return $this->success(new AddressResource($address), __('messages.success'), 201);
    }

    public function updateAddress(StoreAddressRequest $request, Address $address): JsonResponse
    {
        if ($address->user_id !== Auth::id()) {
            return $this->error(__('messages.unauthorized'), 403);
        }

        $this->addressService->updateAddress($address, $request->validated());
        return $this->success(new AddressResource($address->fresh()));
    }

    public function deleteAddress(Address $address): JsonResponse
    {
        if ($address->user_id !== Auth::id()) {
            return $this->error(__('messages.unauthorized'), 403);
        }

        $this->addressService->deleteAddress($address);
        return $this->success(null, __('messages.success'));
    }
}
