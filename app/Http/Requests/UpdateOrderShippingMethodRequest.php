<?php

namespace App\Http\Requests;

class UpdateOrderShippingMethodRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "name" => "",
            "total" => "decimal:0,2",
            "data" => "json|nullable"
        ];
    }

    public function messages()
    {
        return [
            "total.decimal" => "The total should be decimal",
            "data.json" => "The data should be json"
        ];
    }
}