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

        $query->byShipping($request->shipping_method_id)
            ->byStatus($request->status);

        $items = $query->get();

        $shippingMethods = ShippingMethod::withCount(['orders' => function ($q) {
            $q->where('status', '!=', 'expired');
        }])->orderBy('sort')->get();

        return view('order.index', compact('items', 'shippingMethods'), [
            'title' => 'سفارشات',
        ]);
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
            'status' => 'required|in:processing,shipped,delivered,canceled',
            'tracking_code' => 'nullable|string|max:100',
        ]);

        $order = Order::findOrFail($id);

        try {

            if ($request->status === 'canceled') {
                app(OrderService::class)->cancel($order);
            } else {
                $order->update([
                    'status' => $request->status,
                    'tracking_code' => $request->tracking_code ?? $order->tracking_code,
                ]);
            }

            return back()->with('flash_message', 'وضعیت سفارش با موفقیت به‌روزرسانی شد');

        } catch (\Exception $e) {
            return back()->with('err_message', $e->getMessage());
        }
    }

    protected function authorizeAdmin()
    {
        abort_unless(Auth::user()->hasAnyRole(['developer', 'admin']), 403);
    }
}
