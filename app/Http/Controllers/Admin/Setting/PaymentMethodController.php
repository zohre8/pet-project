<?php

namespace App\Http\Controllers\Admin\Setting;

use App\Http\Controllers\Controller;
use App\Http\Requests\Setting\PaymentMethodRequest;
use App\Models\PaymentMethod;
use App\Services\Payment\PaymentGatewayFactory;

class PaymentMethodController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:payment_method_list', ['only' => ['index']]);
        $this->middleware('permission:payment_method_create', ['only' => ['create', 'store']]);
        $this->middleware('permission:payment_method_edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:payment_method_delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        $items = PaymentMethod::orderBy('sort')->get();
        return view('admin.setting.payment-method.index', compact('items'), ['title' => 'درگاه‌های پرداخت']);
    }

    public function create()
    {
        $availableKeys = $this->availableKeys();
        return view('admin.setting.payment-method.create', compact('availableKeys'), ['title' => 'افزودن درگاه پرداخت']);
    }

    public function store(PaymentMethodRequest $request)
    {
        try {
            PaymentMethod::create($request->validated());
            return redirect()->route('admin.payment-method.index')->with('flash_message', 'اطلاعات با موفقیت افزوده شد');
        } catch (\Exception $e) {
            return back()->withInput()->with('err_message', 'برای افزودن به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function edit($id)
    {
        $item = PaymentMethod::findOrFail($id);
        $availableKeys = $this->availableKeys();
        return view('admin.setting.payment-method.edit', compact('item', 'availableKeys'), ['title' => 'ویرایش درگاه پرداخت']);
    }

    public function update(PaymentMethodRequest $request, $id)
    {
        $item = PaymentMethod::findOrFail($id);
        try {
            $item->update($request->validated());
            return redirect()->route('admin.payment-method.index')->with('flash_message', 'اطلاعات با موفقیت ویرایش شد');
        } catch (\Exception $e) {
            return back()->withInput()->with('err_message', 'برای ویرایش به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function destroy($id)
    {
        $item = PaymentMethod::findOrFail($id);
        try {
            $item->delete();
            return back()->with('flash_message', 'اطلاعات با موفقیت حذف شد');
        } catch (\Exception $e) {
            return back()->with('err_message', 'برای حذف به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function status($id, $type, $status)
    {
        $item = PaymentMethod::findOrFail($id);
        try {
            $item->$type = $status;
            $item->update();
            return back()->with('flash_message', 'وضعیت با موفقیت تغییر کرد');
        } catch (\Exception $e) {
            return back()->with('err_message', 'برای تغییر وضعیت به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    protected function availableKeys()
    {
        $usedKeys = PaymentMethod::pluck('key')->all();
        return collect(PaymentGatewayFactory::keys())
            ->reject(fn($key) => in_array($key, $usedKeys))
            ->values();
    }
}
