<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ShippingMethod;
use App\Services\Order\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['items', 'shippingMethod', 'user'])->latest();

        if (!Auth::user()->hasAnyRole(['developer', 'admin'])) {
            $query->where('user_id', Auth::id());
        }

        if ($request->view === 'reserved') {
            $query->where('status', 'pending_payment');
        } elseif ($request->view === 'failed') {
            $query->whereIn('status', ['canceled', 'expired']);
        }

        $query->byShipping($request->shipping_method_id)
            ->byStatus($request->status);

        $items = $query->get();

        $shippingMethods = ShippingMethod::withCount(['orders' => function ($q) {
            $q->where('status', '!=', 'expired');
        }])->orderBy('sort')->get();

        $reservedCount = (clone $this->baseOrderQuery())->where('status', 'pending_payment')->count();
        $failedCount = (clone $this->baseOrderQuery())->whereIn('status', ['canceled', 'expired'])->count();

        return view('order.index', compact('items', 'shippingMethods', 'reservedCount', 'failedCount'), [
            'title' => 'سفارشات',
        ]);
    }

    protected function baseOrderQuery()
    {
        $query = Order::query();

        if (!Auth::user()->hasAnyRole(['developer', 'admin'])) {
            $query->where('user_id', Auth::id());
        }

        return $query;
    }

    public function show($id)
    {
        $query = Order::with(['items.product', 'items.variant', 'shippingMethod', 'address', 'user', 'transactions']);

        if (!Auth::user()->hasAnyRole(['developer', 'admin'])) {
            $query->where('user_id', Auth::id());
        }

        $order = $query->findOrFail($id);

        return view('order.show', compact('order'), [
            'title' => 'مشاهده سفارش',
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $this->authorizeAdmin();

        $request->validate([
            'status'         => 'required|in:preparing,shipped,delivered,canceled',
            'tracking_code'  => 'nullable|string|max:100',
        ]);

        $order = Order::findOrFail($id);

        try {

            if ($request->status === 'canceled') {
                app(OrderService::class)->cancel($order, isAdmin: true);
            } else {
                $order->update([
                    'status'        => $request->status,
                    'tracking_code' => $request->tracking_code ?? $order->tracking_code,
                ]);
            }

            return back()->with('flash_message', 'وضعیت سفارش با موفقیت به‌روزرسانی شد');

        } catch (\Exception $e) {
            return back()->with('err_message', $e->getMessage());
        }
    }

    public function cancelByUser($id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        try {
            app(OrderService::class)->cancel($order, isAdmin: false);
            return back()->with('flash_message', 'سفارش شما با موفقیت لغو شد و مبلغ به کیف پول بازگشت داده شد');
        } catch (\Exception $e) {
            return back()->with('err_message', $e->getMessage());
        }
    }

    public function manualRefund(Request $request, $id)
    {
        $this->authorizeAdmin();

        $request->validate(['refund_note' => 'required|string|max:500']);

        $order = Order::findOrFail($id);

        try {
            app(OrderService::class)->markManualRefund($order, $request->refund_note);
            return back()->with('flash_message', 'بازگشت وجه دستی ثبت شد و وضعیت سفارش به‌روزرسانی شد');
        } catch (\Exception $e) {
            return back()->with('err_message', $e->getMessage());
        }
    }

    protected function authorizeAdmin()
    {
        abort_unless(Auth::user()->hasAnyRole(['developer', 'admin']), 403);
    }

    public function invoice($id)
    {
        $query = Order::with(['items.product', 'items.variant', 'shippingMethod', 'address', 'user']);

        if (!Auth::user()->hasAnyRole(['developer', 'admin'])) {
            $query->where('user_id', Auth::id());
        }

        $order = $query->findOrFail($id);

        return view('order.invoice', compact('order'));
    }
}
