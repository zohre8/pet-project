<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class BrandRequest extends FormRequest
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
                    'title' => 'required|max:175',
                    'description' => 'required',
                    'slug'=> 'required',
                    'photo' => "nullable|image|mimes:jpeg,jpg,png,webp|max:2048",
                ];
            }
            case 'PATCH':
            {
                $id=$this->request->get('id');
                return [
                    'title' => 'required|max:175',
                    'description' => 'required',
                    'slug'=> 'nullable',
                    'photo' => "nullable|image|mimes:jpeg,jpg,png,webp|max:2048",
                ];
            }
            default:
                break;
        }
    }
}
