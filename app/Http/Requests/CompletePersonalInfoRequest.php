<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompletePersonalInfoRequest extends FormRequest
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
            'first_name' => 'required | string',
            'last_name' => 'required | string',
            'address' => 'string',
            'email' => 'required|string',
            'birth_date'=>'date',
            'photo'=>'image|mimes:jpeg,png,gif,jpg',
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => trans('app.first_name.required'),
            'last_name.required' => trans('app.last_name'),
            'address'=>trans('app.address'),
            'email.required' => trans('app.email.required'),
            'birth_date'=>trans('app.birth_date'),
            'photo' => trans('app.personal_image'),
        ];
    }

}
