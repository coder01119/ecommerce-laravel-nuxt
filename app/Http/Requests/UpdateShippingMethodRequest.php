<?php

namespace App\Http\Requests;

class UpdateShippingMethodRequest extends BaseRequest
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
            "cost" => ""
        ];
    }

    public function messages():array
    {
        return [
        ];
    }
}