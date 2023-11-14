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
            "cost" => "",
            "amount_days_before" => "integer",
            "amount_days_after" => "integer"
        ];
    }

    public function messages():array
    {
        return [
            'amount_days_before.integer' => "The amount of days before has to be integer",
            'amount_days_after.integer' => "The amount of days after has to be integer",
        ];
    }
}