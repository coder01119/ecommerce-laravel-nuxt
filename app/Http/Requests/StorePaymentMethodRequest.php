<?php

namespace App\Http\Requests;

class StorePaymentMethodRequest extends BaseRequest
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
            "slug" => "nullable",
            "paynl_method_id" => "nullable"
        ];
    }

    public function messages(): array
    {
        return [
            "name.required" => "The payment method name is required",
        ];
    }
}
