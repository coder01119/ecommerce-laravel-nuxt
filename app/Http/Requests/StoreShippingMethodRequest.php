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
            "cost" => "required",
            "amount_days_before" => "integer",
            "amount_days_after" => "integer",
            "admin_amount_days_before" => "integer",
            "admin_amount_days_after" => "integer",
            "watermark" => "string|nullable",
            "service_code" => "string|nullable",
            "sort" => "integer",
            "width" => "decimal:0|nullable",
            "height" => "decimal:0|nullable",
            "weight" => "decimal:0|nullable",
            "length" => "decimal:0|nullable",
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => "The name is required",
            'cost.required' => "The cost is required",
            'amount_days_before.integer' => "The amount of days before has to be integer",
            'amount_days_after.integer' => "The amount of days after has to be integer",
            'admin_amount_days_before.integer' => "The amount of days before(Admin) has to be integer",
            'admin_amount_days_after.integer' => "The amount of days after(Admin) has to be integer",
            'watermark.string' => "The watermark has to be a string",
            'service_code.string' => "The service code has to be a string",
            'sort.integer' => "The sort has to be integer",
        ];
    }
}