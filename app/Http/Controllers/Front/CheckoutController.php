<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\Checkout\CheckoutRequest;
use App\Models\Address;
use App\Models\PaymentMethod;
use App\Models\ShippingMethod;
use App\Services\Cart\CartService;
use App\Services\Order\OrderService;
use App\Services\Payment\PaymentService;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function __construct(
        protected CartService    $cartService,
        protected OrderService   $orderService,
        protected PaymentService $paymentService,
    )
    {
    }

    public function index()
    {
        $items = $this->cartService->items();

        if ($items->isEmpty()) {
            return redirect()->route('front.cart.index')->with('err_message', 'سبد خرید شما خالی است');
        }

        $addresses = Address::with(['province', 'city'])->where('user_id', Auth::id())->latest()->get();

        $shippingMethods = ShippingMethod::active()->orderBy('sort')->get();
        $paymentMethods = PaymentMethod::active()->orderBy('sort')->get();

        $total = $this->cartService->total();

        return view('front.checkout.index', compact(
            'items', 'addresses', 'shippingMethods', 'paymentMethods', 'total'
        ));
    }

    public function store(CheckoutRequest $request)
    {
        try {

            $order = $this->orderService->createFromCart(
                Auth::id(),
                $request->address_id,
                $request->shipping_method_id,
                $request->payment_method_key
            );

            $result = $this->paymentService->start($order);

            return redirect()->away($result->redirectUrl);

        } catch (\Exception $e) {
            return back()->withInput()->with('err_message', $e->getMessage());
        }
    }

    public function timeSlots($shippingMethodId)
    {
        $slots = \App\Models\ShippingTimeSlot::active()
            ->upcoming()
            ->where('shipping_method_id', $shippingMethodId)
            ->orderBy('date')
            ->orderBy('start_time')
            ->get()
            ->groupBy(fn($slot) => $slot->date->format('Y-m-d'));

        return view('front.checkout.partials.time-slots', compact('slots'));
    }
}
