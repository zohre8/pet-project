<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cart\CartAddRequest;
use App\Http\Requests\Cart\CartUpdateRequest;
use App\Services\Cart\CartService;

class CartController extends Controller
{
    public function __construct(protected CartService $cartService)
    {
    }
    public function index()
    {
        $items = $this->cartService->items();
        $savedItems = $this->cartService->savedItems();
        $total = $this->cartService->total();

        return view('front.cart.index', compact('items', 'savedItems', 'total'));
    }

    public function saveForLater($itemId)
    {
        try {
            $this->cartService->saveForLater($itemId);
            return response()->json(['status' => true]);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function moveToCart($itemId)
    {
        try {
            $this->cartService->moveToCart($itemId);
            return response()->json(['status' => true]);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function transferAllToSaved()
    {
        $this->cartService->transferAllToSaved();
        return response()->json(['status' => true]);
    }

    public function transferAllToCart()
    {
        $this->cartService->transferAllToCart();
        return response()->json(['status' => true]);
    }

    public function deleteAllInCart()
    {
        $this->cartService->deleteAllInCart();
        return response()->json(['status' => true]);
    }

    public function add(CartAddRequest $request)
    {
        try {

            $this->cartService->add(
                $request->variant_id,
                $request->qty ?? 1,
                $request->extra_services ?? []
            );

            return response()->json([
                'status'      => true,
                'message'     => 'محصول به سبد خرید اضافه شد',
                'count'       => $this->cartService->count(),
                'drawer_html' => view('front.layouts.includes_front.partials.cart-drawer-items')->render(),
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function update(CartUpdateRequest $request, $itemId)
    {
        try {

            $this->cartService->update($itemId, $request->qty);

            return response()->json([
                'status'      => true,
                'total'       => $this->cartService->total(),
                'count'       => $this->cartService->count(),
                'drawer_html' => view('front.layouts.includes_front.partials.cart-drawer-items')->render(),
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function remove($itemId)
    {
        $this->cartService->remove($itemId);

        return response()->json([
            'status'      => true,
            'total'       => $this->cartService->total(),
            'count'       => $this->cartService->count(),
            'drawer_html' => view('front.layouts.includes_front.partials.cart-drawer-items')->render(),
        ]);
    }

    public function count()
    {
        return response()->json([
            'count' => $this->cartService->count(),
        ]);
    }

    public function drawer()
    {
        return view('front.layouts.includes_front.partials.cart-drawer-items');
    }
}
