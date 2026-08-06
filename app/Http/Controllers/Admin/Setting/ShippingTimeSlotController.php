<?php

namespace App\Http\Controllers\Admin\Setting;

use App\Http\Controllers\Controller;
use App\Http\Requests\Setting\ShippingTimeSlotRequest;
use App\Models\ShippingMethod;
use App\Models\ShippingTimeSlot;

class ShippingTimeSlotController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:shipping_method_edit');
    }

    public function index(ShippingMethod $shippingMethod)
    {
        $items = $shippingMethod->timeSlots()->orderBy('date')->orderBy('start_time')->get();
        return view('admin.setting.shipping-time-slot.index', compact('items', 'shippingMethod'), ['title' => 'بازه‌های زمانی ' . $shippingMethod->title]);
    }

    public function create(ShippingMethod $shippingMethod)
    {
        return view('admin.setting.shipping-time-slot.create', compact('shippingMethod'), ['title' => 'افزودن بازه زمانی']);
    }

    public function store(ShippingTimeSlotRequest $request, ShippingMethod $shippingMethod)
    {
        try {
            $shippingMethod->timeSlots()->create($request->validated());
            return redirect()->route('admin.shipping-method.time-slot.index', $shippingMethod->id)->with('flash_message', 'بازه زمانی با موفقیت افزوده شد');
        } catch (\Exception $e) {
            return back()->withInput()->with('err_message', 'برای افزودن به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function edit(ShippingMethod $shippingMethod, $id)
    {
        $item = ShippingTimeSlot::where('shipping_method_id', $shippingMethod->id)->findOrFail($id);
        return view('admin.setting.shipping-time-slot.edit', compact('item', 'shippingMethod'), ['title' => 'ویرایش بازه زمانی']);
    }

    public function update(ShippingTimeSlotRequest $request, ShippingMethod $shippingMethod, $id)
    {
        $item = ShippingTimeSlot::where('shipping_method_id', $shippingMethod->id)->findOrFail($id);
        try {
            $item->update($request->validated());
            return redirect()->route('admin.shipping-method.time-slot.index', $shippingMethod->id)->with('flash_message', 'بازه زمانی با موفقیت ویرایش شد');
        } catch (\Exception $e) {
            return back()->withInput()->with('err_message', 'برای ویرایش به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function destroy(ShippingMethod $shippingMethod, $id)
    {
        $item = ShippingTimeSlot::where('shipping_method_id', $shippingMethod->id)->findOrFail($id);
        try {
            $item->delete();
            return back()->with('flash_message', 'بازه زمانی با موفقیت حذف شد');
        } catch (\Exception $e) {
            return back()->with('err_message', 'برای حذف به مشکل خوردیم، مجدد تلاش کنید');
        }
    }
}
