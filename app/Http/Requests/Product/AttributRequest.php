<?php

namespace App\Http\Requests\Product;

use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;

class AttributRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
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
                    'title' => 'required|max:175',
                    'use_in_variant'=>'nullable',
                    'show_in_home'=>'nullable',
                    'photo' => "nullable|image|mimes:jpeg,jpg,png,webp|max:2048",
                ];
            }
            case 'PATCH':
            {
                $id=$this->request->get('id');
                return [
                    'title' => 'required|max:175',
                    'use_in_variant'=>'nullable',
                    'show_in_home'=>'nullable',
                    'photo' => "nullable|image|mimes:jpeg,jpg,png,webp|max:2048",
                ];
            }
            default:
                break;
        }
    }
}
