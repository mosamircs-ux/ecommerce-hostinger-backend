<?php

namespace App\Services\Coupons;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Repositories\Coupons\CouponRepository;
use App\Services\BaseService;
use Exception;

class CouponService extends BaseService
{
    protected CouponRepository $couponRepository;

    public function __construct(CouponRepository $couponRepository)
    {
        $this->couponRepository = $couponRepository;
    }

    public function validateCoupon(string $code, float $cartTotal, ?int $userId = null)
    {
        $coupon = $this->couponRepository->getByCode($code);

        if (!$coupon || !$coupon->is_active) {
            throw new Exception(__('messages.coupon_invalid'));
        }

        if ($coupon->starts_at && $coupon->starts_at->isFuture()) {
            throw new Exception(__('messages.coupon_not_started'));
        }

        if ($coupon->expires_at && $coupon->expires_at->isPast()) {
            throw new Exception(__('messages.coupon_expired'));
        }

        if ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
            throw new Exception(__('messages.coupon_limit_reached'));
        }

        if ($coupon->min_spend && $cartTotal < $coupon->min_spend) {
            throw new Exception(__('messages.coupon_min_spend', ['min' => $coupon->min_spend]));
        }

        if ($userId && $coupon->usage_limit_per_user) {
            $userUsage = CouponUsage::where('coupon_id', $coupon->id)
                ->where('user_id', $userId)
                ->count();
            if ($userUsage >= $coupon->usage_limit_per_user) {
                throw new Exception(__('messages.coupon_user_limit_reached'));
            }
        }

        return $coupon;
    }

    public function calculateDiscount(Coupon $coupon, float $cartTotal)
    {
        if ($coupon->type === 'percentage') {
            return ($cartTotal * $coupon->value) / 100;
        }
        return min($coupon->value, $cartTotal);
    }

    public function recordUsage(Coupon $coupon, int $orderId, float $discountAmount, ?int $userId = null)
    {
        $coupon->increment('used_count');
        return CouponUsage::create([
            'coupon_id' => $coupon->id,
            'user_id' => $userId,
            'order_id' => $orderId,
            'discount_amount' => $discountAmount
        ]);
    }
}
