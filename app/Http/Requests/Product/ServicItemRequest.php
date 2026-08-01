<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class ServicItemRequest extends FormRequest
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
                    'service_product_id' => 'required',
                    'value'=> 'nullable',
                ];
            }
            case 'PATCH':
            {
                $id=$this->request->get('id');
                return [
                    'service_product_id' => 'nullable',
                    'value'=> 'nullable',
                ];
            }
            default:
                break;
        }
    }
}
