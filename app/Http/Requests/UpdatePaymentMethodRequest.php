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
            "paynl_method_id" => ""
        ];
    }

    public function messages(): array
    {
        return [];
    }
}
