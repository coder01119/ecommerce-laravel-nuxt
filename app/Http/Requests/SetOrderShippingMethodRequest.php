<?php

namespace App\Http\Requests;

class SetOrderShippingMethodRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "shipping_method_id" => "required|exists:shipping_methods,id",
            "data" => "json|nullable"
        ];
    }

    public function messages()
    {
        return [
            "shipping_method_id.required" => "The shipping method id of the shipping method is required",
            "shipping_method_id.exists" => "This shipping method id is not exists",
            "data.json" => "The data should be json"
        ];
    }
}