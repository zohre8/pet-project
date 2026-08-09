<?php

namespace App\Http\Controllers\Admin\Discount;

use App\Http\Controllers\Controller;
use App\Http\Requests\Discount\Coupon\CouponRequest;
use App\Models\Category;
use App\Models\Coupon;

class CouponController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:coupon_list', ['only' => ['index']]);
        $this->middleware('permission:coupon_create', ['only' => ['create', 'store']]);
        $this->middleware('permission:coupon_edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:coupon_delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        $items = Coupon::withCount('usages')->latest()->get();
        return view('admin.discount.coupon.index', compact('items'), ['title' => 'کدهای تخفیف']);
    }

    public function create()
    {
        $level1 = Category::whereNull('parent_id')->orderBy('sort')->get();
        $level2 = Category::whereHas('parent', fn($q) => $q->whereNull('parent_id'))->orderBy('sort')->get();
        $level3 = Category::whereHas('parent.parent')->orderBy('sort')->get();

        return view('admin.discount.coupon.create', compact('level1', 'level2', 'level3'), ['title' => 'افزودن کد تخفیف']);
    }

    public function store(CouponRequest $request)
    {
        try {

            $coupon = Coupon::create($request->only([
                'code', 'type', 'value', 'max_discount_amount', 'min_order_amount',
                'usage_limit_per_user', 'expires_at', 'status', 'show_in_site',
            ]));

            $this->syncCategories($coupon, $request);

            return redirect()->route('admin.coupon.index')->with('flash_message', 'کد تخفیف با موفقیت افزوده شد');

        } catch (\Exception $e) {
            return back()->withInput()->with('err_message', 'برای افزودن به مشکل خوردیم، مجدد تلاش کنید');
        }
    }


    public function edit($id)
    {
        $item = Coupon::with('categories')->findOrFail($id);

        $level1 = Category::whereNull('parent_id')->orderBy('sort')->get();
        $level2 = Category::whereHas('parent', fn($q) => $q->whereNull('parent_id'))->orderBy('sort')->get();
        $level3 = Category::whereHas('parent.parent')->orderBy('sort')->get();

        $selectedCategoryIds = $item->categories->pluck('id')->all();

        return view('admin.discount.coupon.edit', compact('item', 'level1', 'level2', 'level3', 'selectedCategoryIds'), ['title' => 'ویرایش کد تخفیف']);
    }

    public function update(CouponRequest $request, $id)
    {
        $coupon = Coupon::findOrFail($id);
        try {

            $coupon->update($request->only([
                'code', 'type', 'value', 'max_discount_amount', 'min_order_amount',
                'usage_limit_per_user', 'expires_at', 'status', 'show_in_site',
            ]));

            $this->syncCategories($coupon, $request);

            return redirect()->route('admin.coupon.index')->with('flash_message', 'کد تخفیف با موفقیت ویرایش شد');

        } catch (\Exception $e) {
            return back()->withInput()->with('err_message', 'برای ویرایش به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    protected function syncCategories($coupon, $request)
    {
        $categoryIds = array_merge(
            $request->input('categories_level1', []),
            $request->input('categories_level2', []),
            $request->input('categories_level3', []),
        );

        $coupon->categories()->sync(array_unique($categoryIds));
    }

    public function destroy($id)
    {
        $item = Coupon::findOrFail($id);
        try {
            $item->delete();
            return back()->with('flash_message', 'کد تخفیف با موفقیت حذف شد');
        } catch (\Exception $e) {
            return back()->with('err_message', 'برای حذف به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function status($id, $type, $status)
    {
        $item = Coupon::findOrFail($id);
        try {
            $item->$type = $status;
            $item->update();
            return back()->with('flash_message', 'وضعیت با موفقیت تغییر کرد');
        } catch (\Exception $e) {
            return back()->with('err_message', 'برای تغییر وضعیت به مشکل خوردیم، مجدد تلاش کنید');
        }
    }
}
