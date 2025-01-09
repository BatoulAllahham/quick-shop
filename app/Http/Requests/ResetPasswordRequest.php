<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'phone' => 'required|exists:user,phone|string',
            'password'=>'required|string'
        ];
    }
    public function messages(): array
    {
        return [
            'phone.required' => trans('app.phone_required'),
            'phone.unique' => trans('app.phone_unique'),
            'password.required' => trans('app.password_required'),
        ];
    }

}
