<?php
namespace App\Http\Requests;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
class UpdateBookRequest extends FormRequest
{
    public function rules()
    {
        return [
            'title'=>'required',
            'author'=>'required',
            'price'=>'required|numeric|gt:0',
            'publication_date'=>'required|date',
            'cover_image'=>
            'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ];
    }
}
