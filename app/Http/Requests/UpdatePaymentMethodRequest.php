<?php

namespace App\Http\Requests;

class UpdatePaymentMethodRequest extends BaseRequest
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
            "slug" => "",
            "paynl_method_id" => "",
            "cost" => "decimal:0,2|nullable"
        ];
    }

    public function messages(): array
    {
        return [
            "cost.decimal" => "The cost of method have to be decimal",
        ];
    }
}