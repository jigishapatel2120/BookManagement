<?php
namespace App\Http\Requests;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
class RegisterRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'username'=>'required',
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>[
                'required',
                'min:8',
                'regex:/[0-9]/',
                'regex:/[@$!%*#?&]/'
            ]
        ];
    }
    public function messages()
    {
        return [
            'password.regex'=>
            'Password must contain number and special character'
        ];
    }
}
