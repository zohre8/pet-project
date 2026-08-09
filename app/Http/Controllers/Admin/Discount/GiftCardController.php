<?php

namespace App\Http\Controllers\Admin\Discount;

use App\Http\Controllers\Controller;
use App\Http\Requests\Discount\GiftCard\GiftCardRequest;
use App\Models\GiftCard;
use Illuminate\Support\Str;

class GiftCardController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:gift_card_list', ['only' => ['index']]);
        $this->middleware('permission:gift_card_create', ['only' => ['create', 'store']]);
        $this->middleware('permission:gift_card_edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:gift_card_delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        $items = GiftCard::latest()->get();
        return view('admin.discount.gift-card.index', compact('items'), ['title' => 'کارت‌های هدیه']);
    }

    public function create()
    {
        return view('admin.discount.gift-card.create', ['title' => 'افزودن کارت هدیه']);
    }

    public function store(GiftCardRequest $request)
    {
        try {

            GiftCard::create([
                'code' => 'GIFT-' . strtoupper(Str::random(10)),
                'initial_amount' => $request->initial_amount,
                'balance' => $request->initial_amount,
                'expires_at' => $request->expires_at,
                'status' => $request->status,
            ]);

            return redirect()->route('admin.gift-card.index')->with('flash_message', 'کارت هدیه با موفقیت ساخته شد');

        } catch (\Exception $e) {
            return back()->withInput()->with('err_message', 'برای افزودن به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function edit($id)
    {
        $item = GiftCard::findOrFail($id);
        return view('admin.discount.gift-card.edit', compact('item'), ['title' => 'ویرایش کارت هدیه']);
    }

    public function update(GiftCardRequest $request, $id)
    {
        $item = GiftCard::findOrFail($id);
        try {

            $item->update([
                'expires_at' => $request->expires_at,
                'status' => $request->status,
            ]);

            return redirect()->route('admin.gift-card.index')->with('flash_message', 'کارت هدیه با موفقیت ویرایش شد');

        } catch (\Exception $e) {
            return back()->withInput()->with('err_message', 'برای ویرایش به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function destroy($id)
    {
        $item = GiftCard::findOrFail($id);
        try {
            $item->delete();
            return back()->with('flash_message', 'کارت هدیه با موفقیت حذف شد');
        } catch (\Exception $e) {
            return back()->with('err_message', 'برای حذف به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function status($id, $type, $status)
    {
        $item = GiftCard::findOrFail($id);
        try {
            $item->$type = $status;
            $item->update();
            return back()->with('flash_message', 'وضعیت با موفقیت تغییر کرد');
        } catch (\Exception $e) {
            return back()->with('err_message', 'برای تغییر وضعیت به مشکل خوردیم، مجدد تلاش کنید');
        }
    }
}
