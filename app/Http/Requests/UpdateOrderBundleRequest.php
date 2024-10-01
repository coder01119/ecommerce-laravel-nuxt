<?php

namespace App\Http\Requests;

class UpdateOrderBundleRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'quantity' => "required|integer",
        ];
    }

    public function messages(): array
    {
        return [
            'quantity.required' => "The quantity is required",
            'total.decimal' => "The total has to be in decimal",
        ];
    }
}
