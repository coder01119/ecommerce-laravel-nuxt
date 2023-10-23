<?php

namespace App\Http\Requests;

class SetOrderPaymentMethodRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "payment_method_id" => "required|exists:payment_methods,id",
            "transaction_id" => "",
            "paid" => "boolean"
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function messages(): array
    {
        return [
            "payment_method_id.required" => "The payment method id is required",
            "payment_method_id.exists" => "The payment method id is not exists",
            "paid.boolean" => "The attribute 'paid' should be boolean"
        ];
    }
}