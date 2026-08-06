<?php

namespace App\Http\Controllers;

use App\Http\Requests\Address\AddressRequest;
use App\Models\Address;
use App\Models\City;
use App\Models\Province;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = Address::with(['province', 'city'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $provinces = Province::orderBy('name')->get();

        return view('address.index', compact('addresses', 'provinces'), [
            'title' => 'آدرس‌های من',
        ]);
    }

    public function create()
    {
        $provinces = Province::orderBy('name')->get();

        return view('address.create', compact('provinces'), [
            'title' => 'افزودن آدرس',
        ]);
    }

    public function store(AddressRequest $request)
    {
        try {

            if ($request->boolean('is_default')) {
                Address::where('user_id', Auth::id())->update(['is_default' => false]);
            }

            Address::create($request->validated() + ['user_id' => Auth::id()]);

            return redirect(panel_route('address.index'))->with('flash_message', 'آدرس با موفقیت ثبت شد');

        } catch (\Exception $e) {
            return back()->withInput()->with('err_message', 'برای ثبت آدرس به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function edit($id)
    {
        $address = Address::where('user_id', Auth::id())->findOrFail($id);
        $provinces = Province::orderBy('name')->get();
        $cities = City::where('province_id', $address->province_id)->orderBy('name')->get();

        return view('address.edit', compact('address', 'provinces', 'cities'), [
            'title' => 'ویرایش آدرس',
        ]);
    }

    public function update(AddressRequest $request, $id)
    {
        $address = Address::where('user_id', Auth::id())->findOrFail($id);

        try {

            if ($request->boolean('is_default')) {
                Address::where('user_id', Auth::id())->update(['is_default' => false]);
            }

            $address->update($request->validated());

            return redirect(panel_route('address.index'))->with('flash_message', 'آدرس با موفقیت ویرایش شد');

        } catch (\Exception $e) {
            return back()->withInput()->with('err_message', 'برای ویرایش آدرس به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function destroy($id)
    {
        $address = Address::where('user_id', Auth::id())->findOrFail($id);

        try {
            $address->delete();
            return back()->with('flash_message', 'آدرس با موفقیت حذف شد');
        } catch (\Exception $e) {
            return back()->with('err_message', 'برای حذف آدرس به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function citiesByProvince(Province $province)
    {
        return response()->json(
            City::where('province_id', $province->id)->orderBy('name')->get(['id', 'name'])
        );
    }
}
