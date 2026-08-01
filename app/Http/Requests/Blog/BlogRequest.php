<?php

namespace App\Http\Requests\Blog;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class BlogRequest extends FormRequest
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
                    'title' => 'required|max:240',
                    'author' => 'required|max:240',
                    'text' => 'required',
                    'excerpt' => 'required',
                    'category_id' => 'required',
                    'seo_key_word' => 'nullable|max:300',
                    'seo_description' => 'nullable|max:300',
                    'seo_title' => 'nullable|max:240',
                    'status' => 'required',
                    'photo' => "required|image|mimes:jpeg,jpg,webp|max:4096",
                ];
            }
            case 'PATCH':
            {
                $id=$this->request->get('id');

                return [
                    'title' => 'required|max:240',
                    'author' => 'required|max:240',
                    'text' => 'required',
                    'excerpt' => 'required',
                    'category_id' => 'required',
                    'seo_key_word' => 'nullable|max:300',
                    'seo_description' => 'nullable|max:300',
                    'seo_title' => 'nullable|max:240',
                    'status' => 'required',
                    'photo' => "nullable|image|mimes:jpeg,jpg,webp|max:4096",
                ];
            }
            default:
                break;
        }
    }
}
