<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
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
           // 'user_id' => 'required|exists:users,id',
            'address_id' => 'required|exists:addresses,id',
            'store_id' => 'required|exists:stores,id',
            'status_id' => 'required|exists:statuses,id',
            'driver_id' => 'nullable|exists:drivers,id',
            'product_id' => 'required|exists:products,id',
            'total' => 'required|numeric',
            'commission' => 'required|numeric',
            'driver_charge' => 'nullable|numeric',
            'being_prepared_date' => 'nullable|date',
            'ready_date' => 'nullable|date',
            'out_to_delivery_date' => 'nullable|date',
            'delivered_date' => 'nullable|date',

        ];
    }
}
