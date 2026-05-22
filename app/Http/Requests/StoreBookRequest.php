<?php
namespace App\Http\Requests;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
class StoreBookRequest extends FormRequest
{
    public function rules()
    {
        return [
            'title'=>'required|string',
            'author'=>'required|string',
            'price'=>'required|numeric|gt:0',
            'publication_date'=>'required|date',
            'cover_image'=>
            'required|image|mimes:jpg,jpeg,png|max:2048'
        ];
    }
    public function messages()
    {
        return [
            'price.gt'=>
            'Price must be greater than 0'
        ];
    }
}
