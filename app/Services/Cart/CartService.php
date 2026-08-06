<?php

namespace App\Services\Cart;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;

class CartService
{
    protected ?Cart $cart = null;

    public function items()
    {
        return $this->current()->items()
            ->where('saved_for_later', false)
            ->with(['product.photo', 'variant'])
            ->get();
    }

    public function savedItems()
    {
        return $this->current()->items()
            ->where('saved_for_later', true)
            ->with(['product.photo', 'variant'])
            ->get();
    }

    public function total()
    {
        return $this->items()->sum(fn($item) => $item->lineTotal());
    }

    public function count()
    {
        return $this->items()->sum('qty');
    }

    public function saveForLater(int $itemId)
    {
        $item = CartItem::where('cart_id', $this->current()->id)->where('id', $itemId)->firstOrFail();
        $item->update(['saved_for_later' => true]);
        return $item;
    }

    public function moveToCart(int $itemId)
    {
        $item = CartItem::where('cart_id', $this->current()->id)->where('id', $itemId)->firstOrFail();

        if (!$item->variant->hasStock($item->qty)) {
            throw new \Exception('موجودی کافی نیست');
        }

        $item->update(['saved_for_later' => false]);
        return $item;
    }

    public function transferAllToSaved()
    {
        $this->current()->items()->where('saved_for_later', false)->update(['saved_for_later' => true]);
    }

    public function transferAllToCart()
    {
        // فقط اونایی که موجودی دارن منتقل میشن
        $items = $this->current()->items()->where('saved_for_later', true)->with('variant')->get();

        foreach ($items as $item) {
            if ($item->variant && $item->variant->hasStock($item->qty)) {
                $item->update(['saved_for_later' => false]);
            }
        }
    }

    public function deleteAllInCart()
    {
        $this->current()->items()->where('saved_for_later', false)->delete();
    }

    public function current(): Cart
    {
        if ($this->cart) {
            return $this->cart;
        }

        if (Auth::check()) {

            $this->cart = Cart::active()
                ->where('user_id', Auth::id())
                ->first();

            if (!$this->cart) {
                $this->cart = Cart::create([
                    'user_id' => Auth::id(),
                    'status' => 'active',
                ]);
            }

            return $this->cart;
        }

        $sessionId = session()->getId();

        $this->cart = Cart::active()
            ->where('session_id', $sessionId)
            ->whereNull('user_id')
            ->first();

        if (!$this->cart) {
            $this->cart = Cart::create([
                'session_id' => $sessionId,
                'status' => 'active',
            ]);
        }

        return $this->cart;
    }

    public function add(int $variantId, int $qty = 1, array $extraServices = [])
    {
        $variant = ProductVariant::with('product')->findOrFail($variantId);

        if (!$variant->hasStock($qty)) {
            throw new \Exception('موجودی کافی نیست');
        }

        $cart = $this->current();

        $price = $variant->vip_price > 0 ? $variant->vip_price : $variant->price;

        $item = CartItem::where('cart_id', $cart->id)
            ->where('variant_id', $variantId)
            ->first();

        if ($item) {

            $newQty = $item->qty + $qty;

            if (!$variant->hasStock($newQty)) {
                throw new \Exception('موجودی کافی نیست');
            }

            $item->update([
                'qty' => $newQty,
                'price' => $price,
                'extra_services' => $extraServices ?: $item->extra_services,
            ]);

            return $item;
        }

        return CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $variant->product_id,
            'variant_id' => $variantId,
            'qty' => $qty,
            'price' => $price,
            'extra_services' => $extraServices,
        ]);
    }

    public function update(int $itemId, int $qty)
    {
        $item = CartItem::where('cart_id', $this->current()->id)
            ->where('id', $itemId)
            ->firstOrFail();

        if ($qty <= 0) {
            $item->delete();
            return null;
        }

        if (!$item->variant->hasStock($qty)) {
            throw new \Exception('موجودی کافی نیست');
        }

        $item->update(['qty' => $qty]);

        return $item;
    }

    public function remove(int $itemId)
    {
        CartItem::where('cart_id', $this->current()->id)
            ->where('id', $itemId)
            ->delete();
    }

    public function clear()
    {
        CartItem::where('cart_id', $this->current()->id)->delete();
    }

    public function mergeGuestCartToUser($userId, $sessionId)
    {
        $guestCart = Cart::active()
            ->where('session_id', $sessionId)
            ->whereNull('user_id')
            ->first();

        if (!$guestCart) {
            return;
        }

        $userCart = Cart::active()
            ->where('user_id', $userId)
            ->first();

        if (!$userCart) {
            $guestCart->update(['user_id' => $userId, 'session_id' => null]);
            return;
        }

        foreach ($guestCart->items as $guestItem) {

            $existing = CartItem::where('cart_id', $userCart->id)
                ->where('variant_id', $guestItem->variant_id)
                ->first();

            if ($existing) {
                $existing->update(['qty' => $existing->qty + $guestItem->qty]);
            } else {
                $guestItem->update(['cart_id' => $userCart->id]);
            }
        }

        $guestCart->delete();
    }
}
