<?php

namespace App\Http\Controllers;

use App\Models\GiftCard;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class GiftCardUsageController extends Controller
{
    public function index()
    {
        $usedCodes = Order::where('user_id', Auth::id())
            ->whereNotNull('gift_card_code')
            ->where('gift_card_amount', '>', 0)
            ->selectRaw('gift_card_code, SUM(gift_card_amount) as user_spent, COUNT(*) as usage_count')
            ->groupBy('gift_card_code')
            ->get();

        $giftCards = GiftCard::whereIn('code', $usedCodes->pluck('gift_card_code'))->get()->keyBy('code');

        $items = $usedCodes->map(function ($row) use ($giftCards) {
            $card = $giftCards->get($row->gift_card_code);
            return (object)[
                'code' => $row->gift_card_code,
                'user_spent' => $row->user_spent,
                'usage_count' => $row->usage_count,
                'current_balance' => $card->balance ?? 0,
                'initial_amount' => $card->initial_amount ?? 0,
                'status' => $card->status ?? 'unknown',
                'expires_at' => $card->expires_at ?? null,
            ];
        });

        return view('admin.discount.gift-card-usage.index', compact('items'), ['title' => 'کارت‌های هدیه من']);
    }

    public function show($code)
    {
        $card = GiftCard::where('code', $code)->firstOrFail();

        $orders = Order::where('user_id', Auth::id())
            ->where('gift_card_code', $code)
            ->where('gift_card_amount', '>', 0)
            ->latest()
            ->get();

        return view('admin.discount.gift-card-usage.show', compact('card', 'orders'), ['title' => 'جزئیات کارت هدیه']);
    }
}
