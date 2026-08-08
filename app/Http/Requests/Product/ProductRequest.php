<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        switch ($this->method()) {
            case 'GET':
            case 'DELETE':
            {
                return [];
            }
            case 'POST':
            {
                return [
                    // 'category_id' => 'required',
                    'title' => 'required|max:175',
                    'text' => 'required',
                    'photo' => "required|image|mimes:jpeg,jpg,png,webp|max:2048",
                    'variants' => 'required|array|min:1',
                ];
            }
            case 'PATCH':
            {
                $id=$this->request->get('id');
                return [
                    // 'category_id' => 'required',
                    'title' => 'required|max:175',
                    'text' => 'required',
                    'photo' => "nullable|image|mimes:jpeg,jpg,png,webp|max:2048",
                    'variants' => 'nullable|array|min:1',
                ];
            }
            default:
                break;
        }
    }
    public function messages()
    {
        return [
            'variants.required' => 'حداقل یک تنوع محصولی باید داشته باشید',
            'variants.array' => 'فرمت تنوع محصول صحیح نیست',
            'variants.min' => 'حداقل یک تنوع محصولی باید داشته باشید',
        ];
    }
}
