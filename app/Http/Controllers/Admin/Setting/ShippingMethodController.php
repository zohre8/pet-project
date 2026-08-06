<?php

namespace App\Http\Controllers\Admin\Setting;

use App\Http\Controllers\Controller;
use App\Http\Requests\Setting\ShippingMethodRequest;
use App\Models\ShippingMethod;

class ShippingMethodController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:shipping_method_list', ['only' => ['index']]);
        $this->middleware('permission:shipping_method_create', ['only' => ['create', 'store']]);
        $this->middleware('permission:shipping_method_edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:shipping_method_delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        $items = ShippingMethod::orderBy('sort')->get();
        return view('admin.setting.shipping-method.index', compact('items'), ['title' => 'روش‌های ارسال']);
    }

    public function create()
    {
        return view('admin.setting.shipping-method.create', ['title' => 'افزودن روش ارسال']);
    }

    public function store(ShippingMethodRequest $request)
    {
        try {
            ShippingMethod::create($request->validated());
            return redirect()->route('admin.shipping-method.index')->with('flash_message', 'اطلاعات با موفقیت افزوده شد');
        } catch (\Exception $e) {
            return back()->withInput()->with('err_message', 'برای افزودن به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function edit($id)
    {
        $item = ShippingMethod::findOrFail($id);
        return view('admin.setting.shipping-method.edit', compact('item'), ['title' => 'ویرایش روش ارسال']);
    }

    public function update(ShippingMethodRequest $request, $id)
    {
        $item = ShippingMethod::findOrFail($id);
        try {
            $item->update($request->validated());
            return redirect()->route('admin.shipping-method.index')->with('flash_message', 'اطلاعات با موفقیت ویرایش شد');
        } catch (\Exception $e) {
            return back()->withInput()->with('err_message', 'برای ویرایش به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function destroy($id)
    {
        $item = ShippingMethod::findOrFail($id);
        try {
            $item->delete();
            return back()->with('flash_message', 'اطلاعات با موفقیت حذف شد');
        } catch (\Exception $e) {
            return back()->with('err_message', 'برای حذف به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function status($id, $type, $status)
    {
        $item = ShippingMethod::findOrFail($id);
        try {
            $item->$type = $status;
            $item->update();
            return back()->with('flash_message', 'وضعیت با موفقیت تغییر کرد');
        } catch (\Exception $e) {
            return back()->with('err_message', 'برای تغییر وضعیت به مشکل خوردیم، مجدد تلاش کنید');
        }
    }
}
