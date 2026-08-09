<?php

namespace App\Http\Requests\Discount\Coupon;

use Illuminate\Foundation\Http\FormRequest;

class CouponRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'code' => 'required|string|max:50|unique:coupons,code,' . $this->route('coupon'),
            'type' => 'required|in:percent,fixed',
            'value' => 'required|integer|min:1',
            'max_discount_amount' => 'nullable|integer|min:0|required_if:type,percent',
            'min_order_amount' => 'nullable|integer|min:0',
            'usage_limit_per_user' => 'required|integer|min:1',
            'expires_at' => 'nullable|date|after:today',
            'status' => 'required|in:active,pending',
            'show_in_site' => 'nullable|boolean',
            'categories_level1' => 'nullable|array',
            'categories_level2' => 'nullable|array',
            'categories_level3' => 'nullable|array',
        ];
    }

    public function messages()
    {
        return [
            'code.unique' => 'این کد قبلا ثبت شده است',
            'max_discount_amount.required_if' => 'برای تخفیف درصدی، سقف تخفیف الزامی است',
        ];
    }
}
