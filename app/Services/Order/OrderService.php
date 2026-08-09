<?php

namespace App\Services\Order;

use App\Models\Address;
use App\Models\GiftCard;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentMethod;
use App\Models\ShippingMethod;
use App\Models\ShippingTimeSlot;
use App\Services\Cart\CartService;
use App\Services\Discount\CouponService;
use App\Services\Discount\GiftCardService;
use App\Services\Wallet\WalletService;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(
        protected CartService     $cartService,
        protected CouponService   $couponService,
        protected GiftCardService $giftCardService,
    )
    {
    }

    public function createFromCart(
        int     $userId,
        int     $addressId,
        int     $shippingMethodId,
        string  $paymentMethodKey,
        ?int    $shippingTimeSlotId = null,
        ?string $couponCode = null,
        ?string $giftCardCode = null,
    ): Order
    {

        $cart = $this->cartService->current();
        $items = $cart->items()->where('saved_for_later', false)->with('variant.product')->get();

        if ($items->isEmpty()) {
            throw new \Exception('سبد خرید خالی است');
        }

        $this->releaseExpiredOrdersForVariants($items->pluck('variant_id')->all());

        $address = Address::with(['province', 'city'])->where('user_id', $userId)->findOrFail($addressId);
        $shippingMethod = ShippingMethod::active()->findOrFail($shippingMethodId);

        $timeSlot = null;
        $timeSlotSnapshot = null;
        $extraCost = 0;

        if ($shippingTimeSlotId) {

            $timeSlot = ShippingTimeSlot::active()->where('shipping_method_id', $shippingMethodId)->findOrFail($shippingTimeSlotId);

            if ($timeSlot->isFull()) {
                throw new \Exception('ظرفیت این بازه زمانی تکمیل شده است، لطفا بازه دیگری انتخاب کنید');
            }

            $timeSlotSnapshot = $timeSlot->label();
            $extraCost = $timeSlot->extra_cost;
        }

        $coupon = null;
        $discountAmount = 0;

        if ($couponCode) {
            $cartSubtotalCheck = $items->sum(fn($item) => $item->lineTotal());
            $coupon = $this->couponService->validate($couponCode, $userId, $cartSubtotalCheck);
            $discountAmount = $this->couponService->calculateDiscountForItems($coupon, $items);
        }

        $giftCard = null;

        if ($giftCardCode) {
            $giftCard = $this->giftCardService->validate($giftCardCode);
        }
        $paymentMethod = PaymentMethod::active()->where('key', $paymentMethodKey)->firstOrFail();
        return DB::transaction(function () use (
            $items, $userId, $address, $shippingMethod, $paymentMethodKey, $cart,
            $timeSlot, $timeSlotSnapshot, $extraCost, $coupon, $discountAmount, $giftCard, $paymentMethod
        ) {

            $subtotal = 0;

            foreach ($items as $item) {

                $variant = $item->variant()->lockForUpdate()->first();

                if (!$variant || !$variant->hasStock($item->qty)) {
                    throw new \Exception('موجودی محصول "' . ($item->product->title ?? '') . '" کافی نیست');
                }

                $subtotal += $item->lineTotal();
            }

            $shippingCost = $shippingMethod->cost + $extraCost;
            $afterDiscount = max(0, $subtotal + $shippingCost - $discountAmount);

            $giftCardAmount = 0;

            if ($giftCard) {
                $giftCard = $giftCard->lockForUpdate ?? $giftCard;
                $giftCard = GiftCard::where('id', $giftCard->id)->lockForUpdate()->first();

                if (!$giftCard->hasBalance(1)) {
                    throw new \Exception('موجودی کارت هدیه کافی نیست');
                }

                $giftCardAmount = min($giftCard->balance, $afterDiscount);
            }

            $total = max(0, $afterDiscount - $giftCardAmount);

            $order = Order::create([
                'user_id' => $userId,
                'address_id' => $address->id,
                'address_snapshot' => $address->toSnapshot(),
                'shipping_method_id' => $shippingMethod->id,
                'shipping_title_snapshot' => $shippingMethod->title,
                'shipping_time_slot_id' => $timeSlot?->id,
                'shipping_time_slot_snapshot' => $timeSlotSnapshot,
                'shipping_cost' => $shippingCost,
                'payment_method_key' => $paymentMethodKey,
                'payment_source' => $paymentMethod->type,
                'subtotal' => $subtotal,
                'coupon_code' => $coupon?->code,
                'discount_amount' => $discountAmount,
                'gift_card_code' => $giftCard?->code,
                'gift_card_amount' => $giftCardAmount,
                'total' => $total,
                'paid_amount' => 0,
                'status' => 'pending_payment',
                'reserved_until' => now()->addMinutes(15),
            ]);

            foreach ($items as $item) {

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'variant_id' => $item->variant_id,
                    'title_snapshot' => $item->product->title,
                    'variant_value_snapshot' => $item->variant->value,
                    'qty' => $item->qty,
                    'price' => $item->price,
                    'extra_services' => $item->extra_services,
                ]);

                $item->variant->decreaseStock($item->qty);
            }

            if ($coupon) {
                $this->couponService->markUsed($coupon, $userId, $order->id);
            }

            if ($giftCard && $giftCardAmount > 0) {
                $giftCard->deduct($giftCardAmount, $order->id);
            }

            $cart->items()->where('saved_for_later', false)->delete();

            return $order;
        });
    }

    public function markAsPaid(Order $order)
    {
        $order->update([
            'status' => 'processing',
            'paid_at' => now(),
            'paid_amount' => $order->total,
        ]);
    }

    public function releaseExpiredOrders(): int
    {
        $count = 0;

        Order::where('status', 'pending_payment')
            ->where('reserved_until', '<', now())
            ->with('items.variant')
            ->chunkById(50, function ($orders) use (&$count) {

                foreach ($orders as $order) {
                    $this->releaseOrder($order);
                    $count++;
                }
            });

        return $count;
    }

    protected function releaseExpiredOrdersForVariants(array $variantIds): void
    {
        if (empty($variantIds)) {
            return;
        }

        $expiredOrders = Order::where('status', 'pending_payment')
            ->where('reserved_until', '<', now())
            ->whereHas('items', function ($q) use ($variantIds) {
                $q->whereIn('variant_id', $variantIds);
            })
            ->with('items.variant')
            ->limit(20)
            ->get();

        foreach ($expiredOrders as $order) {
            $this->releaseOrder($order);
        }
    }

    protected function releaseOrder(Order $order)
    {
        DB::transaction(function () use ($order) {

            foreach ($order->items as $item) {
                $item->variant?->increaseStock($item->qty);
            }

            if ($order->coupon_code) {
                $this->couponService->releaseUsage($order->id);
            }

            if ($order->gift_card_code && $order->gift_card_amount > 0) {
                $giftCard = \App\Models\GiftCard::where('code', $order->gift_card_code)->first();
                $giftCard?->refund($order->gift_card_amount, $order->id);
            }

            if ($order->payment_source === 'wallet' && $order->paid_amount > 0) {
                app(WalletService::class)->refundForOrder($order->user_id, $order->paid_amount, $order->id);
                $order->refunded_at = now();
                $order->refund_note = 'بازگشت خودکار به کیف پول (سفارش منقضی/لغو شد)';
            }

            $order->status = $order->status === 'pending_payment' ? 'expired' : $order->status;
            $order->save();
        });
    }

    public function cancel(Order $order, bool $isAdmin = false)
    {
        $cancelableStatuses = $isAdmin
            ? ['pending_payment', 'processing', 'preparing']
            : ['processing'];

        if (!in_array($order->status, $cancelableStatuses)) {
            throw new \Exception('این سفارش در وضعیت فعلی قابل لغو نیست');
        }

        DB::transaction(function () use ($order) {

            foreach ($order->items as $item) {
                $item->variant?->increaseStock($item->qty);
            }

            if ($order->coupon_code) {
                $this->couponService->releaseUsage($order->id);
            }

            if ($order->gift_card_code && $order->gift_card_amount > 0) {
                $giftCard = GiftCard::where('code', $order->gift_card_code)->first();
                $giftCard?->refund($order->gift_card_amount, $order->id);
            }

            if ($order->payment_source === 'wallet' && $order->paid_amount > 0) {
                app(WalletService::class)->refundForOrder($order->user_id, $order->paid_amount, $order->id);
                $order->refunded_at = now();
                $order->refund_note = 'بازگشت خودکار به کیف پول (سفارش لغو شد)';
            }

            $order->status = 'canceled';
            $order->save();
        });
    }

    public function markManualRefund(Order $order, string $note)
    {
        if ($order->payment_source !== 'gateway' || $order->status !== 'canceled') {
            throw new \Exception('این عملیات فقط برای سفارش‌های لغوشده‌ای که با درگاه پرداخت شده‌اند مجاز است');
        }

        $order->update([
            'status' => 'refunded_from_bank',
            'refunded_at' => now(),
            'refund_note' => $note,
        ]);
    }
}
