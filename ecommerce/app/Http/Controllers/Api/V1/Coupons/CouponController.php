<?php

namespace App\Http\Controllers\Api\V1\Coupons;

use App\Http\Controllers\Api\BaseController;
use App\Http\Requests\Coupons\ApplyCouponRequest;
use App\Http\Requests\Coupons\StoreCouponRequest;
use App\Http\Resources\Coupons\CouponResource;
use App\Models\Coupon;
use App\Services\Coupons\CouponService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CouponController extends BaseController
{
    protected CouponService $couponService;

    public function __construct(CouponService $couponService)
    {
        $this->couponService = $couponService;
    }

    public function index(): JsonResponse
    {
        $coupons = Coupon::paginate();
        return $this->success(CouponResource::collection($coupons));
    }

    public function store(StoreCouponRequest $request): JsonResponse
    {
        $coupon = Coupon::create($request->validated());
        return $this->success(new CouponResource($coupon), __('messages.success'), 201);
    }

    public function show(Coupon $coupon): JsonResponse
    {
        return $this->success(new CouponResource($coupon));
    }

    public function update(StoreCouponRequest $request, Coupon $coupon): JsonResponse
    {
        $coupon->update($request->validated());
        return $this->success(new CouponResource($coupon));
    }

    public function destroy(Coupon $coupon): JsonResponse
    {
        $coupon->delete();
        return $this->success(null, __('messages.success'));
    }

    public function apply(ApplyCouponRequest $request): JsonResponse
    {
        try {
            $userId = auth('sanctum')->id();
            $coupon = $this->couponService->validateCoupon(
                $request->code, 
                $request->cart_total, 
                $userId
            );

            $discount = $this->couponService->calculateDiscount($coupon, $request->cart_total);

            return $this->success([
                'code' => $coupon->code,
                'discount_amount' => $discount,
                'type' => $coupon->type,
                'value' => $coupon->value
            ]);
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), 422);
        }
    }
}
