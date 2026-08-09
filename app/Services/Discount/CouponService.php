<?php

namespace App\Services\Discount;

use App\Models\Coupon;
use App\Models\CouponUsage;

class CouponService
{

    public function validate(string $code, int $userId, int $cartSubtotal): Coupon
    {
        $coupon = Coupon::active()->with('categories')->where('code', $code)->first();

        if (!$coupon) {
            throw new \Exception('کد تخفیف معتبر نیست');
        }

        if ($coupon->isExpired()) {
            throw new \Exception('این کد تخفیف منقضی شده است');
        }

        if ($coupon->usedCountByUser($userId) >= $coupon->usage_limit_per_user) {
            throw new \Exception('شما قبلا از این کد تخفیف استفاده کرده‌اید');
        }

        if ($coupon->min_order_amount && $cartSubtotal < $coupon->min_order_amount) {
            throw new \Exception('حداقل مبلغ سفارش برای استفاده از این کد ' . number_format($coupon->min_order_amount) . ' تومان است');
        }

        return $coupon;
    }

    public function calculateDiscountForItems(Coupon $coupon, $cartItems): int
    {
        $eligibleSubtotal = $coupon->eligibleSubtotal($cartItems);

        if ($eligibleSubtotal <= 0) {
            throw new \Exception('این کد تخفیف برای هیچ‌کدام از محصولات سبد شما قابل استفاده نیست');
        }

        return $coupon->calculateDiscount($eligibleSubtotal);
    }

    public function markUsed(Coupon $coupon, int $userId, int $orderId)
    {
        $coupon->usages()->create([
            'user_id' => $userId,
            'order_id' => $orderId,
        ]);
    }

    public function releaseUsage(int $orderId)
    {
        CouponUsage::where('order_id', $orderId)->delete();
    }
}
