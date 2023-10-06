<?php

namespace App\Http\Requests;

class AddOrderShippingMethodRequest extends BaseRequest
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
            "total" => "required|decimal:0,2",
            "data" => "json|nullable"
        ];
    }

    public function messages()
    {
        return [
            "name.required" => "The name of the shipping method is required",
            "total.required" => "The total of the shipping method is required",
            "total.decimal" => "The total should be decimal",
            "data.json" => "The data should be json"
        ];
    }
}