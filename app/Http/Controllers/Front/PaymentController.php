<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\Payment\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function __construct(protected PaymentService $paymentService)
    {
    }

    public function testShow($orderId, $authority)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($orderId);

        return view('front.payment.test', compact('order', 'authority'));
    }

    public function callback(Request $request, $orderId)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($orderId);

        if ($order->status !== 'pending_payment') {
            return redirect()->route('front.order.show', $order->id);
        }

        $success = $this->paymentService->verify($order, $request);

        if ($success) {
            return redirect()->route('front.payment.success', $order->id);
        }

        return redirect()->route('front.payment.fail', $order->id);
    }

    public function success($orderId)
    {
        $order = Order::with('lastTransaction')->where('user_id', Auth::id())->findOrFail($orderId);
        return view('front.payment.success', compact('order'));
    }

    public function fail($orderId)
    {
        $order = Order::with('lastTransaction')->where('user_id', Auth::id())->findOrFail($orderId);
        return view('front.payment.fail', compact('order'));
    }

    public function retry($orderId)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($orderId);

        if ($order->status !== 'pending_payment') {
            return redirect()
                ->route('front.order.show', $order->id)
                ->with('err_message', 'این سفارش قابل پرداخت دوباره نیست');
        }

        if ($order->isExpired()) {
            return redirect()
                ->route('front.checkout.index')
                ->with('err_message', 'زمان رزرو این سفارش به پایان رسیده، لطفا دوباره از سبد خرید اقدام کنید');
        }

        try {

            $result = $this->paymentService->start($order);

            return redirect()->away($result->redirectUrl);

        } catch (\Exception $e) {
            return redirect()
                ->route('front.order.show', $order->id)
                ->with('err_message', $e->getMessage());
        }
    }
}
