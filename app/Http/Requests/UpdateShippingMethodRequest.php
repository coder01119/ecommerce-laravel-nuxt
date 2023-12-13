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
            "amount_days_after" => "integer",
            "admin_amount_days_before" => "integer",
            "admin_amount_days_after" => "integer",
            "watermark" => "string|nullable",
            "show_in_calendar" => "boolean"
        ];
    }

    public function messages(): array
    {
        return [
            'amount_days_before.integer' => "The amount of days before(Customer) has to be integer",
            'amount_days_after.integer' => "The amount of days after(Customer) has to be integer",
            'admin_amount_days_before.integer' => "The amount of days before(Admin) has to be integer",
            'admin_amount_days_after.integer' => "The amount of days after(Admin) has to be integer",
            "show_in_calendar.boolean" => "The 'show in calendar' should be boolean",
        ];
    }
}