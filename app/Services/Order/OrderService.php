<?php

namespace App\Services\Order;

use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ShippingMethod;
use App\Services\Cart\CartService;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(protected CartService $cartService)
    {
    }

    public function createFromCart(
        int    $userId,
        int    $addressId,
        int    $shippingMethodId,
        string $paymentMethodKey,
        ?int   $shippingTimeSlotId = null
    ): Order
    {

        $cart = $this->cartService->current();
        $items = $cart->items()->with('variant.product')->get();

        if ($items->isEmpty()) {
            throw new \Exception('سبد خرید خالی است');
        }

        $this->releaseExpiredOrdersForVariants($items->pluck('variant_id')->all());

        $address = Address::with(['province', 'city'])
            ->where('user_id', $userId)
            ->findOrFail($addressId);

        $shippingMethod = ShippingMethod::active()->findOrFail($shippingMethodId);

        $timeSlot = null;
        $timeSlotSnapshot = null;
        $extraCost = 0;

        if ($shippingTimeSlotId) {

            $timeSlot = ShippingTimeSlot::active()
                ->where('shipping_method_id', $shippingMethodId)
                ->findOrFail($shippingTimeSlotId);

            if ($timeSlot->isFull()) {
                throw new \Exception('ظرفیت این بازه زمانی تکمیل شده است، لطفا بازه دیگری انتخاب کنید');
            }

            $timeSlotSnapshot = $timeSlot->label();
            $extraCost = $timeSlot->extra_cost;
        }

        return DB::transaction(function () use ($items, $userId, $address, $shippingMethod, $paymentMethodKey, $cart, $timeSlot, $timeSlotSnapshot, $extraCost) {

            $subtotal = 0;

            foreach ($items as $item) {

                $variant = $item->variant()->lockForUpdate()->first();

                if (!$variant || !$variant->hasStock($item->qty)) {
                    throw new \Exception('موجودی محصول "' . ($item->product->title ?? '') . '" کافی نیست');
                }

                $subtotal += $item->lineTotal();
            }

            $shippingCost = $shippingMethod->cost + $extraCost;
            $total = $subtotal + $shippingCost;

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
                'subtotal' => $subtotal,
                'total' => $total,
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

            $cart->items()->delete();
            $cart->update(['status' => 'converted']);

            return $order;
        });
    }

    public function markAsPaid(Order $order)
    {
        $order->update([
            'status' => 'processing',
            'paid_at' => now(),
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

                    DB::transaction(function () use ($order) {

                        foreach ($order->items as $item) {
                            $item->variant?->increaseStock($item->qty);
                        }

                        $order->update(['status' => 'expired']);
                    });

                    $count++;
                }
            });

        return $count;
    }

    public function cancel(Order $order)
    {
        if (!in_array($order->status, ['pending_payment', 'processing'])) {
            throw new \Exception('این سفارش قابل لغو نیست');
        }

        DB::transaction(function () use ($order) {

            foreach ($order->items as $item) {
                $item->variant?->increaseStock($item->qty);
            }

            $order->update(['status' => 'canceled']);
        });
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

            DB::transaction(function () use ($order) {

                foreach ($order->items as $item) {
                    $item->variant?->increaseStock($item->qty);
                }

                $order->update(['status' => 'expired']);
            });
        }
    }
}
