<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\Checkout\PaymentStepRequest;
use App\Http\Requests\Checkout\ShippingStepRequest;
use App\Models\Address;
use App\Models\GiftCard;
use App\Models\PaymentMethod;
use App\Models\PaymentTransaction;
use App\Models\ShippingMethod;
use App\Models\ShippingTimeSlot;
use App\Services\Cart\CartService;
use App\Services\Discount\CouponService;
use App\Services\Discount\GiftCardService;
use App\Services\Order\OrderService;
use App\Services\Payment\PaymentService;
use App\Services\Wallet\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function __construct(
        protected CartService     $cartService,
        protected OrderService    $orderService,
        protected PaymentService  $paymentService,
        protected CouponService   $couponService,
        protected GiftCardService $giftCardService,
    )
    {
    }

    public function index()
    {
        $items = $this->cartService->items();

        if ($items->isEmpty()) {
            return redirect()->route('front.cart.index')->with('err_message', 'سبد خرید شما خالی است');
        }

        $addresses = Address::with(['province', 'city'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $selectedAddress = $addresses->firstWhere('is_default', true) ?? $addresses->first();

        $shippingMethods = ShippingMethod::active()->orderBy('sort')->get();
        $selectedShippingMethod = $shippingMethods->first();

        $timeSlots = collect();

        if ($selectedShippingMethod) {
            $timeSlots = ShippingTimeSlot::active()
                ->upcoming()
                ->where('shipping_method_id', $selectedShippingMethod->id)
                ->orderBy('date')->orderBy('start_time')
                ->get()
                ->groupBy(fn($slot) => $slot->date->format('Y-m-d'));
        }

        $subtotal = $this->cartService->total();

        return view('front.checkout.shipping', compact(
            'items', 'addresses', 'selectedAddress', 'shippingMethods', 'selectedShippingMethod', 'timeSlots', 'subtotal'
        ));
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        try {

            $cartItems = $this->cartService->items();
            $cartSubtotal = $cartItems->sum(fn($item) => $item->lineTotal());

            $coupon = $this->couponService->validate($request->code, Auth::id(), $cartSubtotal);
            $discount = $this->couponService->calculateDiscountForItems($coupon, $cartItems);

            session([
                'checkout.coupon_code' => $coupon->code,
                'checkout.discount_amount' => $discount,
            ]);

            return response()->json([
                'status' => true,
                'discount' => $discount,
                'message' => 'کد تخفیف با موفقیت اعمال شد',
            ]);

        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function removeCoupon()
    {
        session()->forget(['checkout.coupon_code', 'checkout.discount_amount']);
        return response()->json(['status' => true]);
    }

    public function applyGiftCard(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        try {

            $giftCard = $this->giftCardService->validate($request->code);

            session([
                'checkout.gift_card_code' => $giftCard->code,
            ]);

            return response()->json([
                'status' => true,
                'balance' => $giftCard->balance,
                'message' => 'کارت هدیه با موفقیت ثبت شد',
            ]);

        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function removeGiftCard()
    {
        session()->forget('checkout.gift_card_code');
        return response()->json(['status' => true]);
    }

    public function timeSlots($shippingMethodId)
    {
        $slots = ShippingTimeSlot::active()
            ->upcoming()
            ->where('shipping_method_id', $shippingMethodId)
            ->orderBy('date')->orderBy('start_time')
            ->get()
            ->groupBy(fn($slot) => $slot->date->format('Y-m-d'));

        return view('front.checkout.partials.time-slots', compact('slots'));
    }

    public function storeShipping(ShippingStepRequest $request)
    {
        session([
            'checkout.address_id' => $request->address_id,
            'checkout.shipping_method_id' => $request->shipping_method_id,
            'checkout.shipping_time_slot_id' => $request->shipping_time_slot_id,
        ]);

        return redirect()->route('front.checkout.payment');
    }

    public function payment()
    {
        if (!session()->has('checkout.address_id') || !session()->has('checkout.shipping_method_id')) {
            return redirect()->route('front.checkout.index')->with('err_message', 'لطفا ابتدا آدرس و روش ارسال را انتخاب کنید');
        }

        $items = $this->cartService->items();

        if ($items->isEmpty()) {
            return redirect()->route('front.cart.index')->with('err_message', 'سبد خرید شما خالی است');
        }

        $address = Address::with(['province', 'city'])->findOrFail(session('checkout.address_id'));
        $shippingMethod = ShippingMethod::findOrFail(session('checkout.shipping_method_id'));

        $timeSlot = null;
        if (session('checkout.shipping_time_slot_id')) {
            $timeSlot = ShippingTimeSlot::find(session('checkout.shipping_time_slot_id'));
        }

        $shippingCost = $shippingMethod->cost + ($timeSlot->extra_cost ?? 0);
        $subtotal = $this->cartService->total();

        $discountAmount = session('checkout.discount_amount', 0);
        $couponCode = session('checkout.coupon_code');

        $afterDiscount = max(0, $subtotal + $shippingCost - $discountAmount);

        $giftCardAmount = 0;
        $giftCardCode = session('checkout.gift_card_code');

        if ($giftCardCode) {
            $giftCard = GiftCard::where('code', $giftCardCode)->first();
            if ($giftCard) {
                $giftCardAmount = min($giftCard->balance, $afterDiscount);
            }
        }

        $total = max(0, $afterDiscount - $giftCardAmount);

        $paymentMethods = PaymentMethod::active()->orderBy('sort')->get();

        return view('front.checkout.payment', compact(
            'items', 'address', 'shippingMethod', 'timeSlot', 'shippingCost', 'subtotal',
            'discountAmount', 'couponCode', 'giftCardAmount', 'giftCardCode', 'total', 'paymentMethods'
        ));
    }

    public function store(PaymentStepRequest $request)
    {
        if (!session()->has('checkout.address_id') || !session()->has('checkout.shipping_method_id')) {
            return redirect()->route('front.checkout.index')->with('err_message', 'لطفا ابتدا آدرس و روش ارسال را انتخاب کنید');
        }

        try {

            $order = $this->orderService->createFromCart(
                userId: Auth::id(),
                addressId: session('checkout.address_id'),
                shippingMethodId: session('checkout.shipping_method_id'),
                paymentMethodKey: $request->payment_method_key,
                shippingTimeSlotId: session('checkout.shipping_time_slot_id'),
                couponCode: session('checkout.coupon_code'),
                giftCardCode: session('checkout.gift_card_code'),
            );

            session()->forget([
                'checkout.address_id', 'checkout.shipping_method_id', 'checkout.shipping_time_slot_id',
                'checkout.coupon_code', 'checkout.discount_amount', 'checkout.gift_card_code',
            ]);

            if ($order->total <= 0) {

               PaymentTransaction::create([
                    'order_id' => $order->id, 'gateway_key' => 'free', 'amount' => 0, 'status' => 'success',
                    'description' => 'پرداخت با تخفیف/کارت هدیه به‌طور کامل پوشش داده شد',
                ]);

                $this->orderService->markAsPaid($order);

                return redirect()->route('front.payment.success', $order->id);
            }

            if ($order->payment_source === 'wallet') {

                try {
                    app(WalletService::class)->deductForOrder(Auth::id(), $order->total, $order->id);
                    $this->orderService->markAsPaid($order);

                    return redirect()->route('front.payment.success', $order->id);

                } catch (\Exception $e) {
                    return redirect()->route('front.payment.fail', $order->id)->with('err_message', $e->getMessage());
                }
            }

            if ($order->payment_source === 'cod') {

                $order->update(['status' => 'processing']);

                return redirect()->route('front.payment.success', $order->id);
            }

            $result = $this->paymentService->start($order);

            return redirect()->away($result->redirectUrl);

        } catch (\Exception $e) {
            return back()->with('err_message', $e->getMessage());
        }
    }
}
