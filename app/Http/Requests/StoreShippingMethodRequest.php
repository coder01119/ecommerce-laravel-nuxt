<?php

namespace App\Http\Requests;

class StoreShippingMethodRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "name" => "required",
            "cost" => "required"
        ];
    }

    public function messages():array
    {
        return [
            'name.required' => "The name is required",
            'cost.required' => "The cost is required",
        ];
    }
}